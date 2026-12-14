<?php
if(PHP_SAPI!=='cli') exit;
error_reporting(E_ALL);ini_set('display_errors','1');
require_once dirname(__DIR__).'/model/StoreLocationRules.php';
define('BASE_PATH',dirname(__DIR__));define('APP_URL','http://127.0.0.1:8765');
function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}function csrf_field(){return '<input type="hidden" name="_csrf" value="test">';}function icon($s){return '<span></span>';}function asset_version($s){return 'test';}function flash($s){return null;}function rupiah($v){return 'Rp '.number_format($v,0,',','.');}
class ShippingModel{function settings(){return ['alamat'=>'Alamat Toko Uji','jam_buka'=>'09.00 - 17.00','batas_jarak_km'=>10];}}
class MenuModel{function featured(){return [];}function toppingsGrouped(){return [];}}
class ReviewController{function publicList(){return [];}}
class VoucherModel{function activeList($n){return [];}}
$_SESSION=[];
if(($_GET['r']??'landing')==='landing') require BASE_PATH.'/view/landing.php';
else require BASE_PATH.'/view/info/content.php';
