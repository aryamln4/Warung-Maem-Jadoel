# Dokumentasi Sistem Terkini — Warung Maem Jadoel

**Versi dokumen:** 1.0  
**Tanggal audit:** 14 Desember 2026  
**Status:** dokumentasi teknis berdasarkan kode dan skema yang diperiksa; bukan sertifikat bahwa seluruh fungsi telah lulus uji produksi.

Dokumen ini menggantikan catatan desain, diagram, revisi, hotfix, dan laporan pengujian lama yang sebelumnya tersebar di folder `docs/`. Informasi historis yang tidak lagi mewakili implementasi aktif tidak dipertahankan sebagai spesifikasi sistem.

---

## 1. Ringkasan sistem

Warung Maem Jadoel adalah aplikasi web untuk pemesanan makanan dan pengelolaan operasional warung. Sistem menyediakan website publik, area pelanggan, dan panel administrator. Data akun, katalog, pesanan, persediaan, percakapan, dan keuangan disimpan pada MySQL/MariaDB.

**Tujuan utama sistem:**
- Menampilkan informasi warung dan katalog produk kepada pengunjung.
- Memungkinkan pelanggan membuat pesanan Dine-in, Takeaway, atau Delivery.
- Membantu admin mengelola pesanan, produk, persediaan, pelanggan, konten, dan keuangan.
- Menyimpan riwayat transaksi dan perubahan persediaan agar dapat ditelusuri.

Sistem saat ini lebih tepat dideskripsikan sebagai **website pemesanan mandiri (self-order) dengan panel back-office**, bukan aplikasi kasir/POS penuh.

## 2. Teknologi dan arsitektur

| Bagian | Implementasi |
|---|---|
| Bahasa backend | PHP Native, menggunakan pola MVC sederhana |
| Entry point | `index.php` sebagai front controller dan router berbasis parameter `r` |
| Konfigurasi | `config/config.php`, `config/app.php`, `config/database.php` |
| Database | MySQL/MariaDB melalui PDO dan prepared statements |
| Model | Folder `model/` untuk akses data dan aturan bisnis |
| Controller | Folder `controller/` untuk menerima request dan mengatur proses |
| Tampilan | Folder `view/` untuk halaman publik, pelanggan, dan admin |
| Service | Folder `services/`, antara lain `Mailer.php` dan `RewardService.php` |
| Frontend | CSS khusus dan JavaScript vanilla; tidak menggunakan framework CSS eksternal |
| Email | PHPMailer melalui SMTP untuk pengiriman tautan reset kata sandi |
| Sesi | PHP session dengan pemisahan sesi admin dan pelanggan |

### 2.1 Struktur folder penting

```text
warung-maem-jadoel/
├── config/          # bootstrap, konfigurasi aplikasi dan database
├── controller/      # pengendali request
├── model/            # query database dan aturan bisnis
├── services/         # layanan email dan reward
├── view/             # halaman publik, pelanggan, admin, dan autentikasi
├── database/         # SQL instalasi dan migrasi
├── public/           # entry point publik, CSS, JS, gambar, dan upload
├── tests/            # unit test dan browser/fixture test
├── docs/             # dokumentasi sistem terkini
├── index.php         # front controller utama
├── .env.example      # contoh konfigurasi tanpa kredensial asli
└── README.md         # pintu masuk dokumentasi
```

### 2.2 Alur request

1. Browser mengirim request ke `index.php`.
2. `config/app.php` memuat konfigurasi, model, service, dan controller.
3. `index.php` membaca parameter route `r` dan memeriksa sesi/role.
4. Controller menjalankan aturan proses dan memanggil model.
5. Model membaca atau memperbarui database menggunakan PDO.
6. Controller menampilkan view atau mengembalikan respons JSON/redirect.

Semua request POST browser melewati pemeriksaan CSRF global. Akses route `admin/*` memerlukan sesi admin yang masih valid. Route transaksi pelanggan memerlukan sesi pelanggan.

## 3. Aktor dan hak akses

