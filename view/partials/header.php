<?php
$title = $title ?? 'Warung Maem Jadoel';
$route = $_GET['r'] ?? 'landing';
$menuReturn = filter_var($_GET['product'] ?? '', FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]) ?: 0;
$isAdminArea = str_starts_with($route,
'admin/');
$isCustomerArea = str_starts_with($route,
'order/') || str_starts_with($route,
'review/') || str_starts_with($route,
'customer/') || $route === 'chat' || str_starts_with($route,
'chat/') || $route === 'auth/profile';
$isChatThread = in_array($route,['chat/thread','admin/chat-thread'],true);
$isChatPage = $isChatThread || in_array($route,['chat','admin/chat'],true);
$isAuthPage = str_starts_with($route,
'auth/');
// Semua halaman publik memakai footer landing yang sama. Ambil pengaturan
// sebelum output HTML; halaman informasi tetap dapat dibuka jika DB tidak aktif.
$hasPublicFooter = !$isAdminArea && !$isCustomerArea && !$isAuthPage;
if ($hasPublicFooter) {
    if (!isset($storeSettings)) {
        try { $storeSettings = (new ShippingModel())->settings(); }
        catch (Throwable $e) { $storeSettings=[]; error_log('[Footer] Pengaturan toko tidak tersedia.'); }
    }
    $storeAddress=trim((string)($storeSettings['alamat']??'')) ?: 'Alamat toko belum diatur.';
    $storeHours=StoreLocationRules::hours($storeSettings);
    $storeName=trim((string)($storeSettings['nama_toko']??'')) ?: 'Warung Maem Jadoel';
    $storeSchedule=StoreLocationRules::savedSchedule($storeSettings);
    $storeMapUrl=StoreLocationRules::safeMaps($storeSettings['maps_url']??'');
}
$customerHeader = null;
if (!empty($_SESSION['customer_id']) && class_exists('AuthModel')) {
    $customerHeader = (new AuthModel())->findCustomer((int)$_SESSION['customer_id']);
}
$customerName = trim((string)($customerHeader['nama'] ?? $customerHeader['username'] ?? 'Pelanggan'));
$customerFirstName = trim(explode(' ',
$customerName)[0] ?? $customerName);
$customerInitial = strtoupper(substr($customerFirstName ?: 'P',
0,
1));
$customerProgress = (int)($customerHeader['poin_reward'] ?? 0);
$cartCount = 0;
$chatUnread = 0;
$adminChatUnread = 0;
if (!empty($_SESSION['customer_id'])) {
    $cartCount = (new CartModel())->count((int)$_SESSION['customer_id']);
    $chatUnread = (new ChatModel())->unreadForCustomer((int)$_SESSION['customer_id']);
}
if ($isAdminArea) $adminChatUnread = (new ChatModel())->unreadForAdmin();
$adminNav = [
    ['type'=>'link','route'=>'admin/dashboard','label'=>'Dashboard','icon'=>'grid'],
    ['type'=>'link','route'=>'admin/orders','label'=>'Pesanan','icon'=>'receipt'],
    ['type'=>'group','id'=>'product-stock','label'=>'Produk & Stok','icon'=>'package','items'=>[
        ['route'=>'admin/menu','tab'=>'produk','label'=>'Produk','icon'=>'package'],
        ['route'=>'admin/menu','tab'=>'stok','label'=>'Stok Produk','icon'=>'boxes'],
        ['route'=>'admin/menu','tab'=>'bahan','label'=>'Stok Bahan Baku','icon'=>'package'],
        ['route'=>'admin/menu','tab'=>'resep','label'=>'Resep Produk','icon'=>'book-open'],
        ['route'=>'admin/menu','tab'=>'master','label'=>'Kategori & Topping','icon'=>'grid'],
        ['route'=>'admin/operations','tab'=>'meja','label'=>'Nomor Meja','icon'=>'utensils'],
    ]],
    ['type'=>'group','id'=>'reward','label'=>'Reward','icon'=>'gift','items'=>[
        ['route'=>'admin/menu','tab'=>'voucher','label'=>'Voucher','icon'=>'gift'],
        ['route'=>'admin/menu','tab'=>'bonus','label'=>'Poin Bonus','icon'=>'star'],
    ]],
    ['type'=>'link','route'=>'admin/operations','tab'=>'pengeluaran','label'=>'Operasional','icon'=>'store'],
    ['type'=>'link','route'=>'admin/chat','label'=>'Chat','icon'=>'message'],
    ['type'=>'group','id'=>'customers','label'=>'Pelanggan & Ulasan','icon'=>'users','items'=>[
        ['route'=>'admin/customers','tab'=>'pelanggan','label'=>'Pelanggan','icon'=>'user'],
        ['route'=>'admin/customers','tab'=>'ulasan','label'=>'Ulasan Pelanggan','icon'=>'star'],
    ]],
    ['type'=>'link','route'=>'admin/returns','label'=>'Pembatalan & Refund','icon'=>'receipt'],
    ['type'=>'link','route'=>'admin/blog','label'=>'Blog & Berita','icon'=>'newspaper'],
    ['type'=>'link','route'=>'admin/crm','label'=>'CRM','icon'=>'users'],
    ['type'=>'link','route'=>'admin/finance','label'=>'Keuangan','icon'=>'wallet'],
];
$adminDefaultTabs = ['admin/operations'=>'pengeluaran','admin/customers'=>'pelanggan','admin/menu'=>'produk'];
$adminCurrentTab = $adminPanel ?? $tab ?? $initialTab ?? ($_GET['tab'] ?? null);
$adminItemIsActive = static function (array $item) use ($route, $adminDefaultTabs, $adminCurrentTab): bool {
    if ($route==='admin/chat-thread' && ($item['route']??'')==='admin/chat') return true;
    if ($route !== ($item['route'] ?? '')) return false;
    if (isset($item['tab'])) {
        $currentTab = (string)($adminCurrentTab ?? $adminDefaultTabs[$route] ?? '');
        return $currentTab === (string)$item['tab'];
    }
    return true;
};
$adminItemUrl = static function (array $item): string {
    $url = APP_URL.'/index.php?r='.e((string)$item['route']);
    if (isset($item['tab'])) $url .= '&amp;tab='.rawurlencode((string)$item['tab']);
    return $url;
};
$adminGroupIsActive = static function (array $item) use ($adminItemIsActive): bool {
    foreach ($item['items'] ?? [] as $child) if ($adminItemIsActive($child)) return true;
    return false;
};
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> — Warung Maem Jadoel</title>
<link rel="icon" href="<?=APP_URL?>/assets/images/favicon.ico?v=<?=asset_version('assets/images/favicon.ico')?>" sizes="any">
<link rel="icon" type="image/png" sizes="32x32" href="<?=APP_URL?>/assets/images/favicon-32x32.png?v=<?=asset_version('assets/images/favicon-32x32.png')?>">
<link rel="apple-touch-icon" sizes="180x180" href="<?=APP_URL?>/assets/images/apple-touch-icon.png?v=<?=asset_version('assets/images/apple-touch-icon.png')?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600;9..144,700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= APP_URL ?>/assets/css/foundation.css?v=<?= asset_version('assets/css/foundation.css') ?>">
<link rel="stylesheet" href="<?= APP_URL ?>/assets/css/app.css?v=<?= asset_version('assets/css/app.css') ?>">
<link rel="stylesheet" href="<?= APP_URL ?>/assets/css/ecommerce.css?v=<?= asset_version('assets/css/ecommerce.css') ?>">
<link rel="stylesheet" href="<?= APP_URL ?>/assets/css/revision.css?v=<?= asset_version('assets/css/revision.css') ?>">
<?php if ($isAdminArea): ?>
<link rel="stylesheet" href="<?= APP_URL ?>/assets/css/admin-navigation.css?v=<?= asset_version('assets/css/admin-navigation.css') ?>">
<script defer src="<?= APP_URL ?>/assets/js/admin-navigation.js?v=<?= asset_version('assets/js/admin-navigation.js') ?>"></script>
<?php endif; ?>
<?php if ($hasPublicFooter): ?>
<link rel="stylesheet" href="<?= APP_URL ?>/assets/css/landing-reference.css?v=<?= asset_version('assets/css/landing-reference.css') ?>">
<link rel="stylesheet" href="<?= APP_URL ?>/assets/css/brand-info-pages.css?v=<?= asset_version('assets/css/brand-info-pages.css') ?>">
<<<<<<< HEAD
<?php endif; ?>
<?php if ($isAdminArea || ($isCustomerArea && !empty($_SESSION['customer_id']))): ?>
<link rel="stylesheet" href="<?=APP_URL?>/assets/css/stock-integration.css?v=<?=asset_version('assets/css/stock-integration.css')?>">
<?php if ($isChatPage): ?>
<!-- Chat only: deliver the local layout/client with the page itself, independent of asset URL rewrites and browser/CDN cache. -->
<style id="wmj-chat-layout-css" data-revision="<?=e(asset_version('assets/css/chat-live.css'))?>"><?php readfile(BASE_PATH.'/public/assets/css/chat-live.css'); ?></style>
<script id="wmj-chat-layout-client">
document.addEventListener('DOMContentLoaded', function () {
<?php readfile(BASE_PATH.'/public/assets/js/chat-live.js'); ?>
}, {once:true});
</script>
<?php else: ?>
<link rel="stylesheet" href="<?=APP_URL?>/assets/css/chat-live.css?v=<?=asset_version('assets/css/chat-live.css')?>">
<script defer src="<?=APP_URL?>/assets/js/chat-live.js?v=<?=asset_version('assets/js/chat-live.js')?>"></script>
<?php endif; ?>
=======
>>>>>>> 01e450680330031312bf446accb83fecf92c944b
<?php endif; ?>
</head>
<body class="<?= $isAdminArea ? 'admin-layout-body' : ($isCustomerArea ? 'customer-layout-body' : 'public-layout-body') ?><?= $isChatThread?' chat-thread-body':'' ?>" <?php if($isAdminArea || ($isCustomerArea && !empty($_SESSION['customer_id']))): ?>data-chat-inbox-url="<?=e(APP_URL)?>/index.php?r=<?=$isAdminArea?'admin/chat-unread':'chat/unread'?>"<?php endif; ?>>

