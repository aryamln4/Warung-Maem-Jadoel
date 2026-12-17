<?php
if (PHP_SAPI !== 'cli') exit;
error_reporting(E_ALL);
ini_set('display_errors', '1');
define('BASE_PATH', dirname(__DIR__));
define('APP_URL', 'https://example.test');
require BASE_PATH.'/model/StoreLocationRules.php';
function image_check(bool $ok, string $name): void {
    if (!$ok) throw new RuntimeException('FAIL '.$name);
    echo "PASS {$name}\n";
}
$menuFile = 'menu-ac4da5aa9bca10a4.jpg';
$storeFile = 'b3966a68eb167652474111e50ce53e51.jpg';
$menuPath = 'assets/uploads/menu/'.$menuFile;
$menuUrl = APP_URL.'/'.$menuPath;
image_check(StoreLocationRules::imageUrl($menuPath) === $menuUrl, 'canonical product image path');
image_check(StoreLocationRules::imageUrl('public/'.$menuPath) === $menuUrl, 'public/assets legacy product path');
image_check(StoreLocationRules::imageUrl('public_html/'.$menuPath) === $menuUrl, 'public_html legacy product path');
image_check(StoreLocationRules::imageUrl('uploads/menu/'.$menuFile) === $menuUrl, 'uploads/menu legacy product path');
image_check(StoreLocationRules::imageUrl('menu/'.$menuFile) === $menuUrl, 'menu legacy product path');
image_check(StoreLocationRules::imageUrl($menuFile) === $menuUrl, 'bare product filename resolves only from allowed asset folders');
image_check(StoreLocationRules::imageUrl('assets/images/store/'.$storeFile) === APP_URL.'/assets/images/store/'.$storeFile, 'store image path');
image_check(StoreLocationRules::photo(['foto_toko'=>'assets/images/store/'.$storeFile]) === 'assets/images/store/'.$storeFile, 'store image whitelist');
image_check(StoreLocationRules::photo(['foto_toko'=>'assets/images/store/store-old.jpeg']) === 'assets/images/store/store-old.jpeg', 'legacy JPEG store extension accepted');
image_check(StoreLocationRules::imageUrl('../secret.jpg') === '', 'path traversal rejected');
image_check(StoreLocationRules::imageUrl('https://evil.example/assets/uploads/menu/'.$menuFile) === '', 'external image host rejected');

image_check(StoreLocationRules::imageUrl('assets/uploads/menu/menu-file-tidak-ada.jpg') === '', 'missing product photo does not generate a broken image URL');
