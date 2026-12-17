<section id="resep" class="admin-section-anchor">
    <section class="panel-card">
      <div class="panel-header"><div><span class="eyebrow">Daftar produk</span><h2 class="section-title mb-0">Pilih produk</h2></div><span class="menu-count"><?=count($recipeSummary)?> produk</span></div>
      <div class="master-list">
        <?php if(!$recipeSummary): ?><div class="empty-state"><strong>Belum ada produk.</strong><span>Tambahkan produk terlebih dahulu melalui submenu Produk.</span></div><?php endif;
?>
        <?php foreach($recipeSummary as $r): $profile=$profiles[(int)$r['id']]??null; ?>
          <div class="master-item recipe-item">
            <div class="recipe-item-info">
              <strong><?=e($r['nama_produk'])?></strong>
              <small><?=e($r['kategori'])?> · <?= (int)$r['bahan_count'] ?> bahan · acuan <?= (int)$r['stok'] ?> · <strong><?= (int)$r['status_aktif']===1?($profile['capacity']??0):0 ?> porsi siap dijual</strong></small>
              <div class="wmj-stock-diagnostics"><?php require BASE_PATH.'/view/admin/_recipe_stock_details.php'; ?></div>
            </div>
            <div class="master-actions">
              <a class="btn btn-sm <?= (int)$recipeMenuId === (int)$r['id'] ? 'btn-dark' : 'btn-secondary-soft' ?>" data-recipe-id="<?=(int)$r['id']?>" href="<?=APP_URL?>/index.php?r=admin/menu&tab=resep&resep=<?=$r['id']?>"><?= (int)$r['bahan_count'] ? 'Ubah resep' : 'Atur resep' ?></a>
            </div>
          </div>
        <?php endforeach;
?>
      </div>
    </section>

    <?php if($recipeMenu): ?>
    <div class="modal fade admin-crud-modal" id="recipeModal" tabindex="-1" aria-labelledby="recipeModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-scrollable"><div class="modal-content">
        <div class="admin-modal-head">
          <div><span class="admin-modal-kicker">Takaran per porsi</span><h2 id="recipeModalLabel">Resep <?=e($recipeMenu['nama_produk'])?></h2></div>
          <button type="button" class="admin-modal-close" data-modal-close aria-label="Tutup formulir resep"><?= icon('x') ?></button>
        </div>
        <div class="modal-body">
          <p class="text-muted-custom mb-3">Atur jumlah dan satuan bahan untuk satu porsi. Stok otomatis menyesuaikan saat pesanan dibuat atau dibatalkan.</p>
          <form method="post" action="<?=APP_URL?>/index.php?r=admin/save-recipe" class="recipe-form">
            <?=csrf_field()?>
            <input type="hidden" name="menu_id" value="<?=(int)$recipeMenu['id']?>">
            <div id="recipeRows">
              <?php
$existing = $recipeRows;
$rowCount = max(2, count($existing) + 1);
for($i=0; $i<$rowCount; $i++): $row=$existing[$i] ?? null;
?>
              <div class="row g-2 align-items-end recipe-row mb-2">
                <div class="col-md-4"><label class="form-label">Bahan</label><select class="form-select" name="bahan_baku_id[]"><option value="">— Pilih bahan —</option><?php foreach($ingredients as $ing): $units=RecipeModel::allowedUnitsFor((string)$ing['satuan']); ?><option value="<?=$ing['id']?>" data-unit="<?=e($ing['satuan'])?>" data-units="<?=e(json_encode($units,JSON_UNESCAPED_UNICODE))?>" <?= $row && (int)$row['bahan_baku_id']===(int)$ing['id'] ? 'selected' : '' ?>><?=e($ing['nama_bahan'])?> (layak: <?=e(rtrim(rtrim(number_format((float)$ing['usable'],3,'.',''),'0'),'.'))?> <?=e($ing['satuan'])?> · min: <?=e($ing['stok_minimum']??'belum diatur')?><?=!empty($ing['balance_mismatch'])?' · periksa saldo':(!empty($ing['is_low'])?' · menipis':((float)$ing['usable']<=0?' · habis':''))?>)</option><?php endforeach;
?></select></div>
                <div class="col-md-2"><label class="form-label">Jumlah</label><input class="form-control" type="number" name="jumlah[]" min="0.001" max="999999999.999" step="0.001" value="<?= $row ? e(rtrim(rtrim(number_format((float)$row['jumlah'],
3,
'.',
''),
'0'),
'.')) : '' ?>" placeholder="0"></div>
                <div class="col-md-2"><label class="form-label">Satuan resep</label><select class="form-select" name="satuan_resep[]" data-recipe-unit aria-label="Satuan resep"><option value="">—</option><?php if($row): foreach(RecipeModel::allowedUnitsFor((string)$row['satuan']) as $unit): ?><option value="<?=e($unit)?>" <?=$unit===($row['satuan_resep']??$row['satuan'])?'selected':''?>><?=e($unit)?></option><?php endforeach; endif; ?></select></div>
                <div class="col-md-3"><label class="form-label">Catatan</label><input class="form-control" name="keterangan[]" maxlength="120" value="<?=e($row['keterangan'] ?? '')?>" placeholder="Opsional"></div>
                <div class="col-md-1"><button type="button" class="btn btn-sm btn-outline-danger" data-remove-recipe aria-label="Hapus baris bahan">×</button></div>
              </div>
              <?php endfor;
?>
            </div>
            <label class="form-check mb-3"><input type="checkbox" name="clear_recipe" value="1"> Hapus seluruh resep (kosongkan semua baris terlebih dahulu)</label>
            <div class="form-actions">
              <button class="btn btn-secondary-soft" type="button" id="addRecipeRow"><?= icon('plus') ?> Tambah Bahan</button>
              <button class="btn btn-primary" type="submit">Simpan Resep</button>
              <button class="btn btn-secondary-soft" type="button" data-modal-close>Batal</button>
            </div>
            <div class="form-help mt-2">Contoh: stok kecap asin 1 liter, resep memakai 5 ml. Saat pelanggan memesan 2 porsi, stok berkurang 10 ml (0,010 liter). Jika pesanan dibatalkan, stok dipulihkan.</div>
            <?php if(!$ingredients): ?><div class="alert alert-warning mt-3 mb-0">Belum ada bahan baku. Tambahkan bahan terlebih dahulu di submenu Stok Bahan Baku.</div><?php endif;
?>
          </form>
        </div>
      </div></div>
    </div>
    <?php endif;
?>
  </section>

<?php require BASE_PATH.'/view/admin/_bahan_stock_form.php'; ?>
