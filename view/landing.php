<?php $title='Warung Maem Jadoel';
$menuModel=new MenuModel();
$featured=$menuModel->featured();
$toppingsByMenu=$menuModel->toppingsGrouped();
$publicReviews=(new ReviewController())->publicList();
$promoVouchers=(new VoucherModel())->activeList(3);
$voucherValue=static function(array $v): string {
    if($v['tipe']==='PERSEN') return 'Potongan '.(float)$v['nilai'].'%';
    if($v['tipe']==='ONGKIR') return (float)$v['nilai']>0 ? 'Ongkir '.rupiah($v['nilai']) : 'Gratis ongkir';
    return 'Potongan '.rupiah($v['nilai']);
};
$storeSettings=(new ShippingModel())->settings();
$storeAddress=trim((string)($storeSettings['alamat'] ?? '')) ?: 'Alamat toko belum diatur.';
$storeHours=StoreLocationRules::hours($storeSettings);
$storeName=trim((string)($storeSettings['nama_toko']??'')) ?: 'Warung Maem Jadoel';
$storeSchedule=StoreLocationRules::savedSchedule($storeSettings);
$storeMapUrl=StoreLocationRules::safeMaps($storeSettings['maps_url']??'');
$storePhoto=StoreLocationRules::photo($storeSettings);
$storePhotoUrl=StoreLocationRules::imageUrl($storePhoto);
$ratings=array_map(static fn($r)=>(int)$r['rating'], $publicReviews);
$reviewRating=$ratings ? number_format(array_sum($ratings)/count($ratings),1,',','.').' / 5' : 'Belum ada';
$referenceLanding=true;
require BASE_PATH.'/view/partials/header.php';
?>
<main class="landing-v10">
  <section
        class="landing-hero"
        id="beranda"
        aria-label="Banner utama Warung Maem Jadoel"
      >
        <div class="landing-hero-inner">
          <div class="landing-hero-slides">
            <article
              class="landing-hero-slide is-active"
              data-slide="0"
            >
              <div class="landing-hero-copy">
                <span class="landing-chip"
                  >Warung kuliner tradisional · Dine-in, Takeaway &amp; Delivery</span
                >
                <h1 data-banner="judul">Rasa jadoel,<br />dibikin nagih.</h1>
                <p data-banner="teks">
                  Pangsit, mie, seblak, dan japlak karamel ala warung tradisional —
                  pesan dari website, pilih makan di tempat, ambil sendiri, atau minta
                  diantar ke alamatmu.
                </p>

                <div class="landing-hero-actions">
                  <a
                    class="landing-btn landing-btn-dark"
                    href="<?=APP_URL?>/index.php?r=public/menu"
                    >Pesan Sekarang</a
                  >
                  <a
                    class="landing-btn landing-btn-light"
                    href="#tentang"
                    >Cerita kami</a
                  >
                </div>
              </div>
            </article>

            <article
              class="landing-hero-slide"
              data-slide="1"
            >
              <div class="landing-hero-copy">
                <span class="landing-chip">Hemat untuk momen makan bersama</span>
                <h1 data-banner="judul">
                  Makin Rame<br />Pesannya, Makin<br />Hemat Makannya.
                </h1>
                <p data-banner="teks">
                  Gunakan kode voucher saat checkout — potongan nominal, persen, sampai
                  gratis ongkir untuk pesanan delivery.
                </p>

                <div class="landing-hero-actions">
                  <a
                    class="landing-btn landing-btn-dark"
                    href="#menu"
                    >Lihat Menu</a
                  >
                  <?php if (empty($_SESSION['customer_id']) && empty($_SESSION['admin_id'])): ?>
<button class="landing-btn landing-btn-light" type="button" data-modal-open="#registerModal">Daftar Akun</button>
<?php endif; ?>
                </div>
              </div>
            </article>

            <article
              class="landing-hero-slide"
              data-slide="2"
            >
              <div class="landing-hero-copy">
                <span class="landing-chip">Promo pelanggan</span>
                <h1 data-banner="judul">
                  Voucher Aktif<br />Bisa Langsung<br />Kamu Pakai.
                </h1>
                <p data-banner="teks">Lihat kode promo yang tersedia dan gunakan saat checkout.</p>

                <div class="landing-hero-actions">
                  <a
                    class="landing-btn landing-btn-dark"
                    href="#voucher"
                    >Lihat Voucher</a
                  >
                  <?php if (empty($_SESSION['customer_id']) && empty($_SESSION['admin_id'])): ?>
