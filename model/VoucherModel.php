<?php
declare(strict_types=1);
/** Voucher NOMINAL / PERSEN / ONGKIR dengan kuota total & per pelanggan. */
class VoucherModel extends BaseModel {
    public function all(): array {
        return $this->db->query("SELECT v.*,(SELECT COUNT(*) FROM voucher_redemption r WHERE r.voucher_id=v.id) terpakai
            FROM voucher v ORDER BY v.status_aktif DESC, v.id DESC")->fetchAll();
    }
    public function find(int $id): ?array {
        $s = $this->db->prepare("SELECT * FROM voucher WHERE id=? LIMIT 1");
        $s->execute([$id]);
        return $s->fetch() ?: null;
    }
    public function findByCode(string $code): ?array {
        $s = $this->db->prepare("SELECT * FROM voucher WHERE kode=? LIMIT 1");
        $s->execute([strtoupper(trim($code))]);
        return $s->fetch() ?: null;
    }
    /**
     * Validasi kode dan hitung potongan.
     * @return array{ok:bool,message:string,voucher:?array,potongan:float}
     */
    public function validate(string $code,
    int $customerId,
    float $subtotal,
    float $ongkir,
    bool $pendingDeliveryFee = false): array {
        $fail = static fn(string $msg) => ['ok' => false,
        'message' => $msg,
        'voucher' => null,
        'potongan' => 0.0];
        $code = strtoupper(trim($code));
        if ($code === '') return $fail('Masukkan kode voucher terlebih dahulu.');
        $v = $this->findByCode($code);
        if (!$v) return $fail('Kode voucher tidak ditemukan.');
        if (!(int)$v['status_aktif']) return $fail('Voucher sedang tidak aktif.');
        $today = date('Y-m-d');
        if (!empty($v['tanggal_mulai']) && $v['tanggal_mulai'] > $today) return $fail('Voucher belum memasuki masa berlaku.');
        if (!empty($v['tanggal_selesai']) && $v['tanggal_selesai'] < $today) return $fail('Voucher sudah kedaluwarsa.');
        if ($subtotal < (float)$v['min_belanja']) return $fail('Minimal belanja Rp '.number_format((float)$v['min_belanja'],
        0,
        ',',
        '.').' untuk memakai voucher ini.');
        if ((int)$v['kuota_total'] > 0) {
            $q = $this->db->prepare("SELECT COUNT(*) FROM voucher_redemption WHERE voucher_id=?");
            $q->execute([(int)$v['id']]);
            if ((int)$q->fetchColumn() >= (int)$v['kuota_total']) return $fail('Kuota voucher sudah habis.');
        }
        $q = $this->db->prepare("SELECT COUNT(*) FROM voucher_redemption WHERE voucher_id=? AND pelanggan_id=?");
        $q->execute([(int)$v['id'],
        $customerId]);
        if ((int)$q->fetchColumn() >= 1) return $fail('Voucher ini hanya dapat digunakan satu kali oleh setiap pelanggan.');
        $potongan = 0.0;
        $pendingShippingDiscount = false;
        if ($v['tipe'] === 'NOMINAL') {
            $potongan = min((float)$v['nilai'],
            $subtotal);
        }  elseif ($v['tipe'] === 'PERSEN') {
            $potongan = $subtotal * ((float)$v['nilai'] / 100);
            if (!empty($v['maks_potongan']) && (float)$v['maks_potongan'] > 0) $potongan = min($potongan,
            (float)$v['maks_potongan']);
        }  elseif ($v['tipe'] === 'ONGKIR') {
            if ($ongkir <= 0 && $pendingDeliveryFee) {
                // Voucher dicadangkan; potongan dihitung ulang setelah admin menetapkan ongkir.
                $pendingShippingDiscount = true;
            } elseif ($ongkir <= 0) {
                return $fail('Voucher gratis ongkir hanya berlaku untuk pesanan delivery.');
            } else {
                $potongan = (float)$v['nilai'] > 0 ? min((float)$v['nilai'], $ongkir) : $ongkir;
            }
        }
        $potongan = round(max(0,
        min($potongan,
        $subtotal + $ongkir)),
        2);
        if ($potongan <= 0 && !$pendingShippingDiscount) return $fail('Voucher tidak menghasilkan potongan untuk pesanan ini.');
        return ['ok' => true,
        'message' => $pendingShippingDiscount ? 'Voucher gratis ongkir disimpan. Potongan dihitung setelah admin mengonfirmasi ongkir.' : 'Voucher '.$code.' berhasil dipakai.',
        'voucher' => $v,
        'potongan' => $potongan,
        'pending_shipping' => $pendingShippingDiscount];
    }
    public function record(int $voucherId,
    int $customerId,
    int $transactionId,
    float $potongan): void {
        $this->db->prepare("INSERT IGNORE INTO voucher_redemption(voucher_id,pelanggan_id,transaksi_id,potongan) VALUES(?,?,?,?)")
        ->execute([$voucherId,
        $customerId,
        $transactionId,
        $potongan]);
    }
    public function save(array $d,
    ?int $id = null): int {
        $kode=strtoupper(AdminFormRules::text($d['kode']??'',40,true));
        $tipe=$d['tipe']??'';
        if(!in_array($tipe,['NOMINAL','PERSEN','ONGKIR'],true)) throw new RuntimeException('Tipe voucher tidak valid.');
        $nilai=AdminFormRules::decimal($d['nilai']??'',10,2,$tipe!=='ONGKIR');
        if($tipe==='PERSEN' && $nilai>100) throw new RuntimeException('Persentase maksimal 100%.');
        $min=AdminFormRules::decimal(($d['min_belanja']??'')===''?'0':$d['min_belanja'],10,2);
        $max=$tipe==='PERSEN' && ($d['maks_potongan']??'')!==''?AdminFormRules::decimal($d['maks_potongan'],10,2):null;
        $total=AdminFormRules::integer($d['kuota_total']??0,0,4294967295);
        $per=1; // Kebijakan toko: satu kode voucher hanya satu kali per pelanggan.
        $start=AdminFormRules::date($d['tanggal_mulai']??null);$end=AdminFormRules::date($d['tanggal_selesai']??null);
        if($start && $end && $start>$end) throw new RuntimeException('Tanggal selesai tidak boleh sebelum tanggal mulai.');
        $vals=[$kode,AdminFormRules::text($d['deskripsi']??'',180)?:null,$tipe,$nilai,$min,$max,$total,$per,$start,$end,!empty($d['status_aktif'])?1:0];
        if ($id && !$this->find($id)) throw new RuntimeException('Voucher tidak ditemukan.');
        if ($id) {
            $this->db->prepare("UPDATE voucher SET kode=?,deskripsi=?,tipe=?,nilai=?,min_belanja=?,maks_potongan=?,kuota_total=?,kuota_per_pelanggan=?,tanggal_mulai=?,tanggal_selesai=?,status_aktif=? WHERE id=?")
            ->execute(array_merge($vals,
            [$id]));
            return $id;
        }
        $this->db->prepare("INSERT INTO voucher(kode,deskripsi,tipe,nilai,min_belanja,maks_potongan,kuota_total,kuota_per_pelanggan,tanggal_mulai,tanggal_selesai,status_aktif) VALUES(?,?,?,?,?,?,?,?,?,?,?)")
        ->execute($vals);
        return (int)$this->db->lastInsertId();
    }
    public function delete(int $id): void {
        $this->db->prepare("UPDATE voucher SET status_aktif=0 WHERE id=?")->execute([$id]);
    }
    public function activePromo(): ?array {
        $s = $this->db->prepare("SELECT * FROM voucher WHERE status_aktif=1 AND (tanggal_mulai IS NULL OR tanggal_mulai<=?) AND (tanggal_selesai IS NULL OR tanggal_selesai>=?) ORDER BY id DESC LIMIT 1");
        $s->execute([date('Y-m-d'),date('Y-m-d')]);
        return $s->fetch() ?: null;
    }
    /** Daftar voucher yang sedang berlaku untuk etalase landing page. */
    public function activeList(int $limit = 6): array {
        $limit = max(1, min(12, $limit));
        $s=$this->db->prepare("SELECT * FROM voucher WHERE status_aktif=1 AND (tanggal_mulai IS NULL OR tanggal_mulai<=?) AND (tanggal_selesai IS NULL OR tanggal_selesai>=?) ORDER BY id DESC LIMIT {$limit}");
        $s->execute([date('Y-m-d'),date('Y-m-d')]);
        return $s->fetchAll();
    }
}