<?php if ($isAdminArea): ?>

<div class="admin-layout">
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="admin-brand">
            <a href="<?= APP_URL ?>/index.php?r=admin/dashboard" class="admin-brand-link">
                <span class="brand-logo admin-brand-logo"><img src="<?= APP_URL ?>/assets/images/Logo-bulat.png" alt="Logo Warung Maem Jadoel"></span>
                <span>
                    <strong>Warung Maem Jadoel</strong>
                </span>
            </a>
            <button type="button" class="admin-sidebar-close" aria-label="Tutup menu admin"><?= icon('x') ?></button>
        </div>

        <div class="admin-sidebar-content" id="adminSidebarContent">
        <nav class="admin-nav" aria-label="Navigasi admin">
            <?php foreach ($adminNav as $item): ?>
                <?php if (($item['type'] ?? '') === 'group'): $groupActive = $adminGroupIsActive($item); ?>
                    <details class="admin-nav-group" data-nav-group="<?=e($item['id'])?>" <?= $groupActive ? 'open' : '' ?>>
                        <summary class="admin-nav-item <?= $groupActive ? 'active' : '' ?>">
                            <span class="nav-index"><?= icon($item['icon']) ?></span>
                            <span><strong><?=e($item['label'])?></strong></span>
                            <span class="admin-nav-chevron" aria-hidden="true"></span>
                        </summary>
                        <div class="admin-inventory-subnav">
                            <?php foreach ($item['items'] as $child): $selected = $adminItemIsActive($child); ?>
                                <a class="admin-nav-item admin-subnav-item <?= $selected ? 'active' : '' ?>"
                                   <?= $selected ? 'aria-current="page"' : '' ?>
                                   href="<?=$adminItemUrl($child)?>">
                                    <span class="admin-subnav-icon"><?=icon($child['icon'] ?? 'list')?></span>
                                    <span class="admin-subnav-label"><?=e($child['label'])?></span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </details>
                <?php else: $selected = $adminItemIsActive($item); ?>
                    <a class="admin-nav-item <?= $selected ? 'active' : '' ?>"
                       <?= $selected ? 'aria-current="page"' : '' ?> href="<?=$adminItemUrl($item)?>">
                        <span class="nav-index"><?=icon($item['icon'])?></span>
                        <span><strong><?=e($item['label'])?></strong></span>
                        <?php if (($item['route'] ?? '') === 'admin/orders'): ?>
                            <span class="order-light-counts" id="sidebarOrderCounts" aria-label="Jumlah pesanan berdasarkan status" hidden><span class="order-light red" data-count="masuk" title="Pesanan masuk">0</span><span class="order-light blue" data-count="diterima" title="Pesanan diterima">0</span><span class="order-light yellow" data-count="proses" title="Pesanan diproses">0</span><span class="order-light green" data-count="siap" title="Pesanan siap">0</span></span>
                        <?php endif; ?>
                        <?php if (($item['route'] ?? '') === 'admin/chat' ): ?>
                            <span class="ec-badge" id="sidebarChatBadge" data-chat-badge <?=$adminChatUnread>0?'':'hidden'?> style="position:static;margin-left:auto;border:0"><?=$adminChatUnread > 99 ? '99+' : $adminChatUnread?></span>
                        <?php endif; ?>
                    </a>
                <?php endif; ?>
            <?php endforeach; ?>
        </nav>
        <div class="admin-sidebar-bottom" aria-label="Aksi administrator">
            <a class="admin-nav-item <?= $route === 'landing' ? 'active' : '' ?>" href="<?=APP_URL?>/?r=landing">
                <span class="nav-index"><?=icon('home')?></span><span><strong>Lihat Website</strong></span>
            </a>
            <a class="admin-nav-item <?= $route === 'admin/store-settings' ? 'active' : '' ?>" <?= $route === 'admin/store-settings' ? 'aria-current="page"' : '' ?> href="<?=APP_URL?>/index.php?r=admin/store-settings">
                <span class="nav-index"><?=icon('store')?></span><span><strong>Pengaturan Toko</strong></span>
            </a>
            <a class="admin-nav-item admin-sidebar-logout" href="<?=APP_URL?>/index.php?r=auth/admin-logout" data-confirm="Yakin ingin keluar dari akun administrator?">
                <span class="nav-index"><?=icon('log-out')?></span><span><strong>Keluar</strong></span>
            </a>
        </div>
        </div><!-- /.admin-sidebar-content: satu area scroll untuk menu dan aksi bawah -->

    </aside>
    <button type="button" class="admin-sidebar-overlay" aria-label="Tutup navigasi" hidden></button>

    <main class="admin-main">
        <header class="admin-topbar">
            <div class="admin-topbar-left">
                <button class="admin-menu-toggle" type="button"
                        aria-controls="adminSidebar" aria-expanded="false"
                        aria-label="Buka menu admin">
                    <?= icon('menu') ?> Menu
                </button>
                <div>
                    <span class="topbar-kicker">Warung Maem Jadoel</span>
                    <strong><?= e($title) ?></strong>
                </div>
            </div>

            <div class="admin-topbar-right">
                <div class="admin-topbar-user"><strong><?= e($_SESSION['username'] ?? 'Admin') ?></strong><small>Administrator</small></div>
                <span class="topbar-date"><?= date('d M Y') ?></span>
            </div>
        </header>
        <script>
        (function(){
          async function refreshOrderLights(){
            const wrap=document.getElementById('sidebarOrderCounts'); if(!wrap)return;
            try { const res=await fetch('<?=APP_URL?>/index.php?r=admin/running',{cache:'no-store'}); const data=await res.json(); const c=data.statusCounts||{};
              const vals=[c.masuk||0,c.diterima||0,c.proses||0,c.siap||0];
              wrap.querySelectorAll('[data-count]').forEach((el,i)=>{el.textContent=vals[i];el.hidden=vals[i]===0;});
              wrap.hidden=vals.every(v=>v===0);
            } catch(e){}
          }
          refreshOrderLights(); setInterval(function(){ if(!document.hidden) refreshOrderLights(); },15000);
        })();
        </script>