<button class="landing-btn landing-btn-light" type="button" data-modal-open="#registerModal">Daftar Akun</button>
<?php endif; ?>
                </div>
              </div>

              <div
                class="landing-stamp-board"
                aria-hidden="true"
              >
                <div class="landing-stamp-title">Kode<br />Promo</div>
                <div class="landing-stamps">
<?php if ($promoVouchers): foreach ($promoVouchers as $pv): ?>
<span class="is-filled" style="width:auto;padding:0 10px;font-size:.72rem;font-weight:700"><?=e($pv['kode'])?></span>
<?php endforeach; else: ?><span class="is-empty">PROMO</span><?php endif; ?>
</div>
              </div>
            </article>

            <div
              class="landing-dots"
              aria-label="Pilih banner"
            >
              <button
                type="button"
                class="active"
                data-slide-to="0"
                aria-label="Banner 1"
              ></button>
              <button
                type="button"
                data-slide-to="1"
                aria-label="Banner 2"
              ></button>
              <button
                type="button"
                data-slide-to="2"
                aria-label="Banner 3"
              ></button>
            </div>
          </div>
        </div>

        <div
          class="landing-stat-strip"
          aria-label="Keunggulan Warung Maem Jadoel"
        >
          <div><strong>Sejak 2019</strong><span>Cita rasa rumahan</span></div>
          <div><strong><?=e($reviewRating)?></strong><span>Ulasan terbaru</span></div>
          <div><strong>Konfirmasi admin</strong><span>Pengiriman</span></div>
          <div><strong><?=e($storeHours)?></strong><span>Jam operasional</span></div>
        </div>
      </section>

  <section id="voucher" class="landing-section landing-promo">
    <div class="landing-narrow landing-center-head"><span class="landing-eyebrow">VOUCHER & PROMO</span><h2>Promo untuk pesananmu.</h2><p>Voucher berlaku sesuai kuota dan masa aktif. Masukkan kode promo di halaman checkout sebelum menyelesaikan pembayaran.</p></div>
    <div class="landing-narrow landing-promo-grid">
      <article class="landing-promo-card"><span>01</span><h3>Pilih menu favoritmu</h3><p>Lihat menu terbaru, promo, dan status ketersediaan langsung dari ponselmu.</p></article>
      <article class="landing-promo-card"><span>02</span><h3>Masukkan kode voucher</h3><p>Buka checkout, tempel kode promo, lalu sistem menghitung potongan secara otomatis.</p></article>
      <article class="landing-promo-card"><span>03</span><h3>Bayar lebih hemat</h3><p>Potongan nominal, persen, atau gratis ongkir langsung mengurangi total pesananmu.</p></article>
    </div>
    <?php if($promoVouchers): ?>
    <div class="landing-narrow landing-voucher-grid">
      <?php foreach($promoVouchers as $pv): ?>
        <article class="landing-voucher-card">
          <span class="landing-voucher-type"><?=e($pv['tipe']==='ONGKIR'?'GRATIS ONGKIR':($pv['tipe']==='PERSEN'?'DISKON PERSEN':'POTONGAN NOMINAL'))?></span>
          <strong><?=e($pv['kode'])?></strong>
          <p><?=e($pv['deskripsi'] ?: $voucherValue($pv))?></p>
          <small>
            <?=e($voucherValue($pv))?>
            <?php if((float)$pv['min_belanja']>0): ?> · min. <?=rupiah($pv['min_belanja'])?><?php endif;
?>
            <?php if(!empty($pv['tanggal_selesai'])): ?> · s/d <?=e(date('d M Y',strtotime($pv['tanggal_selesai'])))?><?php endif;
?>
          </small>
        </article>
      <?php endforeach;
?>
    </div>
    <?php else: ?>
      <div class="landing-narrow landing-voucher-empty">Belum ada voucher aktif saat ini. Pantau halaman ini untuk promo berikutnya.</div>
    <?php endif;