| Aktor | Hak akses dan aktivitas |
|---|---|
| Pengunjung | Melihat landing page, katalog publik, informasi toko, FAQ, blog/artikel, syarat, privasi, registrasi, dan login. |
| Pelanggan | Mengelola profil dan alamat, melihat katalog, mengelola keranjang, checkout, melihat pesanan, membatalkan pesanan sesuai aturan, chat dengan admin, melihat reward, dan memberi ulasan. |
| Admin | Mengelola pesanan, produk, kategori, topping, stok, bahan baku, resep, voucher, reward, meja, toko, pelanggan, ulasan, chat, blog/berita, CRM, pembatalan/refund, dan keuangan. |
| Gmail SMTP | Layanan eksternal untuk mengirim email reset kata sandi kepada alamat pelanggan yang ditemukan di database. |

Tidak terdapat role Staff Operasional terpisah pada implementasi saat ini. Login admin dan pelanggan memakai proses autentikasi terpadu; role ditentukan dari record akun di server, bukan dari pilihan role yang dikirim browser.

## 4. Modul dan fitur yang tersedia

### 4.1 Website publik

- Landing page Warung Maem Jadoel.
- Katalog/menu publik.
- Informasi lokasi, alamat, tautan Google Maps, dan jadwal toko.
- FAQ, blog, detail artikel, syarat dan ketentuan, serta kebijakan privasi.
- Form login, registrasi, dan lupa kata sandi.
- Informasi voucher dan ulasan pelanggan yang ditampilkan.

### 4.2 Area pelanggan

- Registrasi dan login.
- Profil pelanggan.
- Buku alamat pelanggan dengan satu alamat utama.
- Katalog menu, pilihan topping, dan level pedas jika diaktifkan pada produk.
- Keranjang permanen yang disimpan per akun.
- Checkout untuk Dine-in, Takeaway, dan Delivery.
- Penggunaan voucher dan tiket reward.
- Detail, status, dan riwayat pesanan.
- Pembatalan pesanan sesuai status dan metode pembayaran.
- Chat per pesanan dengan admin.
- Ulasan setelah transaksi selesai.
- Riwayat pembatalan dan refund.

### 4.3 Panel admin

| Menu admin | Fungsi |
|---|---|
| Dashboard | Ringkasan penjualan, pesanan berjalan, dan indikator stok. |
| Pesanan | Melihat antrean, mengonfirmasi pembayaran, mengubah status pesanan, memeriksa jarak/ongkir Delivery, dan menyimpan informasi kurir/link lacak. |
| Produk & Stok | Mengelola produk, stok produk, stok bahan baku, resep, kategori, topping, voucher, dan pengaturan poin reward. |
| Operasional | Mencatat pengeluaran operasional dan mengelola nomor meja. |
| Chat | Membaca dan membalas percakapan pelanggan berdasarkan pesanan. |
| Pelanggan & Ulasan | Melihat pelanggan, memblokir/mengaktifkan akun pelanggan, serta menampilkan/menyembunyikan ulasan. |
| Pembatalan & Refund | Memeriksa catatan pembatalan dan menandai refund QRIS manual yang telah diselesaikan. |
| Blog & Berita | Menambah, mengubah, dan menghapus artikel beserta gambar. |
| CRM | Mengelompokkan pelanggan berdasarkan transaksi selesai dan aktivitas terakhir. |
| Keuangan | Melihat ringkasan pemasukan, penjualan, pengeluaran, refund, tren, dan mengekspor laporan. |
| Pengaturan Toko | Mengatur identitas toko, alamat, link Maps, jadwal mingguan, foto lokasi, dan gambar QRIS toko. |

## 5. Aturan bisnis dan alur utama

### 5.1 Autentikasi dan reset kata sandi

- Login menggunakan email dan kata sandi.
- Server memeriksa akun admin pada tabel `users` dan pelanggan pada tabel `pelanggan`.
- Sesi admin (`admin_id`) dan pelanggan (`customer_id`) dipisahkan.
- Reset kata sandi yang tersedia ditujukan untuk akun pelanggan.
- Email penerima reset selalu diambil dari record pelanggan di database, bukan ditentukan oleh alamat SMTP pengirim.
- Token reset disimpan dalam bentuk hash, memiliki masa berlaku satu jam, dan hanya dapat digunakan sekali.
- PHPMailer mengirim tautan melalui SMTP; URL tautan dibentuk menggunakan `APP_URL`.

### 5.2 Jenis pesanan dan metode pembayaran

