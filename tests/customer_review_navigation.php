<?php
if (PHP_SAPI !== 'cli') exit;
error_reporting(E_ALL);
ini_set('display_errors', '1');
require_once dirname(__DIR__).'/model/StoreLocationRules.php';
ob_start();
require __DIR__.'/catalog_fixture.php';
$html = ob_get_clean();
function customer_nav_check(bool $ok, string $name): void {
    if (!$ok) throw new RuntimeException('FAIL '.$name);
    echo "PASS {$name}\n";
}
customer_nav_check(preg_match_all('~href="[^"]*index\.php\?r=review/mine"~', $html) >= 2, 'review history link exists in desktop and mobile customer navigation');
customer_nav_check(str_contains($html, '<span>Ulasan</span>'), 'customer bottom navigation includes Ulasan label');
customer_nav_check(str_contains($html, '<span>Menu</span>') && str_contains($html, '<span>Pesanan</span>') && str_contains($html, '<span>Chat</span>') && str_contains($html, '<span>Lokasi</span>'), 'existing customer navigation items are preserved');