?>
    <div class="landing-narrow landing-bonus-row"><div><strong>Voucher Nominal</strong><span>Potongan langsung sebesar nominal yang tertera, dengan minimal belanja sesuai syarat voucher.</span></div><div><strong>Voucher Persen &amp; Ongkir</strong><span>Potongan persen mengikuti batas maksimal, sedangkan voucher ongkir memotong biaya antar untuk pesanan delivery.</span></div></div>
  </section>

  <section id="menu" class="landing-section landing-menu-section">
    <div class="landing-narrow"><div class="landing-section-head"><div><span class="landing-eyebrow">MENU PILIHAN</span><h2>Menu favorit pelanggan.</h2><p>Tiga menu dengan jumlah pembelian terbanyak berdasarkan transaksi yang sudah selesai.</p></div><a class="landing-outline-btn" href="<?=APP_URL?>/index.php?r=public/menu">Lihat semua menu</a></div>
      <div class="landing-menu-grid">
      <?php if (!$featured): ?><p class="landing-menu-empty">Belum ada data transaksi selesai untuk menentukan menu favorit pelanggan.</p><?php endif; ?>
      <?php foreach($featured as $rank=>$m): ?>
        <?php $rank=(int)$rank+1; ?>
        <?php $menuToppings=$toppingsByMenu[(int)$m['id']] ?? [];
$stok=(int)($m['stok']??0);
?>
        <?php require BASE_PATH.'/view/partials/public-product.php'; ?>
      <?php endforeach;
