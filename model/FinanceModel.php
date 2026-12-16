<?php
declare(strict_types=1);
class FinanceModel extends BaseModel {
    public function add(array $d): void {
        $this->db->prepare("INSERT INTO keuangan(tanggal,jenis,sumber,kategori,jumlah,keterangan) VALUES(?,?,'MANUAL',?,?,?)")
            ->execute([$d['tanggal'], $d['jenis'], $d['kategori'], $d['jumlah'], $d['keterangan'] ?: null]);
    }

    public function summary(string $from, string $to): array {
        $s = $this->db->prepare("SELECT jenis,SUM(jumlah) total FROM keuangan WHERE tanggal BETWEEN ? AND ? GROUP BY jenis");
        $s->execute([$from, $to]);
        $r = ['PEMASUKAN' => 0, 'PENGELUARAN' => 0];
        foreach ($s as $x) $r[$x['jenis']] = (float)$x['total'];
        // Pembayaran terverifikasi dicatat sebagai pendapatan agar refund dapat mengimbanginya.
        $sales = $this->db->prepare("SELECT COALESCE(SUM(jumlah),0) FROM jurnal_penjualan WHERE tanggal BETWEEN ? AND ?");
        $sales->execute([$from, $to]);
        $r['PENJUALAN'] = (float)$sales->fetchColumn();
        $r['PEMASUKAN_TOTAL'] = $r['PEMASUKAN'] + $r['PENJUALAN'];
        // Refund manual yang selesai merupakan arus kas keluar, bukan pengurangan stok.
        $refund=$this->db->prepare("SELECT COALESCE(SUM(jumlah_refund),0) FROM pengembalian_pesanan WHERE jenis='REFUND' AND status='SELESAI' AND DATE(selesai_at) BETWEEN ? AND ?");
        $refund->execute([$from,$to]);
        $r['REFUND']=(float)$refund->fetchColumn();
        $r['PENGELUARAN'] += $r['REFUND'];
        $r['LABA_RUGI'] = $r['PEMASUKAN_TOTAL'] - $r['PENGELUARAN'];
        return $r;
    }

    public function salesSummary(string $from, string $to): array {
        $s = $this->db->prepare("SELECT j.tanggal,COUNT(*) transaksi,SUM(j.jumlah) total FROM jurnal_penjualan j JOIN transaksi_penjualan t ON t.id=j.transaksi_id WHERE j.tanggal BETWEEN ? AND ? GROUP BY j.tanggal ORDER BY j.tanggal");
        $s->execute([$from, $to]);
        return $s->fetchAll();
    }

    public function transactionSales(string $from, string $to): array {
        $s = $this->db->prepare("SELECT t.nomor_pesanan,j.tanggal AS tanggal,COALESCE(NULLIF(TRIM(p.nama),''),NULLIF(TRIM(p.username),''),'Pelanggan') pelanggan,t.jenis_pesanan,t.metode_bayar,t.status_pembayaran,t.status_pesanan,t.ongkir,t.total_bayar FROM jurnal_penjualan j JOIN transaksi_penjualan t ON t.id=j.transaksi_id LEFT JOIN pelanggan p ON p.id=t.pelanggan_id WHERE j.tanggal BETWEEN ? AND ? ORDER BY j.tanggal DESC,t.id DESC");
        $s->execute([$from, $to]);
        return $s->fetchAll();
    }

