<?php
$title = 'Menu';
require BASE_PATH . '/view/partials/header.php';
?>
<div class="ec-page">
    <div class="ec-menu-intro">
        <div>
            <span class="ec-eyebrow">Dapur sedang buka</span>
            <h1 class="ec-menu-title">Mau maem apa<br>hari ini?</h1>
            <p class="ec-menu-lead">
                Pilih menu favoritmu, kami siapkan segar setiap hari dan antar langsung ke tempatmu.
            </p>
        </div>

        <?php if ($promo): ?>
            <div class="ec-voucher-card">
                <span class="ec-voucher-kicker">VOUCHER PERTAMA</span>
                <strong>
                    <?= $promo['tipe'] === 'PERSEN'
? 'Potongan ' . (float) $promo['nilai'] . '%'
: 'Potongan ' . rupiah($promo['nilai']) ?>
                </strong>
                <small>
                    Pakai kode <b><?= e($promo['kode']) ?></b> saat checkout.
                    Minimum belanja <?= rupiah($promo['min_belanja']) ?>.
                </small>
            </div>
        <?php else: ?>
            <div class="ec-voucher-card">
                <span class="ec-voucher-kicker">MENU WARUNG</span>
                <strong>Pilih menu favoritmu</strong>
                <small>Harga dan ketersediaan mengikuti katalog.</small>
            </div>
        <?php endif;
?>
    </div>

    <div class="ec-menu-layout">
        <div class="ec-menu-main">
            <div class="customer-category-row" role="tablist" aria-label="Kategori menu">
                <button class="category-pill active" type="button" data-category="all">Semua</button>
                <?php
 $categories = array_values(array_unique(array_filter(array_map(
fn($item) => (string) ($item['kategori'] ?? ''),
$menus
))));
?>
                <?php foreach ($categories as $category): ?>
                    <button
                        class="category-pill"
                        type="button"
                        data-category="<?= e(strtolower($category)) ?>"
                    ><?= e($category) ?></button>
                <?php endforeach;
?>
            </div>

            <div class="ec-menu-toolbar">
                <div>
                    <strong class="ec-menu-toolbar-title">Pilih menu</strong>
                    <div class="ec-menu-toolbar-meta">
                        <span id="visibleMenuCount"><?= count($menus) ?></span> menu tersedia hari ini
                    </div>
                </div>
                <label class="customer-search ec-menu-search" aria-label="Cari menu">
                    <?= icon('search') ?>
                    <input id="menuSearch" type="search" placeholder="Cari menu…" autocomplete="off">
                </label>
            </div>

            <div class="customer-product-grid" id="products">
                <?php foreach ($menus as $menu): ?>
                    <?php require BASE_PATH.'/view/order/partials/product-card.php'; ?>
                <?php endforeach;
?>
            </div>

            <div class="customer-empty" id="emptyMenu" hidden>Menu yang kamu cari belum tersedia.</div>
        </div>

        <?php require BASE_PATH.'/view/order/partials/cart-panel.php'; ?>
    </div>
</div>

<div class="cart-panel-backdrop" id="cartBackdrop" hidden></div>

<?php require BASE_PATH.'/view/order/partials/product-modal.php'; ?>
<?php
$catalogData = ['csrf'=>csrf_token(),'appUrl'=>APP_URL,
'cart'=>array_map(fn($item) => [
'id' => (int) $item['id'],
'menu_id' => (int) $item['menu_id'],
'name' => $item['nama_produk'],
'foto' => $item['foto'] ?? '',
'qty' => (int) $item['qty'],
'unit_price' => (float) $item['unit_price'],
'subtotal' => (float) $item['subtotal'],
'topping_id' => $item['topping_id'] !== null ? (int) $item['topping_id'] : null,
'topping_name' => $item['topping_name'] ?? '',
'level_pedas' => $item['level_pedas'] !== null ? (int) $item['level_pedas'] : null,
],
$cartItems),
'products'=>array_map(function ($menu) use ($menuToppings) {
    return [
    'id' => (int) $menu['id'],
    'name' => $menu['nama_produk'],
    'description' => $menu['deskripsi'] ?? '',
    'category' => $menu['kategori'],
    'price' => (float) $menu['harga'],
    'photo' => StoreLocationRules::imageUrl($menu['foto'] ?? ''),
    'stock' => (int) ($menu['stok'] ?? 0),
    'topping' => (bool) $menu['punya_topping'],
    'level' => (bool) $menu['punya_level_pedas'],
    'toppings' => $menuToppings[(int) $menu['id']] ?? [],
    ];
},
$menus) ];
?>
<script type="application/json" id="catalog-data"><?= json_encode($catalogData, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE | JSON_UNESCAPED_UNICODE) ?></script>
<script defer src="<?= APP_URL ?>/assets/js/catalog.js?v=<?= asset_version('assets/js/catalog.js') ?>"></script>

<?php require BASE_PATH . '/view/partials/footer.php';
?>
