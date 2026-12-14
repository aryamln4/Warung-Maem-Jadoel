<?php
$title='Semua Menu';
$menuModel=new MenuModel();
$products=$menuModel->allActive();
$toppingsByMenu=$menuModel->toppingsGrouped();
$categories=array_values(array_unique(array_column($products,'kategori')));
require BASE_PATH.'/view/partials/header.php';
?>
<main class="landing-v10 public-catalog">
<section class="landing-section landing-menu-section">
<div class="landing-narrow">
  <div class="landing-section-head"><div><span class="landing-eyebrow">KATALOG PRODUK</span><h1>Semua Menu</h1><p>Lihat menu, harga, dan detail produk tanpa perlu masuk ke akun.</p></div><a class="landing-outline-btn" href="<?=APP_URL?>/#menu">Kembali ke Beranda</a></div>
  <?php if ($products): ?>
  <div class="public-catalog-filters"><div><label for="publicMenuSearch">Cari menu</label><input id="publicMenuSearch" class="form-control" type="search" placeholder="Cari nama menu"></div><div><label for="publicMenuCategory">Kategori</label><select id="publicMenuCategory" class="form-control"><option value="">Semua kategori</option><?php foreach($categories as $category): ?><option value="<?=e($category)?>"><?=e($category)?></option><?php endforeach; ?></select></div></div>
  <?php endif; ?>
  <div class="landing-menu-grid">
  <?php foreach ($products as $m): $menuToppings=$toppingsByMenu[(int)$m['id']]??[]; $stok=(int)($m['stok']??0); require BASE_PATH.'/view/partials/public-product.php'; endforeach; ?>
  <?php if (!$products): ?><p class="landing-menu-empty">Belum ada menu yang tersedia.</p><?php endif; ?>
  <p id="publicMenuEmpty" class="landing-menu-empty" hidden>Tidak ada menu yang sesuai.</p>
  </div>
</div>
</section>
</main>
<script defer src="<?=APP_URL?>/assets/js/public-catalog.js?v=<?=asset_version('assets/js/public-catalog.js')?>"></script>
<?php require BASE_PATH.'/view/partials/footer.php'; ?>