| Jenis pesanan | Pilihan meja | Metode pembayaran |
|---|---|---|
| Dine-in | Wajib memilih meja aktif saat checkout | QRIS atau tunai |
| Takeaway | Tidak menggunakan meja | QRIS atau tunai |
| Delivery | Memerlukan alamat pelanggan dan link Google Maps | QRIS saja; tunai/COD tidak diterima |

QR yang ditempel di warung merupakan QR eksternal menuju alamat website. Sistem tidak membuat token QR per meja. Untuk Dine-in, pelanggan memilih meja ketika checkout.

### 5.3 Pembayaran QRIS yang aktif saat ini

**Implementasi aktif menggunakan gambar QRIS statis milik toko.** Admin mengunggah gambar QRIS melalui Pengaturan Toko. Pelanggan memindai gambar tersebut untuk membayar, kemudian admin memverifikasi pembayaran melalui panel Pesanan.

Dengan demikian:
- Sistem tidak membuat QRIS dinamis untuk setiap transaksi pada alur aktif.
- Verifikasi pembayaran QRIS dilakukan manual oleh admin.
- Tidak ada callback/webhook Midtrans aktif pada router saat ini.
- `services/QrisGateway.php` berisi adapter Midtrans, tetapi tidak dimuat oleh bootstrap aktif dan tidak dipanggil oleh alur checkout/konfirmasi yang berjalan. File tersebut tidak boleh dijadikan bukti bahwa integrasi Midtrans telah aktif.

### 5.4 Alur Delivery

1. Pelanggan memilih alamat yang tersimpan dan memiliki informasi alamat serta tautan Google Maps yang valid.
2. Sistem membuat pesanan Delivery dengan status menunggu pemeriksaan lokasi/ongkir.
3. Admin memeriksa rute melalui tautan Maps dan memasukkan jarak berdasarkan pemeriksaan tersebut.
4. Jarak harus lebih dari 0 km dan maksimal 10 km.
5. Server menghitung ongkir: Rp10.000 untuk 1 km pertama, lalu tambahan Rp2.000 setiap 500 meter berikutnya.
6. Jika jarak diterima, total pesanan diperbarui dan pelanggan dapat membayar melalui QRIS toko.
7. Setelah pembayaran diverifikasi, admin memproses pesanan, mengisi informasi kurir/link lacak bila tersedia, lalu memperbarui status pengiriman.

Perhitungan jarak tidak dilakukan otomatis oleh Google Maps API. Link Maps digunakan sebagai referensi lokasi; admin memasukkan jarak yang diperiksa.

### 5.5 Status pesanan

Alur status baru yang digunakan:

- **Dine-in:** `DITERIMA → DIPROSES → SELESAI`
- **Takeaway:** `DITERIMA → DIPROSES → SIAP_DIAMBIL → SELESAI`
- **Delivery:** `DITERIMA → DIPROSES → SIAP_DIANTAR → DIKIRIM → SELESAI`

Sebelum masuk ke status `DITERIMA`, pesanan dapat berada pada `MENUNGGU_PEMBAYARAN` atau `MENUNGGU_KONFIRMASI`, tergantung jenis pesanan dan metode pembayaran. Status lama seperti `DIKEMAS`, `SEDANG_DIANTAR`, `SIAP_DISAJIKAN`, dan `DISAJIKAN` masih terdapat untuk kompatibilitas transaksi terdahulu.

### 5.6 Keranjang, stok, dan resep

- Keranjang tersimpan di database berdasarkan akun pelanggan.
- Harga, pilihan topping/level, status aktif produk, dan kuantitas diperiksa kembali di server saat checkout.
- Pembuatan pesanan menggunakan transaksi database dan penguncian data untuk mengurangi risiko stok negatif atau checkout ganda.
- Stok produk dan bahan baku berdasarkan resep dikurangi/dicadangkan ketika pesanan dibuat.
- Setiap produk yang dijual melalui alur ini harus memiliki resep yang sesuai agar pemakaian bahan dapat dihitung.
- Lot bahan digunakan dengan prinsip FEFO (yang lebih dahulu kedaluwarsa digunakan lebih dahulu); lot kedaluwarsa tidak digunakan untuk produksi/pesanan.
- Jika pesanan dibatalkan sesuai aturan, stok produk dan bahan baku yang sudah dicadangkan dipulihkan satu kali.

### 5.7 Pembatalan dan refund

