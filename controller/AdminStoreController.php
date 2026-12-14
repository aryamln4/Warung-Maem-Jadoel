<?php
declare(strict_types=1);
class AdminStoreController extends AdminBaseController {
    public function operations(): void {
        $this->guard();
        $tab = (string)($_GET['tab'] ?? 'pengeluaran');
        // Stok produk & bahan baku kini berada di halaman Produk & Stok.
        if ($tab === 'stok') {
            redirect(APP_URL.'/index.php?r=admin/menu&tab=stok');
        }
        if ($tab === 'bahan') {
            redirect(APP_URL.'/index.php?r=admin/menu&tab=bahan');
        }
        if ($tab==='toko') redirect(APP_URL.'/index.php?r=admin/store-settings');
        $this->ensureInventoryTables();
        $db=Database::connection();
        $tab = in_array($tab,
        ['pengeluaran',
        'meja'],
        true) ? $tab : 'pengeluaran';
        $title = ['pengeluaran'=>'Operasional',
        'meja'=>'No. Meja'][$tab];
        $items=(new InventoryModel())->all();
        $tables=$db->query("SELECT m.*,EXISTS(SELECT 1 FROM transaksi_penjualan t WHERE t.meja_id=m.id AND t.status_pesanan NOT IN('SELESAI','DIBATALKAN')) sedang_digunakan FROM meja m ORDER BY m.status_aktif DESC,m.nomor_meja+0,m.nomor_meja")->fetchAll();
        $from=$_GET['from']??date('Y-m-01');
        $to=$_GET['to']??date('Y-m-d');
        $f=new FinanceModel();
        $expenses=$f->expenses($from,
        $to);
        $expenseSummary=$f->expenseSummary($from,
        $to);
        $expenseCategories=$f->expenseCategories();
        require BASE_PATH.'/view/admin/operations.php';
    }
    private function currentQrisImage(): ?string {
        $dir = BASE_PATH.'/public/assets/images/payment';
        foreach (['png', 'jpg', 'jpeg', 'webp'] as $ext) {
            $file = 'qris-warung.'.$ext;
            if (is_file($dir.'/'.$file)) return 'assets/images/payment/'.$file;
        }
        return null;
    }

