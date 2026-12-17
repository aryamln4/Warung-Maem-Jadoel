<?php $items=$items??[]; $criticalCount=$criticalCount??0; ?>
<section class="ops-workspace wmj-stock-workspace">
  <div class="stat-grid mb-3">
    <div class="stat-card"><span class="stat-label">Total Produk</span><span class="stat-value"><?=count($items)?></span></div>
    <div class="stat-card"><span class="stat-label">Produk Butuh Perhatian</span><span class="stat-value"><?=$criticalCount?></span></div>
  </div>
  <section class="panel-card">
    <p class="form-help mb-3">Acuan porsi adalah target perencanaan, bukan batas pesanan. Kapasitas siap dijual dihitung dari bahan layak pakai dan takaran resep. Bahan yang habis, menipis atau membatasi kapasitas tampil langsung. Kapasitas antarproduk dapat memakai bahan yang sama; total keranjang diperiksa kembali saat checkout.</p>
    <div class="table-responsive admin-table-wrap"><table class="table admin-table align-middle mb-0">
    <thead><tr><th>Produk</th><th>Acuan / Minimum</th><th>Siap dijual</th><th>Bahan resep</th><th>Aksi</th></tr></thead><tbody>
    <?php foreach($items as $i): $qty=(int)($i['stok_acuan']??$i['jumlah_stok']);$min=(int)$i['stok_minimum'];$ready=(int)$i['orderable'];$profile=$profiles[(int)$i['menu_id']]??null; ?>
      <tr><td><strong><?=e($i['nama_produk'])?></strong><?php if(!(int)$i['status_aktif']): ?> <small>(Arsip)</small><?php endif; ?></td>
      <td><?=$qty?> / <?=$min?> porsi</td><td><strong><?=$ready?> porsi</strong><br><span class="badge <?=$ready===0?'text-bg-danger':($i['critical']?'text-bg-warning':'text-bg-success')?>"><?php echo !(int)$i['status_aktif']?'Arsip':($ready===0?'Habis':($ready<=$min?'Menipis':($i['critical']?'Perhatian':'Aman'))); ?></span></td>
      <td class="wmj-stock-diagnostics"><?php require BASE_PATH.'/view/admin/_recipe_stock_details.php'; ?></td>
      <td><div class="wmj-stock-action"><button type="button" class="btn btn-sm btn-secondary-soft" data-adjust-product data-id="<?=(int)$i['id']?>" data-name="<?=e($i['nama_produk'])?>" data-qty="<?=$qty?>" data-min="<?=$min?>">Atur Acuan</button><a class="btn btn-sm btn-outline-secondary" href="<?=APP_URL?>/index.php?r=admin/menu&amp;tab=resep&amp;resep=<?=(int)$i['menu_id']?>">Ubah Resep</a></div></td></tr>
    <?php endforeach; if(!$items): ?><tr><td colspan="5">Belum ada produk.</td></tr><?php endif; ?>
    </tbody></table></div>
  </section>
  <form id="productStockAdjust" method="post" action="<?=APP_URL?>/index.php?r=admin/adjust-stock" class="row g-3 stock-action-form" data-crud-toggle data-crud-no-trigger data-crud-label="Atur Acuan dan Minimum Produk">
    <?=csrf_field()?> <input type="hidden" name="stock_id"><input type="hidden" name="mode" value="REFERENCE">
    <div class="col-12"><strong id="stockProductName"></strong><p class="form-help">Tidak mengubah bahan maupun kapasitas jual secara langsung.</p></div>
    <div class="col-md-6"><label class="form-label">Acuan porsi</label><input type="number" name="amount" min="0" max="2147483647" step="1" required class="form-control"></div>
    <div class="col-md-6"><label class="form-label">Batas minimum porsi</label><input type="number" name="minimum" min="0" max="2147483647" step="1" required class="form-control"></div>
    <div class="col-12"><button class="btn btn-primary" type="submit">Simpan</button></div>
  </form>
  <?php require BASE_PATH.'/view/admin/_bahan_stock_form.php'; ?>
</section>
<script>
(()=>{const f=document.getElementById('productStockAdjust');document.querySelectorAll('[data-adjust-product]').forEach(b=>b.addEventListener('click',()=>{f.reset();f.elements.stock_id.value=b.dataset.id;f.elements.minimum.value=b.dataset.min;f.elements.amount.value=b.dataset.qty;document.getElementById('stockProductName').textContent=b.dataset.name;WMJ.modal.open('#crudModal-productStockAdjust');}));})();
</script>
