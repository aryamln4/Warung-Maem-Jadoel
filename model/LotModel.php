<?php
declare(strict_types=1);
class LotModel extends BaseModel {
    public function add(int $id,float $qty,?string $expiry,string $source,?int $purchase=null): void {
        $this->db->prepare('INSERT INTO lot_bahan(bahan_baku_id,pembelian_id,sumber,jumlah_awal,sisa,kedaluwarsa) VALUES(?,?,?,?,?,?)')->execute([$id,$purchase,$source,$qty,$qty,$expiry]);
    }
    /** Master harus sudah terkunci dalam transaksi pemanggil. Jangan menebak saldo lama. */
    public function assertBalance(int $id,float $master): void {
        if (!$this->db->inTransaction()) throw new RuntimeException('Pemeriksaan saldo memerlukan transaksi aktif.');
        $q=$this->db->prepare('SELECT sisa FROM lot_bahan WHERE bahan_baku_id=? FOR UPDATE');$q->execute([$id]);
        $total=0.0;foreach($q->fetchAll() as $row) $total+=(float)$row['sisa'];
        if(abs($total-$master)>0.0005) throw new RuntimeException('Saldo bahan dan lot berbeda. Periksa migrasi dan rekonsiliasi stok sebelum melanjutkan.');
    }
    /** Pemanggil checkout sudah mengunci master dan seluruh lot melalui assertBalance. */
    public function usableBalance(int $id): float {
        $q=$this->db->prepare('SELECT COALESCE(SUM(sisa),0) FROM lot_bahan WHERE bahan_baku_id=? AND (kedaluwarsa IS NULL OR kedaluwarsa>=?)');
        $q->execute([$id,date('Y-m-d')]);
        return (float)$q->fetchColumn();
    }
    // Panggil dengan transaksi aktif dan master bahan terkunci; FEFO, tanggal NULL terakhir.
    public function consume(int $id,float $qty,bool $usableOnly,bool $expiredOnly=false): void {
        $this->consumeDetailed($id,$qty,$usableOnly,$expiredOnly);
    }

    /** Sama dengan consume(), tetapi mengembalikan rincian lot untuk audit dan pembatalan pesanan. */
    public function consumeDetailed(int $id,float $qty,bool $usableOnly,bool $expiredOnly=false): array {
        if (!$this->db->inTransaction()) throw new RuntimeException('Lot memerlukan transaksi aktif.');
        $sql='SELECT id,sisa FROM lot_bahan WHERE bahan_baku_id=? AND sisa>0';
        if ($expiredOnly) $sql.=' AND kedaluwarsa<?';
        elseif ($usableOnly) $sql.=' AND (kedaluwarsa IS NULL OR kedaluwarsa>=?)';
        $sql.=' ORDER BY kedaluwarsa IS NULL,kedaluwarsa,id FOR UPDATE';
        $q=$this->db->prepare($sql); $q->execute(($expiredOnly||$usableOnly)?[$id,date('Y-m-d')]:[$id]);
        $left=round($qty,3);
        $allocations=[];
        $update=$this->db->prepare('UPDATE lot_bahan SET sisa=sisa-? WHERE id=? AND sisa>=?');
        foreach ($q->fetchAll(PDO::FETCH_ASSOC) as $lot) {
            $take=min($left,(float)$lot['sisa']);
            if ($take<=0) break;
            $update->execute([$take,(int)$lot['id'],$take]);
            if ($update->rowCount()!==1) throw new RuntimeException('Stok lot berubah.');
            $allocations[]=['lot_id'=>(int)$lot['id'],'jumlah'=>round($take,3)];
            $left=round($left-$take,3);
        }
        if ($left>0) throw new RuntimeException($expiredOnly?'Stok lot kedaluwarsa tidak cukup.':'Stok lot yang layak tidak cukup.');
        return $allocations;
    }
    public function cancelPurchase(int $purchase,float $qty): void {
        $q=$this->db->prepare('UPDATE lot_bahan SET sisa=0 WHERE pembelian_id=? AND sisa=jumlah_awal AND jumlah_awal=? AND sisa>0');
        $q->execute([$purchase,$qty]);
        if ($q->rowCount()!==1) throw new RuntimeException('Lot pembelian sudah dipakai atau berasal dari saldo lama; lakukan koreksi stok bila perlu.');
    }
    public function all(): array {
        return $this->db->query('SELECT l.*,b.nama_bahan,b.satuan FROM lot_bahan l JOIN bahan_baku b ON b.id=l.bahan_baku_id WHERE l.sisa>0 ORDER BY l.kedaluwarsa IS NULL,l.kedaluwarsa,l.id')->fetchAll();
    }
}
