<?php
declare(strict_types=1);

class RewardModel extends BaseModel {
    /* Konfigurasi program poin yang dikelola admin. */
    public function settings(): ?array {
        $q = $this->db->query("SELECT s.*,m.nama_produk AS nama_hadiah,m.foto AS foto_hadiah,m.status_aktif AS hadiah_aktif,0 AS stok_hadiah FROM reward_settings s LEFT JOIN menu m ON m.id=s.menu_hadiah_id LEFT JOIN stok_produk st ON st.menu_id=m.id WHERE s.id=1 LIMIT 1");
        $row=$q->fetch();
        if (!$row) return null;
        $row['stok_hadiah']=(int)$row['hadiah_aktif']===1?((new RecipeModel())->portionLimits()[(int)$row['menu_hadiah_id']]??0):0;
        return $row;
    }

    public function saveSettings(int $pointsRequired, int $menuId, bool $active): void {
        if ($pointsRequired < 1 || $pointsRequired > 100000) throw new RuntimeException('Jumlah poin penukaran harus antara 1 sampai 100.000.');
        $q = $this->db->prepare('SELECT id FROM menu WHERE id=? AND status_aktif=1 LIMIT 1');
        $q->execute([$menuId]);
        if (!$q->fetchColumn()) throw new RuntimeException('Pilih produk hadiah yang masih aktif.');
        $this->db->prepare("INSERT INTO reward_settings(id,points_required,menu_hadiah_id,status_aktif) VALUES(1,?,?,?) ON DUPLICATE KEY UPDATE points_required=VALUES(points_required),menu_hadiah_id=VALUES(menu_hadiah_id),status_aktif=VALUES(status_aktif)")
            ->execute([$pointsRequired, $menuId, $active ? 1 : 0]);
    }

    public function availableTickets(int $customerId): array {
        $q = $this->db->prepare("SELECT t.id,t.menu_hadiah_id,m.nama_produk,m.foto,m.status_aktif,COALESCE(s.jumlah_stok,0) stok FROM reward_tickets t JOIN menu m ON m.id=t.menu_hadiah_id LEFT JOIN stok_produk s ON s.menu_id=m.id WHERE t.pelanggan_id=? AND t.status='TERSEDIA' ORDER BY t.id ASC");
        $q->execute([$customerId]);
        $rows=$q->fetchAll();
        $limits=(new RecipeModel())->portionLimits();
        foreach($rows as &$row) $row['stok']=((int)$row['status_aktif']===1?max(0,$limits[(int)$row['menu_hadiah_id']]??0):0);
        unset($row);
        return $rows;
    }

    public function ticketForUpdate(int $ticketId, int $customerId): ?array {
        $q = $this->db->prepare("SELECT t.*,m.nama_produk,m.harga FROM reward_tickets t JOIN menu m ON m.id=t.menu_hadiah_id WHERE t.id=? AND t.pelanggan_id=? AND t.status='TERSEDIA' AND m.status_aktif=1 FOR UPDATE");
        $q->execute([$ticketId, $customerId]);
        return $q->fetch() ?: null;
    }

    public function reserveTicket(int $ticketId, int $transactionId): void {
        $q = $this->db->prepare("UPDATE reward_tickets SET status='DIPESAN',reserved_transaksi_id=? WHERE id=? AND status='TERSEDIA'");
        $q->execute([$transactionId, $ticketId]);
        if ($q->rowCount() !== 1) throw new RuntimeException('Tiket bonus sudah digunakan atau tidak tersedia. Silakan perbarui checkout.');
    }

    public function markTicketUsed(int $transactionId): void {
        $this->db->prepare("UPDATE reward_tickets SET status='DIPAKAI',used_transaksi_id=?,used_at=NOW() WHERE reserved_transaksi_id=? AND status='DIPESAN'")
            ->execute([$transactionId, $transactionId]);
    }

    public function releaseTicket(int $transactionId): void {
        $this->db->prepare("UPDATE reward_tickets SET status='TERSEDIA',reserved_transaksi_id=NULL WHERE reserved_transaksi_id=? AND status='DIPESAN'")
            ->execute([$transactionId]);
    }

    public function pointsBalance(int $customerId): int {
        $q = $this->db->prepare('SELECT poin_reward FROM pelanggan WHERE id=?');
        $q->execute([$customerId]);
        return (int)$q->fetchColumn();
    }

    public function ticketCount(int $customerId): int {
        $q = $this->db->prepare("SELECT COUNT(*) FROM reward_tickets WHERE pelanggan_id=? AND status='TERSEDIA'");
        $q->execute([$customerId]);
        return (int)$q->fetchColumn();
    }

