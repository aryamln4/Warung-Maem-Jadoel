<?php $productPhotoUrl=StoreLocationRules::imageUrl($m['foto']??''); ?>
        <article class="landing-menu-card" data-public-product data-category="<?=e($m['kategori'])?>">
          <div class="landing-menu-photo">
            <?php if (isset($rank, $m['total_terjual'])): ?><span class="landing-best-seller-badge" aria-label="Peringkat menu terlaris nomor <?= (int)$rank ?>">#<?= (int)$rank ?> TERLARIS</span><?php endif; ?>
            <?php if($productPhotoUrl): ?><img src="<?=e($productPhotoUrl)?>" alt="<?=e($m['nama_produk'])?>" loading="lazy"><?php else: ?><span><?=e($m['kategori'])?></span><?php endif;
?>
          </div>
          <div class="landing-menu-info">
            <span><?=e($m['kategori'])?></span>
            <h3><?=e($m['nama_produk'])?></h3>
            <p><?=e($m['deskripsi'] ?: 'Menu favorit Warung Maem Jadoel dengan rasa khas dan pilihan sesuai selera.')?></p>
            <?php if (isset($rank, $m['total_terjual'])): ?><div class="landing-menu-popularity"><span><?=number_format((int)$m['total_terjual'],0,',','.')?> terjual</span><span><?=number_format((int)($m['jumlah_transaksi']??0),0,',','.')?> pesanan selesai</span></div><?php endif; ?>
            <div class="landing-menu-meta"><strong>Rp <?=number_format($m['harga'], 0, ',', '.')?></strong><small class="<?= $stok>0 ? 'is-available' : 'is-empty' ?>"><?= $stok>0 ? 'Stok: '.number_format($stok, 0, ',', '.') : 'Stok: 0 · Habis' ?></small></div>
            <button type="button" class="landing-menu-order-btn" data-modal-open="#landingProductModal<?= (int)$m['id'] ?>">Lihat detail <?= icon('arrow-right') ?></button>
          </div>
        </article>

        <div class="modal fade landing-product-modal" id="landingProductModal<?= (int)$m['id'] ?>" tabindex="-1" aria-labelledby="landingProductTitle<?= (int)$m['id'] ?>" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered modal-lg"><div class="modal-content">
            <button type="button" class="landing-product-close" data-modal-close aria-label="Tutup"><?= icon('x') ?></button>
            <div class="landing-product-detail">
              <div class="landing-product-detail-photo">
                <?php if($productPhotoUrl): ?><img src="<?=e($productPhotoUrl)?>" alt="<?=e($m['nama_produk'])?>" loading="lazy"><?php else: ?><span><?=e($m['kategori'])?></span><?php endif;
?>
              </div>
              <div class="landing-product-detail-copy">
                <span class="landing-eyebrow"><?=e($m['kategori'])?></span>
                <h2 id="landingProductTitle<?= (int)$m['id'] ?>"><?=e($m['nama_produk'])?></h2>
                <p class="landing-product-detail-desc"><?=e($m['deskripsi'] ?: 'Menu favorit Warung Maem Jadoel dengan rasa khas dan pilihan sesuai selera.')?></p>
                <div class="landing-product-price">Rp <?=number_format($m['harga'],
0,
',',
'.')?></div>
                <div class="landing-product-stock <?= $stok>0 ? 'is-available' : 'is-empty' ?>">Stok: <?=number_format($stok, 0, ',', '.')?><?= $stok>0 ? ' tersedia' : ' · Habis' ?></div>

                <?php if (!empty($_SESSION['customer_id']) && empty($_SESSION['admin_id'])): ?><form method="post" action="<?=APP_URL?>/index.php?r=cart/add" class="public-product-form">
                <?=csrf_field()?>
                <?php else: ?><div class="public-product-form"><?php endif; ?>
                <input type="hidden" name="menu_id" value="<?= (int)$m['id'] ?>">
                <input type="hidden" name="source" value="public-menu">
                <?php if (empty($_SESSION['admin_id'])): ?>
                <?php if((int)$m['punya_level_pedas']===1): ?>
                  <div class="landing-product-option"><label>Level Seuhah</label><div class="landing-level-grid"><?php for($level=0;
$level<=5;
$level++): ?><label><input type="radio" name="<?= !empty($_SESSION['customer_id']) ? 'level_pedas' : 'landing_level_'.(int)$m['id'] ?>" value="<?= $level ?>" <?= $level===0?'checked':'' ?>><span><?= $level ?></span></label><?php endfor;
?></div></div>
                <?php endif;
?>

                <?php if((int)$m['punya_topping']===1 && $menuToppings): ?>
                  <div class="landing-product-option"><label for="landingTopping<?= (int)$m['id'] ?>">Topping</label><select id="landingTopping<?= (int)$m['id'] ?>" name="topping_id" class="landing-product-select" data-base-price="<?=e((string)$m['harga'])?>"><option value="" data-extra="0">Tanpa topping</option><?php foreach($menuToppings as $t): ?><option value="<?= (int)$t['id'] ?>" data-extra="<?=e((string)$t['harga_tambahan'])?>"><?=e($t['nama'])?> + Rp <?=number_format($t['harga_tambahan'],
0,
',',
'.')?></option><?php endforeach;
?></select></div>
                <?php endif;
?>

                <div class="landing-product-option"><label for="landingQty<?= (int)$m['id'] ?>">Jumlah</label><div class="landing-qty-control"><button type="button" data-qty-minus aria-label="Kurangi jumlah" <?= $stok < 1 ? 'disabled' : '' ?>><?= icon('minus',
['class' => 'qty-ico']) ?></button><input id="landingQty<?= (int)$m['id'] ?>" name="qty" type="number" min="1" max="<?=max(1, $stok)?>" value="1" <?= $stok < 1 ? 'disabled' : '' ?>><button type="button" data-qty-plus aria-label="Tambah jumlah" <?= $stok < 1 ? 'disabled' : '' ?>><?= icon('plus',
['class' => 'qty-ico']) ?></button></div></div>

                <?php endif; // Pilihan pembelian khusus pengunjung dan pelanggan. ?>
                <?php if (!empty($_SESSION['admin_id'])): ?>
                <small class="landing-product-login-note">Akun admin tidak digunakan untuk berbelanja.</small>
                <?php elseif (!empty($_SESSION['customer_id'])): ?>
                <button type="submit" class="landing-product-cart-btn" <?= $stok<1 ? 'disabled' : '' ?>>Tambah ke keranjang <?=icon('plus')?></button>
                <?php else: ?>
                <button type="button" class="landing-product-cart-btn" <?= $stok<1 ? 'disabled' : '' ?> data-landing-login-after data-menu-return="<?= (int)$m['id'] ?>">Tambah ke keranjang <?=icon('arrow-right')?></button>
                <small class="landing-product-login-note">Masuk terlebih dahulu sebelum menambahkan menu ke keranjang.</small>
                <?php endif; ?>
                <?php if (!empty($_SESSION['customer_id']) && empty($_SESSION['admin_id'])): ?></form><?php else: ?></div><?php endif; ?>
              </div>
            </div>
          </div></div>
        </div>
