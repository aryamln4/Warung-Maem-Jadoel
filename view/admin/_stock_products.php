<?php $items=$items??[]; $criticalCount=$criticalCount??0; ?>
<section class="ops-workspace">
  <div class="stat-grid mb-3">
    <div class="stat-card"><span class="stat-label">Total Produk</span><span class="stat-value"><?=count($items)?></span></div>
    <div class="stat-card"><span class="stat-label">Stok Menipis / Habis</span><span class="stat-value"><?=$criticalCount?></span></div>
  </div>
  <section class="panel-card">
    <div class="table-responsive admin-table-wrap"><table class="table admin-table align-middle mb-0">
    <thead><tr><th>Produk</th><th>Stok</th><th>Minimum</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
    <?php foreach($items as $i): $qty=(int)$i['jumlah_stok'];$min=(int)$i['stok_minimum']; ?>
      <tr><td><strong><?=e($i['nama_produk'])?></strong><?php if(!(int)$i['status_aktif']): ?> <small>(Arsip)</small><?php endif; ?></td><td><?=$qty?> <?=e($i['satuan']?:'unit')?></td><td><?=$min?></td><td><span class="badge <?=$qty===0?'text-bg-danger':($qty<=$min?'text-bg-warning':'text-bg-success')?>"><?=$qty===0?'Habis':($qty<=$min?'Menipis':'Aman')?></span></td><td><button type="button" class="btn btn-sm btn-secondary-soft" data-adjust-product data-id="<?=(int)$i['id']?>" data-name="<?=e($i['nama_produk'])?>" data-qty="<?=$qty?>" data-min="<?=$min?>">Atur Stok</button></td></tr>
    <?php endforeach; if(!$items): ?><tr><td colspan="5">Belum ada produk.</td></tr><?php endif; ?>
    </tbody></table></div>
  </section>
  <form id="productStockAdjust" method="post" action="<?=APP_URL?>/index.php?r=admin/adjust-stock" class="row g-3 stock-action-form" data-crud-toggle data-crud-no-trigger data-crud-label="Atur Stok Produk">
    <?=csrf_field()?> <input type="hidden" name="stock_id">
    <div class="col-12"><strong id="stockProductName"></strong><p id="stockProductCurrent" class="text-muted-custom"></p></div>
    <div class="col-12"><label class="form-label">Jenis perubahan</label><select name="mode" class="form-select"><option value="MASUK">Tambah stok produk jadi</option><option value="KELUAR">Kurangi stok produk jadi</option><option value="MINIMUM">Ubah batas minimum saja</option></select></div>
    <div class="col-md-6"><label class="form-label">Jumlah perubahan</label><input type="number" name="amount" min="0" max="2147483647" step="1" required value="1" class="form-control"></div>
    <div class="col-md-6"><label class="form-label">Batas minimum</label><input type="number" name="minimum" min="0" max="2147483647" step="1" required class="form-control"></div>
    <div class="col-12"><label class="form-label">Catatan (opsional)</label><input name="note" maxlength="180" class="form-control"></div>
    <div class="col-12"><p id="stockProductPreview" class="form-help" aria-live="polite"></p><button class="btn btn-primary" type="submit">Simpan</button></div>
  </form>
</section>
<script>
(()=>{const f=document.getElementById('productStockAdjust');let current=0;const mode=f.elements.mode, amount=f.elements.amount;function refresh(){const only=mode.value==='MINIMUM';f.elements.minimum.readOnly=!only;amount.readOnly=only;if(only)amount.value=0;else if(Number(amount.value)===0)amount.value=1;amount.min=only?0:1;const n=current+(only?0:(mode.value==='KELUAR'?-1:1)*Number(amount.value));amount.setCustomValidity(n<0?'Stok tidak boleh negatif.':'');document.getElementById('stockProductPreview').textContent='Stok setelah perubahan: '+n;};document.querySelectorAll('[data-adjust-product]').forEach(b=>b.addEventListener('click',()=>{f.reset();f.elements.stock_id.value=b.dataset.id;f.elements.minimum.value=b.dataset.min;current=Number(b.dataset.qty);document.getElementById('stockProductName').textContent=b.dataset.name;document.getElementById('stockProductCurrent').textContent='Stok saat ini: '+current;refresh();WMJ.modal.open('#crudModal-productStockAdjust');}));mode.addEventListener('change',refresh);amount.addEventListener('input',refresh);})();
</script>
