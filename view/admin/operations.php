<?php
$tab = $tab ?? 'pengeluaran';
$titles = ['pengeluaran'=>'Pengeluaran',
'meja'=>'No. Meja'];
$title = $titles[$tab] ?? 'Operasional';
require BASE_PATH.'/view/partials/header.php';
$isExpense = $tab === 'pengeluaran';
$activeCount = 0;
$totalTables = count($tables ?? []);
foreach ($tables ?? [] as $t) if ((int)$t['status_aktif'] === 1) $activeCount++;
$expenseSummary = $expenseSummary ?? ['jumlah'=>0,
'total'=>0,
'kategori'=>[]];
$expenses = $expenses ?? [];
$expenseCategories = $expenseCategories ?? [];
$editExpense = $editExpense ?? null;
$topCategory = $expenseSummary['kategori'][0] ?? null;
?>
<div class="admin-content">


  <?php if($msg=flash('success')): ?><div class="alert alert-success ops-alert"><?=e($msg)?></div><?php endif;
?>
  <?php if($msg=flash('error')): ?><div class="alert alert-danger ops-alert"><?=e($msg)?></div><?php endif;
?>

  <?php if($isExpense): ?>
    <div class="stat-grid mb-3">
      <div class="stat-card">
        <span class="stat-label">Total Pengeluaran</span>
        <span class="stat-value" style="font-size:1.45rem"><?=rupiah($expenseSummary['total'])?></span>
        <span class="stat-note"><?=e(date('d M', strtotime($from)))?> – <?=e(date('d M Y', strtotime($to)))?></span>
      </div>
      <div class="stat-card">
        <span class="stat-label">Catatan</span>
        <span class="stat-value"><?=(int)$expenseSummary['jumlah']?></span>
        <span class="stat-note">Transaksi operasional pada periode ini.</span>
      </div>
      <div class="stat-card">
        <span class="stat-label">Kategori Terbesar</span>
        <span class="stat-value" style="font-size:1.2rem"><?= $topCategory ? e($topCategory['kategori']) : '—' ?></span>
        <span class="stat-note"><?= $topCategory ? rupiah($topCategory['total']) : 'Belum ada data pengeluaran.' ?></span>
      </div>
    </div>

    <section class="panel-card">
      <div class="panel-header">
        <div><span class="eyebrow">Kas keluar</span><h2 class="section-title mb-0">Riwayat pengeluaran</h2><p class="text-muted-custom mb-0">Catatan pengeluaran masuk otomatis ke laporan Keuangan.</p></div>
        <div class="d-flex gap-2 flex-wrap">
          <button type="button" class="btn btn-primary" data-modal-open="#crudModal-expenseForm"><?= icon('plus') ?> Catat Pengeluaran</button>
        </div>
      </div>
      <div class="admin-table-toolbar">
        <form method="get" class="admin-inline-filter">
          <input type="hidden" name="r" value="admin/operations"><input type="hidden" name="tab" value="pengeluaran">
          <div><label class="form-label">Dari</label><input class="form-control" type="date" name="from" value="<?=e($from)?>"></div>
          <span class="filter-separator">s/d</span>
          <div><label class="form-label">Sampai</label><input class="form-control" type="date" name="to" value="<?=e($to)?>"></div>
          <button class="btn btn-secondary-soft" type="submit"><?= icon('filter') ?> Terapkan</button>
        </form>
      </div>
      <div class="table-responsive admin-table-wrap">
        <table class="table admin-table align-middle mb-0">
          <thead><tr><th>Tanggal</th><th>Kategori</th><th>Keterangan</th><th>Bukti</th><th>Dicatat</th><th class="text-end">Jumlah</th><th class="text-end">Aksi</th></tr></thead>
          <tbody>
          <?php if(!$expenses): ?><tr><td colspan="7"><div class="empty-state"><strong>Belum ada pengeluaran.</strong><span>Tidak ada pengeluaran pada periode ini.</span></div></td></tr><?php endif;
?>
          <?php foreach($expenses as $x): ?>
            <tr>
              <td><?=e(date('d M Y', strtotime($x['tanggal'])))?></td>
              <td><span class="badge text-bg-light"><?=e($x['kategori'])?></span></td>
              <td><?=e($x['keterangan'] ?: '—')?></td>
              <td><?=e($x['bukti'] ?: '—')?></td>
              <td><small><?=e($x['created_by'] ?: 'admin')?></small></td>
              <td class="text-end"><strong>- <?=rupiah($x['jumlah'])?></strong></td>
              <td class="text-end" style="white-space:nowrap">
                <div class="table-actions">
                  <button type="button" class="btn btn-sm btn-secondary-soft" data-edit-expense aria-haspopup="dialog"
                    data-id="<?=(int)$x['id']?>"
                    data-date="<?=e(substr((string)$x['tanggal'],0,10))?>"
                    data-category="<?=e($x['kategori'])?>"
                    data-amount="<?=e((string)$x['jumlah'])?>"
                    data-proof="<?=e($x['bukti'] ?? '')?>"
                    data-description="<?=e($x['keterangan'] ?? '')?>">Edit</button>
                  <form method="post" action="<?=APP_URL?>/index.php?r=admin/delete-expense" data-confirm="Hapus pengeluaran ini? Laporan laba/rugi ikut menyesuaikan."><?=csrf_field()?><input type="hidden" name="id" value="<?=$x['id']?>"><button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button></form>
                </div>
              </td>
            </tr>
          <?php endforeach;
