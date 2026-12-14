<?php
declare(strict_types=1);

/** Profil toko dan pengiriman melalui link Google Maps; ongkir final dikonfirmasi admin. */
class ShippingModel extends BaseModel {
    public const MAX_DELIVERY_DISTANCE_KM = 10.0;

    public static function isWithinDeliveryLimit(float $distanceKm): bool {
        return is_finite($distanceKm) && $distanceKm > 0 && $distanceKm <= self::MAX_DELIVERY_DISTANCE_KM;
    }
    public function settings(): array {
        $row=$this->db->query("SELECT * FROM pengaturan_toko WHERE id=1 LIMIT 1")->fetch() ?: ['id'=>1,'nama_toko'=>'Warung Maem Jadoel','alamat'=>'','ongkir_dasar'=>10000,'jam_buka'=>'','catatan'=>null];
        try { $detail=$this->db->query("SELECT maps_url,foto_toko,jadwal_json FROM profil_toko_lokasi WHERE id=1")->fetch(); }
        catch (PDOException $e) { if (($e->errorInfo[0]??$e->getCode())!=='42S02') throw $e; $detail=false; }
        return array_merge($row,$detail?:[]);
    }
    public function saveSettings(array $d): void {
        $this->db->beginTransaction();
        try {
            $this->db->prepare("INSERT INTO pengaturan_toko(id,nama_toko,alamat,ongkir_dasar) VALUES(1,?,?,?) ON DUPLICATE KEY UPDATE nama_toko=VALUES(nama_toko),alamat=VALUES(alamat),ongkir_dasar=VALUES(ongkir_dasar)")->execute([$d['nama_toko'],$d['alamat'],(float)($d['ongkir_dasar']??10000)]);
            $this->db->prepare("INSERT INTO profil_toko_lokasi(id,maps_url,foto_toko,jadwal_json) VALUES(1,?,?,?) ON DUPLICATE KEY UPDATE maps_url=VALUES(maps_url),foto_toko=COALESCE(VALUES(foto_toko),foto_toko),jadwal_json=VALUES(jadwal_json)")->execute([$d['maps_url'],$d['foto_toko'],json_encode($d['schedule'],JSON_THROW_ON_ERROR)]);
            $this->db->commit();
        } catch(Throwable $e) { if($this->db->inTransaction()) $this->db->rollBack(); throw $e; }
    }
    public const BASE_DISTANCE_KM = 1.0;
    public const BASE_FEE = 10000.0;
    public const DISTANCE_STEP_KM = 0.5;
    public const FEE_STEP = 2000.0;

    /** Ongkir dihitung di server: Rp10.000 untuk 1 km pertama, lalu Rp2.000 per 500 m berikutnya. */
    public static function quoteForDistance(float $distanceKm): array {
        if (!self::isWithinDeliveryLimit($distanceKm)) {
            throw new RuntimeException('Jarak delivery harus lebih dari 0 km dan maksimal 10 km.');
        }
        $steps = $distanceKm <= self::BASE_DISTANCE_KM
            ? 0
            : (int)ceil((($distanceKm - self::BASE_DISTANCE_KM) / self::DISTANCE_STEP_KM) - 0.000000001);
        $fee = self::BASE_FEE + ($steps * self::FEE_STEP);
        return ['jarak_km' => round($distanceKm, 2), 'ongkir' => $fee, 'tarif_jarak_km' => min(self::MAX_DELIVERY_DISTANCE_KM, self::BASE_DISTANCE_KM + ($steps * self::DISTANCE_STEP_KM))];
    }

    /** Saat checkout alamat divalidasi, tetapi biaya dan total final menunggu keputusan admin. */
    public function quoteLink(string $url): array {
        StoreLocationRules::maps($url);
        return ['ok'=>true,'message'=>'Lokasi dan ongkir menunggu pemeriksaan admin.','jarak_km'=>0.0,'ongkir'=>0.0];
    }

