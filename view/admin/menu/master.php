<section id="master" class="admin-section-anchor">
    <div class="master-grid">
      <section class="panel-card">
        <div class="panel-header">
          <div><span class="eyebrow">Kategori</span><h2 class="section-title mb-0">Kategori produk</h2><p class="text-muted-custom mb-0">Kelompokkan produk berdasarkan jenis.</p></div>
          <button type="button" class="btn btn-primary" data-modal-open="#crudModal-categoryCreate"><?= icon('plus') ?> Tambah Kategori</button>
        </div>
        <div class="master-list">
          <?php if(!$cats): ?><div class="empty-state"><strong>Belum ada kategori.</strong><span>Klik Tambah Kategori untuk membuat kategori pertama.</span></div><?php endif;
?>
          <?php foreach($cats as $c): ?>
          <div class="master-item">
            <div><strong><?=e($c['nama'])?></strong></div>
            <div class="master-actions">
              <button type="button" class="btn btn-sm btn-secondary-soft" data-edit-category aria-haspopup="dialog" data-id="<?=(int)$c['id']?>" data-name="<?=e($c['nama'])?>">Edit</button>
              <form method="post" action="<?=APP_URL?>/index.php?r=admin/delete-category" data-confirm="Hapus kategori ini? Pastikan tidak sedang dipakai produk."><?=csrf_field()?><input type="hidden" name="id" value="<?=$c['id']?>"><button class="btn btn-sm btn-outline-danger">Hapus</button></form>
            </div>
          </div>
          <?php endforeach;
?>
        </div>
        <form id="categoryCreate" class="row g-3" method="post" action="<?=APP_URL?>/index.php?r=admin/save-category" data-crud-toggle data-crud-no-trigger data-crud-label="Tambah Kategori">
          <?=csrf_field()?>
          <div class="col-12"><label class="form-label">Nama kategori <span class="required-mark">*</span></label><input class="form-control" maxlength="100" name="nama" required placeholder="Contoh: Makanan"></div>
          <div class="col-12 form-actions"><button class="btn btn-primary" type="submit">Simpan Kategori</button><button type="button" class="btn btn-secondary-soft" data-modal-close>Batal</button></div>
        </form>
        <form id="categoryEdit" class="row g-3" method="post" action="<?=APP_URL?>/index.php?r=admin/save-category" data-crud-toggle data-crud-no-trigger data-crud-label="Edit Kategori">
          <?=csrf_field()?>
          <input type="hidden" name="id" id="categoryId">
          <div class="col-12"><label class="form-label">Nama kategori <span class="required-mark">*</span></label><input class="form-control" maxlength="100" name="nama" id="categoryName" required placeholder="Contoh: Makanan"></div>
          <div class="col-12 form-actions"><button class="btn btn-primary" type="submit">Simpan Perubahan</button><button type="button" class="btn btn-secondary-soft" data-modal-close>Batal</button></div>
        </form>
      </section>

      <section class="panel-card">
        <div class="panel-header">
          <div><span class="eyebrow">Topping</span><h2 class="section-title mb-0">Daftar topping</h2><p class="text-muted-custom mb-0">Atur nama dan harga tambahan topping.</p></div>
          <button type="button" class="btn btn-primary" data-modal-open="#crudModal-toppingCreate"><?= icon('plus') ?> Tambah Topping</button>
        </div>
        <div class="master-list">
          <?php if(!$tops): ?><div class="empty-state"><strong>Belum ada topping.</strong><span>Klik Tambah Topping untuk membuat topping pertama.</span></div><?php endif;
?>
          <?php foreach($tops as $t): ?>
          <div class="master-item">
            <div><strong><?=e($t['nama'])?></strong><small>+Rp <?=number_format($t['harga_tambahan'],
0,
',',
'.')?></small></div>
            <div class="master-actions">
              <button type="button" class="btn btn-sm btn-secondary-soft" data-edit-topping aria-haspopup="dialog" data-id="<?=(int)$t['id']?>" data-name="<?=e($t['nama'])?>" data-price="<?=e((string)(float)$t['harga_tambahan'])?>">Edit</button>
              <form method="post" action="<?=APP_URL?>/index.php?r=admin/delete-topping" data-confirm="Hapus topping ini? Pastikan tidak sedang dipakai produk."><?=csrf_field()?><input type="hidden" name="id" value="<?=$t['id']?>"><button class="btn btn-sm btn-outline-danger">Hapus</button></form>
            </div>
          </div>
          <?php endforeach;
?>
        </div>
        <form id="toppingCreate" class="row g-3" method="post" action="<?=APP_URL?>/index.php?r=admin/save-topping" data-crud-toggle data-crud-no-trigger data-crud-label="Tambah Topping">
          <?=csrf_field()?>
          <div class="col-md-7"><label class="form-label">Nama topping <span class="required-mark">*</span></label><input class="form-control" maxlength="100" name="nama" required placeholder="Baso"></div>
          <div class="col-md-5"><label class="form-label">Tambahan (Rp) <span class="required-mark">*</span></label><input class="form-control" type="number" min="0" max="9999999999.99" step="0.01" name="harga_tambahan" required value="0"></div>
          <div class="col-12 form-actions"><button class="btn btn-primary" type="submit">Simpan Topping</button><button type="button" class="btn btn-secondary-soft" data-modal-close>Batal</button></div>
        </form>
        <form id="toppingEdit" class="row g-3" method="post" action="<?=APP_URL?>/index.php?r=admin/save-topping" data-crud-toggle data-crud-no-trigger data-crud-label="Edit Topping">
          <?=csrf_field()?>
          <input type="hidden" name="id" id="toppingId">
          <div class="col-md-7"><label class="form-label">Nama topping <span class="required-mark">*</span></label><input class="form-control" maxlength="100" name="nama" id="toppingName" required></div>
          <div class="col-md-5"><label class="form-label">Tambahan (Rp) <span class="required-mark">*</span></label><input class="form-control" type="number" min="0" max="9999999999.99" step="0.01" name="harga_tambahan" id="toppingPrice" required></div>
          <div class="col-12 form-actions"><button class="btn btn-primary" type="submit">Simpan Perubahan</button><button type="button" class="btn btn-secondary-soft" data-modal-close>Batal</button></div>
        </form>
      </section>
    </div>
  </section>
