# Warung Maem Jadoel

Dokumentasi utama proyek telah dipusatkan pada satu file:

**[`docs/DOKUMENTASI-SISTEM-TERKINI.md`](docs/DOKUMENTASI-SISTEM-TERKINI.md)**

Dokumen tersebut merangkum arsitektur, aktor, fitur aktif, aturan bisnis, diagram, struktur database, migrasi, konfigurasi, keamanan, dan status pengujian berdasarkan source proyek terbaru yang diaudit.

## Ringkasan teknis

- Backend: PHP Native dengan pola MVC sederhana.
- Database: MySQL/MariaDB melalui PDO.
- Frontend: CSS khusus dan JavaScript vanilla.
- Email: PHPMailer melalui SMTP Gmail untuk reset kata sandi.
- Pembayaran QRIS aktif: gambar QRIS statis toko dan konfirmasi manual oleh admin.

## Keamanan

Buat `.env` dari `.env.example`. Jangan memasukkan `.env` atau `.env.local` berisi kredensial ke Git, dokumentasi, atau ZIP yang dibagikan. Ganti kredensial yang pernah terikut dalam arsip bersama apabila masih aktif.