    public function create(int $txId, ?int $addressId, array $data, float $jarakKm, float $ongkir): void {
        $mapsUrl = trim((string)($data['maps_url'] ?? ''));
        if ($mapsUrl !== '') $mapsUrl = StoreLocationRules::maps($mapsUrl, 2048);
        $this->db->prepare("INSERT INTO pengiriman(transaksi_id,alamat_id,nama_penerima,no_hp_penerima,alamat_teks,maps_url,patokan,latitude,longitude,jarak_km,biaya_ongkir,ongkir_status,status)
            VALUES(?,?,?,?,?,?,?,?,?,?,?,'ESTIMASI','DIPROSES')
            ON DUPLICATE KEY UPDATE alamat_id=VALUES(alamat_id),nama_penerima=VALUES(nama_penerima),no_hp_penerima=VALUES(no_hp_penerima),alamat_teks=VALUES(alamat_teks),maps_url=VALUES(maps_url),patokan=VALUES(patokan),latitude=VALUES(latitude),longitude=VALUES(longitude),jarak_km=VALUES(jarak_km),biaya_ongkir=VALUES(biaya_ongkir)")
            ->execute([
                $txId, $addressId,
                trim((string)($data['nama_penerima'] ?? '')),
                trim((string)($data['no_hp'] ?? '')),
                trim((string)($data['alamat'] ?? '')),
                $mapsUrl !== '' ? $mapsUrl : null,
                trim((string)($data['patokan'] ?? '')) ?: null,
                null, null,
                $jarakKm, $ongkir,
            ]);
    }

    public function forOrder(int $txId): ?array {
        $s = $this->db->prepare("SELECT * FROM pengiriman WHERE transaksi_id=? LIMIT 1");
        $s->execute([$txId]);
        return $s->fetch() ?: null;
    }

    /** Admin memilih estimasi jarak; nominal ongkir selalu dihitung server, bukan dipercaya dari browser. */
    public function confirmOngkir(int $txId, float $distanceKm): void {
        $quote = self::quoteForDistance($distanceKm);
        $newOngkir = (float)$quote['ongkir'];
        $this->db->beginTransaction();
        try {
            $q = $this->db->prepare("SELECT t.id,t.total_bayar,t.potongan_voucher,t.status_pembayaran,t.status_pesanan,t.jenis_pesanan,t.metode_bayar,p.biaya_ongkir,p.ongkir_status
                FROM transaksi_penjualan t JOIN pengiriman p ON p.transaksi_id=t.id WHERE t.id=? FOR UPDATE");
            $q->execute([$txId]);
            $row = $q->fetch();
            if (!$row) throw new RuntimeException('Data pengiriman tidak ditemukan.');
            if ($row['jenis_pesanan'] !== 'DELIVERY' || $row['metode_bayar'] !== 'QRIS') throw new RuntimeException('Pemeriksaan jarak dan ongkir hanya berlaku untuk Delivery QRIS.');
            if (!in_array($row['status_pesanan'], ['MENUNGGU_PEMBAYARAN','MENUNGGU_KONFIRMASI'], true) || $row['status_pembayaran'] !== 'MENUNGGU') {
                throw new RuntimeException('Pesanan tidak lagi menunggu pemeriksaan lokasi dan ongkir.');
            }
            if ($row['ongkir_status'] !== 'ESTIMASI') throw new RuntimeException('Lokasi dan ongkir pesanan ini sudah diperiksa.');
            $subtotal = $this->db->prepare("SELECT COALESCE(SUM(subtotal),0) FROM detail_transaksi WHERE transaksi_id=?");
            $subtotal->execute([$txId]);
            $sub = (float)$subtotal->fetchColumn();
            $discount = (float)$row['potongan_voucher'];
            $snapshot = $this->db->prepare("SELECT batas_potongan FROM voucher_ongkir_snapshot WHERE transaksi_id=?");
            $snapshot->execute([$txId]);
            $cap = $snapshot->fetchColumn();
            if ($cap !== false) {
                $discount = StoreLocationRules::shippingDiscount($newOngkir, (float)$cap);
                $this->db->prepare("UPDATE voucher_redemption SET potongan=? WHERE transaksi_id=?")->execute([$discount, $txId]);
            }
            $total = max(0, $sub + $newOngkir - $discount);
            $this->db->prepare("UPDATE pengiriman SET biaya_ongkir=?,jarak_km=?,ongkir_status='DIKONFIRMASI' WHERE transaksi_id=? AND ongkir_status='ESTIMASI'")
                ->execute([$newOngkir, $distanceKm, $txId]);
            $this->db->prepare("UPDATE transaksi_penjualan SET ongkir=?,total_bayar=?,potongan_voucher=? WHERE id=?")
                ->execute([$newOngkir, $total, $discount, $txId]);
            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }

    public function setCourier(int $txId, string $ekspedisi, string $link): void {
        $ekspedisi = trim($ekspedisi);
        $link = trim($link);
        if ($link !== '' && (!filter_var($link, FILTER_VALIDATE_URL) || !in_array(strtolower((string)parse_url($link, PHP_URL_SCHEME)), ['http', 'https'], true))) {
            throw new RuntimeException('Link lacak harus berupa URL HTTP/HTTPS.');
        }
        if (strlen($ekspedisi) > 80 || strlen($link) > 500) throw new RuntimeException('Data pengiriman terlalu panjang.');
        $this->db->prepare('UPDATE pengiriman SET ekspedisi=?,link_lacak=? WHERE transaksi_id=?')
            ->execute([$ekspedisi !== '' ? $ekspedisi : null, $link !== '' ? $link : null, $txId]);
    }


    public function setStatus(int $txId, string $status): void {
        if (!in_array($status, ['DIPROSES', 'DIKEMAS', 'DIKIRIM', 'TIBA', 'DIBATALKAN'], true)) return;
        $selesai = $status === 'TIBA' ? ',selesai_at=COALESCE(selesai_at,NOW())' : '';
        $this->db->prepare("UPDATE pengiriman SET status=?{$selesai} WHERE transaksi_id=?")->execute([$status, $txId]);
    }

    public function pending(): array {
        return $this->db->query("SELECT p.*,t.nomor_pesanan,t.total_bayar,t.status_pesanan,COALESCE(NULLIF(TRIM(pel.nama),''),NULLIF(TRIM(pel.username),''),'Pelanggan') pelanggan
            FROM pengiriman p JOIN transaksi_penjualan t ON t.id=p.transaksi_id JOIN pelanggan pel ON pel.id=t.pelanggan_id
            WHERE p.ongkir_status='ESTIMASI' AND t.status_pesanan NOT IN('DIBATALKAN','SELESAI')
            ORDER BY p.id ASC")->fetchAll();
    }

    public function activeDeliveries(): array {
        return $this->db->query("SELECT p.*,t.nomor_pesanan,t.total_bayar,t.status_pesanan,COALESCE(NULLIF(TRIM(pel.nama),''),NULLIF(TRIM(pel.username),''),'Pelanggan') pelanggan
            FROM pengiriman p JOIN transaksi_penjualan t ON t.id=p.transaksi_id JOIN pelanggan pel ON pel.id=t.pelanggan_id
            WHERE t.status_pesanan NOT IN('SELESAI','DIBATALKAN')
            ORDER BY p.id ASC")->fetchAll();
    }
}