<?php elseif ($isCustomerArea): ?>

<header class="ec-header">
    <div class="ec-header-inner">
        <a class="ec-brand" href="<?= APP_URL ?>/index.php?r=order/menu" aria-label="Warung Maem Jadoel">
            <span class="ec-brand-logo"><img src="<?= APP_URL ?>/assets/images/Logo-bulat.png" alt="Logo Warung Maem Jadoel"></span>
            <span class="ec-brand-copy">
                <strong>Warung Maem Jadoel</strong>
                <small>ANEKA JAJANAN DENGAN CITARASA YANG AUTENTIK</small>
            </span>
        </a>

        <nav class="ec-nav" aria-label="Navigasi pelanggan" data-customer-nav>
            <a class="ec-nav-link <?= $route === 'order/menu' ? 'active' : '' ?>" data-nav-section="products" href="<?= APP_URL ?>/index.php?r=order/menu"><?= icon('menu') ?> Menu</a>
            <a class="ec-nav-link <?= in_array($route, ['order/history', 'order/detail'], true) ? 'active' : '' ?>" href="<?= APP_URL ?>/index.php?r=order/history"><?= icon('receipt') ?> Pesanan</a>
            <a class="ec-nav-link <?= in_array($route, ['review/mine', 'review/create'], true) ? 'active' : '' ?>" href="<?= APP_URL ?>/index.php?r=review/mine"><?= icon('star') ?> Ulasan</a>
