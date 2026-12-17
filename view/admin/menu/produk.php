<section id="produk" class="admin-section-anchor">
    <?php $productView = (($productView ?? 'aktif') === 'arsip') ? 'arsip' : 'aktif'; $productCounts = $productCounts ?? ['aktif'=>count($menus ?? []),'arsip'=>0]; ?>
    <?php $selectedMenu=$editMenu; $selectedToppings=$menuToppingIds; foreach ($selectedMenu ? [null,$selectedMenu] : [null] as $formMenu):
      $editMenu=$formMenu; $isEdit=(bool)$editMenu; $menuToppingIds=$isEdit?$selectedToppings:[]; ?>
    <div class="modal fade admin-crud-modal" id="productModal<?= $isEdit ? '-edit' : '' ?>" tabindex="-1" aria-labelledby="productModalLabel<?= $isEdit ? '-edit' : '' ?>" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-scrollable"><div class="modal-content">
      <button type="button" class="admin-modal-close admin-modal-close--float" data-modal-close aria-label="Tutup formulir produk"><?= icon('x') ?></button>
      <section id="produk-form<?= $isEdit ? '-edit' : '' ?>" class="modal-body panel-card form-panel border-0 shadow-none">
        <div class="panel-header">
          <div><h2 class="section-title mb-1" id="productModalLabel<?= $isEdit ? '-edit' : '' ?>"><?= $isEdit ? 'Perbarui data produk' : 'Tambah produk baru' ?></h2></div>
          
        </div>
        <form class="admin-form" method="post" action="<?=APP_URL?>/index.php?r=admin/save-menu" enctype="multipart/form-data">
          <?=csrf_field()?>
          <?php if($isEdit): ?><input type="hidden" name="id" value="<?=$editMenu['id']?>"><input type="hidden" name="foto_lama" value="<?=e($editMenu['foto']??'')?>"><?php endif;
?>

          <div class="form-section-title">Data produk</div>
          <div class="row g-3">
            <div class="col-12"><label class="form-label">Nama produk <span class="required-mark">*</span></label><input class="form-control" name="nama_produk" maxlength="150" required value="<?=e($editMenu['nama_produk']??'')?>" placeholder="Contoh: Mie Jebew"></div>
            <div class="col-md-6"><label class="form-label">Kategori <span class="required-mark">*</span></label><select class="form-select" name="kategori_id" required><option value="">Pilih kategori</option><?php foreach($cats as $c): ?><option value="<?=$c['id']?>" <?=($editMenu && (int)$editMenu['kategori_id']===(int)$c['id'])?'selected':''?>><?=e($c['nama'])?></option><?php endforeach;
?></select></div>
            <div class="col-md-6"><label class="form-label">Harga <span class="required-mark">*</span></label><div class="input-group"><span class="input-group-text">Rp</span><input class="form-control" type="number" name="harga" min="0" max="9999999999.99" step="0.01" required value="<?=e($editMenu['harga']??'')?>"></div></div>
            <?php if(!$isEdit): ?><div class="col-md-6"><label class="form-label">Acuan porsi (opsional)</label><input class="form-control" type="number" name="stok_awal" min="0" max="2147483647" step="1" value="0" inputmode="numeric"><div class="form-help">Hanya target perencanaan; kapasitas jual mengikuti bahan dan resep.</div></div><?php endif;
?>
          </div>

          <div class="mt-3">
            <label class="form-label">Deskripsi produk</label>
            <textarea class="form-control" name="deskripsi" rows="3" maxlength="1000" placeholder="Contoh: Mie kenyal dengan bumbu gurih pedas dan topping pilihan."><?=e($editMenu['deskripsi']??'')?></textarea>
            <div class="form-help">Deskripsi ini akan ditampilkan kepada pelanggan saat membuka detail produk sebelum menambahkan ke keranjang.</div>
          </div>

          <div class="photo-upload-field mt-4">
            <div class="photo-preview" id="photoPreview<?= $isEdit ? '-edit' : '' ?>">
              <?php if($isEdit && ($editPhotoUrl=StoreLocationRules::imageUrl($editMenu['foto']??''))): ?><img src="<?=e($editPhotoUrl)?>" alt="<?=e($editMenu['nama_produk'])?>"><?php else: ?><div class="photo-placeholder"><strong>Foto produk</strong><span>JPG / PNG / WEBP<br>maks. 6 MB</span></div><?php endif;
