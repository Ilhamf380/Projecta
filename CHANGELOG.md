# Changelog

Semua perubahan penting pada proyek PROJEKTA dicatat di file ini, dikelompokkan per tahap pengembangan.

## [Tahap 1] — Implementasi database, registrasi, login, dan e-katalog

### Ditambahkan
- Skema database Tahap 1: tabel `pelanggan`, `admin` (dengan `status_verifikasi`), `reset_sandi`, dan `alat_berat` (harga sewa per hari, stok, status ketersediaan).
- Model `Pelanggan`, `Admin`, dan `AlatBerat`.
- Seeder akun admin terverifikasi, akun pelanggan, dan 3 data alat berat contoh.
- Halaman **Pilih Peran** (`/`).
- Registrasi & login **Pelanggan** dan **Admin** (dengan pembatasan percobaan login).
- Fitur **lupa sandi** dan atur ulang kata sandi dengan token berlaku 60 menit.
- Verifikasi akun admin baru melalui perintah `php artisan admin:verifikasi {email}`.
- E-katalog alat berat untuk pelanggan (kartu alat, kategori, stok, harga per hari, spesifikasi).
- Dasbor admin berisi ringkasan akun, statistik katalog, daftar alat berat, dan status tahapan pengembangan.
- Tampilan mengikuti desain Figma: tema navy gelap dengan aksen kuning, layout mobile dan desktop.
