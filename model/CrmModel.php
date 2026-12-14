<?php
declare(strict_types=1);

/** Data CRM pelanggan: seluruh metrik dihitung dari transaksi yang selesai dan terverifikasi. */
class CrmModel extends BaseModel {
    private function salesAggregateSql(): string {
        return "SELECT pelanggan_id, COUNT(*) AS pesanan, COALESCE(SUM(total_bayar),0) AS omzet,
                       MAX(tanggal) AS terakhir, AVG(total_bayar) AS rata_transaksi
                FROM transaksi_penjualan
                WHERE status_pesanan='SELESAI' AND status_pembayaran='TERVERIFIKASI'
                GROUP BY pelanggan_id";
    }

    private function customerDatasetSql(): string {
        $sales = $this->salesAggregateSql();
        return "SELECT p.id, p.nama, p.email, p.no_hp, p.status, p.poin_reward,
                       COALESCE(t.pesanan,0) AS pesanan,
                       COALESCE(t.omzet,0) AS omzet,
                       t.terakhir,
                       COALESCE(t.rata_transaksi,0) AS rata_transaksi,
                       COALESCE(c.percakapan,0) AS percakapan,
                       COALESCE(c.pesan_chat,0) AS pesan_chat,
                       CASE WHEN COALESCE(t.pesanan,0)>5 THEN 'LOYAL'
                            WHEN COALESCE(t.pesanan,0)>0 THEN 'REGULER'
                            ELSE 'BARU' END AS segmen,
                       CASE WHEN t.terakhir IS NULL THEN 'BELUM'
                            WHEN DATEDIFF(CURDATE(),DATE(t.terakhir))<=30 THEN 'AKTIF'
                            WHEN DATEDIFF(CURDATE(),DATE(t.terakhir))<=90 THEN 'PERLU_PERHATIAN'
                            ELSE 'TIDAK_AKTIF' END AS aktivitas
                FROM pelanggan p
                LEFT JOIN ({$sales}) t ON t.pelanggan_id=p.id
                LEFT JOIN (
                    SELECT ct.pelanggan_id, COUNT(DISTINCT ct.id) AS percakapan, COUNT(cp.id) AS pesan_chat
                    FROM chat_thread ct
                    LEFT JOIN chat_pesan cp ON cp.thread_id=ct.id
                    GROUP BY ct.pelanggan_id
                ) c ON c.pelanggan_id=p.id";
    }

    public function summary(): array {
        $sales = $this->salesAggregateSql();
        $sql = "SELECT COUNT(*) AS total_pelanggan,
                       COALESCE(SUM(CASE WHEN COALESCE(t.pesanan,0)>5 THEN 1 ELSE 0 END),0) AS loyal,
                       COALESCE(SUM(CASE WHEN COALESCE(t.pesanan,0) BETWEEN 1 AND 5 THEN 1 ELSE 0 END),0) AS reguler,
                       COALESCE(SUM(CASE WHEN COALESCE(t.pesanan,0)=0 THEN 1 ELSE 0 END),0) AS belum_transaksi,
                       COALESCE(SUM(CASE WHEN t.terakhir IS NOT NULL AND DATEDIFF(CURDATE(),DATE(t.terakhir))<=30 THEN 1 ELSE 0 END),0) AS aktif,
                       COALESCE(SUM(CASE WHEN t.terakhir IS NOT NULL AND DATEDIFF(CURDATE(),DATE(t.terakhir)) BETWEEN 31 AND 90 THEN 1 ELSE 0 END),0) AS perhatian,
                       COALESCE(SUM(CASE WHEN t.terakhir IS NOT NULL AND DATEDIFF(CURDATE(),DATE(t.terakhir))>90 THEN 1 ELSE 0 END),0) AS tidak_aktif,
                       COALESCE(SUM(COALESCE(t.pesanan,0)),0) AS total_pesanan,
                       COALESCE(SUM(COALESCE(t.omzet,0)),0) AS total_omzet,
                       COALESCE(SUM(COALESCE(p.poin_reward,0)),0) AS total_poin
                FROM pelanggan p
                LEFT JOIN ({$sales}) t ON t.pelanggan_id=p.id";
        $row = $this->db->query($sql)->fetch(PDO::FETCH_ASSOC) ?: [];
        $row['rata_transaksi'] = (int)$row['total_pesanan'] > 0
            ? (float)$row['total_omzet'] / (int)$row['total_pesanan']
            : 0.0;
        return $row;
    }