- Pelanggan hanya dapat membatalkan pesanan pada status awal yang diizinkan oleh aturan sistem.
- Pembatalan pesanan QRIS yang sudah terverifikasi dapat menghasilkan pengajuan refund.
- Admin melakukan pengembalian dana secara manual di luar sistem, lalu mencatat referensi/catatan dan menandai refund selesai.
- Sistem mencatat refund selesai sebagai pengeluaran pada laporan keuangan.
- Refund bukan transfer otomatis melalui payment gateway.

### 5.8 Voucher dan reward

- Voucher mendukung tipe nominal, persentase, dan potongan ongkir.
- Validasi voucher mempertimbangkan status aktif, periode berlaku, kuota, kuota per pelanggan, dan minimal belanja.
- Satu unit produk berbayar yang memenuhi ketentuan menghasilkan satu poin setelah pembayaran terverifikasi dan pesanan selesai.
- Ketika poin mencapai ambang yang ditentukan admin, sistem menerbitkan tiket reward.
- Tiket dapat dipilih saat checkout; tiket baru dianggap terpakai setelah pesanan selesai.

### 5.9 CRM

Segmentasi CRM dihitung dari transaksi yang selesai dan terverifikasi:
- `BARU`: belum memiliki transaksi selesai.
- `REGULER`: memiliki 1–5 transaksi selesai.
- `LOYAL`: memiliki lebih dari 5 transaksi selesai.

Status aktivitas berdasarkan transaksi terakhir:
- `AKTIF`: transaksi terakhir dalam 30 hari.
- `PERLU_PERHATIAN`: 31–90 hari.
- `TIDAK_AKTIF`: lebih dari 90 hari.
- `BELUM`: belum memiliki transaksi selesai.

## 6. Diagram sistem

### 6.1 Use case ringkas

```mermaid
flowchart LR
    V[Pengunjung]
    C[Pelanggan]
    A[Admin]
    M[(MySQL)]
    E[Gmail SMTP]

    subgraph S[Sistem Warung Maem Jadoel]
      U1((Melihat halaman publik dan katalog))
      U2((Registrasi dan login))
      U3((Reset kata sandi))
      U4((Mengelola profil dan alamat))
      U5((Mengelola keranjang dan checkout))
      U6((Melihat dan membatalkan pesanan))
      U7((Chat dan memberi ulasan))
      U8((Menggunakan voucher dan reward))
      U9((Mengelola pesanan dan pembayaran))
      U10((Mengelola produk dan persediaan))
      U11((Mengelola toko dan konten))
      U12((Mengelola pelanggan, CRM, dan ulasan))
      U13((Mengelola refund dan keuangan))
    end

    V --- U1
    V --- U2
    C --- U1
    C --- U2
    C --- U3
    C --- U4
    C --- U5
    C --- U6
    C --- U7
    C --- U8
    A --- U2
    A --- U7
    A --- U9
    A --- U10
    A --- U11
    A --- U12
    A --- U13
    U3 --- E
    U1 --- M
    U2 --- M
    U4 --- M
    U5 --- M
    U6 --- M
    U7 --- M
    U8 --- M
    U9 --- M
    U10 --- M
    U11 --- M
    U12 --- M
    U13 --- M
```

### 6.2 DFD konteks

```mermaid
flowchart LR
    V[Pengunjung] -->|Permintaan halaman dan registrasi| S((Sistem Warung Maem Jadoel))
    C[Pelanggan] -->|Profil, alamat, keranjang, pesanan, chat| S
    S -->|Katalog, status pesanan, riwayat, informasi| C
    A[Admin] -->|Pengelolaan data, verifikasi, operasional| S
    S -->|Dashboard, antrean, laporan| A
    S -->|Permintaan kirim email reset| G[Gmail SMTP]
    G -->|Hasil pengiriman email| S
    S <--> D[(Database MySQL/MariaDB)]
```

### 6.3 Aktivitas checkout dan pemrosesan pesanan

