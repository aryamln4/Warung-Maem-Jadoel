<?php
if (PHP_SAPI !== 'cli') exit;
error_reporting(E_ALL);
ini_set('display_errors', '1');
require_once dirname(__DIR__).'/model/StoreLocationRules.php';
define('BASE_PATH', dirname(__DIR__));
define('APP_URL', 'https://example.test');
function e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function icon($name, $attrs = []): string { return '<span class="fixture-icon" aria-hidden="true">'.e($name).'</span>'; }
function asset_version($path): string { return 'fixture'; }
function csrf_field(): string { return '<input type="hidden" name="_csrf" value="fixture">'; }
function flash($key, $default = null) { return null; }
function rupiah($value): string { return 'Rp '.number_format((float)$value, 0, ',', '.'); }
class ShippingModel {
    public function settings(): array {
        return [
            'nama_toko'=>'Warung Maem Jadoel',
            'alamat'=>'Alamat toko contoh, Depok',
            'maps_url'=>'https://maps.app.goo.gl/example',
            'foto_toko'=>'',
            'jam_buka'=>'10.00–21.00',
            'jadwal_json'=>json_encode([
                1=>['status'=>'open','open'=>'10:00','close'=>'21:00'],
                2=>['status'=>'open','open'=>'10:00','close'=>'21:00'],
                3=>['status'=>'open','open'=>'10:00','close'=>'21:00'],
                4=>['status'=>'open','open'=>'10:00','close'=>'21:00'],
                5=>['status'=>'open','open'=>'10:00','close'=>'21:00'],
                6=>['status'=>'open','open'=>'10:00','close'=>'21:00'],
                7=>['status'=>'open','open'=>'10:00','close'=>'21:00'],
            ]),
        ];
    }
}
class VoucherModel {
    public function activeList(int $limit = 6): array {
        return [[
            'id'=>1,'kode'=>'HEMAT10','deskripsi'=>'Potongan untuk pesanan sesuai ketentuan voucher.',
            'tipe'=>'PERSEN','nilai'=>10,'min_belanja'=>50000,'maks_potongan'=>15000,
            'kuota_total'=>100,'tanggal_mulai'=>date('Y-m-d'),'tanggal_selesai'=>date('Y-m-d', strtotime('+10 days'))
        ]];
    }
}
class BlogModel {
    public function published(): array { return []; }
    public function findBySlug(string $slug): ?array { return null; }
}
$_SESSION = [];
$_GET = ['r' => $argv[1] ?? 'info/promo'];
ob_start();
require BASE_PATH.'/view/info/content.php';
$html = ob_get_clean();
echo $html;
