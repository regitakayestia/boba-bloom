# BOBA BLOOM — Landing Page
Landing page bisnis minuman boba menggunakan PHP, JavaScript, CSS, dan Neon PostgreSQL.

## Fitur
- Beranda dan profil toko
- Kategori Milk Tea, Brown Sugar, Fruit Tea, Premium
- Menu, deskripsi, harga, foto, dan penanda favorit
- Filter kategori menggunakan JavaScript
- Tombol pesan WhatsApp
- Tampilan responsif desktop dan ponsel
- Data produk dibaca dari Neon PostgreSQL

## Database Neon
1. Buat project PostgreSQL di Neon.
2. Buka SQL Editor.
3. Jalankan isi `database/schema.sql`. Perintah `ON CONFLICT (slug) DO NOTHING` mencegah duplikasi saat skrip dijalankan ulang.
4. Salin connection string Neon.

## Environment Variables
Atur di Vercel:
- `DATABASE_URL`: connection string Neon
- `STORE_NAME`: BOBA BLOOM
- `STORE_WHATSAPP`: nomor WhatsApp bisnis yang boleh dipublikasikan, format kode negara tanpa tanda +
- `STORE_INSTAGRAM`: akun Instagram toko

Jangan commit `.env` atau connection string ke GitHub.

## Deploy
Proyek menggunakan Dockerfile PHP 8.3 dengan ekstensi `pdo_pgsql`. Deploy menggunakan dukungan Docker/Container yang tersedia pada akun dan konfigurasi Vercel. Periksa dokumentasi Vercel terbaru untuk dukungan Container Runtime.
