# PROJEKTA — Sistem Manajemen Perusahaan (PT Ariesta Pratama)

Muhammad Ilham Fauzan 24.12.3342

Akun demo: `admin@projekta.id` / `admin12345` dan `pelanggan@contoh.com` / `pelanggan123`.

Aplikasi penyewaan alat berat berbasis web (Laravel 13 + Blade + MySQL) dengan tampilan mengikuti desain Figma: tema navy gelap, aksen kuning, serta layout terpisah untuk mobile dan desktop. Pengguna terdiri dari dua peran: **Pelanggan** dan **Admin**.

> Proyek ini dikembangkan secara bertahap agar riwayat perkembangannya terlihat rapi di GitHub. Saat ini yang sudah diimplementasikan adalah **Tahap 1**.

## Progres Pengembangan

| Tahap | Kegiatan | Status |
|---|---|---|
| 1 | Implementasi database dan coding fitur registrasi, login, dan e-katalog | **Selesai** |
| 2 | Implementasi coding fitur pemesanan (booking) | Belum dimulai |
| 3 | Implementasi coding fitur persetujuan pesanan (ACC/Tolak) dan kode QR | Belum dimulai |
| 4 | Implementasi coding fitur ulasan dan rating | Belum dimulai |
| 5 | Pengujian fitur (white box, black box, perbaikan) | Belum dimulai |

Lihat [CHANGELOG.md](CHANGELOG.md) untuk catatan perubahan tiap tahap.

## Fitur Tahap 1

### Database
- Tabel `pelanggan`, `admin`, `reset_sandi`, dan `alat_berat` (lihat `database/migrations/2026_01_01_000001_create_projekta_tables.php`).
- Seeder berisi akun demo dan 3 alat berat contoh. Seeder bersifat idempoten (aman dijalankan berulang kali).

### Registrasi & Login
- **Pilih peran** (`/`): Pelanggan atau Admin.
- **Masuk pelanggan** (`/pelanggan/masuk`) dan **masuk admin** (`/admin/masuk`), dengan batas 5 percobaan gagal per 5 menit.
- **Daftar pelanggan** (`/pelanggan/daftar`): nama lengkap, nomor WhatsApp, email, kata sandi (min. 8 karakter), persetujuan S&K.
- **Daftar admin** (`/admin/daftar`): nama lengkap, email kantor, ID perusahaan, nomor WhatsApp, kata sandi. Akun berstatus **Menunggu Verifikasi** dan belum bisa masuk sebelum diverifikasi.
- **Lupa sandi** (`/pelanggan/lupa-sandi`, `/admin/lupa-sandi`): membuat tautan pemulihan berlaku 60 menit. Karena server lokal tidak mengirim email, tautan ditampilkan langsung di halaman (mode lokal) lalu membuka halaman **atur ulang kata sandi**.

### E-Katalog
- **Beranda pelanggan** (`/beranda`): daftar alat berat dalam kartu (kategori, stok, harga sewa per hari, spesifikasi). Tombol **Pesan** masih nonaktif karena fitur pemesanan baru tersedia pada Tahap 2.
- **Dasbor admin** (`/admin`): ringkasan akun admin, statistik katalog, daftar alat berat, dan status tahapan pengembangan.

### Verifikasi akun admin baru
Akun admin yang baru mendaftar belum dapat masuk. Verifikasi lewat terminal (lokal) atau Console di hosting:

```bash
php artisan admin:verifikasi email@perusahaan.com
```

## Menjalankan di Komputer Lokal

1. Pastikan MySQL (Laragon) berjalan di port `3306` dan database `projekta` sudah ada.
2. Sesuaikan koneksi di `.env` bila perlu (`DB_DATABASE=projekta`, `DB_USERNAME=root`, `DB_PASSWORD=`).
3. Siapkan data:
   ```bash
   composer install
   php artisan migrate:fresh --seed
   ```
4. Jalankan server:
   ```bash
   php artisan serve
   ```
5. Buka `http://127.0.0.1:8000` di browser.

> Catatan: proyek ini **tidak memakai Node/Vite**. Seluruh CSS dan JS ada di `public/css/projekta.css` dan `public/js/projekta.js`, sehingga tidak perlu `npm install` / `npm run build`.

## Deploy ke Railway

Aplikasi ini adalah aplikasi **PHP + MySQL**, sehingga tidak bisa di-deploy sebagai situs statis di Vercel. Platform yang cocok adalah **Railway** (Railpack otomatis mendeteksi Laravel dan menjalankannya dengan FrankenPHP + Caddy).

