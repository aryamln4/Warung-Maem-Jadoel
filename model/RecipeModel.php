<?php
declare(strict_types=1);
/** Resep per porsi. Takaran disimpan dalam satuan resep lalu dikonversi ke satuan stok saat dipakai. */
class RecipeModel extends BaseModel {
    private const UNIT_META = [
        'gram'  => ['group' => 'mass', 'factor' => 1.0],
        'kg'    => ['group' => 'mass', 'factor' => 1000.0],
        'ml'    => ['group' => 'volume', 'factor' => 1.0],
        'liter' => ['group' => 'volume', 'factor' => 1000.0],
        'butir' => ['group' => 'butir', 'factor' => 1.0],
        'pcs'   => ['group' => 'pcs', 'factor' => 1.0],
    ];

    public static function allowedUnitsFor(string $stockUnit): array {
        $meta = self::UNIT_META[$stockUnit] ?? null;
        if (!$meta) return [];
        $units = [];
        foreach (self::UNIT_META as $unit => $candidate) {
            if ($candidate['group'] === $meta['group']) $units[] = $unit;
        }
        // Satuan dasar ditampilkan pertama agar pilihan awal tetap sederhana.
        usort($units, static fn($a, $b) => $a === $stockUnit ? -1 : ($b === $stockUnit ? 1 : 0));
        return $units;
    }

    public static function isCompatibleUnit(string $stockUnit, string $recipeUnit): bool {
        return in_array($recipeUnit, self::allowedUnitsFor($stockUnit), true);
    }

    /** Ubah jumlah dari satuan resep ke satuan stok bahan baku. */
    public static function toStockUnit(float $quantity, string $recipeUnit, string $stockUnit): float {
        if (!is_finite($quantity) || $quantity <= 0 || !self::isCompatibleUnit($stockUnit, $recipeUnit)) {
            throw new RuntimeException('Satuan resep tidak cocok dengan satuan stok bahan baku.');
        }
        $converted = $quantity * self::UNIT_META[$recipeUnit]['factor'] / self::UNIT_META[$stockUnit]['factor'];
        $converted = round($converted, 3);
        if ($converted <= 0 || !is_finite($converted)) {
            throw new RuntimeException('Takaran terlalu kecil untuk ketelitian stok (3 angka desimal).');
        }
        return $converted;
    }