```mermaid
flowchart TD
    A[Mulai dari katalog] --> B[Pelanggan menambah produk ke keranjang]
    B --> C[Checkout dan memilih jenis pesanan]
    C --> D{Jenis pesanan?}
    D -->|Dine-in| E[Pilih meja aktif]
    D -->|Takeaway| F[Tanpa meja]
    D -->|Delivery| G[Pilih alamat dan link Maps]
    E --> H[Validasi keranjang, harga, stok, dan voucher]
    F --> H
    G --> H
    H --> I{Data valid dan stok cukup?}
    I -->|Tidak| J[Tampilkan kesalahan dan minta periksa ulang]
    I -->|Ya| K[Simpan pesanan dan detail]
    K --> L[Cadangkan stok produk dan bahan berdasarkan resep]
    L --> M{Delivery?}
    M -->|Ya| N[Admin memeriksa jarak dan mengonfirmasi ongkir]
    M -->|Tidak| O[Menunggu pembayaran/konfirmasi admin]
    N --> O
    O --> P[Admin memverifikasi QRIS atau pembayaran tunai]
    P --> Q{Pembayaran terverifikasi?}
    Q -->|Tidak/ditolak| R[Pembatalan dan pemulihan stok sesuai aturan]
    Q -->|Ya| T[Pesanan diterima dan diproses]
    T --> U{Jenis pesanan?}
    U -->|Dine-in| V[Selesai setelah diproses]
    U -->|Takeaway| W[Siap diambil lalu selesai]
    U -->|Delivery| X[Siap diantar, dikirim, lalu selesai]
    V --> Y[Catat jurnal dan reward]
    W --> Y
    X --> Y
```

### 6.4 ERD konseptual entitas aktif

Diagram berikut adalah gambaran relasi inti untuk laporan, bukan pengganti seluruh definisi kolom pada SQL.

```mermaid
erDiagram
    USERS ||--o{ BLOG_POSTS : menulis
    PELANGGAN ||--o{ ALAMAT_PELANGGAN : memiliki
    PELANGGAN ||--o| KERANJANG : memiliki
    KERANJANG ||--o{ KERANJANG_ITEM : berisi
    MENU ||--o{ KERANJANG_ITEM : dipilih
    KATEGORI_MENU ||--o{ MENU : mengelompokkan
    MENU ||--o| STOK_PRODUK : memiliki
    STOK_PRODUK ||--o{ KARTU_STOK : mencatat
    MENU ||--o{ MENU_TOPPING : menawarkan
    TOPPING ||--o{ MENU_TOPPING : tersedia
    PELANGGAN ||--o{ TRANSAKSI_PENJUALAN : membuat
    MEJA o|--o{ TRANSAKSI_PENJUALAN : dipilih
    TRANSAKSI_PENJUALAN ||--|{ DETAIL_TRANSAKSI : memiliki
    MENU ||--o{ DETAIL_TRANSAKSI : dipesan
    TRANSAKSI_PENJUALAN ||--o| PENGIRIMAN : memiliki
    TRANSAKSI_PENJUALAN ||--o| CHAT_THREAD : memiliki
    CHAT_THREAD ||--o{ CHAT_PESAN : berisi
    VOUCHER ||--o{ VOUCHER_REDEMPTION : digunakan
    TRANSAKSI_PENJUALAN ||--o| RESERVASI_STOK : mencadangkan
    TRANSAKSI_PENJUALAN ||--o| JURNAL_PENJUALAN : membukukan
    TRANSAKSI_PENJUALAN ||--o| PENGEMBALIAN_PESANAN : mencatat
    PELANGGAN ||--o{ ULASAN_PELANGGAN : menulis
    TRANSAKSI_PENJUALAN ||--o| ULASAN_PELANGGAN : dinilai
    BAHAN_BAKU ||--o{ LOT_BAHAN : memiliki
    BAHAN_BAKU ||--o{ PEMBELIAN_BAHAN : dibeli
    BAHAN_BAKU ||--o{ RESEP_PRODUK : digunakan
    MENU ||--o{ RESEP_PRODUK : memakai
    LOT_BAHAN ||--o{ PEMAKAIAN_BAHAN_PESANAN : dikonsumsi
```

## 7. Ringkasan database

File `database/database.sql` pada arsip berisi **41 definisi tabel**. Kode aktif juga membutuhkan tabel/kolom tambahan yang disediakan oleh beberapa migrasi. Kelompok data utamanya:

