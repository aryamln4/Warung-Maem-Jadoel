<?php
$bahanList = $bahanList ?? [];
$bahanHistory = $bahanHistory ?? [];
$bahanAktifUntukForm = $bahanAktifUntukForm ?? [];
$bahanView = $bahanView ?? 'aktif';
$bahanPage = max(1,(int)($bahanPage ?? 1));
$bahanTotalPages = max(1,(int)($bahanTotalPages ?? 1));
$bahanTotalItems = max(0,(int)($bahanTotalItems ?? 0));
$bahanTabCounts = $bahanTabCounts ?? ['aktif'=>0,'habis'=>0,'exp'=>0,'arsip'=>0,'riwayat'=>0];
$tabLabels = ['aktif'=>'Stok Aktif','habis'=>'Stok Habis','exp'=>'EXP','arsip'=>'Arsip','riwayat'=>'Riwayat'];
$stockUrl = static fn(string $view,int $page=1): string => APP_URL.'/index.php?r=admin/menu&tab=bahan&bahan_view='.rawurlencode($view).'&page='.$page;
$formatQty = static fn($value): string => rtrim(rtrim(number_format((float)$value,3,'.',''),'0'),'.');
?>
<section class="ops-workspace inventory-workspace">
  <div class="panel-card inventory-main-card">
    <div class="panel-header inventory-header">
      <div class="inventory-header-spacer" aria-hidden="true"></div>
      <div class="d-flex gap-2 flex-wrap">
        <button type="button" class="btn btn-secondary-soft" data-modal-open="#crudModal-bahanPurchase"><?=icon('shopping-bag')?> Atur Stok</button>
        <button type="button" class="btn btn-primary" data-modal-open="#crudModal-bahanCreate"><?=icon('plus')?> Tambah Bahan</button>
      </div>
    </div>

    <nav class="inventory-tabs" aria-label="Kategori stok bahan baku">
      <?php foreach($tabLabels as $key=>$label): ?>
        <a class="inventory-tab <?=$bahanView===$key?'is-active':''?>" href="<?=e($stockUrl($key))?>" <?=$bahanView===$key?'aria-current="page"':''?>>
          <span><?=e($label)?></span><span class="inventory-tab-count"><?=number_format((int)($bahanTabCounts[$key]??0),0,',','.')?></span>
        </a>
      <?php endforeach; ?>
    </nav>

    <div class="inventory-list-heading">
      <div>
        <h3><?=e($tabLabels[$bahanView]??'Stok Bahan Baku')?></h3>
        <p><?= $bahanView==='aktif'?'Bahan yang masih memiliki stok layak pakai.':($bahanView==='habis'?'Bahan aktif yang stok layak pakainya sudah habis.':($bahanView==='exp'?'Stok yang sudah melewati tanggal kedaluwarsa.':($bahanView==='arsip'?'Bahan yang disembunyikan dari daftar operasional.':'Seluruh pergerakan stok bahan baku.'))) ?></p>
      </div>
      <span class="inventory-total"><?=$bahanTotalItems?> data</span>
    </div>

    <?php if($bahanView==='riwayat'): ?>
      <div class="table-responsive admin-table-wrap">
        <table class="table admin-table align-middle mb-0 inventory-table">
          <thead><tr><th>Tanggal</th><th>Bahan</th><th>Pergerakan</th><th>Jumlah</th><th>Keterangan</th><th class="text-end">Pengeluaran</th></tr></thead>
          <tbody>
          <?php if(!$bahanHistory): ?><tr><td colspan="6"><div class="empty-state"><strong>Belum ada riwayat stok.</strong><span>Perubahan stok dan pembelian akan tercatat di sini.</span></div></td></tr><?php endif; ?>
          <?php foreach($bahanHistory as $h): ?>
            <tr>
              <td><?=e(date('d M Y H:i',strtotime((string)$h['tanggal'])))?></td>
              <td><strong><?=e($h['nama_bahan'])?></strong></td>
              <td><span class="inventory-movement <?=($h['jenis']??'')==='MASUK'?'is-in':'is-out'?>"><?=e($h['jenis'])?></span></td>
              <td><?=e($formatQty($h['jumlah']))?> <?=e($h['satuan'])?></td>
              <td><?=e($h['keterangan']??'—')?></td>
              <td class="text-end"><?=isset($h['total_pembelian'])&&$h['total_pembelian']!==null?'<strong>Rp '.number_format((float)$h['total_pembelian'],0,',','.').'</strong>':'—'?></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="table-responsive admin-table-wrap">
        <table class="table admin-table align-middle mb-0 inventory-table">
          <?php if($bahanView==='aktif'): ?>
            <thead><tr><th>Nama Bahan</th><th>Stok Layak</th><th>Satuan</th><th>Kedaluwarsa Terdekat</th><th class="text-end">Aksi</th></tr></thead>
          <?php elseif($bahanView==='habis'): ?>
            <thead><tr><th>Nama Bahan</th><th>Stok</th><th>Satuan</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
          <?php elseif($bahanView==='exp'): ?>
            <thead><tr><th>Nama Bahan</th><th>Stok EXP</th><th>Stok Layak Tersisa</th><th>Satuan</th><th class="text-end">Aksi</th></tr></thead>
          <?php else: ?>
            <thead><tr><th>Nama Bahan</th><th>Saldo</th><th>Satuan</th><th>Diarsipkan</th><th class="text-end">Aksi</th></tr></thead>
          <?php endif; ?>
          <tbody>
          <?php if(!$bahanList): ?><tr><td colspan="5"><div class="empty-state"><strong><?= $bahanView==='aktif'?'Belum ada stok aktif.':($bahanView==='habis'?'Tidak ada bahan yang habis.':($bahanView==='exp'?'Tidak ada stok EXP.':'Belum ada bahan di Arsip.')) ?></strong><span><?= $bahanView==='aktif'?'Tambahkan bahan atau catat pembelian untuk mulai mengelola stok.':'Data akan muncul otomatis sesuai kondisi bahan.' ?></span></div></td></tr><?php endif; ?>
          <?php foreach($bahanList as $b): ?>
            <tr>
              <td><strong><?=e($b['nama_bahan'])?></strong><?php if($bahanView==='exp' && (float)$b['usable']>0): ?><small class="d-block text-success">Masih ada stok layak pakai.</small><?php endif; ?></td>
              <?php if($bahanView==='aktif'): ?>
                <td><strong><?=e($formatQty($b['usable']))?></strong></td><td><?=e($b['satuan'])?></td><td><?=!empty($b['next_expiry'])?e(date('d M Y',strtotime($b['next_expiry']))):'—'?></td>
                <td class="text-end"><div class="table-actions justify-content-end">
                  <button type="button" class="btn btn-sm btn-secondary-soft" data-bahan-buy="<?=(int)$b['id']?>">Atur Stok</button>
                  <?php if((int)($b['recipe_count']??0)>0): ?><button class="btn btn-sm btn-outline-secondary" type="button" disabled title="Hapus bahan ini dari resep produk terlebih dahulu.">Arsipkan</button><?php else: ?><form method="post" action="<?=APP_URL?>/index.php?r=admin/archive-bahan" data-confirm="Arsipkan <?=e($b['nama_bahan'])?>? Data, saldo, dan riwayat tetap disimpan."><?=csrf_field()?><input type="hidden" name="id" value="<?=(int)$b['id']?>"><input type="hidden" name="return_view" value="aktif"><button class="btn btn-sm btn-outline-secondary" type="submit">Arsipkan</button></form><?php endif; ?>
                </div></td>
              <?php elseif($bahanView==='habis'): ?>
                <td>0</td><td><?=e($b['satuan'])?></td><td><span class="badge text-bg-danger">Stok habis</span></td>
                <td class="text-end"><div class="table-actions justify-content-end">
                  <button type="button" class="btn btn-sm btn-secondary-soft" data-bahan-buy="<?=(int)$b['id']?>">Atur Stok</button>
                  <?php if((int)($b['recipe_count']??0)>0): ?><button class="btn btn-sm btn-outline-secondary" type="button" disabled title="Hapus bahan ini dari resep produk terlebih dahulu.">Arsipkan</button><?php else: ?><form method="post" action="<?=APP_URL?>/index.php?r=admin/archive-bahan" data-confirm="Arsipkan <?=e($b['nama_bahan'])?>? Riwayat tetap disimpan."><?=csrf_field()?><input type="hidden" name="id" value="<?=(int)$b['id']?>"><input type="hidden" name="return_view" value="habis"><button class="btn btn-sm btn-outline-secondary" type="submit">Arsipkan</button></form><?php endif; ?>
                </div></td>
              <?php elseif($bahanView==='exp'): ?>
                <td><strong class="text-danger"><?=e($formatQty($b['expired']))?></strong></td><td><?=e($formatQty($b['usable']))?></td><td><?=e($b['satuan'])?></td>
                <td class="text-end"><form method="post" action="<?=APP_URL?>/index.php?r=admin/discard-expired-bahan" data-confirm="Hapus seluruh saldo EXP untuk <?=e($b['nama_bahan'])?>? Saldo kedaluwarsa akan dibuat nol dan riwayat tetap disimpan."><?=csrf_field()?><input type="hidden" name="id" value="<?=(int)$b['id']?>"><button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button></form></td>
              <?php else: ?>
                <td><?=e($formatQty($b['stok']))?></td><td><?=e($b['satuan'])?></td><td><?=!empty($b['archived_at'])?e(date('d M Y',strtotime($b['archived_at']))):'—'?></td>
                <td class="text-end"><div class="table-actions justify-content-end">
                  <form method="post" action="<?=APP_URL?>/index.php?r=admin/restore-bahan"><?=csrf_field()?><input type="hidden" name="id" value="<?=(int)$b['id']?>"><button class="btn btn-sm btn-secondary-soft" type="submit">Pulihkan</button></form>
                  <form method="post" action="<?=APP_URL?>/index.php?r=admin/delete-bahan" data-confirm="Hapus permanen <?=e($b['nama_bahan'])?>? Hanya bahan tanpa resep, stok, atau riwayat yang dapat dihapus."><?=csrf_field()?><input type="hidden" name="id" value="<?=(int)$b['id']?>"><input type="hidden" name="return_view" value="arsip"><button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button></form>
                </div></td>
              <?php endif; ?>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>

    <?php if($bahanTotalPages>1): ?>
      <nav class="inventory-pagination" aria-label="Halaman data stok">
        <a class="inventory-page-btn <?=$bahanPage<=1?'is-disabled':''?>" href="<?=e($stockUrl($bahanView,max(1,$bahanPage-1)))?>" aria-label="Halaman sebelumnya">‹</a>
        <?php $pageStart=max(1,$bahanPage-2); $pageEnd=min($bahanTotalPages,$bahanPage+2); ?>
        <?php if($pageStart>1): ?><a class="inventory-page-btn" href="<?=e($stockUrl($bahanView,1))?>">1</a><?php if($pageStart>2): ?><span class="inventory-page-ellipsis">…</span><?php endif; endif; ?>
        <?php for($page=$pageStart;$page<=$pageEnd;$page++): ?>
          <a class="inventory-page-btn <?=$page===$bahanPage?'is-current':''?>" href="<?=e($stockUrl($bahanView,$page))?>" <?=$page===$bahanPage?'aria-current="page"':''?>><?=$page?></a>
        <?php endfor; ?>
        <?php if($pageEnd<$bahanTotalPages): ?><?php if($pageEnd<$bahanTotalPages-1): ?><span class="inventory-page-ellipsis">…</span><?php endif; ?><a class="inventory-page-btn" href="<?=e($stockUrl($bahanView,$bahanTotalPages))?>"><?=$bahanTotalPages?></a><?php endif; ?>
        <a class="inventory-page-btn <?=$bahanPage>=$bahanTotalPages?'is-disabled':''?>" href="<?=e($stockUrl($bahanView,min($bahanTotalPages,$bahanPage+1)))?>" aria-label="Halaman berikutnya">›</a>
      </nav>
    <?php endif; ?>
    <div class="inventory-footer-note">Menampilkan <?= $bahanTotalItems ? (($bahanPage-1)*10+1) : 0 ?>–<?=min($bahanPage*10,$bahanTotalItems)?> dari <?=$bahanTotalItems?> data · Maksimal 10 data per halaman.</div>
  </div>