<<<<<<< HEAD
            <a class="ec-nav-link <?= str_starts_with($route, 'chat') ? 'active' : '' ?>" href="<?= APP_URL ?>/index.php?r=chat"><?= icon('chat') ?> Chat<span class="ec-nav-dot" data-chat-dot <?=$chatUnread>0?'':'hidden'?> aria-label="<?= $chatUnread ?> pesan baru"></span></a>
=======
            <a class="ec-nav-link <?= str_starts_with($route, 'chat') ? 'active' : '' ?>" href="<?= APP_URL ?>/index.php?r=chat"><?= icon('chat') ?> Chat<?php if ($chatUnread > 0): ?><span class="ec-nav-dot" aria-label="<?= $chatUnread ?> pesan baru"></span><?php endif; ?></a>
>>>>>>> 01e450680330031312bf446accb83fecf92c944b
            <a class="ec-nav-link <?= $route === 'customer/address' ? 'active' : '' ?>" href="<?= APP_URL ?>/index.php?r=customer/address"><?= icon('map-pin') ?> Lokasi</a>
        </nav>

        <div class="ec-header-actions">
            <a class="ec-icon-btn ec-cart-trigger" href="<?= APP_URL ?>/index.php?r=order/menu#cart" data-cart-open aria-label="Keranjang belanja" title="Buka keranjang">
                <?= icon('shopping-bag') ?>
                <span class="ec-badge" id="headerCartBadge" <?= $cartCount > 0 ? '' : 'hidden' ?>><?= $cartCount > 99 ? '99+' : $cartCount ?></span>
            </a>
            <a class="ec-account" href="<?= APP_URL ?>/index.php?r=auth/profile" title="Profil <?= e($customerName) ?>">
                <span class="ec-avatar"><?= e($customerInitial) ?></span>
                <span class="ec-account-copy">
                    <small>Halo,</small>
                    <strong><?= e($customerFirstName ?: 'Pelanggan') ?></strong>
                </span>
            </a>
            <a class="ec-logout" href="<?= APP_URL ?>/index.php?r=auth/logout">Keluar</a>
        </div>
    </div>

