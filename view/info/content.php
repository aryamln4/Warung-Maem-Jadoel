<?php
declare(strict_types=1);

$key = substr((string)($_GET['r'] ?? 'info/faq'), 5);
try { $storeSettings = (new ShippingModel())->settings(); }
catch (Throwable $e) { $storeSettings = []; error_log('[InfoPage] Pengaturan toko tidak tersedia: '.$e->getMessage()); }

$faqGroups = [
    'Tentang Warung Maem Jadoel' => [
        ['Apa itu website Warung Maem Jadoel?', 'Website ini adalah tempat untuk melihat katalog menu Warung Maem Jadoel, mengetahui harga dan ketersediaan produk, melihat informasi promo, lalu melakukan pemesanan secara online. Informasi toko seperti alamat dan jam operasional ditampilkan mengikuti pengaturan yang dikelola admin.'],
        ['Menu apa saja yang tersedia?', 'Pilihan menu dapat dilihat pada halaman Menu. Kategori, nama produk, deskripsi, harga, pilihan tambahan, dan stok ditampilkan sesuai data produk yang sedang aktif. Daftar menu dapat berubah mengikuti pembaruan dan ketersediaan stok toko.'],
        ['Apakah pengunjung bisa melihat menu tanpa login?', 'Bisa. Pengunjung dapat membuka landing page dan katalog untuk melihat produk. Login atau pendaftaran akun diperlukan ketika ingin melanjutkan proses pemesanan dan menyimpan transaksi ke riwayat akun.'],
    ],
    'Pemesanan' => [
        ['Bagaimana cara memesan?', 'Buka halaman Menu, pilih produk, tentukan jumlah serta pilihan tambahan jika tersedia, lalu masukkan ke keranjang. Periksa kembali isi keranjang, lanjutkan ke checkout, pilih jenis pesanan, lengkapi informasi yang diminta, dan buat pesanan.'],
        ['Apa perbedaan Dine-in, Takeaway, dan Delivery?', 'Dine-in berarti pesanan disajikan untuk dinikmati di warung dan pelanggan memilih meja yang tersedia. Takeaway berarti pelanggan mengambil pesanan sendiri. Delivery berarti pesanan dikirim ke alamat tujuan yang dipilih atau diisi saat checkout.'],
        ['Apakah saya harus memilih meja untuk Dine-in?', 'Ya. Untuk Dine-in, pilih nomor meja yang tersedia pada checkout. Pilihan meja mengikuti daftar meja aktif yang disediakan toko.'],
        ['Bagaimana pesanan Delivery diproses?', 'Pelanggan memasukkan atau memilih alamat tujuan. Admin memeriksa informasi pengiriman dan mengonfirmasi biaya kirim terlebih dahulu. Setelah total akhir ditampilkan, pelanggan menyelesaikan pembayaran QRIS. Pesanan diproses setelah pembayaran diperiksa dan dikonfirmasi admin.'],
        ['Apakah jumlah stok produk ditampilkan?', 'Ya. Katalog menampilkan stok terkini yang tercatat di sistem. Jika stok tidak mencukupi atau produk tidak aktif, produk tidak dapat dipesan seperti biasa. Ketersediaan dapat berubah ketika ada pesanan lain atau pembaruan stok oleh admin.'],
    ],
    'Pembayaran dan status pesanan' => [
        ['Metode pembayaran apa yang tersedia?', 'Untuk Dine-in dan Takeaway, pilihan pembayaran yang tersedia ditampilkan pada checkout, yaitu QRIS atau tunai. Untuk Delivery, pembayaran menggunakan QRIS setelah biaya pengiriman dikonfirmasi.'],
        ['Bagaimana cara membayar dengan QRIS?', 'Buka detail pesanan dan gunakan gambar QRIS yang ditampilkan. Bayar sesuai total akhir pada pesanan. Pembayaran QRIS diperiksa secara manual oleh admin melalui aplikasi bank, sehingga status pesanan berubah menjadi diproses setelah admin mengonfirmasi pembayaran.'],
        ['Mengapa pesanan Delivery belum menampilkan QRIS?', 'Biaya pengiriman perlu diperiksa dan dikonfirmasi admin terlebih dahulu. Setelah biaya kirim dan total akhir diperbarui, QRIS akan ditampilkan pada detail pesanan agar pelanggan membayar nominal yang benar.'],
        ['Bagaimana mengetahui perkembangan pesanan?', 'Buka menu Pesanan atau Riwayat Pesanan, lalu pilih transaksi yang ingin dilihat. Status akan mengikuti tahap layanan: Diproses, Siap Disajikan atau Siap Diambil atau Siap Diantar, kemudian tahap penyelesaian sesuai jenis pesanan.'],
        ['Untuk apa fitur Chat?', 'Chat digunakan untuk berkomunikasi dengan admin terkait pesanan yang dibuat, misalnya menyampaikan informasi pembayaran atau menanyakan perkembangan pesanan. Gunakan ruang chat pada pesanan terkait agar percakapan mudah ditelusuri.'],
    ],
    'Voucher, bonus, dan ulasan' => [
        ['Bagaimana cara menggunakan voucher?', 'Masukkan kode voucher pada bagian voucher di checkout. Potongan akan dihitung jika voucher masih aktif, belum melewati tanggal berlaku, memenuhi minimal belanja, dan kuotanya masih tersedia. Satu pelanggan hanya dapat menggunakan kode voucher yang sama satu kali.'],
        ['Bagaimana cara mendapatkan tiket bonus?', 'Program poin dapat memberikan poin dari jumlah unit produk berbayar pada pesanan yang selesai dan pembayarannya terverifikasi. Ketika jumlah poin mencapai ketentuan yang diatur toko, sistem menerbitkan tiket untuk produk hadiah. Ketentuan poin dan produk hadiah mengikuti pengaturan yang sedang berlaku.'],
        ['Bagaimana menggunakan tiket bonus?', 'Jika memiliki tiket yang tersedia, pilih tiket tersebut pada checkout. Tiket hanya dapat digunakan satu kali. Produk hadiah akan ditampilkan pada ringkasan pesanan. Tiket baru dianggap terpakai setelah pesanan selesai; jika pesanan dibatalkan sebelum selesai, reservasi tiket dilepaskan.'],
        ['Kapan saya dapat memberikan ulasan?', 'Ulasan tersedia setelah pesanan berstatus Selesai. Buka Riwayat Pesanan dan pilih transaksi yang ingin diberi ulasan. Satu transaksi hanya memiliki satu ulasan. Ulasan dapat diedit dalam waktu tujuh hari sejak pertama dikirim dan ditampilkan setelah diperiksa admin.'],
    ],
    'Pembatalan dan bantuan' => [
        ['Apakah pesanan bisa dibatalkan?', 'Tombol Batalkan Pesanan muncul pada detail pesanan selama transaksi masih berada pada tahap yang diizinkan oleh sistem. Pesanan yang sudah masuk tahap siap disajikan, siap diambil, atau siap diantar tidak dapat dibatalkan melalui tombol tersebut. Pilih alasan pembatalan sebelum mengonfirmasi.'],
        ['Bagaimana pengembalian dana QRIS?', 'Jika pembayaran QRIS sudah terverifikasi dan pembatalan disetujui, pengajuan refund akan masuk ke admin. Pengembalian dana dilakukan secara manual oleh admin. Status refund dapat dilihat pada detail pesanan. Website tidak mengirim dana kembali secara otomatis.'],
        ['Bagaimana jika ada kendala pada pesanan?', 'Buka detail pesanan dan gunakan fitur Chat untuk menghubungi admin. Sertakan nomor pesanan dan jelaskan kendalanya agar admin dapat memeriksa transaksi yang dimaksud.'],
    ],
];