?>
            </div>
            <div>
              <label class="form-label">Upload gambar</label>
              <?php if($isEdit && !empty($editMenu['foto']) && !StoreLocationRules::imageUrl($editMenu['foto'])): ?><div class="form-help text-warning mb-2">Foto lama tidak ditemukan di folder hosting. Unggah ulang foto produk ini agar tampil kembali pada katalog pelanggan.</div><?php endif; ?>
              <input class="form-control" type="file" name="foto" accept="image/jpeg,image/png,image/webp" id="fotoInput<?= $isEdit ? '-edit' : '' ?>">
              <div class="form-help">Pilih gambar dari komputer. Preview muncul sebelum disimpan.</div>
              <?php if($isEdit && !empty($editMenu['foto'])): ?><label class="form-check mt-2"><input class="form-check-input" type="checkbox" name="hapus_foto" value="1"> <span class="form-check-label">Hapus foto lama</span></label><?php endif;
?>
            </div>
          </div>


          <div class="form-section-title">Pilihan pelanggan</div>
          <div class="option-grid mb-3">
            <label class="check-card"><input type="checkbox" name="punya_topping" <?=($editMenu && $editMenu['punya_topping'])?'checked':''?>><span><strong>Produk memakai topping</strong><small>Jika aktif, pelanggan dapat memilih topping yang dicentang di bawah.</small></span></label>
            <label class="check-card"><input type="checkbox" name="punya_level_pedas" <?=($editMenu && $editMenu['punya_level_pedas'])?'checked':''?>><span><strong>Produk memakai level pedas</strong><small>Jika aktif, pelanggan memilih level 0 sampai 5.</small></span></label>
          </div>

          <div class="topping-picker">
            <div class="d-flex justify-content-between align-items-end gap-3 mb-2"><div><label class="form-label mb-0">Topping yang tersedia</label><div class="form-help">Klik kartu topping. Tidak perlu Ctrl/Cmd.</div></div><span class="form-help">Bisa pilih lebih dari satu</span></div>
            <div class="topping-check-grid">
              <?php foreach($tops as $t): $checked=in_array((int)$t['id'],
$menuToppingIds??[],
true);
?>
                <label class="topping-check <?= $checked?'selected':'' ?>"><input type="checkbox" name="topping_ids[]" value="<?=$t['id']?>" <?=$checked?'checked':''?>><span><strong><?=e($t['nama'])?></strong><small>+Rp <?=number_format($t['harga_tambahan'],
0,
',',
'.')?></small></span></label>
              <?php endforeach;
?>
              <?php if(!$tops): ?><div class="empty-mini">Belum ada topping. Buka submenu <a class="link-button" href="<?=APP_URL?>/index.php?r=admin/menu&amp;tab=master">Kategori &amp; Topping</a> untuk menambahkannya.</div><?php endif;
