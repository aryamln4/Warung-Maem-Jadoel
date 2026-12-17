<?php
if (PHP_SAPI!=='cli') exit;
require dirname(__DIR__).'/config/config.php';
require_once dirname(__DIR__).'/model/StoreLocationRules.php';
// Render actual view with fixture data; no connection to DB.
$_GET['r']='order/menu'; $_SESSION['customer_id']=1;
class AuthModel {function findCustomer($id){return ['nama'=>'Pelanggan Uji','username'=>'uji','total_produk_kumulatif'=>0];}}
class CartModel {function count($id){return 0;}}
class ChatModel {function unreadForCustomer($id){return 0;}}
$menus=[['id'=>1,'nama_produk'=>'Mie Test </script><script>window.injection=true</script>','kategori'=>'Makanan','kategori_id'=>1,'harga'=>10000,'deskripsi'=>'Mie pedas','foto'=>'assets/uploads/menu/menu-ac4da5aa9bca10a4.jpg','punya_topping'=>1,'punya_level_pedas'=>1,'status_aktif'=>1,'stok'=>10],['id'=>2,'nama_produk'=>'Teh Test','kategori'=>'Minuman','kategori_id'=>2,'harga'=>5000,'deskripsi'=>'Teh','foto'=>'','punya_topping'=>0,'punya_level_pedas'=>0,'status_aktif'=>1,'stok'=>10]];
$menuToppings=[1=>[['id'=>1,'nama'=>'Telur','harga_tambahan'=>3000]]];$cartItems=[];$cartCount=0;$cartSubtotal=0;$promo=null;$settings=[];
require BASE_PATH.'/view/order/menu.php';