| Kelompok | Tabel utama |
|---|---|
| Akun dan autentikasi | `users`, `pelanggan`, `password_resets`, `membership` |
| Katalog | `kategori_menu`, `menu`, `topping`, `menu_topping` |
| Keranjang dan pesanan | `keranjang`, `keranjang_item`, `transaksi_penjualan`, `detail_transaksi`, `nomor_pesanan_harian`, `meja` |
| Alamat dan pengiriman | `alamat_pelanggan`, `pengaturan_toko`, `profil_toko_lokasi`, `pengiriman` |
| Voucher dan reward | `voucher`, `voucher_redemption`, `voucher_ongkir_snapshot`, `reward_settings`, `reward_point_log`, `reward_tickets` |
| Chat dan ulasan | `chat_thread`, `chat_pesan`, `ulasan_pelanggan` |
| Persediaan dan resep | `stok_produk`, `kartu_stok`, `bahan_baku`, `pembelian_bahan`, `kartu_stok_bahan`, `lot_bahan`, `resep_produk`, `pemakaian_bahan_pesanan`, `reservasi_stok` |
| Keuangan dan pembatalan | `keuangan`, `jurnal_penjualan`, `pengembalian_pesanan` |
| Konten dan pendukung | `blog_posts`, `system_notifications` |

### 7.1 Tabel yang masih tersimpan tetapi bukan alur utama UI saat ini

Beberapa tabel lama/opsional tetap berada di skema untuk menjaga kompatibilitas atau kemungkinan pengembangan berikutnya:
- `wishlist`: route wishlist pelanggan saat ini diarahkan kembali ke katalog.
- `produk_foto` dan `ulasan_produk`: skema galeri foto/ulasan per produk belum menjadi alur utama yang dipakai controller aktif; foto katalog aktif menggunakan kolom `menu.foto`, sedangkan ulasan aktif memakai `ulasan_pelanggan`.
- `bonus_produk` dan `reward_log`: data/aturan reward lama dipertahankan; alur poin dan tiket reward aktif menggunakan `reward_settings`, `reward_point_log`, dan `reward_tickets`.

## 8. Catatan penting konsistensi database

**Jangan menganggap `database/database.sql` saja sudah mencakup seluruh struktur yang dibutuhkan kode terkini.** Audit menemukan beberapa kolom/tabel yang dipakai model/controller tetapi dibuat melalui file migrasi terpisah.

Untuk database baru berbasis `database/database.sql` pada arsip ini, struktur tambahan yang diperlukan oleh kode terkini meliputi:

| File migrasi | Perubahan yang dibutuhkan kode |
|---|---|
| `database/migration_tahap1.sql` | Menambah `stock_reversed_at`, `reward_ticket_id`, `poin_reward`, tabel `reward_settings`, `reward_point_log`, `reward_tickets`, `blog_posts`, serta memperluas enum jenis pengembalian agar mencakup `PEMBATALAN`. |
| `database/migration_address_details.sql` | Menambah rincian alamat `jalan`, `rt`, `rw`, `kelurahan`, `kecamatan`, `kota`, `provinsi`, dan `kode_pos`. |
| `database/migration_delivery_maps.sql` | Menambah `pengiriman.maps_url`. |
| `database/migration_inventory_recipe_tabs.sql` | Menambah `bahan_baku.archived_at`, `resep_produk.satuan_resep`, penanda pemakaian/pemulihan bahan pada transaksi, serta tabel `pemakaian_bahan_pesanan`. |

Pada database yang sudah berjalan, **backup terlebih dahulu dan periksa struktur sebelum menjalankan migrasi**. Sebagian migrasi bersifat satu kali dan dapat gagal jika dijalankan ulang. File `migration_admin_phase1.sql` dan `migration_delivery_two_stage_review.sql` ditujukan untuk skema lama tertentu; jangan jalankan otomatis pada database yang sudah memiliki struktur/status terkini. `migration_admin_phase2.sql` dan `migration_store_location.sql` dapat menjadi referensi pemulihan objek untuk database lama, tetapi objek terkait sudah ada di `database/database.sql` pada arsip ini.

File di `database/legacy-migrations/` merupakan catatan migrasi versi terdahulu, bukan daftar migrasi yang harus dijalankan seluruhnya pada database baru.

**Rekomendasi teknis berikutnya:** konsolidasikan SQL instalasi bersih agar semua tabel dan kolom yang diperlukan versi kode terbaru tersedia dalam satu skrip instalasi yang telah diuji. Pekerjaan konsolidasi SQL ini belum dilakukan dalam revisi dokumentasi ini.