    /** Snapshot bahan layak berdasarkan lot, dengan tanggal bisnis yang sama dengan UI.
     *  Hanya untuk tampilan/preflight; penjualan tetap diperiksa ulang dengan lock. */
    private function availabilityRows(): array {
        $q=$this->db->prepare("SELECT r.menu_id,r.bahan_baku_id,r.jumlah,r.satuan_resep,
            b.nama_bahan,b.satuan,b.stok,b.stok_minimum,b.archived_at,
            COALESCE(l.total,0) lot_total,COALESCE(l.usable,0) usable
            FROM resep_produk r JOIN bahan_baku b ON b.id=r.bahan_baku_id
            LEFT JOIN (SELECT bahan_baku_id,SUM(sisa) total,
                SUM(CASE WHEN kedaluwarsa IS NULL OR kedaluwarsa>=? THEN sisa ELSE 0 END) usable
                FROM lot_bahan GROUP BY bahan_baku_id) l ON l.bahan_baku_id=b.id
            ORDER BY r.menu_id,b.id");
        $q->execute([date('Y-m-d')]);
        return $q->fetchAll(PDO::FETCH_ASSOC);
    }

    private static function usableRow(array $row): bool {
        return empty($row['archived_at']) && abs((float)$row['stok']-(float)$row['lot_total'])<=0.0005;
    }

    /** Satu sumber perhitungan untuk katalog, resep, dan diagnosis admin. */
    public function diagnostics(array $targets=[]): array {
        $profiles=[];
        foreach ($this->availabilityRows() as $row) {
            $id=(int)$row['menu_id'];
            $usable=max(0,(float)$row['usable']);
            $per=0.0; $cap=0; $problem='';
            try {
                $per=self::toStockUnit((float)$row['jumlah'],(string)$row['satuan_resep'],(string)$row['satuan']);
                if (!empty($row['archived_at'])) $problem='Bahan diarsipkan';
                elseif (!self::usableRow($row)) $problem='Saldo master dan lot berbeda';
                else $cap=intdiv(max(0,(int)round($usable*1000)),(int)round($per*1000));
            } catch (RuntimeException $e) { $problem='Takaran atau satuan resep tidak valid'; }
            $minimum=($row['stok_minimum']??null)===null?null:(float)$row['stok_minimum'];
            $target=max(0,(int)($targets[$id]??0));
            $deficit=$per>0?max(0,round($target*$per-$usable,3)):0;
            $expired=max(0,round((float)$row['lot_total']-$usable,3));
            $status=$problem?:($usable<=0?'Habis':($cap===0?'Tidak cukup 1 porsi':($minimum!==null&&$usable<=$minimum?'Menipis':($deficit>0?'Di bawah acuan':'Aman'))));
            if ($expired>0 && $status==='Aman') $status='Ada lot EXP';
            $row+=['per'=>$per,'portions'=>$cap,'minimum'=>$minimum,'deficit'=>$deficit,'expired'=>$expired,
                   'status'=>$status,'warning'=>$status!=='Aman','problem'=>$problem];
            $profiles[$id]['capacity']=min($profiles[$id]['capacity']??PHP_INT_MAX,$cap);
            $profiles[$id]['ingredients'][]=$row;
        }
        foreach($profiles as &$profile){
            $profile['warning']=false;
            foreach($profile['ingredients'] as &$row){
                $row['bottleneck']=$row['portions']===$profile['capacity'];
                if($row['warning']) $profile['warning']=true;
            }
            unset($row);
            usort($profile['ingredients'],static fn($a,$b)=>($b['warning']<=>$a['warning'])?:($a['portions']<=>$b['portions']));
        }
        unset($profile);
        return $profiles;
    }

    public function portionLimits(): array {
        return array_map(static fn($p)=>$p['capacity'],$this->diagnostics());
    }

    /** Memeriksa kebutuhan gabungan seluruh menu, termasuk bahan yang sama. */
    public function assertIngredientsAvailable(array $items): void {
        $qty=[]; $names=[];
        foreach ($items as $item) {
            $id=(int)$item['menu_id'];
            $qty[$id]=($qty[$id]??0)+(int)$item['qty'];
            $names[$id]=$item['nama_produk']??('#'.$id);
        }
        $seen=[]; $needs=[]; $details=[];
        foreach ($this->availabilityRows() as $row) {
            $menu=(int)$row['menu_id'];
            if (!isset($qty[$menu])) continue;
            $seen[$menu]=true;
            $id=(int)$row['bahan_baku_id'];
            if (!self::usableRow($row)) throw new RuntimeException('Stok bahan '.$row['nama_bahan'].' perlu diperiksa admin. Hubungi warung atau pilih menu lain.');
            $per=self::toStockUnit((float)$row['jumlah'],(string)$row['satuan_resep'],(string)$row['satuan']);
            $needs[$id]=round(($needs[$id]??0)+$per*$qty[$menu],3);
            $details[$id]=$row;
        }
        foreach ($qty as $menu=>$n) if (!isset($seen[$menu])) throw new RuntimeException('Resep '.$names[$menu].' belum tersedia. Silakan pilih menu lain.');
        foreach ($needs as $id=>$need) {
            $r=$details[$id];
            if ($need>(float)$r['usable']+0.0005) throw new RuntimeException(self::shortageMessage($r['nama_bahan'],$need,(float)$r['usable'],$r['satuan']));
        }
    }

    public static function shortageMessage(string $name,float $need,float $available,string $unit): string {
        $fmt=static fn(float $v): string=>rtrim(rtrim(number_format($v,3,',','.'),'0'),',');
        return 'Stok bahan '.$name.' tidak cukup. Dibutuhkan '.$fmt($need).' '.$unit.', layak pakai '.$fmt($available).' '.$unit.'. Kurangi jumlah pesanan atau pilih menu lain.';
    }

    public function forMenu(int $menuId): array {
        $s = $this->db->prepare("SELECT r.*,b.nama_bahan,b.kode_produk,b.satuan,b.stok stok_bahan
            FROM resep_produk r JOIN bahan_baku b ON b.id=r.bahan_baku_id
            WHERE r.menu_id=? ORDER BY b.nama_bahan");
        $s->execute([$menuId]);
        return $s->fetchAll();
    }

    public function ingredients(): array {
        return array_values(array_filter((new InventoryModel())->ingredientStocks(),static fn($b)=>empty($b['archived_at'])));
    }

    public function save(int $menuId, array $rows): void {
        $this->db->beginTransaction();
        try {
            $q = $this->db->prepare('SELECT id FROM menu WHERE id=? FOR UPDATE');
            $q->execute([$menuId]);
            if (!$q->fetchColumn()) throw new RuntimeException('Produk tidak ditemukan.');

            $check = $this->db->prepare('SELECT satuan,archived_at FROM bahan_baku WHERE id=? FOR UPDATE');
            $ordered = $rows;
            usort($ordered, static fn($a, $b) => (int)$a['bahan_baku_id'] <=> (int)$b['bahan_baku_id']);
            foreach ($ordered as $row) {
                $check->execute([(int)$row['bahan_baku_id']]);
                $ingredient = $check->fetch(PDO::FETCH_ASSOC);
                if (!$ingredient) throw new RuntimeException('Bahan baku tidak ditemukan.');
                if (!empty($ingredient['archived_at'])) throw new RuntimeException('Bahan yang diarsipkan tidak dapat dimasukkan ke resep baru. Pulihkan bahan terlebih dahulu.');
                $recipeUnit = (string)($row['satuan'] ?? $ingredient['satuan']);
                if (!self::isCompatibleUnit((string)$ingredient['satuan'], $recipeUnit)) {
                    throw new RuntimeException('Satuan resep untuk bahan '.$row['bahan_baku_id'].' tidak sesuai.');
                }
            }

            $this->db->prepare("DELETE FROM resep_produk WHERE menu_id=?")->execute([$menuId]);
            $ins = $this->db->prepare("INSERT INTO resep_produk(menu_id,bahan_baku_id,jumlah,satuan_resep,keterangan) VALUES(?,?,?,?,?)");
            foreach ($rows as $row) {
                $bahanId = (int)($row['bahan_baku_id'] ?? 0);
                $jumlah = (float)($row['jumlah'] ?? 0);
                $unit = (string)($row['satuan'] ?? '');
                if ($bahanId <= 0 || $jumlah <= 0 || !is_finite($jumlah)) throw new RuntimeException('Takaran bahan tidak valid.');
                $ins->execute([$menuId, $bahanId, $jumlah, $unit, trim((string)($row['keterangan'] ?? '')) ?: null]);
            }
            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }

    /** Ringkasan semua produk + jumlah bahan pada resepnya. */
    public function summary(): array {
        return $this->db->query("SELECT m.id,m.nama_produk,m.foto,m.status_aktif,km.nama kategori,COALESCE(sp.stok_acuan,sp.jumlah_stok,0) stok,
                (SELECT COUNT(*) FROM resep_produk r WHERE r.menu_id=m.id) bahan_count
            FROM menu m JOIN kategori_menu km ON km.id=m.kategori_id LEFT JOIN stok_produk sp ON sp.menu_id=m.id
            ORDER BY m.status_aktif DESC,m.nama_produk")->fetchAll();
    }

    /** Pemakaian resep untuk produksi manual lama; tetap mendukung konversi satuan. */
    public function consumeForProduction(int $menuId, int $qty): void {
        if ($qty <= 0 || !$this->db->inTransaction()) throw new RuntimeException('Transaksi produksi tidak valid.');
        $this->consumeMenuIngredients($menuId, $qty, null);
    }

    /** Kurangi bahan baku sekali saat pesanan dibuat agar stok ikut terreservasi sebelum pembayaran. */
    public function consumeForOrder(int $transactionId): void {
        if ($transactionId < 1 || !$this->db->inTransaction()) throw new RuntimeException('Transaksi pemakaian bahan tidak valid.');
        $lock = $this->db->prepare('SELECT ingredients_processed_at FROM transaksi_penjualan WHERE id=? FOR UPDATE');
        $lock->execute([$transactionId]);
        $processed = $lock->fetchColumn();
        if ($processed === false) throw new RuntimeException('Pesanan tidak ditemukan.');
        if ($processed !== null) return;

        $items = $this->db->prepare('SELECT menu_id,SUM(qty) qty FROM detail_transaksi WHERE transaksi_id=? GROUP BY menu_id ORDER BY menu_id');
        $items->execute([$transactionId]);
        $rows = $items->fetchAll(PDO::FETCH_ASSOC);
        if (!$rows) throw new RuntimeException('Detail pesanan tidak ditemukan.');
        foreach ($rows as $item) {
            $this->consumeMenuIngredients((int)$item['menu_id'], (int)$item['qty'], $transactionId);
        }
        $this->db->prepare('UPDATE transaksi_penjualan SET ingredients_processed_at=NOW() WHERE id=? AND ingredients_processed_at IS NULL')->execute([$transactionId]);
    }

    private function consumeMenuIngredients(int $menuId, int $qty, ?int $transactionId): void {
        $q = $this->db->prepare("SELECT r.bahan_baku_id,r.jumlah,r.satuan_resep,b.nama_bahan,b.satuan,b.stok,b.archived_at
            FROM resep_produk r JOIN bahan_baku b ON b.id=r.bahan_baku_id
            WHERE r.menu_id=? ORDER BY b.id FOR UPDATE");
        $q->execute([$menuId]);
        $rows = $q->fetchAll(PDO::FETCH_ASSOC);
        if (!$rows) {
            if ($transactionId !== null) {
                $name = $this->db->prepare('SELECT nama_produk FROM menu WHERE id=?');
                $name->execute([$menuId]);
                throw new RuntimeException('Resep produk '.((string)$name->fetchColumn() ?: '#'.$menuId).' belum diatur. Silakan pilih menu lain atau hubungi warung.');
            }
            throw new RuntimeException('Atur resep produk sebelum mencatat produksi.');
        }

        $lots = new LotModel();
        $update = $this->db->prepare('UPDATE bahan_baku SET stok=stok-? WHERE id=? AND stok>=?');
        $log = $this->db->prepare("INSERT INTO kartu_stok_bahan(bahan_baku_id,jenis,jumlah,keterangan) VALUES(?,'KELUAR',?,?)");
        $usage = $transactionId !== null
            ? $this->db->prepare('INSERT INTO pemakaian_bahan_pesanan(transaksi_id,bahan_baku_id,lot_bahan_id,jumlah,satuan_stok) VALUES(?,?,?,?,?)')
            : null;

        foreach ($rows as $row) {
            $basePerPortion = self::toStockUnit((float)$row['jumlah'], (string)$row['satuan_resep'], (string)$row['satuan']);
            $amount = round($basePerPortion * $qty, 3);
            if ($amount <= 0) throw new RuntimeException('Takaran bahan tidak valid: '.$row['nama_bahan']);
            if (!empty($row['archived_at'])) throw new RuntimeException('Bahan '.$row['nama_bahan'].' diarsipkan.');
            try { $lots->assertBalance((int)$row['bahan_baku_id'], (float)$row['stok']); }
            catch (RuntimeException $e) { if ($e instanceof PDOException) throw $e; throw new RuntimeException('Saldo bahan '.$row['nama_bahan'].' tidak cocok dengan lot. Hubungi admin untuk rekonsiliasi.',0,$e); }
            $available=$lots->usableBalance((int)$row['bahan_baku_id']);
            if ($amount>$available+0.0005) throw new RuntimeException(self::shortageMessage($row['nama_bahan'],$amount,$available,$row['satuan']));
            $allocations = $lots->consumeDetailed((int)$row['bahan_baku_id'], $amount, true);
            $update->execute([$amount, (int)$row['bahan_baku_id'], $amount]);
            if ($update->rowCount() !== 1) throw new RuntimeException('Stok bahan tidak cukup: '.$row['nama_bahan']);
            $description = $transactionId !== null
                ? 'Penjualan pesanan #'.$transactionId.' ('.$qty.' porsi)'
                : 'Produksi produk #'.$menuId.' ('.$qty.' porsi)';
            $log->execute([(int)$row['bahan_baku_id'], $amount, $description]);
            if ($usage) {
                foreach ($allocations as $allocation) {
                    $usage->execute([$transactionId, (int)$row['bahan_baku_id'], (int)$allocation['lot_id'], (float)$allocation['jumlah'], (string)$row['satuan']]);
                }
            }
        }
    }

    /** Kembalikan pemakaian bahan ke lot asal jika pesanan dibatalkan sebelum selesai. */
    public function restoreForCancelledOrder(int $transactionId): void {
        if ($transactionId < 1 || !$this->db->inTransaction()) throw new RuntimeException('Transaksi pengembalian bahan tidak valid.');
        $q = $this->db->prepare('SELECT ingredients_processed_at,ingredients_reversed_at FROM transaksi_penjualan WHERE id=? FOR UPDATE');
        $q->execute([$transactionId]);
        $state = $q->fetch(PDO::FETCH_ASSOC);
        if (!$state || empty($state['ingredients_processed_at']) || !empty($state['ingredients_reversed_at'])) return;

        $usage = $this->db->prepare('SELECT bahan_baku_id,lot_bahan_id,jumlah,satuan_stok FROM pemakaian_bahan_pesanan WHERE transaksi_id=? ORDER BY bahan_baku_id,lot_bahan_id FOR UPDATE');
        $usage->execute([$transactionId]);
        $rows = $usage->fetchAll(PDO::FETCH_ASSOC);
        $restoreLot = $this->db->prepare('UPDATE lot_bahan SET sisa=sisa+? WHERE id=? AND sisa+?<=jumlah_awal+0.0005');
        $restoreMaster = $this->db->prepare('UPDATE bahan_baku SET stok=stok+? WHERE id=?');
        $log = $this->db->prepare("INSERT INTO kartu_stok_bahan(bahan_baku_id,jenis,jumlah,keterangan) VALUES(?,'MASUK',?,?)");
        $totals = [];
        foreach ($rows as $row) {
            $qty = (float)$row['jumlah'];
            $restoreLot->execute([$qty, (int)$row['lot_bahan_id'], $qty]);
            if ($restoreLot->rowCount() !== 1) throw new RuntimeException('Lot bahan tidak dapat dipulihkan. Periksa riwayat stok.');
            $id = (int)$row['bahan_baku_id'];
            $totals[$id] = ($totals[$id] ?? 0.0) + $qty;
        }
        foreach ($totals as $id => $qty) {
            $restoreMaster->execute([$qty, $id]);
            $log->execute([$id, $qty, 'Pembatalan pesanan #'.$transactionId.' — pemulihan bahan']);
        }
        $this->db->prepare('UPDATE transaksi_penjualan SET ingredients_reversed_at=NOW() WHERE id=? AND ingredients_reversed_at IS NULL')->execute([$transactionId]);
    }
}