</section>

<form id="bahanCreate" method="post" action="<?=APP_URL?>/index.php?r=admin/save-bahan" data-crud-toggle data-crud-no-trigger data-crud-label="Tambah Bahan Baku" class="row g-3">
  <?=csrf_field()?>
  <div class="col-12"><label class="form-label">Nama Bahan</label><input class="form-control" name="nama_bahan" maxlength="150" required placeholder="Contoh: Kecap asin"></div>
  <div class="col-md-6"><label class="form-label">Jumlah stok awal</label><input class="form-control" id="initialQty" type="number" name="stok" min="0" max="999999999.999" step="0.001" required></div>
  <div class="col-md-6"><label class="form-label">Satuan stok</label><select class="form-select" name="satuan" required><option value="">Pilih satuan</option><option>gram</option><option>kg</option><option>ml</option><option>liter</option><option>butir</option><option>pcs</option></select></div>
  <div class="col-md-6" id="initialPriceWrap"><label class="form-label">Harga total beli (Rp)</label><input class="form-control" type="number" name="harga_total" min="0" max="9999999999.99" step="0.01" required placeholder="40000"><div class="form-help">Isi total sesuai nota; otomatis masuk ke Keuangan.</div></div>
  <div class="col-md-6"><label class="form-label">Kedaluwarsa (opsional)</label><input class="form-control" type="date" name="tanggal_kadaluarsa"></div>
  <div class="col-12"><label class="form-label">Sumber stok</label><select class="form-select" name="initial_mode" id="initialMode"><option value="purchase">Pembelian baru</option><option value="opening">Stok awal yang sudah tersedia</option></select></div>
  <div class="col-12 form-actions"><button class="btn btn-primary" type="submit">Simpan Bahan</button><button type="button" class="btn btn-secondary-soft" data-modal-close>Batal</button></div>