?>
            </div>
          </div>

          <div class="form-actions"><button class="btn btn-primary btn-lg touch" type="submit"><?= $isEdit ? 'Simpan Perubahan' : 'Simpan Produk' ?></button><button class="btn btn-secondary-soft btn-lg touch" type="button" data-modal-close>Tutup</button></div>
        </form>
      </section>
      </div></div>
    </div>

    <?php endforeach; $editMenu=$selectedMenu; $isEdit=(bool)$editMenu; $menuToppingIds=$selectedToppings; ?>
    <nav class="product-status-tabs" aria-label="Status produk">
      <a class="product-status-tab <?=$productView==='aktif'?'is-active':''?>" href="<?=APP_URL?>/index.php?r=admin/menu&amp;tab=produk&amp;product_view=aktif" <?=$productView==='aktif'?'aria-current="page"':''?>><?=icon('package')?> Produk Aktif <b><?=(int)($productCounts['aktif']??0)?></b></a>
      <a class="product-status-tab <?=$productView==='arsip'?'is-active':''?>" href="<?=APP_URL?>/index.php?r=admin/menu&amp;tab=produk&amp;product_view=arsip" <?=$productView==='arsip'?'aria-current="page"':''?>><?=icon('archive')?> Arsip <b><?=(int)($productCounts['arsip']??0)?></b></a>
    </nav>
    <section class="panel-card mt-3">
      <div class="panel-header"><div><span class="eyebrow">Katalog</span><h2 class="section-title mb-0"><?=$productView==='aktif'?'Produk Aktif':'Arsip Produk'?></h2></div><div class="d-flex align-items-center gap-2 flex-wrap"><span class="menu-count"><?=count($menus)?> produk</span><?php if($productView==='aktif'): ?><button type="button" class="btn btn-primary" data-modal-open="#productModal"><?= icon('plus') ?> Tambah Produk</button><?php endif; ?></div></div>
      <div class="admin-product-table">
        <?php if(!$menus): ?><div class="empty-state"><strong><?=$productView==='aktif'?'Belum ada produk aktif.':'Arsip produk masih kosong.'?></strong><?php if($productView==='aktif'): ?><span>Tambahkan produk untuk menampilkannya di katalog pelanggan.</span><?php endif; ?></div><?php endif;
?>
        <?php foreach($menus as $m): ?>
          <article class="admin-product-row <?=!(int)$m['status_aktif']?'is-inactive':''?>">
            <div class="admin-product-thumb"><?php if($menuPhotoUrl=StoreLocationRules::imageUrl($m['foto']??'')): ?><img src="<?=e($menuPhotoUrl)?>" alt="<?=e($m['nama_produk'])?>"><?php else: ?><span><?=e($m['kategori'])?></span><?php endif;
?></div>
            <div class="admin-product-info"><div class="product-category"><?=e($m['kategori'])?></div><h3><?=e($m['nama_produk'])?></h3><?php if(!empty($m['foto']) && !StoreLocationRules::imageUrl($m['foto'])): ?><small class="text-warning d-block">Foto tidak ditemukan · unggah ulang</small><?php endif; ?><strong>Rp <?=number_format($m['harga'],
0,
',',
'.')?></strong><div class="product-meta"><span><?= $m['punya_topping']?'Topping aktif':'Tanpa topping' ?></span><span><?= $m['punya_level_pedas']?'Level 0–5':'Tanpa level' ?></span><span><?= (int)$m['status_aktif']?'Aktif':'Nonaktif' ?></span></div></div>
            <div class="admin-product-actions">
              <?php if($productView==='aktif'): ?>
                <a class="btn btn-sm btn-secondary-soft" href="<?=APP_URL?>/index.php?r=admin/menu&amp;tab=produk&amp;product_view=aktif&amp;edit=<?=$m['id']?>">Edit</a>
                <form method="post" action="<?=APP_URL?>/index.php?r=admin/delete-menu" data-confirm="Arsipkan produk ini?"><?=csrf_field()?><input type="hidden" name="id" value="<?=$m['id']?>"><button class="btn btn-sm btn-outline-warning" type="submit">Arsipkan</button></form>
              <?php else: ?>
                <form method="post" action="<?=APP_URL?>/index.php?r=admin/restore-menu" data-confirm="Pulihkan produk ini ke daftar aktif?"><?=csrf_field()?><input type="hidden" name="id" value="<?=$m['id']?>"><button class="btn btn-sm btn-outline-success" type="submit">Pulihkan</button></form>
              <?php endif; ?>
              <form method="post" action="<?=APP_URL?>/index.php?r=admin/hard-delete-menu" data-confirm="Hapus produk ini permanen? Data tidak dapat dikembalikan."><?=csrf_field()?><input type="hidden" name="id" value="<?=$m['id']?>"><button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button></form>
            </div>
          </article>
        <?php endforeach;
?>
      </div>
    </section>
  </section>