### Langkah-langkah

1. **Buat project baru** di [railway.com](https://railway.com) → **Deploy from GitHub repo** → pilih repo `Projecta`. Pastikan root project adalah folder yang berisi `artisan` dan `composer.json`.
2. **Tambahkan MySQL**: klik **+ New** di canvas project → pilih **MySQL** (atau Database → MySQL). Tunggu sampai service MySQL berstatus aktif.
3. Buka **service aplikasi** → tab **Variables** → **Raw Editor**, lalu tambahkan:

   ```env
   APP_NAME=PROJEKTA
   APP_ENV=production
   APP_DEBUG=false
   APP_KEY=base64:ISI_DENGAN_HASIL_KEY_GENERATE
   APP_URL=https://DOMAIN-ANDA.up.railway.app
   APP_LOCALE=id
   APP_FALLBACK_LOCALE=id
   APP_FAKER_LOCALE=id_ID

   DB_CONNECTION=mysql
   DB_URL=${{MySQL.MYSQL_URL}}

   SESSION_DRIVER=database
   CACHE_STORE=database
   QUEUE_CONNECTION=sync
   LOG_CHANNEL=stderr

   RAILPACK_PHP_EXTENSIONS=pdo_mysql
   ```

   - `APP_KEY` dibuat dengan menjalankan `php artisan key:generate --show` di komputer.
   - `${{MySQL.MYSQL_URL}}` mengacu ke service MySQL; jika nama service MySQL Anda berbeda, sesuaikan bagian `MySQL` (misal `${{nama-service.MYSQL_URL}}`).
4. Buka tab **Settings → Deploy → Pre-Deploy Command**, isi:

   ```bash
   php artisan migrate --force && php artisan db:seed --force
   ```

   Ini menjalankan migrasi dan mengisi data awal (akun demo + alat berat) setiap kali deploy. Karena seeder idempoten, data tidak akan tergandakan.
5. Buka **Settings → Networking → Public Networking → Generate Domain**. Salin domain yang muncul, lalu perbarui variabel `APP_URL` agar sesuai dengan domain tersebut.
6. Buka domain di browser. Login dengan akun demo:
   - Admin: `admin@projekta.id` / `admin12345`
   - Pelanggan: `pelanggan@contoh.com` / `pelanggan123`

### Catatan penting

- Jangan deploy ke Vercel: Vercel tidak menjalankan PHP/Laravel dan tidak menyediakan MySQL.
- Build di Railway hanya memasang PHP + Composer (tidak ada Node), sehingga error seperti `mise install ... node ... exit code: 137` tidak akan terulang.
- Jika build gagal karena gangguan sementara Railway, klik **Redeploy**.
- Pada hosting gratis, service bisa berhenti saat kredit/kuota habis; untuk kebutuhan jangka panjang pertimbangkan shared hosting atau paket berbayar.

## Akun Demo (Seeder)

| Peran | Email | Kata sandi |
|---|---|---|
| Admin (terverifikasi) | `admin@projekta.id` | `admin12345` |
| Pelanggan | `pelanggan@contoh.com` | `pelanggan123` |

## Struktur Utama

- `routes/web.php` — seluruh rute Tahap 1.
- `app/Http/Controllers/Auth/*` — pilih peran, masuk, daftar, lupa sandi & reset sandi.
- `app/Http/Controllers/KatalogController.php` — e-katalog pelanggan.
- `app/Http/Controllers/Admin/DashboardController.php` — dasbor admin.
- `app/Http/Middleware/PelangganAuth.php`, `AdminAuth.php` — proteksi halaman berdasarkan sesi.
- `app/Models/*` — `Pelanggan`, `Admin`, `AlatBerat`.
- `app/Support/Format.php` — format rupiah dan tanggal.
- `app/Console/Commands/VerifikasiAdmin.php` — perintah `admin:verifikasi`.
- `database/migrations/2026_01_01_000001_create_projekta_tables.php` — skema tabel Tahap 1.
- `database/seeders/DatabaseSeeder.php` — akun demo dan 3 alat berat contoh.
- `resources/views/layouts/auth.blade.php`, `app.blade.php` — layout halaman auth dan halaman aplikasi.
- `resources/views/auth/*`, `pelanggan/beranda.blade.php`, `admin/beranda.blade.php`, `components/ikon.blade.php` — tampilan sesuai Figma.
- `public/css/projekta.css`, `public/js/projekta.js` — tema gelap, komponen, responsif mobile/desktop, dan interaksi (toggle sandi, dll.).