</header>

<?php elseif (!$isAuthPage): ?>

<header class="ec-header public-home-header">
    <div class="ec-header-inner">
        <a class="ec-brand" href="<?= APP_URL ?>/" aria-label="Warung Maem Jadoel">
            <span class="ec-brand-logo"><img src="<?= APP_URL ?>/assets/images/Logo-bulat.png" alt="Logo Warung Maem Jadoel"></span>
            <span class="ec-brand-copy"><strong>Warung Maem Jadoel</strong><small>ANEKA JAJANAN DENGAN CITARASA YANG AUTENTIK</small></span>
        </a>
        <nav class="ec-nav public-home-nav" aria-label="Navigasi homepage">
            <a class="ec-nav-link <?= $route === 'landing' ? 'active' : '' ?>" href="<?= APP_URL ?>/#beranda">Beranda</a>
            <a class="ec-nav-link" href="<?= APP_URL ?>/#voucher">Voucher</a>
            <a class="ec-nav-link" href="<?= APP_URL ?>/#menu">Menu</a>
            <a class="ec-nav-link" href="<?= APP_URL ?>/#tentang">Tentang Kami</a>
            <a class="ec-nav-link" href="<?= APP_URL ?>/#faq">FAQ</a>
            <a class="ec-nav-link" href="<?= APP_URL ?>/#ulasan-pelanggan">Ulasan</a>
            <a class="ec-nav-link" href="<?= APP_URL ?>/#lokasi">Lokasi</a>
        </nav>
        <div class="ec-header-actions">
            <?php if (!empty($_SESSION['admin_id'])): ?>
                <a class="ec-btn ec-btn-sm ec-btn-light" href="<?= APP_URL ?>/index.php?r=admin/dashboard">Dashboard</a>
                <a class="ec-btn ec-btn-sm ec-btn-dark" href="<?= APP_URL ?>/index.php?r=auth/admin-logout">Keluar</a>
            <?php elseif (!empty($_SESSION['customer_id'])): ?>
                <a class="ec-btn ec-btn-sm ec-btn-light" href="<?= APP_URL ?>/index.php?r=order/menu">Masuk ke Pesanan</a>
                <a class="ec-account" href="<?= APP_URL ?>/index.php?r=auth/profile"><span class="ec-avatar"><?= e($customerInitial ?? 'P') ?></span><span class="ec-account-copy"><small>Halo,</small><strong><?= e($customerFirstName ?? 'Pelanggan') ?></strong></span></a>
            <?php else: ?>
                <button class="ec-btn ec-btn-sm ec-btn-light" type="button" data-modal-open="#loginModal" data-public-auth-action>Masuk</button>
                <button class="ec-btn ec-btn-sm ec-btn-dark" type="button" data-modal-open="#registerModal" data-public-auth-action>Daftar</button>
            <?php endif;
