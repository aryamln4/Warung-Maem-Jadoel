<?php
declare(strict_types=1);
// Jalankan dari CLI: php tests/admin_bootstrap_check.php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require dirname(__DIR__).'/config/app.php';
$dependencies = [
    'AdminFormRules' => ['text','decimal','integer','date','unit','recipeRows'],
    'LotModel' => ['assertBalance','consume','add'],
    'InventoryModel' => ['createBahan','recordPurchase','adjustBahan','adjustProduct'],
    'AdminProductController' => ['saveMenu','updateBahan','addBahanStock'],
    'MenuModel' => ['deleteTopping'],
    'RecipeModel' => ['consumeForProduction'],
    'VoucherModel' => [],
    'AdminFinanceController' => [],
    'AdminStoreController' => [],
];
foreach ($dependencies as $class => $methods) {
    if (!class_exists($class, false)) throw new RuntimeException('Class tidak dimuat: '.$class);
    foreach ($methods as $method) {
        if (!method_exists($class, $method)) throw new RuntimeException('Method tidak tersedia: '.$class.'::'.$method);
    }
    echo 'PASS bootstrap '.$class.PHP_EOL;
}
if ((new ReflectionMethod('LotModel','consume'))->getNumberOfParameters() !== 4) throw new RuntimeException('Versi LotModel tidak sesuai.');
if (AdminFormRules::unit('kg') !== 'kg' || AdminFormRules::decimal('40000',10,2) !== 40000.0) throw new RuntimeException('Validasi tidak sesuai.');
echo 'PASS versi method lot dan validasi melalui bootstrap produksi'.PHP_EOL;