    /** @return array{rows: array<int,array<string,mixed>>, total: int} */
    public function customers(array $filters, int $limit = 10, int $offset = 0): array {
        $limit = max(1, min(50, $limit));
        $offset = max(0, $offset);
        $where = [];
        $params = [];
        $query = trim((string)($filters['q'] ?? ''));
        if ($query !== '') {
            $where[] = "(crm.nama LIKE ? OR crm.email LIKE ? OR COALESCE(crm.no_hp,'') LIKE ?)";
            $needle = '%'.$query.'%';
            array_push($params, $needle, $needle, $needle);
        }
        $segment = (string)($filters['segment'] ?? '');
        if (in_array($segment, ['BARU','REGULER','LOYAL'], true)) {
            $where[] = 'crm.segmen=?';
            $params[] = $segment;
        }
        $activity = (string)($filters['activity'] ?? '');
        if (in_array($activity, ['BELUM','AKTIF','PERLU_PERHATIAN','TIDAK_AKTIF'], true)) {
            $where[] = 'crm.aktivitas=?';
            $params[] = $activity;
        }
        $whereSql = $where ? ' WHERE '.implode(' AND ', $where) : '';
        $dataset = $this->customerDatasetSql();

        $count = $this->db->prepare("SELECT COUNT(*) FROM ({$dataset}) crm{$whereSql}");
        $count->execute($params);
        $total = (int)$count->fetchColumn();

        $sortMap = [
            'omzet' => 'crm.omzet DESC, crm.pesanan DESC, crm.nama ASC',
            'pesanan' => 'crm.pesanan DESC, crm.omzet DESC, crm.nama ASC',
            'terakhir' => 'crm.terakhir IS NULL ASC, crm.terakhir DESC, crm.nama ASC',
            'nama' => 'crm.nama ASC',
        ];
        $sort = (string)($filters['sort'] ?? 'omzet');
        $orderBy = $sortMap[$sort] ?? $sortMap['omzet'];
        $sql = "SELECT crm.* FROM ({$dataset}) crm{$whereSql} ORDER BY {$orderBy} LIMIT {$limit} OFFSET {$offset}";
        $statement = $this->db->prepare($sql);
        $statement->execute($params);
        return ['rows' => $statement->fetchAll(PDO::FETCH_ASSOC), 'total' => $total];
    }

    public function topCustomers(int $limit = 5): array {
        $limit = max(1, min(10, $limit));
        $dataset = $this->customerDatasetSql();
        return $this->db->query("SELECT crm.id,crm.nama,crm.pesanan,crm.omzet,crm.terakhir,crm.segmen
                                 FROM ({$dataset}) crm
                                 WHERE crm.pesanan>0
                                 ORDER BY crm.omzet DESC,crm.pesanan DESC,crm.nama ASC
                                 LIMIT {$limit}")->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function segmentForOrders(int $completedOrders): string {
        if ($completedOrders > 5) return 'LOYAL';
        if ($completedOrders > 0) return 'REGULER';
        return 'BARU';
    }

    public static function activityForDays(?int $daysSinceLastOrder): string {
        if ($daysSinceLastOrder === null || $daysSinceLastOrder < 0) return 'BELUM';
        if ($daysSinceLastOrder <= 30) return 'AKTIF';
        if ($daysSinceLastOrder <= 90) return 'PERLU_PERHATIAN';
        return 'TIDAK_AKTIF';
    }
}