## 9. Konfigurasi aplikasi dan deployment

### 9.1 Variabel lingkungan

Buat `.env` dari `.env.example`, lalu isi sesuai lingkungan. Jangan memasukkan kredensial asli ke dokumentasi, Git, atau ZIP yang dibagikan.

Variabel utama:

```dotenv
APP_ENV=production
APP_DEBUG=0
APP_URL=https://warung-maem-jadoel.wuaze.com
APP_TIMEZONE=Asia/Jakarta

DB_HOST=HOST_DATABASE_DARI_PANEL
DB_PORT=3306
DB_NAME=NAMA_DATABASE_DARI_PANEL
DB_USER=USERNAME_DATABASE_DARI_PANEL
DB_PASS=PASSWORD_DATABASE

SMTP_HOST=smtp.gmail.com
SMTP_PORT=587
SMTP_ENCRYPTION=tls
SMTP_USERNAME=ALAMAT_GMAIL_PENGIRIM
SMTP_PASSWORD=APP_PASSWORD_GMAIL
MAIL_FROM=ALAMAT_GMAIL_PENGIRIM
MAIL_FROM_NAME="Warung Maem Jadoel"
```

- `APP_URL` harus mengikuti domain dan protokol website yang benar. Pada localhost, gunakan URL lokal; pada hosting, gunakan domain hosting.
- Konfigurasi URL memiliki fallback deteksi host/protokol/folder. Walaupun demikian, nilai `APP_URL` eksplisit yang sesuai domain tetap disarankan.
- SMTP Gmail menggunakan port 587 dengan STARTTLS. `SMTP_USERNAME` adalah akun autentikasi dan `MAIL_FROM` adalah alamat pengirim; untuk konfigurasi Gmail sederhana keduanya menggunakan akun yang sama.
- `SMTP_PASSWORD` harus berupa Google App Password, bukan kata sandi login Gmail. Masukkan tanpa spasi.
- `.env.local` hanya dibaca untuk request localhost ketika `APP_ENV=development`; file ini tidak digunakan untuk menimpa konfigurasi hosting.
- `.env` dan `.env.local` tidak boleh dibagikan. Gunakan `.env.example` sebagai template.

### 9.2 Hosting

Untuk deployment ke InfinityFree atau hosting Apache sejenis:
1. Buat database MySQL dari panel hosting dan catat host, nama database, username, serta password.
2. Upload source proyek ke direktori hosting yang sesuai.
3. Buat `.env` berdasarkan `.env.example` dan isi kredensial database serta SMTP.
4. Atur `APP_ENV=production`, `APP_DEBUG=0`, dan `APP_URL` sesuai domain HTTPS.
5. Pastikan folder upload yang digunakan aplikasi dapat ditulis oleh PHP, terutama folder gambar QRIS, foto toko, dan gambar blog.
6. Impor skema dan migrasi yang diperlukan setelah backup/validasi urutan migrasi.
7. Uji login, reset kata sandi, pesanan, konfirmasi QRIS manual, pengiriman, stok, dan laporan sebelum digunakan pelanggan.

File `.htaccess` pada root membatasi akses langsung ke direktori internal seperti `config`, `controller`, `model`, `services`, `view`, `database`, `docs`, `vendor`, dan `tests`. Jangan menonaktifkan aturan perlindungan tersebut saat deployment.

## 10. Keamanan dan batasan operasional

- Gunakan HTTPS pada hosting.
- Aktifkan CSRF token pada form POST.
- Password akun disimpan menggunakan `password_hash()` dan diverifikasi dengan `password_verify()`.
- Gunakan PDO prepared statements untuk query dengan input pengguna.
- Admin dan pelanggan memiliki sesi/akses berbeda; pelanggan tidak dapat mengakses route admin.
- Token reset disimpan dalam bentuk hash, dibatasi waktu, dan sekali pakai.
- Validasi unggahan gambar berdasarkan MIME, format, dan ukuran maksimum 6 MB.
- Jangan publikasikan `.env`, `.env.local`, App Password Gmail, kredensial database, atau payment key.
- Refund QRIS dilakukan manual di luar sistem dan baru dicatat selesai oleh admin.
- Link kurir disimpan sebagai informasi pelacakan; pemesanan kurir tidak terintegrasi otomatis dengan layanan ojol/ekspedisi.
- Sistem belum menjalani audit penetrasi dan uji beban produksi.

