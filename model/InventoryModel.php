<?php
declare(strict_types=1);
class InventoryModel extends BaseModel {
    public function all(): array {
        return $this->db->query("SELECT s.*,m.nama_produk,m.satuan,m.foto,m.status_aktif FROM stok_produk s JOIN menu m ON m.id=s.menu_id ORDER BY m.nama_produk")->fetchAll();
    }
    private function writeMinimum(int $id,?float $minimum): void {
        if($minimum!==null && (!is_finite($minimum)||$minimum<0||$minimum>999999999.999)) throw new RuntimeException('Batas minimum tidak valid.');
        $this->db->prepare('UPDATE bahan_baku SET stok_minimum=? WHERE id=?')->execute([$minimum,$id]);
    }

    public function ingredientStocks(): array {
        $q=$this->db->prepare("SELECT b.*,COALESCE(l.usable,0) usable,COALESCE(l.expired,0) expired,l.next_expiry,
          (SELECT COUNT(*) FROM resep_produk r WHERE r.bahan_baku_id=b.id) recipe_count
          FROM bahan_baku b LEFT JOIN (SELECT bahan_baku_id,
            SUM(CASE WHEN kedaluwarsa IS NULL OR kedaluwarsa>=? THEN sisa ELSE 0 END) usable,
            SUM(CASE WHEN kedaluwarsa<? THEN sisa ELSE 0 END) expired,
            MIN(CASE WHEN kedaluwarsa>=? AND sisa>0 THEN kedaluwarsa END) next_expiry
          FROM lot_bahan GROUP BY bahan_baku_id) l ON l.bahan_baku_id=b.id ORDER BY b.nama_bahan,b.id");
        $today=date('Y-m-d');$q->execute([$today,$today,$today]);$rows=$q->fetchAll(PDO::FETCH_ASSOC);
        $uses=[];
        foreach($this->db->query("SELECT r.bahan_baku_id,m.nama_produk FROM resep_produk r JOIN menu m ON m.id=r.menu_id WHERE m.status_aktif=1 ORDER BY m.nama_produk")->fetchAll() as $r) $uses[(int)$r['bahan_baku_id']][]=$r['nama_produk'];
        foreach($rows as &$b){
            $b['usable']=(float)$b['usable'];$b['expired']=(float)$b['expired'];
            $b['balance_mismatch']=abs((float)$b['stok']-$b['usable']-$b['expired'])>0.0005;
            $b['is_low']=$b['stok_minimum']!==null && $b['usable']>0 && $b['usable']<=(float)$b['stok_minimum'];
            $b['used_by']=$uses[(int)$b['id']]??[];
        }
        unset($b);
        return $rows;
    }
    /** Acuan produk hanya untuk perencanaan; saldo lama tetap untuk pesanan historis. */
    public function adjustProduct(int $id, int $amount, string $mode, int $minimum, string $note=''): void {
        if($id<1 || $minimum<0 || $minimum>2147483647 || $amount<0 || $amount>2147483647 || !in_array($mode,['MASUK','KELUAR','MINIMUM','REFERENCE'],true) || (in_array($mode,['MASUK','KELUAR'],true) && $amount===0)) throw new RuntimeException('Data stok tidak valid.');
        $this->db->beginTransaction();
        try {
            $q=$this->db->prepare('SELECT jumlah_stok,menu_id FROM stok_produk WHERE id=? FOR UPDATE');
            $q->execute([$id]); $row=$q->fetch();
            if(!$row) throw new RuntimeException('Produk tidak ditemukan.');
            if($mode==='REFERENCE'){
                $this->db->prepare('UPDATE stok_produk SET stok_acuan=?,stok_minimum=? WHERE id=?')->execute([$amount,$minimum,$id]);
                $this->db->commit(); return;
            }
            $current=(int)$row['jumlah_stok'];
            $new=$mode==='MINIMUM'?$current:($mode==='KELUAR'?$current-$amount:$current+$amount);
            if($new<0 || $new>2147483647) throw new RuntimeException('Jumlah stok di luar batas yang diizinkan.');
            if($mode==='MINIMUM') $this->db->prepare('UPDATE stok_produk SET stok_minimum=? WHERE id=?')->execute([$minimum,$id]);
            else $this->db->prepare('UPDATE stok_produk SET jumlah_stok=? WHERE id=?')->execute([$new,$id]);
            if($mode!=='MINIMUM') $this->db->prepare('INSERT INTO kartu_stok(stok_produk_id,jenis,jumlah,keterangan) VALUES(?,?,?,?)')->execute([$id,$mode==='KELUAR'?'KELUAR':'MASUK',$amount,substr(($mode==='MASUK'?'Penambahan stok produk: ':'Pengurangan stok produk: ').$note,0,255)]);
            $this->db->commit();
        } catch(Throwable $e){if($this->db->inTransaction())$this->db->rollBack();throw $e;}
    }
    /** Perubahan ambang saja, tanpa mengubah lot, kartu stok atau keuangan. NULL = belum diatur. */
    public function setBahanMinimum(int $id,?float $minimum): void {
        if ($id<1 || ($minimum!==null && (!is_finite($minimum)||$minimum<0||$minimum>999999999.999))) throw new RuntimeException('Batas minimum tidak valid.');
        $this->db->beginTransaction();
        try {
            $q=$this->db->prepare('SELECT id,archived_at FROM bahan_baku WHERE id=? FOR UPDATE');
            $q->execute([$id]); $row=$q->fetch();
            if (!$row || !empty($row['archived_at'])) throw new RuntimeException('Bahan tidak ditemukan atau diarsipkan.');
            $this->db->prepare('UPDATE bahan_baku SET stok_minimum=? WHERE id=?')->execute([$minimum,$id]);
            $this->db->commit();
        } catch(Throwable $e) { if($this->db->inTransaction())$this->db->rollBack(); throw $e; }
    }
    /** Koreksi bahan tanpa membukukan pembelian fiktif. */
    public function adjustBahan(int $id,float $amount,string $mode,string $note='',?string $expiry=null,bool $updateMinimum=false,?float $minimum=null): void {
        $amount=round($amount,3);
        if($id<1 || !is_finite($amount) || $amount<=0 || !in_array($mode,['add','subtract','discard'],true)) throw new RuntimeException('Jumlah perubahan tidak valid.');
        $this->db->beginTransaction();
        try {
            $q=$this->db->prepare('SELECT stok,tanggal_kadaluarsa,archived_at FROM bahan_baku WHERE id=? FOR UPDATE');$q->execute([$id]);$row=$q->fetch();
            if(!$row) throw new RuntimeException('Bahan tidak ditemukan.');
            if(!empty($row['archived_at'])) throw new RuntimeException('Bahan sudah diarsipkan. Pulihkan terlebih dahulu untuk mengubah stok.');
            if($mode==='add' && $expiry!==null && $expiry<date('Y-m-d')) throw new RuntimeException('Tanggal lot koreksi sudah kedaluwarsa.');
            $new=round((float)$row['stok']+($mode==='add'?$amount:-$amount),3);
            if($new<0 || $new>999999999.999) throw new RuntimeException('Jumlah stok di luar batas.');
            $lots=new LotModel();
            $lots->assertBalance($id,(float)$row['stok']);
            if ($mode==='add') $lots->add($id,$amount,$expiry,'KOREKSI'); else $lots->consume($id,$amount,$mode==='subtract',$mode==='discard');
            $this->db->prepare('UPDATE bahan_baku SET stok=? WHERE id=?')->execute([$new,$id]);
            $this->db->prepare('INSERT INTO kartu_stok_bahan(bahan_baku_id,jenis,jumlah,keterangan) VALUES(?,?,?,?)')->execute([$id,$mode==='add'?'MASUK':'KELUAR',$amount,($mode==='discard'?'Pembuangan kedaluwarsa: ':'Koreksi: ').$note]);
            if($updateMinimum) $this->writeMinimum($id,$minimum);
            $this->db->commit();
        } catch(Throwable $e){if($this->db->inTransaction())$this->db->rollBack();throw $e;}
    }
    /** Arsipkan bahan tanpa menghapus stok, resep, lot, atau riwayat keuangan. */
    public function archiveBahan(int $id): void {
        $this->db->beginTransaction();
        try {
            $q=$this->db->prepare('SELECT id,archived_at,(SELECT COUNT(*) FROM resep_produk r WHERE r.bahan_baku_id=bahan_baku.id) recipe_count FROM bahan_baku WHERE id=? FOR UPDATE');
            $q->execute([$id]); $row=$q->fetch(PDO::FETCH_ASSOC);
            if(!$row) throw new RuntimeException('Bahan baku tidak ditemukan.');
            if(!empty($row['archived_at'])) throw new RuntimeException('Bahan sudah berada di Arsip.');
            if((int)$row['recipe_count']>0) throw new RuntimeException('Bahan masih digunakan dalam resep. Ubah resep produk terlebih dahulu sebelum mengarsipkan.');
            $this->db->prepare('UPDATE bahan_baku SET archived_at=NOW() WHERE id=?')->execute([$id]);
            $this->db->commit();
        } catch(Throwable $e) { if($this->db->inTransaction()) $this->db->rollBack(); throw $e; }
    }

    public function restoreBahan(int $id): void {
        $this->db->beginTransaction();
        try {
            $q=$this->db->prepare('SELECT id,archived_at FROM bahan_baku WHERE id=? FOR UPDATE');
            $q->execute([$id]); $row=$q->fetch(PDO::FETCH_ASSOC);
            if(!$row || empty($row['archived_at'])) throw new RuntimeException('Bahan tidak ditemukan di Arsip.');
            $this->db->prepare('UPDATE bahan_baku SET archived_at=NULL WHERE id=?')->execute([$id]);
            $this->db->commit();
        } catch(Throwable $e) { if($this->db->inTransaction()) $this->db->rollBack(); throw $e; }
    }

    /** Hapus saldo lot EXP saja; master bahan dan jejak audit tetap disimpan. */
    public function discardExpiredBahan(int $id): float {
        $this->db->beginTransaction();
        try {
            $q=$this->db->prepare('SELECT stok,archived_at FROM bahan_baku WHERE id=? FOR UPDATE');
            $q->execute([$id]); $bahan=$q->fetch(PDO::FETCH_ASSOC);
            if(!$bahan || !empty($bahan['archived_at'])) throw new RuntimeException('Bahan EXP tidak ditemukan atau sudah diarsipkan.');
            $lots=new LotModel();
            $lots->assertBalance($id,(float)$bahan['stok']);
            $select=$this->db->prepare('SELECT id,sisa FROM lot_bahan WHERE bahan_baku_id=? AND kedaluwarsa<? AND sisa>0 ORDER BY kedaluwarsa,id FOR UPDATE');
            $select->execute([$id,date('Y-m-d')]); $rows=$select->fetchAll(PDO::FETCH_ASSOC);
            $qty=0.0; $update=$this->db->prepare('UPDATE lot_bahan SET sisa=0 WHERE id=? AND sisa=?');
            foreach($rows as $lot){
                $remaining=(float)$lot['sisa'];
                if($remaining<=0) continue;
                $update->execute([(int)$lot['id'],$remaining]);
                if($update->rowCount()!==1) throw new RuntimeException('Saldo lot EXP berubah. Muat ulang halaman.');
                $qty+=$remaining;
            }
            $qty=round($qty,3);
            if($qty<=0) throw new RuntimeException('Tidak ada stok kedaluwarsa yang perlu dihapus.');
            $new=round((float)$bahan['stok']-$qty,3);
            if($new<0) throw new RuntimeException('Saldo bahan tidak konsisten.');
            $this->db->prepare('UPDATE bahan_baku SET stok=? WHERE id=?')->execute([$new,$id]);
            $this->db->prepare("INSERT INTO kartu_stok_bahan(bahan_baku_id,jenis,jumlah,keterangan) VALUES(?,'KELUAR',?,'Hapus stok EXP (pemusnahan)')")->execute([$id,$qty]);
            $this->db->commit();
            return $qty;
        } catch(Throwable $e) { if($this->db->inTransaction()) $this->db->rollBack(); throw $e; }
    }

    public function stockHistory(int $limit=10,int $offset=0): array {
        $limit=max(1,min(10,$limit)); $offset=max(0,$offset);
        $sql="SELECT k.id,k.tanggal,k.jenis,k.jumlah,k.keterangan,b.nama_bahan,b.satuan,
                CASE WHEN k.keterangan LIKE 'Pembelian #%'
                     THEN (SELECT p.total FROM pembelian_bahan p WHERE p.bahan_baku_id=k.bahan_baku_id AND p.id=CAST(SUBSTRING_INDEX(k.keterangan,'#',-1) AS UNSIGNED) LIMIT 1)
                     ELSE NULL END AS total_pembelian
            FROM kartu_stok_bahan k JOIN bahan_baku b ON b.id=k.bahan_baku_id
            ORDER BY k.tanggal DESC,k.id DESC LIMIT {$limit} OFFSET {$offset}";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function stockHistoryCount(): int {
        return (int)$this->db->query('SELECT COUNT(*) FROM kartu_stok_bahan')->fetchColumn();
    }

    /** Riwayat pembelian lama dipertahankan untuk kompatibilitas, tampilan baru memakai stockHistory(). */
    public function purchases(int $limit = 20): array {
        $limit = max(1, min(100, $limit));
        return $this->db->query("SELECT p.*,b.nama_bahan,b.satuan,CASE WHEN l.sisa=l.jumlah_awal AND l.sisa>0 THEN 1 ELSE 0 END can_cancel FROM pembelian_bahan p JOIN bahan_baku b ON b.id=p.bahan_baku_id LEFT JOIN lot_bahan l ON l.pembelian_id=p.id ORDER BY p.tanggal DESC,p.id DESC LIMIT {$limit}")->fetchAll();
    }

    /**
     * Catat pembelian bahan: stok bertambah, kartu stok MASUK dibuat,
     * dan satu baris pengeluaran masuk ke tabel keuangan.
     */
    public function recordPurchase(int $bahanId,
    float $qty,
    string $tanggal,
    string $keterangan = '',
    string $createdBy = 'admin',
    ?float $hargaTotal = null, ?string $expiry = null,bool $updateMinimum=false,?float $minimum=null): int {
        $this->db->beginTransaction();
        try {
            $id = $this->insertPurchase($bahanId,
            $qty,
            $tanggal,
            $keterangan,
            $createdBy,
            $hargaTotal,$expiry);
            if($updateMinimum) $this->writeMinimum($bahanId,$minimum);
            $this->db->commit();
            return $id;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }

    /** Buat bahan baru dengan saldo awal atau pembelian sesuai pilihan admin. */
    public function createBahan(array $d, string $createdBy = 'admin'): int {
        $this->db->beginTransaction();
        try {
            $q = $this->db->prepare('INSERT INTO bahan_baku(kode_produk,nama_bahan,tanggal_kadaluarsa,stok,satuan,harga,stok_minimum) VALUES(?,?,?,0,?,?,?)');
            $q->execute([
                'BB-'.strtoupper(bin2hex(random_bytes(12))),
                trim((string)$d['nama_bahan']),
                $d['tanggal_kadaluarsa']??null,
                (string)$d['satuan'],
                0.0,
                $d['stok_minimum']??null,
            ]);
            $id = (int)$this->db->lastInsertId();
            $stok = max(0, (float)$d['stok']);
            if ($stok > 0 && ($d['initial_mode']??'opening')==='opening') {
                (new LotModel())->add($id,$stok,$d['tanggal_kadaluarsa']??null,'SALDO_AWAL');
                $this->db->prepare('UPDATE bahan_baku SET stok=? WHERE id=?')->execute([$stok,$id]);
                $this->db->prepare("INSERT INTO kartu_stok_bahan(bahan_baku_id,jenis,jumlah,keterangan) VALUES(?,'MASUK',?,'Saldo awal bahan baru')")->execute([$id,$stok]);
            } elseif ($stok > 0) {
                $this->insertPurchase($id,
                $stok,
                date('Y-m-d'),
                'Stok awal bahan baru',
                $createdBy,
                (float)$d['harga_total'],$d['tanggal_kadaluarsa']??null);
            }
            $this->db->commit();
            return $id;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }

    /** Ambil satu bahan baku untuk keperluan edit. */
    public function findBahan(int $id): ?array {
        $s = $this->db->prepare('SELECT * FROM bahan_baku WHERE id=? LIMIT 1');
        $s->execute([$id]);
        $row = $s->fetch();
        return $row ?: null;
    }

    /** Perbarui data master bahan. Stok tetap dikelola lewat pembelian/penyesuaian. */
    public function updateBahan(int $id, array $d): void {
        if ($id < 1) throw new RuntimeException('Bahan baku tidak ditemukan.');
        $this->db->beginTransaction();
        try {
            $exists = $this->db->prepare('SELECT id,satuan,stok,archived_at FROM bahan_baku WHERE id=? LIMIT 1 FOR UPDATE');
            $exists->execute([$id]);
            if (!($current=$exists->fetch())) {
                throw new RuntimeException('Bahan baku tidak ditemukan.');
            }
            if (!empty($current['archived_at'])) throw new RuntimeException('Pulihkan bahan dari Arsip sebelum mengedit.');
            if($current['satuan']!==$d['satuan']) {
                $q=$this->db->prepare('SELECT (SELECT COUNT(*) FROM resep_produk WHERE bahan_baku_id=?)+(SELECT COUNT(*) FROM kartu_stok_bahan WHERE bahan_baku_id=?)+(SELECT COUNT(*) FROM pembelian_bahan WHERE bahan_baku_id=?)+(SELECT COUNT(*) FROM lot_bahan WHERE bahan_baku_id=?)');$q->execute([$id,$id,$id,$id]);
                if((float)$current['stok']!==0.0 || (int)$q->fetchColumn()>0) throw new RuntimeException('Satuan bahan dengan stok, resep atau riwayat tidak boleh diubah langsung. Buat bahan baru dengan satuan yang benar.');
            }
            $this->db->prepare('UPDATE bahan_baku SET nama_bahan=?,satuan=? WHERE id=?')
                ->execute([
                    trim((string)$d['nama_bahan']),
                    (string)$d['satuan'],
                    $id,
                ]);
            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            if ($e instanceof PDOException && $e->getCode() === '23000') {
                throw new RuntimeException('Data bahan tidak dapat diperbarui karena konflik database.');
            }
            throw $e;
        }
    }

    /**
     * Hapus bahan yang belum dipakai resep dan belum punya riwayat pembelian.
     * Riwayat pembelian sengaja dipertahankan agar laporan keuangan tetap utuh.
     */
    public function deleteBahan(int $id): void {
        $this->db->beginTransaction();
        try {
            $s = $this->db->prepare("SELECT b.id,b.nama_bahan,b.archived_at,
                (SELECT COUNT(*) FROM pembelian_bahan p WHERE p.bahan_baku_id=b.id) purchases,
                (SELECT COUNT(*) FROM resep_produk r WHERE r.bahan_baku_id=b.id) recipes,
                (SELECT COUNT(*) FROM kartu_stok_bahan k WHERE k.bahan_baku_id=b.id) stock_history,
                (SELECT COUNT(*) FROM lot_bahan l WHERE l.bahan_baku_id=b.id) lot_history,b.stok
                FROM bahan_baku b WHERE b.id=? LIMIT 1 FOR UPDATE");
            $s->execute([$id]);
            $row = $s->fetch();
            if (!$row) throw new RuntimeException('Bahan baku tidak ditemukan.');
            if (empty($row['archived_at'])) throw new RuntimeException('Arsipkan bahan terlebih dahulu sebelum menghapus permanen.');
            if ((int)$row['purchases'] > 0) {
                throw new RuntimeException('Bahan '.$row['nama_bahan'].' sudah punya riwayat pembelian. Riwayat harus dipertahankan agar laporan keuangan tetap akurat.');
            }
            if ((int)$row['recipes'] > 0) {
                throw new RuntimeException('Bahan '.$row['nama_bahan'].' masih dipakai pada resep produk. Hapus bahan dari resep terlebih dahulu.');
            }
            if ((int)$row['stock_history'] > 0 || (int)$row['lot_history'] > 0 || (float)$row['stok'] != 0) {
                throw new RuntimeException('Bahan '.$row['nama_bahan'].' memiliki riwayat kartu stok. Riwayat stok tidak boleh dihapus; bahan ini tidak dapat dihapus.');
            }
            $this->db->prepare('DELETE FROM bahan_baku WHERE id=?')->execute([$id]);
            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }

    /** Batalkan pembelian: stok dikurangi dan pengeluaran terkait dihapus. */
    public function cancelPurchase(int $purchaseId, string $createdBy = 'admin'): void {
        $this->db->beginTransaction();
        try {
            $s = $this->db->prepare("SELECT p.*,b.nama_bahan,b.satuan,b.stok FROM pembelian_bahan p JOIN bahan_baku b ON b.id=p.bahan_baku_id WHERE p.id=? LIMIT 1 FOR UPDATE");
            $s->execute([$purchaseId]);
            $row = $s->fetch();
            if (!$row) throw new RuntimeException('Data pembelian tidak ditemukan.');
            if (($row['status'] ?? 'AKTIF') !== 'AKTIF') throw new RuntimeException('Pembelian sudah dibatalkan sebelumnya.');
            $qty = (float)$row['jumlah'];
            if ((float)$row['stok'] + 0.0001 < $qty) {
                throw new RuntimeException('Stok bahan sudah terpakai sehingga pembelian tidak dapat dibatalkan. Lakukan penyesuaian stok manual.');
            }
            (new LotModel())->assertBalance((int)$row['bahan_baku_id'],(float)$row['stok']);
            (new LotModel())->cancelPurchase($purchaseId,$qty);
            $this->db->prepare('UPDATE bahan_baku SET stok=stok-? WHERE id=?')->execute([$qty, (int)$row['bahan_baku_id']]);
            $this->db->prepare("INSERT INTO kartu_stok_bahan(bahan_baku_id,jenis,jumlah,keterangan) VALUES(?,'KELUAR',?,?)")
                ->execute([(int)$row['bahan_baku_id'], $qty, 'Pembatalan pembelian #'.$purchaseId]);
            if (!empty($row['keuangan_id'])) {
                $this->db->prepare('DELETE FROM keuangan WHERE id=?')->execute([(int)$row['keuangan_id']]);
            }
            $this->db->prepare("UPDATE pembelian_bahan SET status='DIBATALKAN' WHERE id=?")->execute([$purchaseId]);
            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }

    /** Internal: dijalankan di dalam transaksi aktif. */
    /** Total nota adalah sumber nilai resmi; harga satuan hanya nilai turunan SQL. */
    public static function purchaseAmounts(float $qty,float $total): array {
        if (!is_finite($qty) || $qty<=0 || !is_finite($total) || $total<0 || $total>9999999999.99) {
            throw new RuntimeException('Jumlah atau total pembelian tidak valid.');
        }
        $total=round($total,2);
        $unit=round($total/$qty,2);
        if ($unit>999999999999.99) throw new RuntimeException('Harga satuan hasil perhitungan melebihi batas database.');
        return [$unit,$total];
    }

    private function insertPurchase(int $bahanId,
    float $qty,
    string $tanggal,
    string $keterangan,
    string $createdBy,
    ?float $hargaTotal = null, ?string $expiry = null): int {
        $qty = round($qty, 3);
        if ($bahanId < 1 || $qty <= 0) throw new RuntimeException('Jumlah pembelian harus lebih dari nol.');
        $b = $this->db->prepare('SELECT id,nama_bahan,satuan,harga,tanggal_kadaluarsa,stok,archived_at FROM bahan_baku WHERE id=? LIMIT 1 FOR UPDATE');
        $b->execute([$bahanId]);
        $bahan = $b->fetch();
        if (!$bahan) throw new RuntimeException('Bahan baku tidak ditemukan.');
        if (!empty($bahan['archived_at'])) throw new RuntimeException('Bahan sudah diarsipkan. Pulihkan terlebih dahulu untuk mencatat pembelian.');
        (new LotModel())->assertBalance($bahanId,(float)$bahan['stok']);
        if ($expiry!==null) { $date=DateTimeImmutable::createFromFormat('!Y-m-d',$expiry); if (!$date || $date->format('Y-m-d')!==$expiry || $expiry<date('Y-m-d')) throw new RuntimeException('Tanggal kedaluwarsa lot tidak valid.'); }
        if(!is_finite($qty) || (float)$bahan['stok']+$qty>999999999.999) throw new RuntimeException('Jumlah stok melebihi batas.');
        if ($hargaTotal===null) throw new RuntimeException('Harga total beli wajib diisi.');
        [$harga,$total] = self::purchaseAmounts($qty,$hargaTotal);
        $this->db->prepare("INSERT INTO pembelian_bahan(bahan_baku_id,jumlah,harga_satuan,total,tanggal,status,keterangan,created_by) VALUES(?,?,?,?,?,'AKTIF',?,?)")
            ->execute([$bahanId, $qty, $harga, $total, $tanggal, trim($keterangan) ?: null, $createdBy]);
        $purchaseId = (int)$this->db->lastInsertId();
        (new LotModel())->add($bahanId,$qty,$expiry,'PEMBELIAN',$purchaseId);
        $this->db->prepare('UPDATE bahan_baku SET stok=stok+?,harga=? WHERE id=?')->execute([$qty, $harga, $bahanId]);
        $this->db->prepare("INSERT INTO kartu_stok_bahan(bahan_baku_id,jenis,jumlah,keterangan) VALUES(?,'MASUK',?,?)")
            ->execute([$bahanId, $qty, 'Pembelian #'.$purchaseId]);
        $note = 'Pembelian '.$bahan['nama_bahan'].' '.$qty.' '.$bahan['satuan'];
        if (trim($keterangan) !== '') $note .= ' — '.trim($keterangan);
        preg_match('/^.{0,255}/us',$note,$shortNote); $note=$shortNote[0]??'';
        $this->db->prepare("INSERT INTO keuangan(tanggal,jenis,sumber,kategori,jumlah,keterangan,bukti,created_by) VALUES(?,'PENGELUARAN','OPERASIONAL','Bahan Baku',?,?,?,?)")
            ->execute([$tanggal, $total, $note, 'PEMBELIAN-BAHAN#'.$purchaseId, $createdBy]);
        $keuanganId = (int)$this->db->lastInsertId();
        $this->db->prepare('UPDATE pembelian_bahan SET keuangan_id=? WHERE id=?')->execute([$keuanganId, $purchaseId]);
        return $purchaseId;
    }

    // Dipertahankan untuk kompatibilitas dengan route/form lama.
    public function adjust(int $stockId,
    int $amount,
    string $type,
    string $note): void {
        if(!in_array($type,
        ['MASUK',
        'KELUAR',
        'PENYESUAIAN'],
        true)) throw new InvalidArgumentException('Jenis stok salah');
        $this->db->beginTransaction();
        try {
            $s=$this->db->prepare("SELECT jumlah_stok FROM stok_produk WHERE id=? FOR UPDATE");
            $s->execute([$stockId]);
            $current=(int)$s->fetchColumn();
            $new=$type==='MASUK'?$current+$amount:($type==='KELUAR'?$current-$amount:$amount);
            if($new<0)throw new RuntimeException('Stok tidak boleh negatif.');
            $this->db->prepare("UPDATE stok_produk SET jumlah_stok=? WHERE id=?")->execute([$new,
            $stockId]);
            $this->db->prepare("INSERT INTO kartu_stok(stok_produk_id,jenis,jumlah,keterangan) VALUES(?,?,?,?)")->execute([$stockId,
            $type,
            abs($amount),
            $note?:null]);
            $this->db->commit();
        } catch(Throwable $e){
            $this->db->rollBack();
            throw $e;
        }
    }
}