</form>

<form id="bahanPurchase" method="post" action="<?=APP_URL?>/index.php?r=admin/add-bahan-stock" data-crud-toggle data-crud-no-trigger data-crud-label="Atur Stok Bahan Baku" class="row g-3">
  <?=csrf_field()?>
  <div class="col-md-6"><label class="form-label">Bahan Baku <span class="required-mark">*</span></label><select class="form-select" name="bahan_baku_id" id="purchaseBahan" required><option value="">— Pilih bahan —</option><?php foreach($bahanAktifUntukForm as $b): ?><option value="<?=(int)$b['id']?>" data-usable="<?=e((string)($b['usable']??0))?>" data-expired="<?=e((string)($b['expired']??0))?>" data-satuan="<?=e($b['satuan'])?>"><?=e($b['nama_bahan'])?> (<?=e($b['satuan'])?>)</option><?php endforeach; ?></select></div>
  <div class="col-md-6"><label class="form-label">Jenis perubahan</label><select name="mode" id="purchaseMode" class="form-select"><option value="purchase">Pembelian (catat pengeluaran)</option><option value="add">Tambah stok (koreksi)</option><option value="subtract">Kurangi stok layak</option><option value="discard">Buang stok EXP</option></select></div>
  <div class="col-md-4" id="purchaseExpiryWrap"><label class="form-label">Kedaluwarsa lot (opsional)</label><input class="form-control" type="date" name="lot_expiry" min="<?=date('Y-m-d')?>"></div>
  <div class="col-md-4" id="purchasePriceWrap"><label class="form-label">Harga total beli (Rp)</label><input class="form-control" type="number" name="harga_total" id="purchasePrice" min="0" max="9999999999.99" step="0.01" placeholder="40000" required></div>
  <div class="col-md-4"><label class="form-label">Jumlah <span class="required-mark">*</span></label><input class="form-control" type="number" name="jumlah" id="purchaseQty" min="0.001" max="999999999.999" step="0.001" required></div>
  <div class="col-md-6" id="purchaseDateWrap"><label class="form-label">Tanggal pembelian</label><input class="form-control" type="date" name="tanggal" required value="<?=date('Y-m-d')?>"></div>
  <div class="col-md-6"><label class="form-label">Catatan</label><input class="form-control" name="keterangan" maxlength="180" placeholder="Nomor nota / pemasok"></div>
  <div class="col-12"><div class="form-help" id="purchaseEstimate">Pembelian otomatis dicatat sebagai pengeluaran pada menu Keuangan.</div><div class="form-actions mt-3"><button class="btn btn-primary" type="submit">Simpan Perubahan</button><button type="button" class="btn btn-secondary-soft" data-modal-close>Batal</button></div></div>
