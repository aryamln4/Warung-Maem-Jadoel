<?php
if (PHP_SAPI !== 'cli') exit;
ob_start();
require __DIR__.'/catalog_fixture.php';
$html=ob_get_clean();
if (!preg_match('/<script type="application\/json" id="catalog-data">(.*?)<\/script>/s', $html, $match)) {
    throw new RuntimeException('Catalog JSON payload not found.');
}
$data=json_decode($match[1], true, 512, JSON_THROW_ON_ERROR);
$photo=$data['products'][0]['photo'] ?? '';
if (!str_contains($photo, '/assets/uploads/menu/menu-ac4da5aa9bca10a4.jpg')) {
    throw new RuntimeException('Product modal photo URL was not normalized: '.$photo);
}
$js=file_get_contents(dirname(__DIR__).'/public/assets/js/catalog.js');
if (!str_contains($js, 'src="${esc(activeProduct.photo)}"')) {
    throw new RuntimeException('Product modal does not use the normalized photo URL directly.');
}
echo "PASS product modal receives normalized image URL\n";
