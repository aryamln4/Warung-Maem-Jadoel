<?php
$adminMenuLabels=['produk'=>'Produk','resep'=>'Resep Produk','stok'=>'Stok Produk','bahan'=>'Stok Bahan Baku','voucher'=>'Voucher','bonus'=>'Poin Bonus','master'=>'Kategori & Topping'];
$adminPanel = $adminPanel ?? (!empty($_GET['edit_voucher']) ? 'voucher' : (!empty($_GET['resep']) ? 'resep' : (!empty($_GET['edit']) ? 'produk' : ($_GET['tab'] ?? 'produk'))));
if (!is_string($adminPanel) || !isset($adminMenuLabels[$adminPanel])) $adminPanel='produk';
$title=$adminMenuLabels[$adminPanel];
require BASE_PATH.'/view/partials/header.php';
?>
<div class="admin-content">
  <?php require BASE_PATH.'/view/admin/menu/'.$adminPanel.'.php'; ?>
</div>
<script>
// Modal manual harus berada langsung di body agar tidak terpengaruh panel hidden.
['productModal','productModal-edit','voucherModal','voucherModal-edit','recipeModal'].forEach(id=>{const modal=document.getElementById(id);if(modal) document.body.appendChild(modal);});
['','-edit'].forEach(suffix=>{
 const fi=document.getElementById('fotoInput'+suffix),pv=document.getElementById('photoPreview'+suffix);
 if(!fi || !pv) return;
 const original=pv.innerHTML; let url=null;
 fi.addEventListener('change',()=>{if(url)URL.revokeObjectURL(url);url=null;const f=fi.files?.[0];if(!f){pv.innerHTML=original;return;}url=URL.createObjectURL(f);const img=document.createElement('img');img.src=url;img.alt='Preview foto produk';pv.replaceChildren(img);});
 fi.closest('.modal').addEventListener('wmj:hidden',()=>{if(url)URL.revokeObjectURL(url);url=null;pv.innerHTML=original;});
});
document.querySelectorAll('.topping-check input').forEach(i=>i.addEventListener('change',()=>i.closest('.topping-check').classList.toggle('selected',i.checked)));

// Aksi edit tetap pada submenu yang sama; hapus parameter edit saat modal ditutup.
[['productModal-edit','edit'],['voucherModal-edit','edit_voucher'],['recipeModal','resep']].forEach(([id,key])=>{
  document.getElementById(id)?.addEventListener('wmj:hidden',()=>{const url=new URL(location.href);url.searchParams.delete(key);url.searchParams.set('tab',<?=json_encode($adminPanel)?>);url.hash='';history.replaceState(null,'',url);});
});
document.addEventListener('DOMContentLoaded',()=>{
  const id=<?=json_encode($adminPanel==='produk' && !empty($editMenu) ? 'productModal-edit' : ($adminPanel==='voucher' && !empty($editVoucher) ? 'voucherModal-edit' : ($adminPanel==='resep' && !empty($recipeMenu) ? 'recipeModal' : '')))?>;
  if(id && window.WMJ) WMJ.modal.open(document.getElementById(id));
});

document.querySelectorAll('form[action*="admin/save-voucher"]').forEach(form=>{
  const type=form.elements.tipe, value=form.elements.nilai, cap=form.elements.maks_potongan;
  const refresh=()=>{value.max=type.value==='PERSEN'?'100':'9999999999.99';value.min=type.value==='ONGKIR'?'0':'0.01';cap.disabled=type.value!=='PERSEN';form.elements.tanggal_selesai.min=form.elements.tanggal_mulai.value;};
  type.addEventListener('change',refresh);form.elements.tanggal_mulai.addEventListener('change',refresh);form.closest('.modal').addEventListener('wmj:hidden',refresh);refresh();
});
function syncRecipeUnit(row, preferred='') {
  const ingredient=row.querySelector('select[name="bahan_baku_id[]"]');
  const unit=row.querySelector('[data-recipe-unit]');
  if(!ingredient || !unit) return;
  const option=ingredient.selectedOptions[0];
  let allowed=[];
  try { allowed=JSON.parse(option?.dataset.units || '[]'); } catch (_) { allowed=[]; }
  const current=preferred || unit.value || option?.dataset.unit || '';
  unit.replaceChildren(new Option('— pilih satuan —',''));
  allowed.forEach(value=>unit.add(new Option(value,value)));
  unit.value=allowed.includes(current)?current:(allowed[0]||'');
  unit.disabled=false;
}
document.querySelectorAll('#recipeRows .recipe-row').forEach(row=>syncRecipeUnit(row,row.querySelector('[data-recipe-unit]')?.value||''));
document.getElementById('recipeRows')?.addEventListener('change',event=>{
  if(event.target.matches('select[name="bahan_baku_id[]"]')) syncRecipeUnit(event.target.closest('.recipe-row'));
});
document.getElementById('recipeRows')?.addEventListener('click',event=>{
  const button=event.target.closest('[data-remove-recipe]');if(!button)return;
  const row=button.closest('.recipe-row'),box=row.parentElement;
  if(box.querySelectorAll('.recipe-row').length>1)row.remove();else {
    row.querySelectorAll('input').forEach(el=>el.value='');
    const ingredient=row.querySelector('select[name="bahan_baku_id[]"]'); if(ingredient) ingredient.value='';
    syncRecipeUnit(row);
  }
});
document.getElementById('addRecipeRow')?.addEventListener('click',()=>{
  const box=document.getElementById('recipeRows');
  const first=box?.querySelector('.recipe-row');
  if(!first)return;
  const row=first.cloneNode(true);
  row.querySelectorAll('select').forEach(select=>{select.value=''; if(select.name==='satuan_resep[]')select.replaceChildren(new Option('— pilih satuan —',''));});
  row.querySelectorAll('input').forEach(input=>input.value='');
  box.appendChild(row);
  syncRecipeUnit(row);
  row.querySelector('select[name="bahan_baku_id[]"]')?.focus();
});

// Edit kategori/topping memakai data-atribut agar nama dengan tanda kutip tetap aman.
document.addEventListener('click',event=>{
  const categoryButton=event.target.closest('[data-edit-category]');
  if(categoryButton){
    event.preventDefault();
    event.stopImmediatePropagation();
    const form=document.getElementById('categoryEdit');
    if(!form) return;
    form.reset();
    const idField=form.querySelector('[name="id"]');
    const nameField=form.querySelector('[name="nama"]');
    if(idField) idField.value=categoryButton.dataset.id||'';
    if(nameField) nameField.value=categoryButton.dataset.name||'';
    const modal=document.getElementById('crudModal-categoryEdit');
    if(window.WMJ && modal) window.WMJ.modal.open(modal);
    return;
  }
  const toppingButton=event.target.closest('[data-edit-topping]');
  if(toppingButton){
    event.preventDefault();
    event.stopImmediatePropagation();
    const form=document.getElementById('toppingEdit');
    if(!form) return;
    form.reset();
    const idField=form.querySelector('[name="id"]');
    const nameField=form.querySelector('[name="nama"]');
    const priceField=form.querySelector('[name="harga_tambahan"]');
    if(idField) idField.value=toppingButton.dataset.id||'';
    if(nameField) nameField.value=toppingButton.dataset.name||'';
    if(priceField) priceField.value=toppingButton.dataset.price||'0';
    const modal=document.getElementById('crudModal-toppingEdit');
    if(window.WMJ && modal) window.WMJ.modal.open(modal);
  }
});
</script>
<?php require BASE_PATH.'/view/partials/footer.php';
?>
