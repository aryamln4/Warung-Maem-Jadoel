<?php
if (PHP_SAPI !== 'cli') exit;
error_reporting(E_ALL);
ini_set('display_errors', '1');
require_once dirname(__DIR__).'/model/StoreLocationRules.php';
define('BASE_PATH', dirname(__DIR__));
define('APP_URL', 'http://127.0.0.1:8765');
function e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function icon($name, $attrs=[]): string { return '<span class="fixture-icon" aria-hidden="true">'.e($name).'</span>'; }
function asset_version($path): string { return 'test'; }
function csrf_field(): string { return '<input type="hidden" name="_csrf" value="test">'; }
function flash($key, $default=null) { return null; }
function rupiah($value): string { return 'Rp '.number_format((float)$value, 0, ',', '.'); }
class ShippingModel { public function settings(): array { return ['nama_toko'=>'Warung Maem Jadoel','alamat'=>'Depok','jam_buka'=>'10.00–17.00']; } }
$_SESSION=[];
$_GET=['r'=>'info/reviews','page'=>'1'];
$totalReviews=13;
$totalPages=2;
$page=1;
$averageRating=4.8;
$reviews=[];
for($i=1;$i<=12;$i++) $reviews[]=['rating'=>($i%5)+1,'komentar'=>'Contoh ulasan pelanggan nomor '.$i,'nama'=>'Pelanggan '.$i,'created_at'=>'2026-12-15 10:00:00'];
$title='Ulasan Pelanggan';
require BASE_PATH.'/view/review/public.php';
