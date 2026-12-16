<?php
if (PHP_SAPI !== 'cli') exit;
ob_start();
require __DIR__.'/public_review_view_fixture.php';
$html=ob_get_clean();
function review_page_check(bool $ok,string $name): void { if(!$ok) throw new RuntimeException('FAIL '.$name); echo "PASS {$name}\n"; }
review_page_check(str_contains($html,'Ulasan pelanggan.'),'public reviews page title rendered');
review_page_check(str_contains($html,'Contoh ulasan pelanggan nomor 12'),'all reviews in current page rendered');
review_page_check(str_contains($html,'Halaman 1 dari 2'),'pagination rendered when review count exceeds page size');
review_page_check(str_contains($html,'r=info/reviews&amp;page=2'),'next page links to next review page');
review_page_check(str_contains($html,'r=public/menu'),'public review CTA links to catalogue');
review_page_check(str_contains($html,'r=info/reviews'),'dedicated public review route is used');