?>
          </tbody>
        </table>
      </div>
    </section>

    <form id="expenseForm" method="post" action="<?=APP_URL?>/index.php?r=admin/save-expense" data-crud-toggle data-crud-no-trigger data-crud-label="Catat Pengeluaran" class="row g-3">
      <?=csrf_field()?>
      <input type="hidden" name="id" id="expenseId" value="">
      <div class="col-md-4"><label class="form-label">Tanggal <span class="required-mark">*</span></label><input class="form-control" type="date" name="tanggal" required value="<?=date('Y-m-d')?>"></div>
      <div class="col-md-4"><label class="form-label">Kategori <span class="required-mark">*</span></label><input class="form-control" name="kategori" list="expenseCategories" required maxlength="80" placeholder="Gas, listrik, gaji…" value="">
        <datalist id="expenseCategories"><?php foreach($expenseCategories as $c): ?><option value="<?=e($c)?>"><?php endforeach;
?><option value="Gas"><option value="Listrik"><option value="Air"><option value="Gaji"><option value="Bahan Baku"><option value="Kemasan"><option value="Transportasi"><option value="Lainnya"></datalist>
      </div>
      <div class="col-md-4"><label class="form-label">Jumlah (Rp) <span class="required-mark">*</span></label><input class="form-control" type="number" name="jumlah" min="0.01" max="9999999999.99" step="0.01" required value=""></div>
      <div class="col-md-6"><label class="form-label">Bukti <span class="label-optional">(opsional)</span></label><input class="form-control" name="bukti" maxlength="255" placeholder="No. nota / tautan" value=""></div>
      <div class="col-md-6"><label class="form-label">Keterangan</label><input class="form-control" name="keterangan" maxlength="255" placeholder="Contoh: Isi ulang gas 3 kg dapur" value=""></div>
      <div class="col-12 form-actions"><button class="btn btn-primary" type="submit">Catat Pengeluaran</button><button type="button" class="btn btn-secondary-soft" data-modal-close>Batal</button></div>
    </form>

  <?php else: ?>
    <div class="stat-grid mb-3">
      <div class="stat-card">
        <span class="stat-label">Total Meja</span>
        <span class="stat-value"><?=$totalTables?></span>
        <span class="stat-note">Master meja tersimpan.</span>
      </div>
      <div class="stat-card">
        <span class="stat-label">Meja Aktif</span>
        <span class="stat-value"><?=$activeCount?></span>
        <span class="stat-note">Muncul di checkout Dine-in.</span>
      </div>
      <div class="stat-card">
        <span class="stat-label">QR Per Meja</span>
        <span class="stat-value" style="font-size:1.35rem">Tidak dipakai</span>
        <span class="stat-note">Pemesanan meja memakai nomor meja.</span>
      </div>
    </div>

    <section class="panel-card">
      <div class="panel-header">
        <div><span class="eyebrow">Master meja</span><h2 class="section-title mb-0">Daftar meja</h2><p class="text-muted-custom mb-0">Kelola meja yang dapat dipilih pelanggan. Nonaktifkan meja tanpa menghapus data.</p></div>
        <button type="button" class="btn btn-primary" data-modal-open="#crudModal-tableCreate"><?= icon('plus') ?> Tambah Meja</button>
      </div>
      <div class="table-responsive admin-table-wrap">
        <table class="table admin-table align-middle mb-0">
          <thead><tr><th>Meja</th><th>Status</th><th>Dibuat</th><th class="text-end">Aksi</th></tr></thead>
          <tbody>
          <?php if(!$tables): ?><tr><td colspan="4"><div class="empty-state"><strong>Belum ada meja.</strong><span>Klik Tambah Meja untuk membuat meja pertama.</span></div></td></tr><?php endif;
?>
          <?php foreach($tables as $t): $active=(int)$t['status_aktif']===1;