?>
      </div>
    </div>
  </section>

  <section
        id="tentang"
        class="landing-section landing-about"
      >
        <div class="landing-narrow landing-about-grid">
          <div class="landing-about-photo">
            <img
              src="<?=APP_URL?>/assets/images/banner.jpeg" loading="lazy"
              alt="Suasana Warung Maem Jadoel"
            />
          </div>

          <div class="landing-about-copy">
            <span class="landing-eyebrow">TENTANG KAMI</span>
            <h2>Menghadirkan rasa rumahan di era yang lebih modern.</h2>
            <p>
              Warung Maem Jadoel menghadirkan aneka jajanan dan makanan dengan nuansa rasa
              yang akrab di lidah. Pilihan seperti mie, pangsit, seblak, dan menu lainnya dapat
              dilihat langsung melalui katalog website, lengkap dengan deskripsi, harga, dan
              ketersediaan produk yang tercatat di toko.
            </p>
            <p>
              Website ini dibuat agar pelanggan bisa memilih menu, mengatur pesanan di keranjang,
              lalu checkout tanpa harus memesan secara manual di warung. Pelanggan dapat memilih
              Dine-in, Takeaway, atau Delivery sesuai layanan yang tersedia. Status pesanan dan
              komunikasi dengan admin dapat dipantau melalui akun pelanggan.
            </p>

            <div class="landing-about-stats">
              <div><strong>3</strong><span>Pilihan layanan</span></div>
              <div><strong>Online</strong><span>Pemesanan melalui website</span></div>
              <div><strong><?=e($reviewRating)?></strong><span>Rating ulasan pelanggan</span></div>
            </div>

            <a
              href="#faq"
              class="landing-btn landing-btn-dark"
              >Kenali cara pesan</a
            >
          </div>
        </div>
      </section>

  <section id="faq" class="landing-section landing-faq"><div class="landing-narrow landing-faq-grid"><div class="landing-faq-intro"><span class="landing-eyebrow">FAQ</span><h2>Yang sering ditanyakan.</h2><p>Panduan singkat sebelum memilih menu dan membuat pesanan.</p></div><div class="landing-faq-content"><div class="landing-faq-list"><?php $faqs=[['Apakah harus login untuk memesan?',
'Pengunjung dapat melihat katalog tanpa login. Login atau daftar akun diperlukan sebelum membuat pesanan agar transaksi dan riwayat tersimpan pada akun pelanggan.'],
['Bagaimana cara memesan?',
'Pilih menu, atur jumlah dan pilihan tambahan jika tersedia, masukkan ke keranjang, lalu lanjutkan ke checkout. Periksa kembali jenis pesanan dan ringkasan pembayaran sebelum membuat pesanan.'],
['Apa pilihan jenis pesanan?',
'Dine-in untuk makan di warung dengan memilih meja, Takeaway untuk mengambil pesanan sendiri, dan Delivery untuk pengiriman ke alamat tujuan.'],
['Bagaimana pembayaran dilakukan?',
'Pilihan pembayaran ditampilkan saat checkout. Pembayaran QRIS diperiksa manual oleh admin. Untuk Delivery, biaya kirim dikonfirmasi lebih dahulu dan pembayaran dilakukan dengan QRIS.'],
['Bagaimana memantau pesanan?',
'Buka menu Pesanan, pilih transaksi, lalu lihat status terbaru. Gunakan Chat pada pesanan tersebut jika ingin menghubungi admin.'],
['Bagaimana cara membatalkan pesanan?',
'Tombol pembatalan tersedia pada detail pesanan selama statusnya masih memenuhi ketentuan pembatalan. Pembayaran QRIS yang sudah terverifikasi akan masuk proses refund manual oleh admin jika pembatalan disetujui.'],
['Bagaimana menggunakan voucher dan tiket bonus?',
'Voucher dimasukkan saat checkout dan hanya dapat digunakan satu kali per pelanggan. Tiket bonus dapat dipilih jika tersedia dan hanya berlaku satu kali untuk produk hadiah yang ditentukan.'],
['Kapan ulasan dapat diberikan?',
'Ulasan dapat dikirim setelah pesanan selesai. Satu transaksi memiliki satu ulasan dan ulasan diperiksa admin sebelum ditampilkan.']];
foreach($faqs as $i=>$f): ?><details><summary><?=e($f[0])?><?= icon('plus') ?></summary><p><?=e($f[1])?></p></details><?php endforeach;
?></div><div class="wmj-faq-more-wrap"><a class="landing-outline-btn wmj-faq-more" href="<?=APP_URL?>/index.php?r=info/faq">Baca semua pertanyaan <?=icon('arrow-right')?></a></div></div></div></section>

  <section id="ulasan-pelanggan" class="landing-section landing-reviews"><div class="landing-narrow"><div class="landing-center-head"><span class="landing-eyebrow">ULASAN PELANGGAN</span><h2>Rasa yang membuat mereka kembali.</h2><p>Ulasan asli dari pelanggan yang telah menyelesaikan pesanan.</p></div><?php $reviewItems=array_slice($publicReviews,
0,
8);
if(!$reviewItems): ?><div class="landing-empty-review">Belum ada ulasan pelanggan yang ditampilkan.</div><?php else: ?><div class="landing-review-carousel" data-review-carousel><div class="landing-review-viewport"><div class="landing-review-grid landing-review-track"><?php foreach($reviewItems as $r): ?><article><div class="landing-stars" aria-label="Rating <?= (int)$r['rating'] ?> dari 5"><?=str_repeat(icon('star'),
(int)$r['rating'])?><?=str_repeat(icon('star',
['class'=>'is-empty']),
5-(int)$r['rating'])?></div><p>“<?=nl2br(e($r['komentar']?:'Pelanggan memberikan rating tanpa komentar.'))?>”</p><strong><?=e($r['nama'])?></strong><small><?=date('d M Y',
strtotime($r['created_at']))?></small></article><?php endforeach;
?></div></div></div><?php endif;
?></div><div class="landing-reviews-more"><a class="landing-outline-btn" href="<?=APP_URL?>/index.php?r=info/reviews">Lihat semua ulasan <?=icon('arrow-right')?></a></div></section>

  <section id="lokasi" class="landing-section landing-location">
  <div class="landing-narrow landing-location-card store-location-card">
    
    <div class="landing-location-copy store-location-copy">
      <span class="landing-eyebrow">LOKASI &amp; JAM OPERASIONAL</span>
      <h2>Temukan lokasi <?=e($storeName)?>.</h2>

      
      <div class="landing-location-list">
        <span><?=icon('map-pin')?> <b><?=e($storeAddress)?></b></span>
        <span class="wmj-store-today"><?=icon('clock')?> <b><?=e(StoreLocationRules::todayLabel($storeSettings))?></b></span>
        <span><?=icon('utensils')?> <b>Dine-in · Takeaway · Delivery</b></span>
      </div>
      <?php if ($storeMapUrl): ?><a class="landing-outline-btn" href="<?=e($storeMapUrl)?>" target="_blank" rel="noopener noreferrer"><?=icon('map-pin')?> Buka lokasi di Google Maps</a>
      <?php else: ?><p>Lokasi Google Maps belum diatur.</p><?php endif; ?>
    </div>
      <div class="store-location-media wmj-store-photo"><?php if($storePhotoUrl): ?><img src="<?=e($storePhotoUrl)?>" alt="Foto <?=e($storeName)?>" loading="lazy"><?php else: ?><div data-store-photo-placeholder><?=icon('store')?> Foto toko belum tersedia</div><?php endif; ?></div>
  </div>
</section>
</main>
<?php require BASE_PATH.'/view/partials/footer.php';
?>