    public function storeSettings(): void {
        $this->guard();
        $storeSettings=(new ShippingModel())->settings();
        $qrisImage = $this->currentQrisImage();
        $title='Pengaturan Toko';
        require BASE_PATH.'/view/admin/store-settings.php';
    }
    public function saveStore(): void {
        $this->guard(); verify_csrf();
        $newFile=null; $saved=false;
        try {
            $d=['nama_toko'=>AdminFormRules::text($_POST['nama_toko']??'',120,true),'alamat'=>AdminFormRules::text($_POST['alamat']??'',255,true),'ongkir_dasar'=>AdminFormRules::decimal($_POST['ongkir_dasar']??'10000',10,2),'maps_url'=>StoreLocationRules::maps($_POST['maps_url']??'',2048),'schedule'=>StoreLocationRules::schedule(is_array($_POST['schedule']??null)?$_POST['schedule']:[]),'foto_toko'=>null];
            $file=$_FILES['foto_toko']??[];
            if (($file['error']??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_NO_FILE) {
                if (($file['error']??null)!==UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name']??'') || (int)($file['size']??0)>MAX_IMAGE_UPLOAD_BYTES) throw new RuntimeException('Foto gagal diunggah atau melebihi 6 MB.');
                $mime=uploaded_image_mime($file); $ext=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$mime]??null;
                if (!$ext) throw new RuntimeException('Foto harus berupa JPG, PNG atau WEBP.');
                $dir=BASE_PATH.'/public/assets/images/store';
                if (!is_dir($dir) && !mkdir($dir,0755,true) && !is_dir($dir)) throw new RuntimeException('Folder foto tidak dapat dibuat.');
                $name=bin2hex(random_bytes(16)).'.'.$ext;
                $newFile=$dir.'/'.$name;
                if (!move_uploaded_file($file['tmp_name'],$newFile)) throw new RuntimeException('Foto tidak dapat disimpan.');
                $d['foto_toko']='assets/images/store/'.$name;
            }
            (new ShippingModel())->saveSettings($d); $saved=true;
            flash('success','Pengaturan toko berhasil disimpan.');
        } catch(Throwable $e) {
            if (!$saved && $newFile && is_file($newFile)) unlink($newFile);
            if ($e instanceof PDOException) { error_log('[Store] '.$e->getMessage()); flash('error','Gagal menyimpan. Pastikan migration_store_location.sql sudah diimpor.'); }
            else flash('error',$e->getMessage());
        }
        redirect(APP_URL.'/index.php?r=admin/store-settings');
    }
    public function uploadQris(): void {
        $this->guard();
        verify_csrf();
        $file = $_FILES['qris'] ?? [];
        $uploadError = (int)($file['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($uploadError !== UPLOAD_ERR_OK) {
            flash('error', upload_error_message($uploadError));
            redirect(APP_URL.'/index.php?r=admin/store-settings');
        }
        if (!is_uploaded_file($file['tmp_name'] ?? '')) {
            flash('error', 'File QRIS tidak dikenali sebagai upload yang valid.');
            redirect(APP_URL.'/index.php?r=admin/store-settings');
        }
        if ((int)($file['size'] ?? 0) > MAX_IMAGE_UPLOAD_BYTES) {
            flash('error', 'Ukuran gambar QRIS maksimal 6 MB.');
            redirect(APP_URL.'/index.php?r=admin/store-settings');
        }
        $mime = uploaded_image_mime($file);
        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        if (!isset($allowed[$mime])) {
            flash('error', 'QRIS harus berupa gambar JPG, PNG, atau WEBP.');
            redirect(APP_URL.'/index.php?r=admin/store-settings');
        }
        $dir = BASE_PATH.'/public/assets/images/payment';
        if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
            flash('error', 'Folder penyimpanan QRIS tidak dapat dibuat server.');
            redirect(APP_URL.'/index.php?r=admin/store-settings');
        }
        if (!is_writable($dir)) {
            flash('error', 'Folder penyimpanan QRIS tidak dapat ditulis server. Periksa permission folder payment.');
            redirect(APP_URL.'/index.php?r=admin/store-settings');
        }
        $ext = $allowed[$mime];
        $temporary = $dir.'/.qris-upload-'.bin2hex(random_bytes(8)).'.'.$ext;
        $destination = $dir.'/qris-warung.'.$ext;
        if (!move_uploaded_file($file['tmp_name'], $temporary)) {
            flash('error', 'Gambar QRIS gagal diunggah.');
            redirect(APP_URL.'/index.php?r=admin/store-settings');
        }
        $backup = null;
        if (is_file($destination)) {
            $backup = $dir.'/.qris-backup-'.bin2hex(random_bytes(8)).'.'.$ext;
            if (!rename($destination, $backup)) {
                @unlink($temporary);
                flash('error', 'QRIS lama tidak dapat diamankan untuk diganti. Coba kembali.');
                redirect(APP_URL.'/index.php?r=admin/store-settings');
            }
        }
        if (!rename($temporary, $destination)) {
            @unlink($temporary);
            if ($backup && is_file($backup)) @rename($backup, $destination);
            flash('error', 'Gambar QRIS gagal disimpan. QR lama tetap dipertahankan.');
            redirect(APP_URL.'/index.php?r=admin/store-settings');
        }
        if ($backup && is_file($backup)) @unlink($backup);
        foreach (['png', 'jpg', 'jpeg', 'webp'] as $oldExt) {
            $old = $dir.'/qris-warung.'.$oldExt;
            if ($old !== $destination && is_file($old)) @unlink($old);
        }
        flash('success', 'Gambar QRIS toko berhasil diperbarui. Gambar ini akan ditampilkan pada checkout pelanggan.');
        redirect(APP_URL.'/index.php?r=admin/store-settings');
    }

    public function tables(): void {
        redirect(APP_URL.'/index.php?r=admin/operations&tab=meja');
    }
    public function addTable(): void {
        $this->guard();
        verify_csrf();
        $n=trim($_POST['nomor_meja']??'');
        if($n===''){
            flash('error',
            'Nomor meja wajib diisi.');
            redirect(APP_URL.'/index.php?r=admin/operations&tab=meja');
        }
        $db=Database::connection();
        try { $n=AdminFormRules::text($n,30,true); $db->prepare("INSERT INTO meja(nomor_meja,status_aktif) VALUES(?,1)")->execute([$n]);flash('success','Meja ditambahkan.'); }
        catch(Throwable $e){flash('error','Nomor meja tidak valid atau sudah digunakan.');}
        redirect(APP_URL.'/index.php?r=admin/operations&tab=meja');
    }
    public function editTable(): void {
        $this->guard();
        verify_csrf();
        $id=(int)($_POST['id']??0);
        $n=trim($_POST['nomor_meja']??'');
        if($id<1 || $n===''){
            flash('error',
            'Data meja tidak lengkap.');
            redirect(APP_URL.'/index.php?r=admin/operations&tab=meja');
        }
        try {
            $n=AdminFormRules::text($n,30,true);
            $db=Database::connection();
            $busy=$db->prepare("SELECT 1 FROM transaksi_penjualan WHERE meja_id=? AND status_pesanan NOT IN('SELESAI','DIBATALKAN') LIMIT 1");
            $busy->execute([$id]);
            if ($busy->fetchColumn()) throw new RuntimeException('Meja sedang digunakan oleh pesanan aktif. Selesaikan pesanan terlebih dahulu.');
            $db->prepare("UPDATE meja SET nomor_meja=? WHERE id=?")->execute([$n,$id]);
            flash('success','Meja diperbarui.');
        } catch(Throwable $e){flash('error',$e instanceof PDOException ? 'Nomor meja tidak valid atau sudah digunakan.' : $e->getMessage());}
        redirect(APP_URL.'/index.php?r=admin/operations&tab=meja');
    }
    public function deleteTable(): void {
        $this->guard();
        verify_csrf();
        $id=(int)($_POST['id']??0);
        try {
            $db=Database::connection();
            $busy=$db->prepare("SELECT 1 FROM transaksi_penjualan WHERE meja_id=? AND status_pesanan NOT IN('SELESAI','DIBATALKAN') LIMIT 1");
            $busy->execute([$id]);
            if ($busy->fetchColumn()) throw new RuntimeException('Meja sedang digunakan oleh pesanan aktif. Selesaikan pesanan terlebih dahulu.');
            if($id>0) $db->prepare("DELETE FROM meja WHERE id=?")->execute([$id]);
            flash('success','Meja berhasil dihapus.');
        } catch(Throwable $e) {
            flash('error',$e instanceof PDOException ? 'Meja tidak dapat dihapus karena masih terkait data.' : $e->getMessage());
        }
        redirect(APP_URL.'/index.php?r=admin/operations&tab=meja');
    }
    public function toggleTable(): void {
        $this->guard();
        verify_csrf();
        $id=(int)($_POST['id']??0);
        try {
            $db=Database::connection();
            $busy=$db->prepare("SELECT 1 FROM transaksi_penjualan WHERE meja_id=? AND status_pesanan NOT IN('SELESAI','DIBATALKAN') LIMIT 1");
            $busy->execute([$id]);
            if ($busy->fetchColumn()) throw new RuntimeException('Meja sedang digunakan oleh pesanan aktif. Selesaikan pesanan terlebih dahulu.');
            $db->prepare("UPDATE meja SET status_aktif=IF(status_aktif=1,0,1) WHERE id=?")->execute([$id]);
            flash('success','Status meja berhasil diperbarui.');
        } catch(Throwable $e) { flash('error',$e->getMessage()); }
        redirect(APP_URL.'/index.php?r=admin/operations&tab=meja');
    }

}