?>
            <tr>
              <td><strong>Meja <?=e($t['nomor_meja'])?></strong></td>
              <td><span class="status-chip <?=!empty($t['sedang_digunakan'])?'status-diproses':($active?'status-selesai':'status-dibatalkan')?>"><?=!empty($t['sedang_digunakan'])?'Sedang Digunakan':($active?'Tersedia':'Nonaktif')?></span></td>
              <td><?=e(date('d M Y', strtotime($t['created_at'])))?></td>
              <td class="text-end">
                <div class="table-actions">
                  <button type="button" class="btn btn-sm btn-secondary-soft" data-edit-table data-id="<?=(int)$t['id']?>" data-nomor="<?=e($t['nomor_meja'])?>" <?=!empty($t['sedang_digunakan'])?'disabled title="Meja sedang digunakan"':''?>>Edit</button>
                  <form method="post" action="<?=APP_URL?>/index.php?r=admin/toggle-table"><?=csrf_field()?><input type="hidden" name="id" value="<?=$t['id']?>"><button class="btn btn-sm btn-outline-secondary" type="submit" <?=!empty($t['sedang_digunakan'])?'disabled title="Meja sedang digunakan"':''?>><?= $active ? 'Nonaktifkan' : 'Aktifkan' ?></button></form>
                  <form method="post" action="<?=APP_URL?>/index.php?r=admin/delete-table" data-confirm="Hapus meja ini? Meja yang sedang dipakai pesanan aktif tidak dapat dihapus."><?=csrf_field()?><input type="hidden" name="id" value="<?=$t['id']?>"><button class="btn btn-sm btn-outline-danger" type="submit" <?=!empty($t['sedang_digunakan'])?'disabled title="Meja sedang digunakan"':''?>>Hapus</button></form>
                </div>
              </td>
            </tr>
          <?php endforeach;
?>
          </tbody>
        </table>
      </div>
    </section>

    <form id="tableCreate" method="post" action="<?=APP_URL?>/index.php?r=admin/add-table" data-crud-toggle data-crud-no-trigger data-crud-label="Tambah Meja" class="row g-3">
      <?=csrf_field()?>
      <div class="col-12"><label class="form-label">Nomor / nama meja <span class="required-mark">*</span></label><input class="form-control" name="nomor_meja" maxlength="30" placeholder="Contoh: 5 atau Teras 1" required></div>
      <div class="col-12 form-actions"><button class="btn btn-primary" type="submit">Simpan Meja</button><button type="button" class="btn btn-secondary-soft" data-modal-close>Batal</button></div>
    </form>

    <form id="tableEdit" method="post" action="<?=APP_URL?>/index.php?r=admin/edit-table" data-crud-toggle data-crud-no-trigger data-crud-label="Edit Meja" class="row g-3">
      <?=csrf_field()?>
      <input type="hidden" name="id" id="tableEditId">
      <div class="col-12"><label class="form-label">Nomor / nama meja <span class="required-mark">*</span></label><input class="form-control" name="nomor_meja" maxlength="30" id="tableEditNomor" required></div>
      <div class="col-12 form-actions"><button class="btn btn-primary" type="submit">Simpan Perubahan</button><button type="button" class="btn btn-secondary-soft" data-modal-close>Batal</button></div>
    </form>
  <?php endif;
?>
</div>
<script>
document.addEventListener('click',function(event){
  const button=event.target.closest('[data-edit-table]');
  if(!button) return;
  event.preventDefault();
  const idField=document.getElementById('tableEditId');
  const numberField=document.getElementById('tableEditNomor');
  if(idField) idField.value=button.dataset.id||'';
  if(numberField) numberField.value=button.dataset.nomor||'';
  if(window.WMJ) WMJ.modal.open('#crudModal-tableEdit');
});
<?php if($isExpense): ?>
(function(){
  const form=document.getElementById('expenseForm');
  if(!form) return;
  const getModal=()=>document.getElementById('crudModal-expenseForm');
  const field=name=>form.querySelector('[name="'+name+'"]');
  const title=()=>getModal()?.querySelector('#crudModal-expenseForm-title');
  const submit=form.querySelector('button[type="submit"]');
  document.addEventListener('click',function(event){
    const button=event.target.closest('[data-edit-expense]');
    if(!button) return;
    event.preventDefault();
    event.stopImmediatePropagation();
    form.reset();
    if(field('id')) field('id').value=button.dataset.id||'';
    if(field('tanggal')) field('tanggal').value=button.dataset.date||'';
    if(field('kategori')) field('kategori').value=button.dataset.category||'';
    if(field('jumlah')) field('jumlah').value=button.dataset.amount||'';
    if(field('bukti')) field('bukti').value=button.dataset.proof||'';
    if(field('keterangan')) field('keterangan').value=button.dataset.description||'';
    if(title()) title().textContent='Edit Pengeluaran';
    if(submit) submit.textContent='Simpan Perubahan';
    const modal=getModal();
    if(window.WMJ && modal) window.WMJ.modal.open(modal);
  });
  document.addEventListener('wmj:hidden',function(event){
    if(event.target?.id!=='crudModal-expenseForm') return;
    if(title()) title().textContent='Catat Pengeluaran';
    if(submit) submit.textContent='Catat Pengeluaran';
  });
})();
<?php endif;
?>
</script>
<?php require BASE_PATH.'/view/partials/footer.php';
?>
