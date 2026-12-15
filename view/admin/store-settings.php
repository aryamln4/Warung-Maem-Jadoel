<?php $qrisImage = $qrisImage ?? null; $title='Pengaturan Toko'; $schedule=StoreLocationRules::savedSchedule($storeSettings); $photo=StoreLocationRules::photo($storeSettings); require BASE_PATH.'/view/partials/header.php'; ?>
<div class="admin-content">
  <?php if($msg=flash('success')): ?><div class="alert alert-success"><?=e($msg)?></div><?php endif; ?>
  <?php if($msg=flash('error')): ?><div class="alert alert-danger"><?=e($msg)?></div><?php endif; ?>
  <form method="post" enctype="multipart/form-data" action="<?=APP_URL?>/index.php?r=admin/save-store">
  <?=csrf_field()?>
  <section class="panel mb-3" style="padding:20px"><h2 class="section-title">Identitas Toko</h2><p class="text-muted-custom">Informasi ini muncul pada lokasi dan footer website.</p>
    <div class="row g-3">
      <div class="col-12"><label class="form-label" for="storeName">Nama toko</label><input class="form-control" id="storeName" name="nama_toko" maxlength="120" required value="<?=e($storeSettings['nama_toko']??'')?>"></div>
      <div class="col-12"><label class="form-label" for="storeAddress">Alamat toko</label><textarea class="form-control" id="storeAddress" name="alamat" maxlength="255" required rows="2"><?=e($storeSettings['alamat']??'')?></textarea></div>
      <div class="col-12"><label class="form-label" for="storeMaps">Link Google Maps</label><input class="form-control" type="url" id="storeMaps" name="maps_url" maxlength="2048" required placeholder="https://maps.app.goo.gl/..." value="<?=e($storeSettings['maps_url']??'')?>"><small>Salin link dari tombol Bagikan pada Google Maps.</small></div>
      <div class="col-md-6"><label class="form-label" for="storeOngkir">Estimasi ongkir awal (Rp)</label><input class="form-control" type="number" id="storeOngkir" name="ongkir_dasar" min="0" max="9999999999.99" step="0.01" required value="<?=e((string)($storeSettings['ongkir_dasar']??10000))?>"><small>Nilai awal yang ditampilkan saat pelanggan checkout Delivery. Admin tetap mengonfirmasi ongkir final sebelum pembayaran.</small></div>
      <div class="col-12"><label class="form-label" for="storePhoto">Foto toko</label><?php if($photo && ($photoUrl=StoreLocationRules::imageUrl($photo))): ?><div class="mb-2"><img src="<?=e($photoUrl)?>" alt="Foto toko saat ini" style="max-width:100%;max-height:220px;border-radius:12px"></div><?php endif; ?><input class="form-control" id="storePhoto" type="file" name="foto_toko" accept="image/jpeg,image/png,image/webp"><small>JPG, PNG, WEBP maksimal 6 MB. Kosongkan jika tidak ingin mengganti foto.</small></div>
    </div>
  </section>
  <section class="panel" style="padding:20px"><h2 class="section-title">Jadwal Operasional Toko</h2>
  <?php if(!$schedule): ?><p class="text-muted-custom">Jadwal per hari belum disimpan. Atur status dan jam untuk setiap hari sebelum menyimpan.</p><?php endif; ?>
  <div class="table-responsive"><table class="table align-middle"><thead><tr><th>Hari</th><th>Status</th><th>Jam buka</th><th>Jam tutup</th></tr></thead><tbody>
  <?php foreach(StoreLocationRules::DAYS as $day=>$name): $r=$schedule[$day]??['status'=>'closed','open'=>'','close'=>'']; ?>
    <tr data-store-day><th scope="row"><?=e($name)?></th><td><select class="form-select" aria-label="Status <?=e($name)?>" name="schedule[<?=$day?>][status]" data-store-status><option value="open" <?=$r['status']==='open'?'selected':''?>>Buka</option><option value="closed" <?=$r['status']==='closed'?'selected':''?>>Tutup</option></select></td><td><input class="form-control" type="time" aria-label="Jam buka <?=e($name)?>" name="schedule[<?=$day?>][open]" value="<?=e($r['open'])?>"></td><td><input class="form-control" type="time" aria-label="Jam tutup <?=e($name)?>" name="schedule[<?=$day?>][close]" value="<?=e($r['close'])?>"></td></tr>
  <?php endforeach; ?></tbody></table></div>
  <p class="text-muted-custom">Jam dalam WIB. Jika jam tutup lebih awal dari jam buka, toko tutup pada hari berikutnya.</p>
  <button class="btn btn-primary" type="submit">Simpan Pengaturan</button></section></form>

  <section class="panel mt-3" style="padding:20px">
    <h2 class="section-title">Pembayaran QRIS</h2>
    <p class="text-muted-custom">Unggah gambar QRIS toko. Pembayaran tetap diverifikasi admin secara manual.</p>
    <?php if($qrisImage): ?>
      <div class="mb-3"><img src="<?=APP_URL.'/'.e($qrisImage)?>" alt="QRIS toko saat ini" style="width:min(280px,100%);max-height:320px;object-fit:contain;border:1px solid var(--c-line);border-radius:12px;padding:10px;background:#fff"></div>
      <p class="text-muted-custom">QRIS saat ini sudah tersimpan. Unggah gambar baru untuk menggantinya.</p>
    <?php else: ?>
      <p class="alert alert-warning">Gambar QRIS belum diunggah. Pilihan QRIS pada checkout pelanggan akan dinonaktifkan sampai gambar tersedia.</p>
    <?php endif; ?>
    <form method="post" enctype="multipart/form-data" action="<?=APP_URL?>/index.php?r=admin/upload-qris" class="row g-3 align-items-end">
      <?=csrf_field()?>
      <div class="col-md-8"><label class="form-label" for="storeQris">Gambar QRIS toko</label><input class="form-control" id="storeQris" type="file" name="qris" accept="image/jpeg,image/png,image/webp" required><small>Format JPG, PNG, atau WEBP. Maksimal 6 MB.</small></div>
      <div class="col-md-4"><button class="btn btn-primary w-100" type="submit">Simpan QRIS</button></div>
    </form>
  </section>
</div>
<script>document.querySelectorAll('[data-store-day]').forEach(row=>{const status=row.querySelector('[data-store-status]');const sync=()=>row.querySelectorAll('input[type=time]').forEach(el=>{el.disabled=status.value==='closed';el.required=!el.disabled;});status.addEventListener('change',sync);sync();});</script>
<?php require BASE_PATH.'/view/partials/footer.php'; ?>
