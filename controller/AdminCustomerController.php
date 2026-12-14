<?php
declare(strict_types=1);
class AdminCustomerController extends AdminBaseController {
    public function customers(): void {
        $this->guard();
        $db=Database::connection();
        $customers=$db->query("SELECT p.*,COALESCE(NULLIF(TRIM(p.nama),''),NULLIF(TRIM(p.username),''),'Pelanggan') AS nama,m.level FROM pelanggan p LEFT JOIN membership m ON m.pelanggan_id=p.id ORDER BY p.id DESC")->fetchAll();
        // Status lama MENUNGGU dinormalisasi: ulasan baru langsung tampil, tanpa tahap menunggu.
        $db->exec("UPDATE ulasan_pelanggan SET status_ulasan='DITAMPILKAN', updated_at=NOW() WHERE status_ulasan='MENUNGGU'");
        $status=$_GET['status']??'';
        $rating=(int)($_GET['rating']??0);
        $search=trim($_GET['q']??'');
        $where=[];
        $args=[];
        if(in_array($status,
        ['DITAMPILKAN',
        'DISEMBUNYIKAN'],
        true)){
            $where[]='u.status_ulasan=?';
            $args[]=$status;
        }
        if($rating>=1&&$rating<=5){
            $where[]='u.rating=?';
            $args[]=$rating;
        }
        if($search!==''){
            $where[]='(p.nama LIKE ? OR p.username LIKE ? OR CAST(t.id AS CHAR)=?)';
            $args[]='%'.$search.'%';
            $args[]='%'.$search.'%';
            $args[]=$search;
        }
        $sql="SELECT u.*,COALESCE(NULLIF(TRIM(p.nama),''),NULLIF(TRIM(p.username),''),'Pelanggan') AS nama,p.username,t.tanggal FROM ulasan_pelanggan u JOIN pelanggan p ON p.id=u.pelanggan_id JOIN transaksi_penjualan t ON t.id=u.transaksi_id".($where?" WHERE ".implode(" AND ",
        $where):"")." ORDER BY u.created_at DESC";
        $stmt=$db->prepare($sql);
        $stmt->execute($args);
        $reviews=$stmt->fetchAll();
        $stats=$db->query("SELECT COUNT(*) jumlah,COALESCE(AVG(rating),0) rata FROM ulasan_pelanggan WHERE status_ulasan='DITAMPILKAN'")->fetch();
        $title='Pelanggan & Ulasan';
        require BASE_PATH.'/view/admin/customers.php';
    }
    public function toggleCustomer(): void {
        $this->guard();
        verify_csrf();
        $id=(int)$_POST['id'];
        $status=$_POST['status']==='DIBLOKIR'?'DIBLOKIR':'AKTIF';
        Database::connection()->prepare("UPDATE pelanggan SET status=? WHERE id=?")->execute([$status,
        $id]);
        redirect(APP_URL.'/index.php?r=admin/customers');
    }
    public function bonuses(): void {
        redirect(APP_URL.'/index.php?r=admin/menu&tab=bonus');
    }
    public function saveRewardSettings(): void {
        $this->guard();
        verify_csrf();
        try {
            $points = AdminFormRules::integer($_POST['points_required'] ?? 0, 1, 100000);
            $menuId = AdminFormRules::integer($_POST['menu_hadiah_id'] ?? 0, 1);
            (new RewardModel())->saveSettings($points, $menuId, isset($_POST['status_aktif']));
            flash('success', 'Pengaturan poin dan produk hadiah berhasil disimpan.');
        } catch (Throwable $e) {
            flash('error', $e instanceof PDOException ? 'Pengaturan bonus gagal disimpan.' : $e->getMessage());
        }
        redirect(APP_URL.'/index.php?r=admin/menu&tab=bonus');
    }
    public function saveBonus(): void {
        $this->guard();
        verify_csrf();
        $d=['menu_id'=>(int)$_POST['menu_id'],
        'jenis_reward'=>$_POST['jenis_reward'],
        'status_aktif'=>isset($_POST['status_aktif'])?1:0,
        'tanggal_mulai'=>$_POST['tanggal_mulai']??'',
        'tanggal_selesai'=>$_POST['tanggal_selesai']??'',
        'keterangan'=>trim($_POST['keterangan']??'')];
        $id=!empty($_POST['id'])?(int)$_POST['id']:null;
        (new RewardModel())->saveBonus($d,
        $id);
        flash('success',
        'Bonus berhasil disimpan.');
        redirect(APP_URL.'/index.php?r=admin/menu');
    }
    public function deleteBonus(): void {
        $this->guard();
        verify_csrf();
        $id=(int)($_POST['id']??0);
        if($id>0){
            (new RewardModel())->deleteBonus($id);
            flash('success',
            'Konfigurasi bonus dihapus.');
        }
        redirect(APP_URL.'/index.php?r=admin/menu');
    }
}
