<?php
declare(strict_types=1);

final class RewardService {
    public function __construct(private PDO $db, private RewardModel $rewards) {}

    /**
     * Poin diberikan satu kali setelah pesanan selesai dan pembayarannya terverifikasi.
     * Satu unit produk berbayar menghasilkan satu poin. Produk gratis tidak dihitung.
     */
    public function apply(int $customerId, int $txId): array {
        $own = !$this->db->inTransaction();
        if ($own) $this->db->beginTransaction();
        try {
            $q = $this->db->prepare("SELECT COALESCE(SUM(qty),0) FROM detail_transaksi WHERE transaksi_id=? AND is_gratis=0");
            $q->execute([$txId]);
            $qty = (int)$q->fetchColumn();
            $settings = $this->rewards->settings();
            $tickets = 0;
            if ($qty > 0 && $settings && (int)$settings['status_aktif'] === 1 && (int)$settings['menu_hadiah_id'] > 0) {
                $tickets = $this->rewards->issuePoints(
                    $customerId,
                    $txId,
                    $qty,
                    (int)$settings['points_required'],
                    (int)$settings['menu_hadiah_id']
                );
            }
            // Tiket yang dipilih pada checkout baru dianggap terpakai setelah pesanan selesai.
            $this->rewards->markTicketUsed($txId);
            if ($own) $this->db->commit();
            return ['poin_diperoleh'=>$qty, 'tiket_diperoleh'=>$tickets];
        } catch (Throwable $e) {
            if ($own && $this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Lepaskan tiket bonus saat pesanan dibatalkan. Jika stok produk gratis sudah
     * direservasi/dikeluarkan saat order dibuat, stok dikembalikan satu kali.
     */
    public function releaseTicketForCancelledOrder(int $txId): void {
        $own = !$this->db->inTransaction();
        if ($own) $this->db->beginTransaction();
        try {
            $lock=$this->db->prepare('SELECT stock_reference_only,stock_processed_at,stock_reversed_at FROM transaksi_penjualan WHERE id=? FOR UPDATE');
            $lock->execute([$txId]);$order=$lock->fetch();
            if(!$order) throw new RuntimeException('Pesanan tidak ditemukan.');
            if(empty($order['stock_reference_only'])&&!empty($order['stock_processed_at'])&&empty($order['stock_reversed_at'])) {
            $free = $this->db->prepare('SELECT menu_id,SUM(qty) qty FROM detail_transaksi WHERE transaksi_id=? AND is_gratis=1 GROUP BY menu_id ORDER BY menu_id');
            $free->execute([$txId]);
            foreach ($free->fetchAll() as $item) {
                $menuId = (int)$item['menu_id'];
                $qty = (int)$item['qty'];
                $u = $this->db->prepare('UPDATE stok_produk SET jumlah_stok=jumlah_stok+? WHERE menu_id=?');
                $u->execute([$qty, $menuId]);
                if ($u->rowCount() !== 1) throw new RuntimeException('Stok produk bonus tidak ditemukan saat pembatalan.');
                $this->db->prepare("INSERT INTO kartu_stok(stok_produk_id,jenis,jumlah,keterangan) SELECT id,'MASUK',?,? FROM stok_produk WHERE menu_id=?")
                    ->execute([$qty, 'Pelepasan tiket bonus pesanan #'.$txId, $menuId]);
            }
            }
            $this->db->prepare('DELETE FROM detail_transaksi WHERE transaksi_id=? AND is_gratis=1')->execute([$txId]);
            $this->rewards->releaseTicket($txId);
            if ($own) $this->db->commit();
        } catch (Throwable $e) {
            if ($own && $this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }

    /** Pembalikan untuk log reward kumulatif lama yang sudah terlanjur tercatat. */
    public function reverse(int $customerId, int $txId): void {
        $own = !$this->db->inTransaction();
        if ($own) $this->db->beginTransaction();
        try {
            $logs = $this->db->prepare('SELECT jenis_reward,bonus_produk_id FROM reward_log WHERE transaksi_id=? AND pelanggan_id=? FOR UPDATE');
            $logs->execute([$txId, $customerId]);
            $entries = $logs->fetchAll();
            if ($entries) {
                $baseQty = $this->db->prepare('SELECT COALESCE(SUM(qty),0) FROM detail_transaksi WHERE transaksi_id=? AND is_gratis=0');
                $baseQty->execute([$txId]);
                $qty = (int)$baseQty->fetchColumn();
                foreach ($entries as $entry) {
                    if ($entry['jenis_reward'] !== 'kumulatif') continue;
                    $pool = $this->rewards->customerPool($customerId);
                    $pool += !empty($entry['bonus_produk_id']) ? 15 : -$qty;
                    $this->rewards->updatePool($customerId, max(0, $pool));
                }
                $this->db->prepare('DELETE FROM reward_log WHERE transaksi_id=? AND pelanggan_id=?')->execute([$txId, $customerId]);
            }
            $this->releaseTicketForCancelledOrder($txId);
            if ($own) $this->db->commit();
        } catch (Throwable $e) {
            if ($own && $this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }
}
