<?php
if (PHP_SAPI !== 'cli') exit;
error_reporting(E_ALL);
ini_set('display_errors', '1');
$_GET = [];
$_SESSION = [];
ob_start();
require __DIR__.'/public_footer_fixture.php';
$html = ob_get_clean();
function nav_check(bool $ok, string $name): void {
    if (!$ok) throw new RuntimeException('FAIL '.$name);
    echo "PASS {$name}\n";
}
nav_check(str_contains($html, 'href="http://127.0.0.1:8765/index.php?r=public/menu">Menu</a>'), 'footer Menu opens full public catalogue');
nav_check(str_contains($html, 'href="http://127.0.0.1:8765/index.php?r=info/promo">Promo</a>'), 'footer Promo opens its own page');
nav_check(str_contains($html, 'href="http://127.0.0.1:8765/index.php?r=info/about">Tentang</a>'), 'footer Tentang opens its own page');
nav_check(!str_contains($html, 'href="http://127.0.0.1:8765/#voucher">Promo</a>') && !str_contains($html, 'href="http://127.0.0.1:8765/#tentang">Tentang</a>'), 'footer Promo and Tentang no longer point to landing sections');
nav_check(str_contains($html, 'href="http://127.0.0.1:8765/index.php?r=info/reviews">Ulasan pelanggan</a>'), 'footer reviews opens dedicated public review page');
nav_check(str_contains($html, 'data-public-menu-toggle') && str_contains($html, 'aria-controls="publicMobileNav"'), 'public hamburger has accessible control attributes');
$drawerStart = strpos($html, '<nav class="customer-mobile-nav ec-mobile-drawer" id="publicMobileNav"');
$drawerEnd = $drawerStart === false ? false : strpos($html, '</nav>', $drawerStart);
$drawer = ($drawerStart !== false && $drawerEnd !== false) ? substr($html, $drawerStart, $drawerEnd - $drawerStart) : '';
nav_check($drawer !== '' && str_contains($drawer, 'public-mobile-account-actions'), 'mobile drawer has a separate account-action section');
$loginAction = strpos($drawer, 'data-modal-open="#loginModal"');
$registerAction = strpos($drawer, 'data-modal-open="#registerModal"');
$firstNavigationLink = strpos($drawer, 'href="http://127.0.0.1:8765/#beranda"');
nav_check($loginAction !== false && $registerAction !== false && $firstNavigationLink !== false && $loginAction < $firstNavigationLink && $registerAction < $firstNavigationLink, 'Masuk and Daftar buttons appear above the landing navigation links');
nav_check(str_contains($drawer, 'ec-btn-light') && str_contains($drawer, 'ec-btn-dark'), 'Masuk and Daftar use distinct desktop button styles');
nav_check(str_contains($html, '<strong>Warung Maem Jadoel</strong>'), 'store name remains present in the public header');
$landingCss = file_get_contents(BASE_PATH.'/public/assets/css/landing-reference.css');
nav_check(str_contains($landingCss, '.public-home-header .ec-brand-copy {') && str_contains($landingCss, 'display: block !important;'), 'store name is forced visible in tablet/mobile header');
$drawerJs = file_get_contents(BASE_PATH.'/public/assets/js/app.js');
nav_check(str_contains($drawerJs, "#'+drawerId+' [data-modal-open]"), 'drawer closes when a login/register modal is opened');
nav_check(!str_contains($html, 'Detail alamat') && str_contains(file_get_contents(BASE_PATH.'/view/landing.php'), 'Buka lokasi di Google Maps'), 'landing location has no detail button and retains the Maps action');
nav_check(str_contains($html, 'href="http://127.0.0.1:8765/index.php?r=info/faq"'), 'FAQ footer link uses dedicated page');
nav_check(str_contains($html, 'href="http://127.0.0.1:8765/index.php?r=info/blog"'), 'Blog footer link uses dedicated page');