$pages = [
    'privacy' => [
        'Kebijakan Privasi',
        'Kebijakan ini menjelaskan data yang digunakan ketika pengunjung membuat akun, melakukan pemesanan, berkomunikasi dengan warung, dan menggunakan fitur pada website Warung Maem Jadoel.',
        [
            ['Data akun', 'Website memproses informasi akun seperti nama, username, alamat email, dan nomor telepon jika diisi. Kata sandi disimpan dalam bentuk hash, bukan sebagai teks biasa. Data ini digunakan untuk autentikasi dan pengelolaan akun.'],
            ['Data alamat dan pengiriman', 'Untuk pesanan Delivery, website memproses nama penerima, nomor telepon, alamat tujuan, patokan, serta tautan lokasi atau peta jika diberikan. Informasi ini digunakan untuk memeriksa biaya pengiriman dan membantu pesanan sampai ke tujuan.'],
            ['Data pesanan dan pembayaran', 'Website menyimpan detail produk, jumlah, pilihan produk, jenis layanan, total transaksi, metode dan status pembayaran, voucher, tiket bonus, serta riwayat perubahan status. Data ini diperlukan untuk memproses pesanan, menampilkan riwayat, dan membuat laporan operasional.'],
            ['Chat dan ulasan', 'Pesan pada fitur Chat dan ulasan yang dikirim pelanggan disimpan agar komunikasi dan penilaian atas pesanan dapat dikelola. Ulasan yang disetujui untuk ditampilkan dapat muncul pada halaman publik website.'],
            ['Penggunaan dan akses data', 'Data digunakan untuk menjalankan layanan Warung Maem Jadoel, memproses transaksi, menangani pertanyaan, menjaga keamanan akun, dan menyusun catatan operasional. Akses pengelolaan data dibatasi pada akun administrator toko. Informasi pengiriman dapat digunakan seperlunya untuk mengantarkan pesanan.'],
            ['Cookie, sesi, dan keamanan', 'Website menggunakan sesi browser untuk menjaga status login dan membantu melindungi formulir. Jangan membagikan kata sandi dan biasakan keluar dari akun setelah menggunakan perangkat bersama. Pengelola menerapkan pengamanan aplikasi, tetapi pengguna tetap perlu menjaga keamanan perangkat dan akun masing-masing.'],
            ['Perubahan data atau pertanyaan privasi', 'Jika terdapat data akun atau informasi pesanan yang perlu diperiksa, hubungi pengelola melalui fitur Chat pada pesanan terkait. Permintaan akan ditinjau sesuai kebutuhan operasional dan catatan transaksi yang harus dipertahankan.'],
        ],
    ],
    'terms' => [
        'Syarat & Ketentuan',
        'Dengan menggunakan website Warung Maem Jadoel dan membuat pesanan, pelanggan dianggap telah membaca serta memahami ketentuan berikut.',
        [
            ['Akun dan informasi pelanggan', 'Pelanggan bertanggung jawab memberikan informasi akun dan data pengiriman yang benar serta menjaga kerahasiaan kata sandi. Aktivitas yang dilakukan melalui akun dianggap berasal dari pemilik akun sampai ada laporan penyalahgunaan yang dapat diperiksa.'],
            ['Menu, harga, dan stok', 'Nama produk, deskripsi, variasi, harga, dan stok mengikuti informasi yang ditampilkan pada website. Ketersediaan dapat berubah karena transaksi lain atau pembaruan stok. Produk yang tidak tersedia atau tidak aktif tidak dapat diproses seperti produk yang masih tersedia.'],
            ['Pembuatan pesanan', 'Pelanggan wajib memeriksa kembali produk, jumlah, pilihan tambahan, jenis layanan, alamat atau nomor meja, voucher, tiket bonus, dan total sebelum membuat pesanan. Pesanan tercatat pada akun dan dapat dipantau melalui menu Pesanan.'],
            ['Jenis layanan', 'Dine-in menggunakan nomor meja yang tersedia. Takeaway diambil oleh pelanggan di warung. Delivery dikirim ke alamat tujuan yang diberikan pelanggan dan hanya dapat dilayani sesuai jangkauan operasional toko.'],
            ['Pembayaran', 'Untuk Dine-in dan Takeaway, pelanggan mengikuti pilihan pembayaran yang tersedia pada checkout. Pembayaran QRIS diverifikasi manual oleh admin berdasarkan transaksi yang diterima. Untuk Delivery, biaya pengiriman dikonfirmasi admin terlebih dahulu dan pembayaran dilakukan melalui QRIS sesuai total akhir. Pesanan mulai diproses setelah pembayaran terverifikasi.'],
            ['Voucher dan tiket bonus', 'Voucher tunduk pada masa berlaku, minimal belanja, kuota, dan ketentuan yang ditampilkan. Satu kode voucher hanya dapat digunakan satu kali oleh setiap pelanggan. Tiket bonus hanya berlaku untuk produk hadiah yang ditentukan, mengikuti stok dan ketentuan program, serta hanya dapat digunakan satu kali.'],
            ['Pembatalan dan pengembalian dana', 'Pembatalan hanya dapat diajukan ketika status pesanan masih memenuhi ketentuan tombol pembatalan pada detail transaksi. Pengembalian dana untuk pembayaran QRIS yang telah terverifikasi diproses secara manual oleh admin setelah pengajuan diperiksa. Waktu pengembalian mengikuti proses transfer dan pemeriksaan pembayaran.'],
            ['Penyajian dan pengiriman', 'Status pesanan diperbarui oleh admin sesuai tahap operasional. Informasi nama kurir atau tautan pelacakan dapat diberikan jika tersedia. Tautan pelacakan merupakan informasi dari penyedia layanan pengiriman, bukan sistem pelacakan GPS milik website.'],
            ['Chat dan ulasan', 'Gunakan Chat untuk komunikasi yang berkaitan dengan pesanan. Ulasan hanya dapat diberikan pada transaksi yang telah selesai, satu ulasan per transaksi, dan dapat dimoderasi sebelum ditampilkan. Konten yang tidak relevan atau melanggar hukum dapat ditolak atau disembunyikan.'],
            ['Perubahan ketentuan', 'Informasi menu, promo, jadwal, dan ketentuan layanan dapat diperbarui mengikuti kebutuhan operasional Warung Maem Jadoel. Ketentuan yang tampil pada website menjadi acuan saat pelanggan melakukan pemesanan.'],
        ],
    ],
];

