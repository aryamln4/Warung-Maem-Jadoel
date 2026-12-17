<?php
declare(strict_types=1);
/** Fitur layanan pelanggan tambahan. */
class AdditionalController extends AdminBaseController {
    private function customer(): int {
        $id=(int)($_SESSION['customer_id']??0);
        $user=$id?(new AuthModel())->findCustomer($id):null;
        if (!$user || $user['status']!=='AKTIF') redirect(APP_URL.'/index.php?r=auth/login');
        return $id;
    }
    public function wishlist(): void {
        $id=$this->customer(); $db=Database::connection();
        $q=$db->prepare('SELECT m.*,w.menu_id,COALESCE(s.jumlah_stok,0) stok FROM wishlist w JOIN menu m ON m.id=w.menu_id LEFT JOIN stok_produk s ON s.menu_id=m.id WHERE w.pelanggan_id=? ORDER BY w.created_at DESC'); $q->execute([$id]); $items=$q->fetchAll(); $limits=(new RecipeModel())->portionLimits(); foreach($items as &$item) $item['stok']=(int)$item['status_aktif']===1?($limits[(int)$item['menu_id']]??0):0; unset($item);
        $toppings=(new MenuModel())->toppingsGrouped();
        require BASE_PATH.'/view/order/wishlist.php';
    }
    public function wishlistAdd(): void {
        $id=$this->customer(); verify_csrf(); $menu=(int)($_POST['menu_id']??0);
        $q=Database::connection()->prepare('INSERT INTO wishlist(pelanggan_id,menu_id) SELECT ?,id FROM menu WHERE id=? AND status_aktif=1 ON DUPLICATE KEY UPDATE menu_id=VALUES(menu_id)'); $q->execute([$id,$menu]);
        redirect(APP_URL.'/index.php?r=customer/wishlist');
    }
    public function wishlistRemove(): void {
        $id=$this->customer(); verify_csrf();
        Database::connection()->prepare('DELETE FROM wishlist WHERE pelanggan_id=? AND menu_id=?')->execute([$id,(int)($_POST['menu_id']??0)]);
        redirect(APP_URL.'/index.php?r=customer/wishlist');
    }
    public function wishlistCart(): void {
        $id=$this->customer(); verify_csrf(); $menu=(int)($_POST['menu_id']??0);
        $db=Database::connection(); $q=$db->prepare('SELECT 1 FROM wishlist WHERE pelanggan_id=? AND menu_id=?'); $q->execute([$id,$menu]);
        if (!$q->fetchColumn()) redirect(APP_URL.'/index.php?r=customer/wishlist');
        try {
            (new CartModel())->add($id,$menu,1,($_POST['topping_id']??'')!==''?(int)$_POST['topping_id']:null,($_POST['level_pedas']??'')!==''?(int)$_POST['level_pedas']:null);
            // Keep wishlist if cart add fails; successful move removes favorite.
            $db->prepare('DELETE FROM wishlist WHERE pelanggan_id=? AND menu_id=?')->execute([$id,$menu]);
            flash('success','Produk dipindahkan ke keranjang.');
        } catch (RuntimeException $e) { flash('error',$e instanceof PDOException?'Produk gagal ditambahkan.':$e->getMessage()); }
        redirect(APP_URL.'/index.php?r=customer/wishlist');
    }
    public function returns(): void {
        $id = $this->customer();
        $q = Database::connection()->prepare("SELECT t.id,t.nomor_pesanan,t.total_bayar,t.metode_bayar,t.status_pesanan,t.tanggal,r.id return_id,r.jenis,r.alasan,r.status,r.catatan_admin,r.jumlah_refund,r.referensi_refund,r.selesai_at FROM pengembalian_pesanan r JOIN transaksi_penjualan t ON t.id=r.transaksi_id WHERE t.pelanggan_id=? AND r.jenis IN('PEMBATALAN','REFUND') ORDER BY r.id DESC");
        $q->execute([$id]);
        $orders = $q->fetchAll();
        require BASE_PATH.'/view/order/returns.php';
    }
    public function requestReturn(): void {
        $this->customer();
        flash('error', 'Pengajuan retur produk tidak digunakan. Pembatalan dan refund diajukan melalui detail pesanan selama pesanan masih dapat dibatalkan.');
        redirect(APP_URL.'/index.php?r=order/history');
    }
    public function adminReturns(): void {
        $this->guard();
        $rows = Database::connection()->query("SELECT r.*,t.nomor_pesanan,t.total_bayar,t.metode_bayar,t.status_pesanan,t.status_pembayaran,t.tanggal,p.nama FROM pengembalian_pesanan r JOIN transaksi_penjualan t ON t.id=r.transaksi_id JOIN pelanggan p ON p.id=t.pelanggan_id WHERE r.jenis IN('PEMBATALAN','REFUND') ORDER BY r.id DESC")->fetchAll();
        require BASE_PATH.'/view/admin/returns.php';
    }
    public function updateReturn(): void {
        $this->guard();
        verify_csrf();
        $db = Database::connection();
        $db->beginTransaction();
        try {
            $q = $db->prepare('SELECT r.*,t.total_bayar,t.metode_bayar,t.status_pesanan,t.status_pembayaran FROM pengembalian_pesanan r JOIN transaksi_penjualan t ON t.id=r.transaksi_id WHERE r.id=? FOR UPDATE');
            $q->execute([(int)($_POST['id'] ?? 0)]);
            $row = $q->fetch();
            $note = trim((string)($_POST['catatan'] ?? ''));
            $reference = trim((string)($_POST['referensi_refund'] ?? ''));
            if (!$row || $row['jenis'] !== 'REFUND' || $row['status'] !== 'DIAJUKAN' || $row['metode_bayar'] !== 'QRIS' || $row['status_pesanan'] !== 'DIBATALKAN' || $row['status_pembayaran'] !== 'TERVERIFIKASI') {
                throw new RuntimeException('Pengajuan refund tidak ditemukan atau sudah diproses.');
            }
            if (strlen($note) > 500 || strlen($reference) > 150) throw new RuntimeException('Catatan atau referensi refund terlalu panjang.');
            $note = $note !== '' ? $note : 'Pengembalian dana QRIS telah dikirim secara manual oleh admin.';
            $db->prepare("UPDATE pengembalian_pesanan SET status='SELESAI',catatan_admin=?,jumlah_refund=?,referensi_refund=?,selesai_at=NOW() WHERE id=? AND status='DIAJUKAN'")
                ->execute([$note, (float)$row['total_bayar'], $reference !== '' ? $reference : null, $row['id']]);
            $db->commit();
            flash('success', 'Refund ditandai selesai dan otomatis tercatat sebagai pengeluaran pada laporan keuangan.');
        } catch (Throwable $e) {
            if ($db->inTransaction()) $db->rollBack();
            flash('error', $e instanceof PDOException ? 'Refund gagal disimpan.' : $e->getMessage());
        }
        redirect(APP_URL.'/index.php?r=admin/returns');
    }

