<?php
$settings = $rewardSettings ?? null;
?>
<section class="admin-section-anchor">
  <?php if ($message = flash('success')): ?><div class="alert alert-success"><?=e($message)?></div><?php endif; ?>
  <?php if ($message = flash('error')): ?><div class="alert alert-danger"><?=e($message)?></div><?php endif; ?>
  <section class="panel-card" style="padding:20px;max-width:760px">
    <form method="post" action="<?=APP_URL?>/index.php?r=admin/save-reward-settings" class="row g-3">
      <?=csrf_field()?>
      <div class="col-md-6"><label class="form-label" for="rewardPointsRequired">Poin untuk mendapatkan tiket</label><input class="form-control" type="number" id="rewardPointsRequired" name="points_required" min="1" max="100000" step="1" required value="<?=e((string)($settings['points_required'] ?? 10))?>"><small class="text-muted-custom">Contoh: 10 poin ditukar menjadi 1 tiket bonus.</small></div>
      <div class="col-md-6"><label class="form-label" for="rewardMenu">Produk hadiah gratis</label><select class="form-select" id="rewardMenu" name="menu_hadiah_id" required><option value="">Pilih produk hadiah</option><?php foreach (($rewardMenus ?? []) as $menu): ?><option value="<?=(int)$menu['id']?>" <?=((int)($settings['menu_hadiah_id'] ?? 0)===(int)$menu['id'])?'selected':''?>><?=e($menu['nama_produk'])?></option><?php endforeach; ?></select></div>
      <div class="col-12"><label class="check-card"><input type="checkbox" name="status_aktif" value="1" <?=(!$settings || (int)($settings['status_aktif'] ?? 0)===1)?'checked':''?>><span><strong>Aktifkan program poin</strong><small>Jika dinonaktifkan, pelanggan tidak memperoleh poin baru. Tiket yang sudah dimiliki tetap dapat digunakan.</small></span></label></div>
      <div class="col-12"><button class="btn btn-primary" type="submit">Simpan Pengaturan Bonus</button></div>
    </form>
  </section>
  <section class="panel-card mt-3" style="padding:20px;max-width:760px">
    <h3 class="section-title">Cara kerja poin</h3>
    <ol class="mb-0">
      <li>Satu unit produk yang dibeli menghasilkan satu poin.</li>
      <li>Poin dihitung setelah pembayaran terverifikasi dan pesanan selesai.</li>
      <li>Setiap mencapai jumlah poin yang ditentukan, pelanggan otomatis mendapat satu tiket.</li>
      <li>Satu tiket dapat ditukar dengan satu produk hadiah pada checkout berikutnya.</li>
      <li>Tiket baru berstatus terpakai setelah pesanan yang menggunakan tiket selesai.</li>
    </ol>
  </section>
</section>
