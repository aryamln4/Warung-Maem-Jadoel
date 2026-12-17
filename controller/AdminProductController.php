<?php
declare(strict_types=1);
class AdminProductController extends AdminBaseController {
    public function inventory(): void {
        redirect(APP_URL.'/index.php?r=admin/menu&tab=stok');
    }
    public function menu(): void {
        $this->guard();
        $this->ensureInventoryTables();
        $adminPanel = !empty($_GET['edit_voucher']) ? 'voucher' : (!empty($_GET['resep']) ? 'resep' : (!empty($_GET['edit']) ? 'produk' : ($_GET['tab'] ?? 'produk')));
        if (!in_array($adminPanel, ['produk','resep','stok','bahan','voucher','master','bonus'], true)) $adminPanel='produk';
        // Load only data needed by the selected submenu.
        if ($adminPanel==='produk' || $adminPanel==='master') {
            $m=new MenuModel();
            $cats=$m->categories();
            $tops=$m->toppings();
            if ($adminPanel==='produk') {
                $allMenus=$m->allForAdmin();
                $productView=($_GET['product_view']??'aktif')==='arsip'?'arsip':'aktif';
                $productCounts=['aktif'=>0,'arsip'=>0];
                foreach($allMenus as $productRow){
                    $productCounts[(int)$productRow['status_aktif']===1?'aktif':'arsip']++;
                }
                $menus=array_values(array_filter($allMenus, static fn(array $row): bool =>
                    $productView==='aktif' ? (int)$row['status_aktif']===1 : (int)$row['status_aktif']!==1
                ));
                $editMenu=null;
                if ($productView==='aktif' && !empty($_GET['edit'])) {
                    $candidate=$m->byId((int)$_GET['edit']);
                    $editMenu=$candidate && (int)$candidate['status_aktif']===1 ? $candidate : null;
                }
                $menuToppingIds=[];
                if ($editMenu) foreach($m->toppingsFor((int)$editMenu['id']) as $t) $menuToppingIds[]=(int)$t['id'];
            }
        } elseif ($adminPanel==='resep') {
            $recipeModel=new RecipeModel();
            $recipeSummary=$recipeModel->summary();
            $ingredients=$recipeModel->ingredients();
            $bahanAktifUntukForm=$ingredients;
            $targets=array_column($recipeSummary,'stok','id');
            $profiles=$recipeModel->diagnostics($targets);
            usort($recipeSummary,static fn($a,$b)=>((int)$b['status_aktif']<=>(int)$a['status_aktif'])?:((int)($profiles[$b['id']]['warning']??true)<=>(int)($profiles[$a['id']]['warning']??true))?:strcmp($a['nama_produk'],$b['nama_produk']));
            $recipeMenuId=(int)($_GET['resep']??0);
            $recipeRows=$recipeMenuId?$recipeModel->forMenu($recipeMenuId):[];
            $recipeMenu=$recipeMenuId?(new MenuModel())->byId($recipeMenuId):null;
        } elseif ($adminPanel==='voucher') {
            $voucherModel=new VoucherModel();
            $vouchers=$voucherModel->all();
            $editVoucher=!empty($_GET['edit_voucher'])?$voucherModel->find((int)$_GET['edit_voucher']):null;
        } elseif ($adminPanel==='stok') {
            $inventory=new InventoryModel();
            $items=$inventory->all();
            $bahanAktifUntukForm=array_values(array_filter($inventory->ingredientStocks(),static fn($b)=>empty($b['archived_at'])));
            $targets=[];foreach($items as $i)$targets[(int)$i['menu_id']]=(int)($i['stok_acuan']??$i['jumlah_stok']);
            $profiles=(new RecipeModel())->diagnostics($targets);
            $criticalCount=0;
            foreach($items as &$i) {
                $p=$profiles[(int)$i['menu_id']]??null;
                $i['orderable']=(int)$i['status_aktif']===1?($p['capacity']??0):0;
                $i['critical']=(int)$i['status_aktif']===1&&($i['orderable']<=(int)$i['stok_minimum']||($p['warning']??true));
                if($i['critical'])$criticalCount++;
            }
            unset($i);
            usort($items,static fn($a,$b)=>($b['critical']<=>$a['critical'])?:((int)$b['status_aktif']<=>(int)$a['status_aktif'])?:($a['orderable']<=>$b['orderable'])?:strcasecmp($a['nama_produk'],$b['nama_produk']));
        } elseif ($adminPanel==='bonus') {
            $rewardSettings = (new RewardModel())->settings();
            $rewardMenus = array_values(array_filter((new MenuModel())->allForAdmin(), static fn($m) => (int)$m['status_aktif'] === 1));
        } elseif ($adminPanel==='bahan') {
            $inventory=new InventoryModel();
            $bahan=$inventory->ingredientStocks();
            $lists=['aktif'=>[],'habis'=>[],'exp'=>[],'arsip'=>[]];
            foreach ($bahan as &$b) {
                if (!empty($b['archived_at'])) {
                    $lists['arsip'][]=$b;
                } else {
                    if ($b['expired']>0) $lists['exp'][]=$b;
                    if ($b['usable']>0) $lists['aktif'][]=$b;
                    else $lists['habis'][]=$b;
                }
            }
            unset($b);
            // Prioritas: ketidaksesuaian saldo, stok menipis, kemudian EXP terdekat.
            usort($lists['aktif'],static function($a,$b) {
                return ($b['balance_mismatch']<=>$a['balance_mismatch'])
                    ?: ($b['is_low']<=>$a['is_low'])
                    ?: (($a['next_expiry']??'9999-12-31')<=>($b['next_expiry']??'9999-12-31'))
                    ?: strcasecmp($a['nama_bahan'],$b['nama_bahan']);
            });
            $lowCount=count(array_filter($lists['aktif'],static fn($r)=>$r['is_low']));
            $bahanView=(string)($_GET['bahan_view']??'aktif');
            if(!isset($lists[$bahanView]) && $bahanView!=='riwayat') $bahanView='aktif';
            $bahanPage=max(1,(int)($_GET['page']??1));
            $perPage=10;
            if($bahanView==='riwayat'){
                $bahanTotalItems=$inventory->stockHistoryCount();
                $bahanHistory=$inventory->stockHistory($perPage,($bahanPage-1)*$perPage);
                $bahanList=[];
            } else {
                $bahanTotalItems=count($lists[$bahanView]);
                $bahanList=array_slice($lists[$bahanView],($bahanPage-1)*$perPage,$perPage);
                $bahanHistory=[];
            }
            $bahanTotalPages=max(1,(int)ceil($bahanTotalItems/$perPage));
            if($bahanPage>$bahanTotalPages){$bahanPage=$bahanTotalPages; if($bahanView==='riwayat')$bahanHistory=$inventory->stockHistory($perPage,($bahanPage-1)*$perPage);else $bahanList=array_slice($lists[$bahanView],($bahanPage-1)*$perPage,$perPage);}
            $bahanTabCounts=['aktif'=>count($lists['aktif']),'habis'=>count($lists['habis']),'exp'=>count($lists['exp']),'arsip'=>count($lists['arsip']),'riwayat'=>$inventory->stockHistoryCount()];
            // Dropdown Atur Stok hanya memuat bahan yang tidak diarsipkan.
            $bahanAktifUntukForm=array_values(array_filter($bahan,static fn($row)=>empty($row['archived_at'])));
        }
        require BASE_PATH.'/view/admin/menu.php';
    }
    public function saveMenu(): void {
        $this->guard();
        verify_csrf();
        $m=new MenuModel();
        $d=$_POST;
        $d['deskripsi']=trim((string)($_POST['deskripsi']??''));
        if (empty($d['kategori_id'])) {
            flash('error',
            'Kategori produk wajib dipilih.');
            redirect(APP_URL.'/index.php?r=admin/menu&tab=produk');
        }
        $d['punya_topping']=isset($_POST['punya_topping'])?1:0;
        $d['punya_level_pedas']=isset($_POST['punya_level_pedas'])?1:0;
        try {
            $d['nama_produk']=AdminFormRules::text($d['nama_produk']??'',150,true);
            $d['harga']=AdminFormRules::decimal($d['harga']??'',10,2);
            $d['stok_awal']=AdminFormRules::integer($d['stok_awal']??0);
            $d['kategori_id']=AdminFormRules::integer($d['kategori_id']??0,1);
            if (!in_array($d['kategori_id'],array_map('intval',array_column($m->categories(),'id')),true)) throw new RuntimeException('Kategori tidak ditemukan.');
            if ($d['punya_topping']) {
                $selected=$d['topping_ids']??[];
                $valid=array_map('intval',array_column($m->toppings(),'id'));
                if (!is_array($selected) || !$selected) throw new RuntimeException('Pilih minimal satu topping atau nonaktifkan pilihan topping.');
                foreach($selected as $tid) if (!in_array(AdminFormRules::integer($tid,1),$valid,true)) throw new RuntimeException('Topping tidak tersedia.');
            }
        } catch(Throwable $e) { flash('error',$e->getMessage()); redirect(APP_URL.'/index.php?r=admin/menu&tab=produk'); }
         $id=!empty($_POST['id'])?(int)$_POST['id']:null;
        $existing=$id?$m->byId($id):null;
        // Satuan jual tidak lagi diinput admin; pertahankan data produk lama.
        $d['satuan']=$existing['satuan']??'';
        if(($id && !$existing)||trim((string)($d['nama_produk']??''))===''||!is_numeric($d['harga']??null)||(float)$d['harga']<0||!is_finite((float)$d['harga'])||$d['stok_awal']<0){flash('error','Data produk tidak valid.');redirect(APP_URL.'/index.php?r=admin/menu&tab=produk');}
        $contentLength=(int)($_SERVER['CONTENT_LENGTH']??0);
        $postMax=ini_bytes((string)ini_get('post_max_size'));
        if($contentLength>0 && $postMax>0 && $contentLength>$postMax && empty($_FILES['foto'])){
            flash('error',
            'Upload tidak diproses karena total data form melebihi batas post_max_size server. Kecilkan foto atau naikkan post_max_size di PHP.');
            redirect(APP_URL.'/index.php?r=admin/menu');
        }
        $uploadProvided=isset($_FILES['foto']) && (($_FILES['foto']['error']??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_NO_FILE || !empty($_FILES['foto']['name']));
        if($uploadProvided){
            $file=$_FILES['foto'];
            $uploadError=(int)($file['error']??UPLOAD_ERR_NO_FILE);
            if($uploadError!==UPLOAD_ERR_OK){
                flash('error',
                upload_error_message($uploadError));
                redirect(APP_URL.'/index.php?r=admin/menu');
            }
            if(!is_uploaded_file($file['tmp_name']??'')){
                flash('error',
                'File foto tidak dikenali sebagai upload yang valid. Silakan pilih ulang foto.');
                redirect(APP_URL.'/index.php?r=admin/menu');
            }
            if((int)($file['size']??0)>MAX_IMAGE_UPLOAD_BYTES){
                flash('error',
                'Ukuran foto maksimal 6 MB.');
                redirect(APP_URL.'/index.php?r=admin/menu');
            }
            $mime=uploaded_image_mime($file);
            $allowed=['image/jpeg'=>'jpg',
            'image/png'=>'png',
            'image/webp'=>'webp'];
            if(!isset($allowed[$mime])){
                flash('error',
                'Format foto harus JPG, PNG, atau WEBP. Pastikan file benar-benar gambar.');
                redirect(APP_URL.'/index.php?r=admin/menu');
            }
            $dir=BASE_PATH.'/public/assets/uploads/menu';
            if(!is_dir($dir) && !mkdir($dir,
            0755,
            true) && !is_dir($dir)){
                flash('error',
                'Folder penyimpanan foto produk tidak dapat dibuat oleh server.');
                redirect(APP_URL.'/index.php?r=admin/menu');
            }
            if(!is_writable($dir)){
                flash('error',
                'Folder penyimpanan foto produk tidak dapat ditulis server. Periksa permission folder uploads/menu.');
                redirect(APP_URL.'/index.php?r=admin/menu');
            }
            $name='menu-'.bin2hex(random_bytes(8)).'.'.$allowed[$mime];
            if(!move_uploaded_file($file['tmp_name'],
            $dir.'/'.$name)){
                flash('error',
                'Foto produk gagal disimpan ke server. Periksa permission folder uploads/menu.');
                redirect(APP_URL.'/index.php?r=admin/menu');
            }
            $d['foto']='assets/uploads/menu/'.$name;
        }  else {
            $d['foto']=isset($_POST['hapus_foto']) && $_POST['hapus_foto']==='1' ? null : ($existing['foto']??null);
        }
        $db=Database::connection();
        try {
            $db->beginTransaction();
            $id=$m->save($d,
            $id);
            $m->syncToppings($id,
            $d['punya_topping'] && is_array($_POST['topping_ids']??null)?$_POST['topping_ids']:[]);
            $db->commit();
            flash('success',
            'Produk berhasil disimpan.');
        }  catch(Throwable $e) {
            if($db->inTransaction())$db->rollBack();
            if(isset($name,$dir))@unlink($dir.'/'.$name);
            flash('error',
            'Produk gagal disimpan. Periksa data produk dan koneksi database.');
        }
        redirect(APP_URL.'/index.php?r=admin/menu');
    }
    public function deleteMenu(): void {
        $this->guard();
        verify_csrf();
        $id=(int)($_POST['id']??0);
        if($id>0){
            (new MenuModel())->setActive($id,
            0);
            flash('success',
            'Produk berhasil diarsipkan. Produk tidak tampil di katalog pelanggan.');
        }
        redirect(APP_URL.'/index.php?r=admin/menu');
    }
    public function hardDeleteMenu(): void {
        $this->guard();
        verify_csrf();
        $id=(int)($_POST['id']??0);
        try {
            if($id>0){
                $m=new MenuModel();
                $product=$m->byId($id);
                if(!$product) throw new RuntimeException('Produk tidak ditemukan.');
                $m->deletePermanently($id);
                // Foto dipertahankan; database lama dapat memiliki referensi foto yang sama.
                flash('success',
                'Produk berhasil dihapus permanen.');
            }
        }  catch(Throwable $e) {
            flash('error',
            $e->getMessage());
        }
        redirect(APP_URL.'/index.php?r=admin/menu');
    }
    public function restoreMenu(): void {
        $this->guard();
        verify_csrf();
        $id=(int)($_POST['id']??0);
        if($id>0){
            (new MenuModel())->setActive($id,
            1);
            flash('success',
            'Produk diaktifkan kembali.');
        }
        redirect(APP_URL.'/index.php?r=admin/menu');
    }
    public function saveCategory(): void {
        $this->guard(); verify_csrf();
        try { $name=AdminFormRules::text($_POST['nama']??'',100,true);
            $id=array_key_exists('id',$_POST)?AdminFormRules::integer($_POST['id'],1):null;
            (new MenuModel())->saveCategory($name,$id);
            flash('success','Kategori berhasil disimpan.'); } catch(Throwable $e) { flash('error','Data tidak dapat disimpan. Periksa nama atau nilai input.'); }
        redirect(APP_URL.'/index.php?r=admin/menu&tab=master');
    }
    public function deleteCategory(): void {
        $this->guard();
        verify_csrf();
        $id=(int)($_POST['id']??0);
        try {
            if($id>0) (new MenuModel())->deleteCategory($id);
            flash('success',
            'Kategori dihapus.');
        }  catch(Throwable $e){
            flash('error',
            'Kategori tidak dapat dihapus karena masih dipakai produk.');
        }
        redirect(APP_URL.'/index.php?r=admin/menu&tab=master');
    }
    public function saveTopping(): void {
        $this->guard(); verify_csrf();
        try { $name=AdminFormRules::text($_POST['nama']??'',100,true);
            $id=array_key_exists('id',$_POST)?AdminFormRules::integer($_POST['id'],1):null;
            $price=AdminFormRules::decimal($_POST['harga_tambahan']??'',10,2);
            (new MenuModel())->saveTopping($name,$price,$id);
            flash('success','Topping berhasil disimpan.'); } catch(Throwable $e) { flash('error','Data tidak dapat disimpan. Periksa nama atau nilai input.'); }
        redirect(APP_URL.'/index.php?r=admin/menu&tab=master');
    }
    public function deleteTopping(): void {
        $this->guard();
        verify_csrf();
        $id=(int)($_POST['id']??0);
        try {
            if($id>0) (new MenuModel())->deleteTopping($id);
            flash('success',
            'Topping dihapus.');
        }  catch(Throwable $e){
            flash('error',
            'Topping masih digunakan oleh produk.');
        }
        redirect(APP_URL.'/index.php?r=admin/menu&tab=master');
    }
    public function saveRecipe(): void {
        $this->guard();
        verify_csrf();
        $menuId=(int)($_POST['menu_id']??0);
        if($menuId<1){
            flash('error',
            'Pilih produk terlebih dahulu.');
            redirect(APP_URL.'/index.php?r=admin/menu&tab=resep');
        }
        try {
            $rows=AdminFormRules::recipeRows($_POST['bahan_baku_id']??[],$_POST['jumlah']??[],$_POST['keterangan']??[],$_POST['satuan_resep']??[]);
            if (!$rows && empty($_POST['clear_recipe'])) throw new RuntimeException('Isi minimal satu bahan atau pilih hapus seluruh resep.');
            if ($rows && !empty($_POST['clear_recipe'])) throw new RuntimeException('Kosongkan semua baris sebelum menghapus resep.');
            (new RecipeModel())->save($menuId,
            $rows);
            flash('success',
            'Resep produk disimpan. Bahan baku otomatis dipotong saat pesanan berhasil dibuat dan dipulihkan jika dibatalkan.');
            redirect(APP_URL.'/index.php?r=admin/menu&tab=resep');
        }  catch(Throwable $e) {
            flash('error',
            'Resep gagal disimpan: '.$e->getMessage());
        }
        redirect(APP_URL.'/index.php?r=admin/menu&tab=resep&resep='.$menuId);
    }
    public function saveBahan(): void {
        $this->guard();
        verify_csrf();
        $this->ensureInventoryTables();
        try {
            $nama=AdminFormRules::text($_POST['nama_bahan']??'',150,true);
            $unit=AdminFormRules::unit($_POST['satuan']??'');
            $stok=AdminFormRules::decimal($_POST['stok']??'',9,3);
            $expiry=AdminFormRules::date($_POST['tanggal_kadaluarsa']??null);
            $mode=(string)($_POST['initial_mode']??'purchase');
            if (!in_array($mode,['opening','purchase'],true)) throw new RuntimeException('Sumber stok tidak valid.');
            $total=$mode==='purchase'?AdminFormRules::decimal($_POST['harga_total']??'',10,2):0.0;
            if ($mode==='purchase' && $stok<=0) throw new RuntimeException('Jumlah pembelian harus lebih dari nol. Pilih saldo awal untuk bahan tanpa stok.');
            (new InventoryModel())->createBahan([
                'initial_mode'=>$mode,'nama_bahan'=>$nama,'satuan'=>$unit,
                'stok'=>$stok,'tanggal_kadaluarsa'=>$expiry,'harga_total'=>$total,
                'stok_minimum'=>($_POST['stok_minimum']??'')===''?null:AdminFormRules::decimal($_POST['stok_minimum'],9,3),
            ], (string)($_SESSION['username']??'admin'));
            flash('success','Bahan baku berhasil ditambahkan.');
        } catch(Throwable $e) {
            flash('error',$e->getMessage() ?: 'Gagal menyimpan bahan baku.');
        }
        redirect(APP_URL.'/index.php?r=admin/menu&tab=bahan');
    }
    public function deleteBahan(): void {
        $this->guard();
        verify_csrf();
        $this->ensureInventoryTables();
        $id=(int)($_POST['id']??0);
        if($id<1){
            flash('error',
            'Bahan baku tidak ditemukan.');
            redirect(APP_URL.'/index.php?r=admin/menu&tab=bahan');
        }
        try{
            (new InventoryModel())->deleteBahan($id);
            flash('success',
            'Bahan baku berhasil dihapus.');
        } catch(Throwable $e){
            flash('error',
            $e->getMessage() ?: 'Gagal menghapus bahan baku.');
        }
        redirect(APP_URL.'/index.php?r=admin/menu&tab=bahan&bahan_view='.rawurlencode((string)($_POST['return_view']??'arsip')));
    }
    public function addBahanStock(): void {
        $this->guard();
        verify_csrf();
        $this->ensureInventoryTables();
        $bahanId=(int)($_POST['bahan_baku_id']??0);
        $tanggal=(string)($_POST['tanggal']??date('Y-m-d'));
        $keterangan=trim((string)($_POST['keterangan']??''));
        $returnTab=(string)($_POST['return_tab']??'bahan');
        if(!in_array($returnTab,['bahan','stok','resep'],true))$returnTab='bahan';
        try{
            $inventory=new InventoryModel();
            $mode=(string)($_POST['mode']??'purchase');
            if ($bahanId<1) throw new RuntimeException('Pilih bahan baku.');
            $updateMinimum=$mode==='minimum'||!empty($_POST['apply_minimum']);
            $minimum=null;
            if ($updateMinimum) {
                if (!array_key_exists('stok_minimum',$_POST)) throw new RuntimeException('Isi batas minimum atau kosongkan untuk menonaktifkan.');
                $minimum=$_POST['stok_minimum']===''?null:AdminFormRules::decimal($_POST['stok_minimum'],9,3);
            }
            if ($mode==='minimum') {
                $inventory->setBahanMinimum($bahanId,$minimum);
                flash('success','Batas minimum disimpan tanpa mengubah saldo stok atau keuangan.');
                redirect(APP_URL.'/index.php?r=admin/menu&tab='.$returnTab);
            }
            $jumlah=AdminFormRules::decimal($_POST['jumlah']??'',9,3,true);
            $keterangan=AdminFormRules::text($keterangan,180);
            if($mode==='purchase'){
                $total=AdminFormRules::decimal($_POST['harga_total']??'',10,2);
                $date=DateTimeImmutable::createFromFormat('!Y-m-d',$tanggal);
                if(!$date || $date->format('Y-m-d')!==$tanggal) throw new RuntimeException('Tanggal pembelian tidak valid.');
                $id=$inventory->recordPurchase($bahanId,$jumlah,$tanggal,$keterangan,(string)($_SESSION['username']??'admin'),$total,AdminFormRules::date($_POST['lot_expiry']??null),$updateMinimum,$minimum);
                flash('success','Pembelian #'.$id.' tercatat; stok dan pengeluaran diperbarui.');
            } elseif(in_array($mode,['add','subtract','discard'],true)) {
                $inventory->adjustBahan($bahanId,$jumlah,$mode,$keterangan,AdminFormRules::date($_POST['lot_expiry']??null),$updateMinimum,$minimum);
                flash('success','Stok bahan diperbarui tanpa mencatat pengeluaran.');
            } else throw new RuntimeException('Jenis perubahan stok tidak valid.');
            if($updateMinimum) flash('success','Stok dan batas minimum bahan berhasil disimpan.');
        } catch(Throwable $e){
            flash('error',
            'Perubahan stok gagal: '.$e->getMessage());
        }
        redirect(APP_URL.'/index.php?r=admin/menu&tab='.$returnTab);
    }
    public function cancelPurchase(): void {
        $this->guard();
        verify_csrf();
        $this->ensureInventoryTables();
        $id=(int)($_POST['id']??0);
        if($id<1){
            flash('error',
            'Pembelian tidak ditemukan.');
            redirect(APP_URL.'/index.php?r=admin/menu&tab=bahan');
        }
        try{
            (new InventoryModel())->cancelPurchase($id,
            (string)($_SESSION['username']??'admin'));
            flash('success',
            'Pembelian dibatalkan. Stok bahan dikembalikan dan pengeluaran dihapus.');
        } catch(Throwable $e){
            flash('error',
            'Pembelian tidak dapat dibatalkan: '.$e->getMessage());
        }
        redirect(APP_URL.'/index.php?r=admin/menu&tab=bahan');
    }
    public function archiveBahan(): void {
        $this->guard(); verify_csrf(); $id=(int)($_POST['id']??0);
        try { if($id<1) throw new RuntimeException('Bahan tidak ditemukan.'); (new InventoryModel())->archiveBahan($id); flash('success','Bahan dipindahkan ke Arsip. Riwayat dan saldo tetap disimpan.'); }
        catch(Throwable $e){ flash('error',$e->getMessage() ?: 'Bahan gagal diarsipkan.'); }
        redirect(APP_URL.'/index.php?r=admin/menu&tab=bahan&bahan_view='.rawurlencode((string)($_POST['return_view']??'aktif')));
    }
    public function restoreBahan(): void {
        $this->guard(); verify_csrf(); $id=(int)($_POST['id']??0);
        try { if($id<1) throw new RuntimeException('Bahan tidak ditemukan.'); (new InventoryModel())->restoreBahan($id); flash('success','Bahan berhasil dipulihkan.'); }
        catch(Throwable $e){ flash('error',$e->getMessage() ?: 'Bahan gagal dipulihkan.'); }
        redirect(APP_URL.'/index.php?r=admin/menu&tab=bahan&bahan_view=arsip');
    }
    public function discardExpiredBahan(): void {
        $this->guard(); verify_csrf(); $id=(int)($_POST['id']??0);
        try { if($id<1) throw new RuntimeException('Bahan tidak ditemukan.'); $qty=(new InventoryModel())->discardExpiredBahan($id); flash('success','Stok EXP sebanyak '.rtrim(rtrim(number_format($qty,3,'.',''),'0'),'.').' berhasil dihapus. Riwayat tetap tersimpan.'); }
        catch(Throwable $e){ flash('error',$e->getMessage() ?: 'Stok EXP gagal dihapus.'); }
        redirect(APP_URL.'/index.php?r=admin/menu&tab=bahan&bahan_view=exp');
    }

    public function adjustStock(): void {
        $this->guard();
        verify_csrf();
        try{
            $id=filter_var($_POST['stock_id']??null,FILTER_VALIDATE_INT);
            $amount=filter_var($_POST['amount']??null,FILTER_VALIDATE_INT);
            $minimum=filter_var($_POST['minimum']??null,FILTER_VALIDATE_INT);
            $mode=(string)($_POST['mode']??'');
            if(!$id || $amount===false || $minimum===false || $minimum<0 || $amount<0 || !in_array($mode,['MASUK','KELUAR','MINIMUM','REFERENCE'],true) || (in_array($mode,['MASUK','KELUAR'],true) && $amount===0)) throw new RuntimeException('Data perubahan stok tidak valid.');
            (new InventoryModel())->adjustProduct($id,$amount,$mode,$minimum,trim((string)($_POST['note']??'')));
            flash('success',
            'Acuan dan batas minimum produk berhasil disimpan.');
        } catch(Throwable $e){
            flash('error',
            $e->getMessage());
        }
redirect(APP_URL.'/index.php?r=admin/menu&tab=stok');
    }
    public function saveVoucher(): void {
        $this->guard();
        verify_csrf();
        try {
            (new VoucherModel())->save($_POST,
            !empty($_POST['id'])?(int)$_POST['id']:null);
            flash('success',
            'Voucher disimpan.');
        }  catch(Throwable $e) {
            flash('error',
            'Voucher gagal disimpan: '.$e->getMessage());
        }
        redirect(APP_URL.'/index.php?r=admin/menu&tab=voucher');
    }
    public function deleteVoucher(): void {
        $this->guard();
        verify_csrf();
        $id=(int)($_POST['id']??0);
        try { if($id>0) (new VoucherModel())->delete($id); flash('success','Voucher dinonaktifkan; riwayat pemakaian dipertahankan.'); } catch(Throwable $e) { flash('error','Voucher gagal dinonaktifkan.'); }
        redirect(APP_URL.'/index.php?r=admin/menu&tab=voucher');
    }
}
