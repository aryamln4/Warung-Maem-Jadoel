<form id="bahanPurchase" method="post" action="<?=APP_URL?>/index.php?r=admin/add-bahan-stock" data-crud-toggle data-crud-no-trigger data-crud-label="Atur Stok Bahan Baku" class="row g-3">
  <?=csrf_field()?>
  <input type="hidden" name="return_tab" value="<?=e($adminPanel??'bahan')?>">
  <div class="col-md-6"><label class="form-label">Bahan Baku <span class="required-mark">*</span></label><select class="form-select" name="bahan_baku_id" id="purchaseBahan" required><option value="">— Pilih bahan —</option><?php foreach($bahanAktifUntukForm as $b): ?><option value="<?=(int)$b['id']?>" data-usable="<?=e((string)($b['usable']??0))?>" data-expired="<?=e((string)($b['expired']??0))?>" data-minimum="<?=e((string)($b['stok_minimum']??''))?>" data-satuan="<?=e($b['satuan'])?>"><?=e($b['nama_bahan'])?> (<?=e($b['satuan'])?>)</option><?php endforeach; ?></select></div>
  <div class="col-md-6"><label class="form-label">Jenis perubahan</label><select name="mode" id="purchaseMode" class="form-select"><option value="purchase">Pembelian (catat pengeluaran)</option><option value="add">Tambah stok (koreksi)</option><option value="subtract">Kurangi stok layak</option><option value="discard">Buang stok EXP</option><option value="minimum">Ubah batas minimum saja</option></select></div>
  <div class="col-md-4" id="purchaseExpiryWrap"><label class="form-label">Kedaluwarsa lot (opsional)</label><input class="form-control" type="date" name="lot_expiry" min="<?=date('Y-m-d')?>"></div>
  <div class="col-md-4" id="purchasePriceWrap"><label class="form-label">Harga total beli (Rp)</label><input class="form-control" type="number" name="harga_total" id="purchasePrice" min="0" max="9999999999.99" step="0.01" placeholder="40000" required></div>
  <div class="col-md-6" id="purchaseMinimumWrap"><label class="form-label">Batas stok minimum</label><input class="form-control" type="number" name="stok_minimum" id="purchaseMinimum" min="0" max="999999999.999" step="0.001"><div class="form-help" id="purchaseMinimumHelp">Satuan mengikuti bahan. Kosongkan untuk menonaktifkan batas.</div><label class="form-check mt-2"><input type="checkbox" name="apply_minimum" value="1" id="applyMinimum"> Simpan perubahan batas minimum bersama stok</label></div>
  <div class="col-md-4" id="purchaseQtyWrap"><label class="form-label">Jumlah <span class="required-mark">*</span></label><input class="form-control" type="number" name="jumlah" id="purchaseQty" min="0.001" max="999999999.999" step="0.001" required></div>
  <div class="col-md-6" id="purchaseDateWrap"><label class="form-label">Tanggal pembelian</label><input class="form-control" type="date" name="tanggal" required value="<?=date('Y-m-d')?>"></div>
  <div class="col-md-6"><label class="form-label">Catatan</label><input class="form-control" name="keterangan" maxlength="180" placeholder="Nomor nota / pemasok"></div>
  <div class="col-12"><div class="form-help" id="purchaseEstimate">Pembelian otomatis dicatat sebagai pengeluaran pada menu Keuangan.</div><div class="form-actions mt-3"><button class="btn btn-primary" type="submit">Simpan Perubahan</button><button type="button" class="btn btn-secondary-soft" data-modal-close>Batal</button></div></div>
</form>
<script>
(()=>{
  const select=document.getElementById('purchaseBahan'),qty=document.getElementById('purchaseQty'),estimate=document.getElementById('purchaseEstimate');
  if(!select||!qty||!estimate)return;
  const mode=document.getElementById('purchaseMode'),price=document.getElementById('purchasePrice'),wrap=document.getElementById('purchasePriceWrap');
  const expiry=document.getElementById('purchaseExpiryWrap'),dateWrap=document.getElementById('purchaseDateWrap');
  const minWrap=document.getElementById('purchaseMinimumWrap'),minInput=document.getElementById('purchaseMinimum'),qtyWrap=document.getElementById('purchaseQtyWrap');
  function rupiah(n){return 'Rp '+new Intl.NumberFormat('id-ID',{maximumFractionDigits:2}).format(n);}
  const apply=document.getElementById('applyMinimum'),help=document.getElementById('purchaseMinimumHelp');
  function refresh(){
    const buying=mode.value==='purchase',incoming=buying||mode.value==='add',minimum=mode.value==='minimum';
    minWrap.hidden=false;minInput.disabled=false;apply.disabled=minimum;apply.closest('label').hidden=minimum;qtyWrap.hidden=minimum;qty.disabled=minimum;qty.required=!minimum;
    wrap.hidden=!buying;price.disabled=!buying;price.required=buying;
    expiry.hidden=!incoming;expiry.querySelector('input').disabled=!incoming;
    dateWrap.hidden=!buying;dateWrap.querySelector('input').disabled=!buying;
    const opt=select.options[select.selectedIndex],unit=opt?.dataset.satuan||'';
    help.textContent='Satuan: '+(unit||'pilih bahan')+'. Kosongkan untuk menonaktifkan batas.';
    if(minimum){qty.setCustomValidity('');estimate.textContent='Stok layak: '+(opt?.dataset.usable||0)+' '+unit+'. Batas saja diubah; saldo dan keuangan tetap.';return;}
    const limit=Number(mode.value==='discard'?opt?.dataset.expired:opt?.dataset.usable)||0;
    qty.max=incoming?'999999999.999':String(limit);
    qty.setCustomValidity(!incoming&&Number(qty.value)>limit?'Jumlah melebihi stok pada kelompok ini.':'');
    if(!buying){estimate.textContent=(mode.value==='add'?'Koreksi penambahan stok.':'Stok yang dapat dikurangi: '+limit+' '+unit+'.')+' Tidak mencatat pengeluaran baru.';return;}
    estimate.textContent=(!select.value||!Number(qty.value)||price.value==='')?'Isi jumlah dan harga total sesuai nota.':'Total pembelian: '+rupiah(Number(price.value))+' — otomatis dicatat ke Keuangan.';
  }
  const loadMinimum=()=>{minInput.value=select.options[select.selectedIndex]?.dataset.minimum||'';apply.checked=false;};
  select.addEventListener('change',()=>{price.value='';loadMinimum();refresh();});mode.addEventListener('change',refresh);minInput.addEventListener('input',()=>{apply.checked=true;});price.addEventListener('input',refresh);qty.addEventListener('input',refresh);
  document.addEventListener('wmj:hidden',event=>{if(event.target.id==='crudModal-bahanPurchase'){loadMinimum();refresh();}});
  document.querySelectorAll('[data-bahan-buy],[data-bahan-minimum]').forEach(btn=>btn.addEventListener('click',()=>{select.form.reset();select.value=btn.dataset.bahanBuy||btn.dataset.bahanMinimum;mode.value=btn.dataset.bahanMinimum?'minimum':'purchase';loadMinimum();refresh();if(window.WMJ)WMJ.modal.open('#crudModal-bahanPurchase');}));
  loadMinimum();refresh();
})();
</script>
