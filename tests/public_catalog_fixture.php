<?php
if(PHP_SAPI!=='cli') exit;
error_reporting(E_ALL); ini_set('display_errors','1');
require dirname(__DIR__).'/model/StoreLocationRules.php';
define('BASE_PATH',dirname(__DIR__));define('APP_URL','http://127.0.0.1:8765');
function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}function csrf_field(){return '<input type="hidden" name="_csrf" value="test">';}function icon($s){return '<span></span>';}function asset_version($s){return 'test';}function flash($s){return null;}function rupiah($v){return 'Rp '.number_format($v,0,',','.');}
class ShippingModel{function settings(){ $week=array_fill(1,7,['status'=>'open','open'=>'09:00','close'=>'17:00']);$week[6]=$week[7]=['status'=>'closed','open'=>'','close'=>''];return ['nama_toko'=>'Toko Uji Baru','alamat'=>'Alamat Uji Baru','jam_buka'=>'09.00 - 17.00','ongkir_dasar'=>10000,'maps_url'=>'https://maps.app.goo.gl/test123','foto_toko'=>'assets/images/store/'.str_repeat('a',32).'.jpg','jadwal_json'=>json_encode($week)];}}
class MenuModel{function featured(){return $this->allActive();} function allActive(){return [['id'=>1,'nama_produk'=>'Mie Uji','kategori'=>'Makanan','harga'=>10000,'foto'=>'','deskripsi'=>'Menu uji','stok'=>10,'punya_level_pedas'=>1,'punya_topping'=>1],['id'=>2,'nama_produk'=>'Es Teh','kategori'=>'Minuman','harga'=>5000,'foto'=>'','deskripsi'=>'Minuman uji','stok'=>0,'punya_level_pedas'=>0,'punya_topping'=>0]];}function toppingsGrouped(){return [1=>[['id'=>1,'nama'=>'Telur','harga_tambahan'=>2000]]];}}class ReviewController{function publicList(){return [];}}class VoucherModel{function activeList($n){return [];}}
class ChatModel{function unreadForAdmin(){return 0;}function unreadForCustomer($id){return 0;}}class AuthModel{function findCustomer($id){return ['nama'=>'Pelanggan Uji','username'=>'uji','no_hp'=>'0812345'];}}class CartModel{function count($id){return 1;}}
$storeSettings=(new ShippingModel())->settings();$_SESSION=[];if(($_GET['role']??'')==='customer') $_SESSION=['customer_id'=>1];if(($_GET['role']??'')==='admin') $_SESSION=['admin_id'=>1];
switch($_GET['r']??'landing'){
case 'admin/store-settings': $_SESSION=['admin_id'=>1,'username'=>'Admin Uji']; require BASE_PATH.'/view/admin/store-settings.php';break;
case 'customer/address': $_SESSION=['customer_id'=>1];$addresses=[];require BASE_PATH.'/view/customer/address.php';break;
case 'order/checkout': $_SESSION=['customer_id'=>1]; $checkoutMode=true;$deliveryType='DINE_IN';$deliveryLink='';$deliveryName='Pelanggan Uji';$deliveryPhone='0812345';$checkout=['items'=>[['menu_id'=>1]],'total'=>15000];$tables=[['id'=>1,'nomor_meja'=>'1']];$estimate=10000;$ongkir=0;$potongan=0;$grandTotal=15000;$voucher=null;
 (new class {public $orders;public function __construct(){$this->orders=new class{function groupItems($items){return [['foto'=>'','nama_produk'=>'Mie','qty'=>1,'subtotal'=>15000]];}};}function show($vars){extract($vars);require BASE_PATH.'/view/order/checkout.php';}})->show(get_defined_vars());break;
case 'public/menu': require BASE_PATH.'/view/public/menu.php';break;
case 'auth/reset': $awaitingEmail=true; require BASE_PATH.'/view/auth/reset.php';break;
case 'landing': require BASE_PATH.'/view/landing.php';break;
default: require BASE_PATH.'/view/info/content.php';
}
