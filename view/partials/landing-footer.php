<footer class="public-footer wmj-reference-footer">
  <div class="public-footer-inner">
    <div class="public-footer-brand"><div class="footer-brand-line"><span class="footer-logo"><img src="<?=APP_URL?>/assets/images/Logo.jpg" alt="Logo Warung Maem Jadoel"></span><div><strong><?=e($storeName)?></strong><small>ANEKA JAJANAN DENGAN CITARASA YANG AUTENTIK</small></div></div><p>Rasa jadoel yang bikin kangen, dengan cara pesan yang lebih praktis.</p></div>
    <div class="public-footer-column"><h6>Navigasi</h6><nav class="footer-links" aria-label="Navigasi footer"><a href="<?=APP_URL?>/#voucher">Promo</a><a href="<?=APP_URL?>/#menu">Menu</a><a href="<?=APP_URL?>/#tentang">Tentang</a><a href="<?=APP_URL?>/index.php?r=info/faq">FAQ</a><a href="<?=APP_URL?>/index.php?r=info/blog">Blog &amp; Berita</a></nav></div>
    <div class="public-footer-column"><h6>Informasi Warung</h6><nav class="footer-links" aria-label="Informasi warung"><a href="<?=APP_URL?>/index.php?r=info/location">Lokasi</a><a href="<?=APP_URL?>/#ulasan-pelanggan">Ulasan pelanggan</a><a href="<?=APP_URL?>/index.php?r=info/terms">Syarat &amp; Ketentuan</a><a href="<?=APP_URL?>/index.php?r=info/privacy">Kebijakan Privasi</a></nav></div>
    <div class="public-footer-column footer-store-hours"><h6>Operasional Toko</h6><div class="footer-store-schedule wmj-compact-hours">
      <?php $weeklyHours=StoreLocationRules::weeklySummary($storeSettings); ?>
      <?php if($weeklyHours): foreach($weeklyHours as $group): ?>
        <div class="footer-store-day"><strong><?=e($group['days'])?></strong><span><?=e($group['hours'])?></span></div>
      <?php endforeach; else: ?>
        <div class="footer-store-day"><span><?=e($storeHours)?></span></div>
      <?php endif; ?>
    </div><p class="footer-store-address"><span><?=icon('map-pin')?></span><span><?=e($storeAddress)?></span></p></div>
    <div class="public-footer-column footer-contact"><h6>Hubungi Kami</h6><p>Untuk pertanyaan tentang transaksi yang sudah dibuat, hubungi admin melalui fitur Chat pada detail pesanan.</p><a class="footer-contact-btn" href="<?=e($storeMapUrl?:APP_URL.'/#lokasi')?>" <?= $storeMapUrl?'target="_blank" rel="noopener noreferrer"':'' ?>>Kunjungi Warung <?=icon('arrow-right')?></a></div>
  </div><div class="public-footer-bottom"><span>© <?=date('Y')?> <?=e($storeName)?></span><span>Rasa yang khas, cara yang lebih praktis.</span></div>
</footer>