?>
            <button class="ec-icon-btn ec-menu-toggle" type="button" data-public-menu-toggle aria-controls="publicMobileNav" aria-expanded="false" aria-label="Buka menu navigasi"><?= icon('menu') ?></button>
        </div>
    </div>
    <nav class="customer-mobile-nav ec-mobile-drawer" id="publicMobileNav" aria-label="Navigasi utama versi mobile">
        <div class="public-mobile-account-actions" aria-label="Aksi akun">
            <span class="public-mobile-account-label"><?php if (!empty($_SESSION['admin_id'])): ?>AKUN ADMINISTRATOR<?php elseif (!empty($_SESSION['customer_id'])): ?>AKUN PELANGGAN<?php else: ?>AKSES AKUN<?php endif; ?></span>
            <div class="public-mobile-account-buttons">
                <?php if (!empty($_SESSION['admin_id'])): ?>
                    <a class="ec-btn ec-btn-sm ec-btn-light" href="<?= APP_URL ?>/index.php?r=admin/dashboard">Dashboard</a>
                    <a class="ec-btn ec-btn-sm ec-btn-dark" href="<?= APP_URL ?>/index.php?r=auth/admin-logout">Keluar</a>
                <?php elseif (!empty($_SESSION['customer_id'])): ?>
                    <a class="ec-btn ec-btn-sm ec-btn-light" href="<?= APP_URL ?>/index.php?r=order/menu">Masuk ke Pesanan</a>
                    <a class="ec-btn ec-btn-sm ec-btn-dark" href="<?= APP_URL ?>/index.php?r=auth/profile">Profil</a>
                <?php else: ?>
                    <button class="ec-btn ec-btn-sm ec-btn-light" type="button" data-modal-open="#loginModal">Masuk</button>
                    <button class="ec-btn ec-btn-sm ec-btn-dark" type="button" data-modal-open="#registerModal">Daftar</button>
                <?php endif; ?>
            </div>
        </div>
        <a href="<?= APP_URL ?>/#beranda">Beranda</a>
        <a href="<?= APP_URL ?>/#voucher">Voucher</a>
        <a href="<?= APP_URL ?>/#menu">Menu</a>
        <a href="<?= APP_URL ?>/#tentang">Tentang Kami</a>
        <a href="<?= APP_URL ?>/#faq">FAQ</a>
        <a href="<?= APP_URL ?>/#ulasan-pelanggan">Ulasan</a>
        <a href="<?= APP_URL ?>/#lokasi">Lokasi</a>
    </nav>
</header>

