<?php
if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }
error_reporting(E_ALL); ini_set('display_errors','1');
require_once dirname(__DIR__).'/model/StoreLocationRules.php';
define('BASE_PATH',dirname(__DIR__));define('APP_URL','http://127.0.0.1:8765');
function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}function csrf_field(){return '<input type="hidden" name="_csrf" value="test">';}function icon($s){return '<span></span>';}function asset_version($s){return 'test';}function flash($s){return null;}function rupiah($v){return 'Rp '.number_format($v,0,',','.');}class ChatModel{function unreadForAdmin(){return 0;}}
$_SESSION=['admin_id'=>1,'username'=>'Admin Test'];
$menus=[['id'=>1,'nama_produk'=>'Mie Test','kategori'=>'Makanan','kategori_id'=>1,'harga'=>10000,'deskripsi'=>'Test','foto'=>'','punya_topping'=>1,'punya_level_pedas'=>1,'status_aktif'=>1],['id'=>2,'nama_produk'=>'Teh Test','kategori'=>'Makanan','kategori_id'=>1,'harga'=>5000,'deskripsi'=>'','foto'=>'','punya_topping'=>0,'punya_level_pedas'=>0,'status_aktif'=>1]];$cats=[['id'=>1,'nama'=>'Makanan']];$tops=[['id'=>1,'nama'=>'Telur','harga_tambahan'=>3000]];
$editMenu=isset($_GET['edit'])?$menus[(int)$_GET['edit']-1]:null;$menuToppingIds=$editMenu?[1]:[];$recipeSummary=[];$recipeRows=[];$ingredients=[];$recipeMenuId=0;$recipeMenu=null;
if (isset($_GET['resep'])) {
 $recipeMenuId=1;$recipeMenu=$menus[0];
 $ingredients=array_map(static fn($i,$u)=>['id'=>$i+1,'nama_bahan'=>'Bahan '.($i+1),'satuan'=>$u],array_keys(['gram','kg','ml','liter','butir','pcs']),['gram','kg','ml','liter','butir','pcs']);
 $recipeRows=[['bahan_baku_id'=>2,'jumlah'=>0.125,'satuan'=>'kg','keterangan'=>'']];
}
$vouchers=[['id'=>1,'kode'=>'TEST','deskripsi'=>'','tipe'=>'NOMINAL','nilai'=>1000,'min_belanja'=>0,'maks_potongan'=>null,'kuota_total'=>0,'kuota_per_pelanggan'=>1,'terpakai'=>0,'tanggal_mulai'=>null,'tanggal_selesai'=>null,'status_aktif'=>1]];$editVoucher=isset($_GET['edit_voucher'])?$vouchers[0]:null;
$items=[['id'=>1,'nama_produk'=>'Mie Test','satuan'=>'porsi','jumlah_stok'=>20,'stok_minimum'=>5,'status_aktif'=>1]];$criticalCount=0;
$bahan=[['id'=>1,'kode_produk'=>'BB1','nama_bahan'=>'Tepung','tanggal_kadaluarsa'=>null,'stok'=>5,'satuan'=>'kg','harga'=>12000],['id'=>2,'kode_produk'=>'BB2','nama_bahan'=>'Saus','tanggal_kadaluarsa'=>'2020-01-01','stok'=>2,'satuan'=>'liter','harga'=>5000]];$bahan[0]['usable']=5;$bahan[0]['expired']=0;$bahan[1]['usable']=0;$bahan[1]['expired']=2;$lots=[['id'=>1,'nama_bahan'=>'Tepung','satuan'=>'kg','sumber'=>'SALDO_AWAL','sisa'=>5,'kedaluwarsa'=>null],['id'=>2,'nama_bahan'=>'Saus','satuan'=>'liter','sumber'=>'SALDO_AWAL','sisa'=>2,'kedaluwarsa'=>'2020-01-01']];$bahanPurchases=[];
switch($_GET['r']??'admin/menu') {
case 'admin/customers':
 $customers=[];$reviews=[];$stats=['jumlah'=>0,'rata'=>0];$search='';$status='';$rating=0;
 require BASE_PATH.'/view/admin/customers.php';break;
case 'admin/operations':
 $tab=$_GET['tab']??'pengeluaran';$from='2026-12-01';$to='2026-12-13';$tables=[];
 require BASE_PATH.'/view/admin/operations.php';break;
default:require BASE_PATH.'/view/admin/menu.php';
}