## 11. Status pengujian dari audit arsip

Pengujian berikut dijalankan ulang pada lingkungan audit terhadap source di ZIP, bukan terhadap database atau hosting pengguna.

| Pemeriksaan | Hasil audit |
|---|---|
| PHP lint seluruh file PHP non-vendor | 112 file lulus tanpa kesalahan sintaks. |
| `node --check public/assets/js/app.js` | Lulus. |
| `node --check public/assets/js/catalog.js` | Lulus. |
| `tests/unit.php` | 39 pemeriksaan lulus. |
| `tests/admin_form_rules.php` | 24 pemeriksaan lulus. |
| `tests/store_location_rules.php` | 20 pemeriksaan lulus. |
| `tests/store_schedule_summary.php` | 8 pemeriksaan lulus. |
| `tests/ingredient_purchase_total.php` | 8 pemeriksaan lulus. |
| `tests/recipe_units.php` | 9 pemeriksaan lulus. |
| `tests/crm_rules.php` | 13 kasus lulus. |
| `tests/browser_catalog.py` | Lulus pada viewport 1280 px dan 390 px. |
| `tests/browser_public_catalog.py` | Lulus pada viewport 1280 px dan 390 px. |

Beberapa browser/HTTP test lain belum dapat dinyatakan lulus pada audit ini:
- `browser_admin.py`: timeout saat memasang konten halaman pada browser.
- `browser_admin_forms.py`: fixture tidak menyediakan selector bahan kedaluwarsa yang dicari test.
- `browser_admin_navigation.py` dan `browser_recipe_footer.py`: fixture view tidak menyiapkan variabel `$productView` yang disediakan controller pada request normal.
- `browser_schedule_summary.py`: assertion tata letak pada fixture tidak sesuai hasil render saat ini.
- `browser_store_location.py`: selector navigasi yang dicari test sudah tidak sesuai struktur menu admin terkini.
- `login_unified.py`: fixture salinan tidak memuat class `StoreLocationRules` yang diperlukan landing page.
- `public_catalog_http.py`: mock PDO pada fixture belum menyediakan `fetchColumn()` yang dipakai model autentikasi.

Kegagalan tersebut menunjukkan harness/fixture perlu diselaraskan dan diuji ulang; hasil ini tidak cukup untuk menyimpulkan seluruh fungsi aplikasi gagal. Namun, test-test tersebut tetap berstatus **belum lulus** dan tidak boleh dipakai sebagai bukti penerimaan sebelum diperbaiki.

Lingkungan audit menyediakan PHP 8.4.24 dan PDO, tetapi tidak menyediakan driver `pdo_mysql`, ekstensi `mbstring`, atau `curl`. Karena itu audit ini **tidak menguji** koneksi MySQL nyata, transaksi database pada XAMPP/hosting, pengiriman SMTP dari server pengguna, integrasi Midtrans, maupun deployment InfinityFree.

## 12. Pekerjaan lanjutan yang disarankan

1. Satukan skema database dan migrasi yang masih wajib ke satu SQL instalasi bersih; uji impor pada database kosong.
2. Perbarui fixture/browser test yang sudah tidak sesuai dengan view dan route terkini.
3. Jalankan uji integrasi menggunakan MySQL nyata: registrasi, login, keranjang, checkout bersamaan, stok, resep, pembatalan, refund, reward, dan jurnal keuangan.
4. Uji SMTP reset kata sandi pada localhost dan domain hosting.
5. Uji seluruh alur di hosting HTTPS dengan akun dan data uji, bukan data pelanggan nyata.
6. Jika integrasi Midtrans otomatis memang akan digunakan, lakukan pekerjaan integrasi tersendiri: aktifkan service, route webhook, verifikasi signature, sinkronisasi status, idempotensi, dan uji sandbox. Sampai pekerjaan tersebut selesai, dokumentasikan pembayaran sebagai QRIS statis dengan konfirmasi admin manual.

---

**Acuan kode utama:** `index.php`, `config/`, `controller/`, `model/`, `services/`, `view/`, `public/assets/`, `database/database.sql`, dan file migrasi yang disebutkan di atas.