    public function issuePoints(int $customerId, int $transactionId, int $points, int $threshold, int $menuId): int {
        if ($points < 1 || $threshold < 1 || $menuId < 1) return 0;
        $q = $this->db->prepare('INSERT IGNORE INTO reward_point_log(pelanggan_id,transaksi_id,poin) VALUES(?,?,?)');
        $q->execute([$customerId, $transactionId, $points]);
        if ($q->rowCount() !== 1) return 0;
        $this->db->prepare('UPDATE pelanggan SET poin_reward=poin_reward+? WHERE id=?')->execute([$points, $customerId]);
        $lock = $this->db->prepare('SELECT poin_reward FROM pelanggan WHERE id=? FOR UPDATE');
        $lock->execute([$customerId]);
        $balance = (int)$lock->fetchColumn();
        $tickets = intdiv($balance, $threshold);
        if ($tickets > 0) {
            $this->db->prepare('UPDATE pelanggan SET poin_reward=poin_reward-? WHERE id=?')->execute([$tickets * $threshold, $customerId]);
            $insert = $this->db->prepare("INSERT INTO reward_tickets(pelanggan_id,menu_hadiah_id,sumber_transaksi_id,status) VALUES(?,?,?,'TERSEDIA')");
            for ($i = 0; $i < $tickets; $i++) $insert->execute([$customerId, $menuId, $transactionId]);
        }
        return $tickets;
    }

    /* Metode legacy dipertahankan untuk membalik reward lama yang tercatat sebelum migrasi. */
    public function activeBonus(string $type): ?array {
        $s=$this->db->prepare("SELECT b.*,m.nama_produk FROM bonus_produk b JOIN menu m ON m.id=b.menu_id WHERE b.jenis_reward=? AND b.status_aktif=1 AND (b.tanggal_mulai IS NULL OR b.tanggal_mulai<=CURDATE()) AND (b.tanggal_selesai IS NULL OR b.tanggal_selesai>=CURDATE()) ORDER BY b.id DESC LIMIT 1");
        $s->execute([$type]);
        return $s->fetch()?:null;
    }
    public function logExists(int $tx, string $type): bool {
        $s=$this->db->prepare('SELECT 1 FROM reward_log WHERE transaksi_id=? AND jenis_reward=? LIMIT 1');
        $s->execute([$tx,$type]);
        return (bool)$s->fetchColumn();
    }
    public function addLog(int $customer, int $tx, ?int $bonus, string $type): void {
        $this->db->prepare('INSERT INTO reward_log(pelanggan_id,transaksi_id,bonus_produk_id,jenis_reward) VALUES(?,?,?,?)')->execute([$customer,$tx,$bonus,$type]);
    }
    public function customerPool(int $customer): int {
        $s=$this->db->prepare('SELECT total_produk_kumulatif FROM pelanggan WHERE id=? FOR UPDATE');
        $s->execute([$customer]);
        return (int)$s->fetchColumn();
    }
    public function updatePool(int $customer, int $pool): void {
        $this->db->prepare('UPDATE pelanggan SET total_produk_kumulatif=? WHERE id=?')->execute([$pool,$customer]);
    }
    public function rewardsForCustomer(int $customer): array {
        $s=$this->db->prepare('SELECT r.*,b.menu_id,m.nama_produk FROM reward_log r LEFT JOIN bonus_produk b ON b.id=r.bonus_produk_id LEFT JOIN menu m ON m.id=b.menu_id WHERE r.pelanggan_id=? ORDER BY r.id DESC');
        $s->execute([$customer]);
        return $s->fetchAll();
    }
    public function listBonuses(): array {
        return $this->db->query('SELECT b.*,m.nama_produk FROM bonus_produk b JOIN menu m ON m.id=b.menu_id ORDER BY b.id DESC')->fetchAll();
    }
    public function saveBonus(array $d, ?int $id=null): int {
        $this->db->beginTransaction();
        try {
            if (!empty($d['status_aktif'])) $this->db->prepare('UPDATE bonus_produk SET status_aktif=0 WHERE jenis_reward=? AND id<>?')->execute([$d['jenis_reward'],$id??0]);
            if ($id) {
                $this->db->prepare('UPDATE bonus_produk SET menu_id=?,jenis_reward=?,status_aktif=?,tanggal_mulai=?,tanggal_selesai=?,keterangan=? WHERE id=?')->execute([$d['menu_id'],$d['jenis_reward'],$d['status_aktif'],$d['tanggal_mulai']?:null,$d['tanggal_selesai']?:null,$d['keterangan']?:null,$id]);
            } else {
                $this->db->prepare('INSERT INTO bonus_produk(menu_id,jenis_reward,status_aktif,tanggal_mulai,tanggal_selesai,keterangan) VALUES(?,?,?,?,?,?)')->execute([$d['menu_id'],$d['jenis_reward'],$d['status_aktif'],$d['tanggal_mulai']?:null,$d['tanggal_selesai']?:null,$d['keterangan']?:null]);
                $id=(int)$this->db->lastInsertId();
            }
            $this->db->commit();
            return $id;
        } catch(Throwable $e) { $this->db->rollBack(); throw $e; }
    }
    public function deleteBonus(int $id): void { $this->db->prepare('DELETE FROM bonus_produk WHERE id=?')->execute([$id]); }
    public function findBonus(int $id): ?array { $s=$this->db->prepare('SELECT * FROM bonus_produk WHERE id=?'); $s->execute([$id]); return $s->fetch()?:null; }
}
