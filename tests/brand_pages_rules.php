<?php
if (PHP_SAPI !== 'cli') exit;
error_reporting(E_ALL);
ini_set('display_errors', '1');

function brand_page_check(bool $ok, string $name): void {
    if (!$ok) throw new RuntimeException('FAIL '.$name);
    echo "PASS {$name}\n";
}

$fixture = __DIR__.'/brand_pages_fixture.php';
$render = static function (string $route) use ($fixture): string {
    $command = escapeshellarg(PHP_BINARY).' '.escapeshellarg($fixture).' '.escapeshellarg($route);
    $output = shell_exec($command);
    if (!is_string($output)) throw new RuntimeException('Gagal merender fixture '.$route);
    return $output;
};

$promo = $render('info/promo');
$about = $render('info/about');

brand_page_check(str_contains($promo, 'Promo &amp; Voucher'), 'Promo has a dedicated page title');
brand_page_check(str_contains($promo, 'HEMAT10') && str_contains($promo, 'Diskon 10%'), 'Promo page renders active voucher data');
brand_page_check(str_contains($promo, 'r=public/menu'), 'Promo page links to existing full catalogue');
brand_page_check(str_contains($about, 'Tentang Warung Maem Jadoel'), 'About has a dedicated page title');
brand_page_check(str_contains($about, 'Dine-in') && str_contains($about, 'Takeaway') && str_contains($about, 'Delivery'), 'About page explains the three service types');
brand_page_check(str_contains($about, 'r=public/menu') && str_contains($about, 'r=info/promo'), 'About page links to catalogue and promo');
brand_page_check(str_contains($promo, 'wmj-reference-footer') && str_contains($about, 'wmj-reference-footer'), 'Both pages retain the shared public footer');