<?php if (empty($_SESSION['admin_id']) && empty($_SESSION['customer_id'])): ?>
<!-- Satu pintu masuk untuk semua role; registrasi tetap khusus pelanggan. -->
<div class="modal fade auth-modal" id="loginModal" tabindex="-1" aria-labelledby="loginModalTitle" aria-hidden="true">
 <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
  <button type="button" class="auth-modal-close" data-modal-close aria-label="Tutup"><?= icon('x') ?></button>
  <div class="auth-modal-brand">
   <span class="auth-modal-logo"><img src="<?=APP_URL?>/assets/images/Logo-bulat.png" alt="Logo Warung Maem Jadoel"></span>
   <span><strong>Warung Maem Jadoel</strong><small>ANEKA JAJANAN DENGAN CITARASA YANG AUTENTIK</small></span>
  </div>
  <div class="auth-modal-eyebrow">SELAMAT DATANG KEMBALI</div><h2 id="loginModalTitle">Masuk ke akunmu</h2><p class="auth-modal-subtitle">Masuk dengan email dan kata sandi akunmu.</p>
  <?php if ($loginError = flash('login_error')): ?><div class="alert alert-danger" role="alert"><?= e($loginError) ?></div><?php endif; ?>
  <form method="post" action="<?=APP_URL?>/index.php?r=auth/login" class="auth-modal-form">
   <?=csrf_field()?>
   <input type="hidden" name="menu_return" value="<?= (int)$menuReturn ?>">
   <label for="modalLoginEmail">Email</label><input id="modalLoginEmail" class="form-control" type="email" name="email" autocomplete="username" placeholder="nama@email.com" required>
   <label for="modalLoginPassword">Kata sandi</label><div class="auth-password-wrap"><input id="modalLoginPassword" class="form-control" type="password" name="password" autocomplete="current-password" placeholder="Masukkan kata sandi" required><button type="button" class="auth-password-toggle" data-target="modalLoginPassword" aria-label="Tampilkan kata sandi"><?= icon('eye',
['class' => 'ico-eye']) ?><?= icon('eye-off',
['class' => 'ico-eye-off']) ?></button></div>
   <button class="auth-modal-forgot" type="button" data-modal-close data-modal-open="#forgotModal">Lupa kata sandi?</button>
   <button class="auth-modal-submit" type="submit">Masuk ke akun</button>
  </form><div class="auth-modal-switch">Belum punya akun? <button type="button" data-modal-close data-modal-open="#registerModal">Daftar sekarang</button></div>
 </div></div>
</div>
<div class="modal fade auth-forgot-modal" id="forgotModal" tabindex="-1" aria-labelledby="forgotModalTitle" aria-hidden="true">
 <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
  <button type="button" class="forgot-modal-close" data-modal-close aria-label="Tutup"><?= icon('x') ?></button>
  <div class="forgot-modal-brand">
    <span class="forgot-modal-logo"><img src="<?=APP_URL?>/assets/images/Logo-bulat.png" alt="Logo Warung Maem Jadoel"></span>
    <span><strong>Warung Maem Jadoel</strong><small>ANEKA JAJANAN DENGAN CITARASA YANG AUTENTIK</small></span>
  </div>
  <div class="forgot-modal-eyebrow">PULIHKAN AKUN ANDA</div>
  <h2 id="forgotModalTitle">Lupa kata sandi?</h2>
  <p class="forgot-modal-subtitle">Masukkan email akun pelanggan. Kami akan mengirimkan tautan untuk membuat kata sandi baru.</p>
  <?php if (($_GET['sent'] ?? '') === '1'): ?><div class="auth-forgot-success" role="status">Jika email terdaftar, instruksi reset telah dikirim. Silakan cek kotak masuk emailmu.</div><?php endif;
?>
  <form method="post" action="<?=APP_URL?>/index.php?r=auth/forgot" class="forgot-modal-form">
   <?=csrf_field()?>
   <label for="modalForgotEmail">Email pengguna</label>
   <input id="modalForgotEmail" class="form-control" type="email" name="email" autocomplete="email" placeholder="nama@email.com" required>
   <button class="forgot-modal-submit" type="submit">Lanjut ke Reset Sandi</button>
  </form>
  <div class="forgot-modal-switch">Sudah ingat kata sandi? <button type="button" data-modal-close data-modal-open="#loginModal">Kembali masuk</button></div>
 </div></div>