    public function crm(): void {
        $this->guard();
        $model = new CrmModel();
        $allowedSegments = ['BARU','REGULER','LOYAL'];
        $allowedActivities = ['BELUM','AKTIF','PERLU_PERHATIAN','TIDAK_AKTIF'];
        $allowedSorts = ['omzet','pesanan','terakhir','nama'];
        $sortInput = (string)($_GET['sort'] ?? 'omzet');
        $filters = [
            'q' => substr(trim((string)($_GET['q'] ?? '')), 0, 120),
            'segment' => in_array((string)($_GET['segment'] ?? ''), $allowedSegments, true) ? (string)$_GET['segment'] : '',
            'activity' => in_array((string)($_GET['activity'] ?? ''), $allowedActivities, true) ? (string)$_GET['activity'] : '',
            'sort' => in_array((string)($_GET['sort'] ?? 'omzet'), $allowedSorts, true) ? (string)($_GET['sort'] ?? 'omzet') : 'omzet',
        ];
        $perPage = 10;
        $page = max(1, (int)($_GET['page'] ?? 1));
        $summary = $model->summary();
        $totalCustomers = $model->customers($filters, $perPage, ($page - 1) * $perPage);
        $totalPages = max(1, (int)ceil($totalCustomers['total'] / $perPage));
        if ($page > $totalPages) {
            $page = $totalPages;
            $totalCustomers = $model->customers($filters, $perPage, ($page - 1) * $perPage);
        }
        $rows = $totalCustomers['rows'];
        $totalRows = $totalCustomers['total'];
        $topCustomers = $model->topCustomers(5);
        $paginationBase = ['r'=>'admin/crm','q'=>$filters['q'],'segment'=>$filters['segment'],'activity'=>$filters['activity'],'sort'=>$filters['sort']];
        $paginationUrl = static fn(int $targetPage): string => APP_URL.'/index.php?'.http_build_query($paginationBase + ['page'=>$targetPage]);
        $rangeStart = $totalRows > 0 ? (($page - 1) * $perPage) + 1 : 0;
        $rangeEnd = min($page * $perPage, $totalRows);
        require BASE_PATH.'/view/admin/crm.php';
    }
}