$title = match ($key) {
    'faq' => 'Pertanyaan yang Sering Diajukan',
    'blog' => 'Blog & Berita',
    'article' => 'Artikel',
    'location' => 'Lokasi & Jam Operasional',
    default => $pages[$key][0] ?? 'Informasi Warung',
};
$blogModel = new BlogModel();
$articles = $key === 'blog' ? $blogModel->published() : [];
$article = $key === 'article' ? $blogModel->findBySlug((string)($_GET['slug'] ?? '')) : null;
if ($key === 'article') {
    if (!$article) { http_response_code(404); $title = 'Artikel tidak ditemukan'; }
    else $title = (string)$article['judul'];
}
$storeName = trim((string)($storeSettings['nama_toko'] ?? '')) ?: 'Warung Maem Jadoel';
$storeAddress = trim((string)($storeSettings['alamat'] ?? '')) ?: 'Alamat toko belum diatur oleh admin.';
$storeMapUrl = StoreLocationRules::safeMaps($storeSettings['maps_url'] ?? '');
$storePhoto = StoreLocationRules::photo($storeSettings);
$storePhotoUrl = StoreLocationRules::imageUrl($storePhoto);
$weeklyHours = StoreLocationRules::weeklySummary($storeSettings);
$storeToday = StoreLocationRules::todayLabel($storeSettings);
require BASE_PATH.'/view/partials/header.php';
?>
<main class="customer-simple-page info-page">
  <div class="customer-simple-shell info-page-shell">
    <header class="info-page-heading">
      <span class="customer-eyebrow">INFORMASI RESMI WARUNG</span>
      <h1><?=e($title)?></h1>
      <?php if ($key === 'faq'): ?>
        <p class="customer-lead">Panduan singkat untuk mengenal Warung Maem Jadoel, melihat menu, membuat pesanan, membayar, dan memantau pesananmu.</p>
      <?php elseif ($key === 'blog'): ?>
        <p class="customer-lead">Cerita, informasi menu, pengumuman, dan kabar terbaru dari Warung Maem Jadoel.</p>
      <?php elseif (isset($pages[$key])): ?>
        <p class="customer-lead"><?=e($pages[$key][1])?></p>
      <?php elseif ($key === 'location'): ?>
        <p class="customer-lead">Lihat alamat toko, jam operasional, dan petunjuk menuju Warung Maem Jadoel. Informasi ini mengikuti pengaturan resmi toko.</p>
      <?php elseif ($key === 'article' && $article): ?>
        <p class="customer-lead">Informasi dan cerita dari Warung Maem Jadoel.</p>
      <?php endif; ?>
    </header>

    <?php if ($key === 'faq'): ?>
      <section class="info-content-card info-faq-card">
        <?php foreach ($faqGroups as $group => $questions): ?>
          <div class="info-faq-group">
            <h2><?=e($group)?></h2>
            <?php foreach ($questions as $i => [$question, $answer]): ?>
              <details class="info-faq-item">
                <summary><span><?=e($question)?></span><b aria-hidden="true">+</b></summary>
                <div class="info-faq-answer"><p><?=e($answer)?></p></div>
              </details>
            <?php endforeach; ?>
          </div>
        <?php endforeach; ?>
        <div class="info-help-note"><strong>Masih ada pertanyaan?</strong><span>Jika pertanyaan berkaitan dengan transaksi yang sudah dibuat, buka detail pesanan dan hubungi admin melalui fitur Chat.</span></div>
      </section>

    <?php elseif (isset($pages[$key])): ?>
      <section class="info-content-card info-policy-card">
        <?php foreach ($pages[$key][2] as $i => [$heading, $text]): ?>
          <article class="info-policy-section"><span class="info-section-number"><?=str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT)?></span><div><h2><?=e($heading)?></h2><p><?=e($text)?></p></div></article>
        <?php endforeach; ?>
      </section>

    <?php elseif ($key === 'location'): ?>
      <section class="info-location-grid">
        <article class="info-content-card info-location-main">
          <span class="info-card-kicker">ALAMAT TOKO</span>
          <h2><?=e($storeName)?></h2>
          <p class="info-location-address"><?=icon('map-pin')?> <?=e($storeAddress)?></p>
          <p class="info-location-today"><?=icon('clock')?> <?=e($storeToday)?></p>
          <?php if ($storeMapUrl): ?>
            <a class="btn btn-primary info-map-button" href="<?=e($storeMapUrl)?>" target="_blank" rel="noopener noreferrer"><?=icon('map-pin')?> Buka di Google Maps</a>
          <?php else: ?>
            <div class="info-muted-notice">Tautan Google Maps belum ditambahkan oleh admin. Silakan periksa kembali informasi lokasi beberapa waktu lagi.</div>
          <?php endif; ?>
          <div class="info-location-services"><strong>Jenis layanan</strong><div><span>Dine-in</span><span>Takeaway</span><span>Delivery</span></div><p>Untuk Delivery, biaya pengiriman diperiksa dan dikonfirmasi admin sebelum pelanggan menyelesaikan pembayaran.</p></div>
        </article>
        <aside class="info-content-card info-location-side">
          <?php if ($storePhotoUrl): ?><img class="info-location-photo" src="<?=e($storePhotoUrl)?>" alt="Foto <?=e($storeName)?>" loading="lazy"><?php else: ?><div class="info-location-photo-placeholder"><?=icon('store')?><span>Foto toko belum tersedia</span></div><?php endif; ?>
          <h2>Jam operasional</h2>
          <?php if ($weeklyHours): ?>
            <div class="info-hours-list"><?php foreach ($weeklyHours as $group): ?><div><strong><?=e($group['days'])?></strong><span><?=e($group['hours'])?></span></div><?php endforeach; ?></div>
          <?php else: ?>
            <p class="text-muted-custom mb-0"><?=e(trim((string)($storeSettings['jam_buka'] ?? '')) ?: 'Jadwal operasional belum diatur oleh admin.')?></p>
          <?php endif; ?>
        </aside>
      </section>

    <?php elseif ($key === 'blog'): ?>
      <section class="info-blog-list">
        <?php if (!$articles): ?>
          <div class="info-content-card info-empty-state"><span><?=icon('newspaper')?></span><h2>Belum ada berita terbaru</h2><p>Artikel dan pengumuman dari Warung Maem Jadoel akan ditampilkan di halaman ini setelah diterbitkan.</p></div>
        <?php else: ?>
          <div class="phase2-grid info-blog-grid">
            <?php foreach ($articles as $item): $plain = trim(strip_tags((string)$item['isi'])); preg_match('/^.{0,180}/us', $plain, $excerptMatch); $excerpt = $excerptMatch[0] ?? ''; ?>
              <article class="phase2-card info-blog-card">
                <?php if (!empty($item['gambar'])): ?><img class="phase2-photo" loading="lazy" src="<?=APP_URL.'/'.e($item['gambar'])?>" alt="<?=e($item['judul'])?>"><?php else: ?><div class="info-blog-placeholder"><?=icon('newspaper')?></div><?php endif; ?>
                <small class="info-blog-date"><?=e(date('d M Y', strtotime($item['tanggal_publikasi'])))?></small>
                <h2><?=e($item['judul'])?></h2>
                <p><?=e($excerpt . (strlen($plain) > strlen($excerpt) ? '…' : ''))?></p>
                <a class="info-read-more" href="<?=APP_URL?>/index.php?r=info/article&amp;slug=<?=e($item['slug'])?>">Baca selengkapnya <?=icon('arrow-right')?></a>
              </article>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </section>

    <?php elseif ($key === 'article' && $article): ?>
      <article class="info-content-card blog-article-detail info-article-card">
        <p class="info-blog-date"><?=e(date('d M Y', strtotime($article['tanggal_publikasi'])))?></p>
        <?php if (!empty($article['gambar'])): ?><img class="info-article-photo" src="<?=APP_URL.'/'.e($article['gambar'])?>" alt="<?=e($article['judul'])?>" loading="lazy"><?php endif; ?>
        <div class="blog-article-body"><?=nl2br(e($article['isi']))?></div>
        <a class="info-back-link" href="<?=APP_URL?>/index.php?r=info/blog"><?=icon('arrow-left')?> Kembali ke Blog &amp; Berita</a>
      </article>
    <?php else: ?>
      <section class="info-content-card"><h2>Informasi belum tersedia</h2><p>Halaman yang kamu cari belum tersedia. Silakan kembali ke halaman utama Warung Maem Jadoel.</p><a href="<?=APP_URL?>/index.php?r=landing">Kembali ke beranda</a></section>
    <?php endif; ?>
  </div>
</main>
<?php require BASE_PATH.'/view/partials/footer.php'; ?>