</form>


<script>
(()=>{
  const initialMode=document.getElementById('initialMode'),initialQty=document.getElementById('initialQty'),initialWrap=document.getElementById('initialPriceWrap');
  if(initialMode&&initialQty&&initialWrap){
    const refreshInitial=()=>{const buying=initialMode.value==='purchase',input=initialWrap.querySelector('input');initialWrap.hidden=!buying;input.disabled=!buying;input.required=buying;initialQty.min=buying?'0.001':'0';};
    initialMode.addEventListener('change',refreshInitial);
    document.addEventListener('wmj:hidden',event=>{if(event.target.id==='crudModal-bahanCreate')refreshInitial();});
    refreshInitial();
  }
  const select=document.getElementById('purchaseBahan'),qty=document.getElementById('purchaseQty'),estimate=document.getElementById('purchaseEstimate');
  if(!select||!qty||!estimate)return;
  const mode=document.getElementById('purchaseMode'),price=document.getElementById('purchasePrice'),wrap=document.getElementById('purchasePriceWrap');
  const expiry=document.getElementById('purchaseExpiryWrap'),dateWrap=document.getElementById('purchaseDateWrap');
  function rupiah(n){return 'Rp '+new Intl.NumberFormat('id-ID',{maximumFractionDigits:2}).format(n);}
  function refresh(){
    const buying=mode.value==='purchase',incoming=buying||mode.value==='add';
    wrap.hidden=!buying;price.disabled=!buying;price.required=buying;
    expiry.hidden=!incoming;expiry.querySelector('input').disabled=!incoming;
    dateWrap.hidden=!buying;dateWrap.querySelector('input').disabled=!buying;
    const opt=select.options[select.selectedIndex],unit=opt?.dataset.satuan||'';
    const limit=Number(mode.value==='discard'?opt?.dataset.expired:opt?.dataset.usable)||0;
    qty.max=incoming?'999999999.999':String(limit);
    qty.setCustomValidity(!incoming&&Number(qty.value)>limit?'Jumlah melebihi stok pada kelompok ini.':'');
    if(!buying){estimate.textContent=(mode.value==='add'?'Koreksi penambahan stok.':'Stok yang dapat dikurangi: '+limit+' '+unit+'.')+' Tidak mencatat pengeluaran baru.';return;}
    estimate.textContent=(!select.value||!Number(qty.value)||price.value==='')?'Isi jumlah dan harga total sesuai nota.':'Total pembelian: '+rupiah(Number(price.value))+' — otomatis dicatat ke Keuangan.';
  }
  select.addEventListener('change',()=>{price.value='';refresh();});mode.addEventListener('change',refresh);price.addEventListener('input',refresh);qty.addEventListener('input',refresh);
  document.addEventListener('wmj:hidden',event=>{if(event.target.id==='crudModal-bahanPurchase')refresh();});
  document.querySelectorAll('[data-bahan-buy]').forEach(btn=>btn.addEventListener('click',()=>{select.form.reset();select.value=btn.dataset.bahanBuy;mode.value='purchase';refresh();if(window.WMJ)WMJ.modal.open('#crudModal-bahanPurchase');}));
})();
</script>