</div>
<div class="modal fade auth-modal" id="registerModal" tabindex="-1" aria-labelledby="registerModalTitle" aria-hidden="true">
 <div class="modal-dialog modal-dialog-centered modal-lg"><div class="modal-content auth-register-content">
  <button type="button" class="auth-modal-close" data-modal-close aria-label="Tutup"><?= icon('x') ?></button>
  <div class="auth-modal-brand">
   <span class="auth-modal-logo"><img src="<?=APP_URL?>/assets/images/Logo-bulat.png" alt="Logo Warung Maem Jadoel"></span>
   <span><strong>Warung Maem Jadoel</strong><small>ANEKA JAJANAN DENGAN CITARASA YANG AUTENTIK</small></span>
  </div>
  <div class="auth-modal-eyebrow">GABUNG BERSAMA KAMI</div><h2 id="registerModalTitle">Buat akun baru</h2><p class="auth-modal-subtitle">Simpan riwayat pesanan dan nikmati promo voucher.</p>
  <?php if ($registerError = flash('register_error')): ?><div class="alert alert-danger" role="alert"><?= e($registerError) ?></div><?php endif; ?>
  <form method="post" action="<?=APP_URL?>/index.php?r=auth/register" class="auth-modal-form auth-register-form">
   <?=csrf_field()?>
   <input type="hidden" name="menu_return" value="<?= (int)$menuReturn ?>">
   <div><label for="modalRegUsername">Username</label><input id="modalRegUsername" class="form-control" name="username" autocomplete="username" placeholder="Buat username" required></div>
   <div><label for="modalRegNama">Nama lengkap</label><input id="modalRegNama" class="form-control" name="nama" autocomplete="name" placeholder="Nama lengkap" required></div>
   <div class="auth-field-wide"><label for="modalRegEmail">Email</label><input id="modalRegEmail" class="form-control" type="email" name="email" autocomplete="email" placeholder="nama@email.com" required></div>
   <div><label for="modalRegPhone">No. HP <small>(opsional)</small></label><input id="modalRegPhone" class="form-control" name="no_hp" autocomplete="tel" placeholder="Nomor HP"></div>
   <div><label for="modalRegPassword">Kata sandi</label><div class="auth-password-wrap"><input id="modalRegPassword" class="form-control" type="password" name="password" minlength="8" autocomplete="new-password" placeholder="Minimal 8 karakter" required><button type="button" class="auth-password-toggle" data-target="modalRegPassword" aria-label="Tampilkan kata sandi"><?= icon('eye',
['class' => 'ico-eye']) ?><?= icon('eye-off',
['class' => 'ico-eye-off']) ?></button></div></div>
   <div class="auth-field-wide"><label for="modalRegConfirm">Konfirmasi kata sandi</label><div class="auth-password-wrap"><input id="modalRegConfirm" class="form-control" type="password" name="password_confirmation" minlength="8" autocomplete="new-password" placeholder="Ulangi kata sandi" required><button type="button" class="auth-password-toggle" data-target="modalRegConfirm" aria-label="Tampilkan kata sandi"><?= icon('eye',
['class' => 'ico-eye']) ?><?= icon('eye-off',
['class' => 'ico-eye-off']) ?></button></div></div>
   <button class="auth-modal-submit auth-field-wide" type="submit">Daftar sekarang</button>
  </form><div class="auth-modal-switch">Sudah punya akun? <button type="button" data-modal-close data-modal-open="#loginModal">Masuk</button></div>
 </div></div>
</div>

<?php endif; // Modal autentikasi khusus pengunjung yang belum login. ?>

<?php else: ?>

<header class="auth-header">
    <a class="public-brand" href="<?= APP_URL ?>/">
        <span class="brand-logo public-brand-logo"><img src="<?= APP_URL ?>/assets/images/Logo-bulat.png" alt="Logo Warung Maem Jadoel"></span>
        <span>
            <strong>Warung Maem Jadoel</strong>
            <small>ANEKA JAJANAN DENGAN CITARASA YANG AUTENTIK</small>
        </span>
    </a>
    <a href="<?= APP_URL ?>/">Kembali ke website</a>
</header>

<?php endif;
?>

<?php if ($m = flash('success')): ?>
    <div class="alert alert-success app-flash m-0 text-center"><?= e($m) ?></div>
<?php endif;
?>

<?php if ($m = flash('error')): ?>
    <div class="alert alert-danger app-flash m-0 text-center"><?= e($m) ?></div>
<?php endif;
?>