    /**
     * Buku kas gabungan: penjualan terverifikasi, kas manual, pembelian bahan,
     * pengeluaran operasional, dan refund yang telah selesai. Sumber data
     * tetap tabel transaksi keuangan yang sudah ada; tidak membuat duplikasi.
     */
    public function ledgerEntries(string $from, string $to): array {
        // Samakan charset/collation semua kolom teks pada setiap cabang UNION.
        // Database lama dapat memiliki collation berbeda antar tabel, meskipun
        // koneksi aplikasi sudah menggunakan utf8mb4.
        $sql = "SELECT * FROM (
            SELECT j.tanggal AS tanggal,
                (_utf8mb4'PEMASUKAN' COLLATE utf8mb4_unicode_ci) AS jenis,
                (_utf8mb4'PENJUALAN' COLLATE utf8mb4_unicode_ci) AS sumber,
                (_utf8mb4'Penjualan' COLLATE utf8mb4_unicode_ci) AS kategori,
                j.jumlah AS jumlah,
                CONCAT(
                    (_utf8mb4'Pesanan ' COLLATE utf8mb4_unicode_ci),
                    (CONVERT(t.nomor_pesanan USING utf8mb4) COLLATE utf8mb4_unicode_ci),
                    (_utf8mb4' - ' COLLATE utf8mb4_unicode_ci),
                    COALESCE(
                        NULLIF((CONVERT(TRIM(p.nama) USING utf8mb4) COLLATE utf8mb4_unicode_ci), (_utf8mb4'' COLLATE utf8mb4_unicode_ci)),
                        NULLIF((CONVERT(TRIM(p.username) USING utf8mb4) COLLATE utf8mb4_unicode_ci), (_utf8mb4'' COLLATE utf8mb4_unicode_ci)),
                        (_utf8mb4'Pelanggan' COLLATE utf8mb4_unicode_ci)
                    ),
                    (_utf8mb4' (' COLLATE utf8mb4_unicode_ci),
                    (CONVERT(t.jenis_pesanan USING utf8mb4) COLLATE utf8mb4_unicode_ci),
                    (_utf8mb4' / ' COLLATE utf8mb4_unicode_ci),
                    (CONVERT(t.metode_bayar USING utf8mb4) COLLATE utf8mb4_unicode_ci),
                    (_utf8mb4')' COLLATE utf8mb4_unicode_ci)
                ) COLLATE utf8mb4_unicode_ci AS keterangan,
                (CONVERT(t.nomor_pesanan USING utf8mb4) COLLATE utf8mb4_unicode_ci) AS referensi,
                (CONVERT(t.metode_bayar USING utf8mb4) COLLATE utf8mb4_unicode_ci) AS metode_bayar
            FROM jurnal_penjualan j
            JOIN transaksi_penjualan t ON t.id=j.transaksi_id
            LEFT JOIN pelanggan p ON p.id=t.pelanggan_id
            WHERE j.tanggal BETWEEN ? AND ?

            UNION ALL

            SELECT k.tanggal AS tanggal,
                (CONVERT(k.jenis USING utf8mb4) COLLATE utf8mb4_unicode_ci) AS jenis,
                (CONVERT(k.sumber USING utf8mb4) COLLATE utf8mb4_unicode_ci) AS sumber,
                (CONVERT(k.kategori USING utf8mb4) COLLATE utf8mb4_unicode_ci) AS kategori,
                k.jumlah AS jumlah,
                (CASE WHEN pb.id IS NOT NULL THEN
                    CONCAT(
                        (_utf8mb4'Pembelian bahan baku: ' COLLATE utf8mb4_unicode_ci),
                        COALESCE((CONVERT(b.nama_bahan USING utf8mb4) COLLATE utf8mb4_unicode_ci), (_utf8mb4'Bahan baku' COLLATE utf8mb4_unicode_ci)),
                        (_utf8mb4' (' COLLATE utf8mb4_unicode_ci),
                        (CAST(pb.jumlah AS CHAR CHARACTER SET utf8mb4) COLLATE utf8mb4_unicode_ci),
                        (_utf8mb4' ' COLLATE utf8mb4_unicode_ci),
                        COALESCE((CONVERT(b.satuan USING utf8mb4) COLLATE utf8mb4_unicode_ci), (_utf8mb4'' COLLATE utf8mb4_unicode_ci)),
                        (_utf8mb4')' COLLATE utf8mb4_unicode_ci),
                        CASE WHEN k.keterangan IS NOT NULL AND (CONVERT(k.keterangan USING utf8mb4) COLLATE utf8mb4_unicode_ci) <> (_utf8mb4'' COLLATE utf8mb4_unicode_ci) THEN
                            CONCAT((_utf8mb4' - ' COLLATE utf8mb4_unicode_ci), (CONVERT(k.keterangan USING utf8mb4) COLLATE utf8mb4_unicode_ci))
                            ELSE (_utf8mb4'' COLLATE utf8mb4_unicode_ci) END
                    )
                    ELSE COALESCE(
                        NULLIF((CONVERT(k.keterangan USING utf8mb4) COLLATE utf8mb4_unicode_ci), (_utf8mb4'' COLLATE utf8mb4_unicode_ci)),
                        (_utf8mb4'-' COLLATE utf8mb4_unicode_ci)
                    )
                END) COLLATE utf8mb4_unicode_ci AS keterangan,
                (CASE WHEN pb.id IS NOT NULL
                    THEN CONCAT((_utf8mb4'PB-' COLLATE utf8mb4_unicode_ci), (CAST(pb.id AS CHAR CHARACTER SET utf8mb4) COLLATE utf8mb4_unicode_ci))
                    ELSE CONCAT((_utf8mb4'KAS-' COLLATE utf8mb4_unicode_ci), (CAST(k.id AS CHAR CHARACTER SET utf8mb4) COLLATE utf8mb4_unicode_ci))
                END) COLLATE utf8mb4_unicode_ci AS referensi,
                (_utf8mb4'' COLLATE utf8mb4_unicode_ci) AS metode_bayar
            FROM keuangan k
            LEFT JOIN pembelian_bahan pb ON pb.keuangan_id=k.id
            LEFT JOIN bahan_baku b ON b.id=pb.bahan_baku_id
            WHERE k.tanggal BETWEEN ? AND ?

            UNION ALL

            SELECT DATE(r.selesai_at) AS tanggal,
                (_utf8mb4'PENGELUARAN' COLLATE utf8mb4_unicode_ci) AS jenis,
                (_utf8mb4'REFUND' COLLATE utf8mb4_unicode_ci) AS sumber,
                (_utf8mb4'Refund Pelanggan' COLLATE utf8mb4_unicode_ci) AS kategori,
                r.jumlah_refund AS jumlah,
                CONCAT(
                    (_utf8mb4'Refund pesanan ' COLLATE utf8mb4_unicode_ci),
                    (CONVERT(t.nomor_pesanan USING utf8mb4) COLLATE utf8mb4_unicode_ci),
                    (_utf8mb4' - ' COLLATE utf8mb4_unicode_ci),
                    (CONVERT(r.alasan USING utf8mb4) COLLATE utf8mb4_unicode_ci)
                ) COLLATE utf8mb4_unicode_ci AS keterangan,
                CONCAT((_utf8mb4'REF-' COLLATE utf8mb4_unicode_ci), (CAST(r.id AS CHAR CHARACTER SET utf8mb4) COLLATE utf8mb4_unicode_ci)) COLLATE utf8mb4_unicode_ci AS referensi,
                (_utf8mb4'' COLLATE utf8mb4_unicode_ci) AS metode_bayar
            FROM pengembalian_pesanan r
            JOIN transaksi_penjualan t ON t.id=r.transaksi_id
            WHERE r.jenis='REFUND' AND r.status='SELESAI' AND r.selesai_at IS NOT NULL
              AND DATE(r.selesai_at) BETWEEN ? AND ?
        ) ledger ORDER BY tanggal DESC,referensi DESC";
        $s = $this->db->prepare($sql);
        $s->execute([$from, $to, $from, $to, $from, $to]);
        return $s->fetchAll();
    }

    /** Rincian pembelian bahan baku aktif untuk laporan dan ekspor. */
    public function materialPurchases(string $from, string $to): array {
        $s = $this->db->prepare("SELECT pb.id,pb.tanggal,b.nama_bahan,pb.jumlah,b.satuan,pb.harga_satuan,pb.total,pb.keterangan,pb.created_by
            FROM pembelian_bahan pb JOIN bahan_baku b ON b.id=pb.bahan_baku_id
            WHERE pb.status='AKTIF' AND pb.tanggal BETWEEN ? AND ?
            ORDER BY pb.tanggal DESC,pb.id DESC");
        $s->execute([$from, $to]);
        return $s->fetchAll();
    }

    /** Ringkasan pengeluaran berdasarkan kategori untuk periode yang dipilih. */
    public function expenseBreakdown(string $from, string $to): array {
        $sql = "SELECT kategori,SUM(jumlah) AS total FROM (
            SELECT (CONVERT(kategori USING utf8mb4) COLLATE utf8mb4_unicode_ci) AS kategori,jumlah
            FROM keuangan WHERE jenis='PENGELUARAN' AND tanggal BETWEEN ? AND ?
            UNION ALL
            SELECT (_utf8mb4'Refund Pelanggan' COLLATE utf8mb4_unicode_ci) AS kategori,jumlah_refund AS jumlah
            FROM pengembalian_pesanan
            WHERE jenis='REFUND' AND status='SELESAI' AND selesai_at IS NOT NULL AND DATE(selesai_at) BETWEEN ? AND ?
        ) expense_rows GROUP BY kategori ORDER BY total DESC";
        $s = $this->db->prepare($sql);
        $s->execute([$from, $to, $from, $to]);
        return $s->fetchAll();
    }

    public function topProducts(string $from, string $to): array {
        $s = $this->db->prepare("SELECT m.nama_produk,SUM(d.qty) qty,SUM(d.subtotal) omzet FROM detail_transaksi d JOIN transaksi_penjualan t ON t.id=d.transaksi_id JOIN jurnal_penjualan j ON j.transaksi_id=t.id JOIN menu m ON m.id=d.menu_id WHERE t.status_pembayaran='TERVERIFIKASI' AND t.status_pesanan='SELESAI' AND j.tanggal BETWEEN ? AND ? GROUP BY d.menu_id ORDER BY qty DESC LIMIT 10");
        $s->execute([$from, $to]);
        return $s->fetchAll();
    }

    // ---------------------------------------------------------------
    // Operasional: pengeluaran (gas, listrik, kemasan, dll).
    // Satu sumber data dengan laporan laba/rugi: tabel keuangan.
    // ---------------------------------------------------------------
    public function expenses(string $from, string $to): array {
        $s = $this->db->prepare("SELECT * FROM keuangan WHERE jenis='PENGELUARAN' AND sumber='OPERASIONAL' AND tanggal BETWEEN ? AND ? AND id NOT IN (SELECT keuangan_id FROM pembelian_bahan WHERE keuangan_id IS NOT NULL) ORDER BY tanggal DESC,id DESC");
        $s->execute([$from, $to]);
        return $s->fetchAll();
    }

    public function recentExpenses(int $limit = 8): array {
        $limit = max(1, min(50, $limit));
        return $this->db->query("SELECT * FROM keuangan WHERE jenis='PENGELUARAN' AND sumber='OPERASIONAL' ORDER BY tanggal DESC,id DESC LIMIT {$limit}")->fetchAll();
    }

    public function expenseSummary(string $from, string $to): array {
        $s = $this->db->prepare("SELECT COUNT(*) jumlah,COALESCE(SUM(jumlah),0) total FROM keuangan WHERE jenis='PENGELUARAN' AND sumber='OPERASIONAL' AND tanggal BETWEEN ? AND ?");
        $s->execute([$from, $to]);
        $row = $s->fetch() ?: ['jumlah' => 0, 'total' => 0];
        $by = $this->db->prepare("SELECT kategori,SUM(jumlah) total FROM keuangan WHERE jenis='PENGELUARAN' AND sumber='OPERASIONAL' AND tanggal BETWEEN ? AND ? GROUP BY kategori ORDER BY total DESC");
        $by->execute([$from, $to]);
        return ['jumlah' => (int)$row['jumlah'], 'total' => (float)$row['total'], 'kategori' => $by->fetchAll()];
    }

    public function expenseCategories(): array {
        return $this->db->query("SELECT DISTINCT kategori FROM keuangan WHERE jenis='PENGELUARAN' ORDER BY kategori")->fetchAll(PDO::FETCH_COLUMN);
    }

    public function addExpense(array $d): void {
        $this->db->prepare("INSERT INTO keuangan(tanggal,jenis,sumber,kategori,jumlah,keterangan,bukti,created_by) VALUES(?,'PENGELUARAN','OPERASIONAL',?,?,?,?,?)")
            ->execute([
                $d['tanggal'], trim((string)$d['kategori']), max(0, (float)$d['jumlah']),
                trim((string)($d['keterangan'] ?? '')) ?: null,
                trim((string)($d['bukti'] ?? '')) ?: null,
                trim((string)($d['created_by'] ?? '')) ?: null,
            ]);
    }

    public function updateExpense(int $id, array $d): void {
        $this->db->prepare("UPDATE keuangan SET tanggal=?,kategori=?,jumlah=?,keterangan=?,bukti=? WHERE id=? AND jenis='PENGELUARAN' AND sumber='OPERASIONAL' AND id NOT IN (SELECT keuangan_id FROM pembelian_bahan WHERE keuangan_id IS NOT NULL)")
            ->execute([
                $d['tanggal'], trim((string)$d['kategori']), max(0, (float)$d['jumlah']),
                trim((string)($d['keterangan'] ?? '')) ?: null,
                trim((string)($d['bukti'] ?? '')) ?: null, $id,
            ]);
    }

    public function deleteExpense(int $id): void {
        $this->db->prepare("DELETE FROM keuangan WHERE id=? AND jenis='PENGELUARAN' AND sumber='OPERASIONAL' AND id NOT IN (SELECT keuangan_id FROM pembelian_bahan WHERE keuangan_id IS NOT NULL)")->execute([$id]);
    }

    public function findExpense(int $id): ?array {
        $s = $this->db->prepare("SELECT * FROM keuangan WHERE id=? AND jenis='PENGELUARAN' AND sumber='OPERASIONAL' AND id NOT IN (SELECT keuangan_id FROM pembelian_bahan WHERE keuangan_id IS NOT NULL) LIMIT 1");
        $s->execute([$id]);
        return $s->fetch() ?: null;
    }

    public function isPurchaseExpense(int $id): bool {
        $s = $this->db->prepare('SELECT 1 FROM pembelian_bahan WHERE keuangan_id=? LIMIT 1');
        $s->execute([$id]);
        return (bool)$s->fetchColumn();
    }
}
