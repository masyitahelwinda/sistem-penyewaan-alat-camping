# Sistem Penyewaan Alat Camping

Aplikasi web untuk menyewa alat camping secara online. Penyewa dapat melihat daftar alat, membuka detail alat, dan mendaftar akun. Admin mengelola data alat dan penyewa.

> Proyek pribadi untuk belajar pengembangan web dengan PHP dan database SQL. Semua data di aplikasi ini adalah **data contoh (dummy)**, bukan data asli.

## Fitur

- Registrasi dan login pengguna
- Halaman admin untuk mengelola data
- Halaman penyewa
- Daftar alat camping dan halaman detail alat
- Profil penyewa
- Unggah dan lihat identitas penyewa (data contoh)

[ISI: tambah atau hapus fitur sesuai aplikasimu, misalnya laporan, pembayaran, atau status sewa]

## Teknologi

- PHP
- MySQL
- HTML, CSS, JavaScript
- [ISI: tambahkan jika ada, misalnya Bootstrap]

## Tampilan

[ISI: masukkan 3-5 screenshot, misalnya halaman utama, daftar alat, detail alat, dan halaman admin]

Rancangan tampilan awal ada di folder `wireframe/`.

## Struktur Folder

| Folder / File | Isi |
| --- | --- |
| `admin/` | Halaman admin |
| `auth/` | Proses login dan autentikasi |
| `penyewa/` | Halaman penyewa |
| `config/` | Pengaturan aplikasi, termasuk koneksi database |
| `assets/`, `image/`, `layout/` | File tampilan (CSS, gambar, template) |
| `uploads/` | File yang diunggah (data contoh) |
| `wireframe/` | Rancangan tampilan |
| `database.sql` | Struktur dan data contoh database |

## Cara Menjalankan

1. Install [XAMPP](https://www.apachefriends.org/) (atau aplikasi sejenis yang punya Apache dan MySQL).
2. Salin folder proyek ini ke folder `htdocs` milik XAMPP.
3. Buka XAMPP, lalu jalankan **Apache** dan **MySQL**.
4. Buka `http://localhost/phpmyadmin`, lalu buat database baru, misalnya `[ISI: nama database]`.
5. Pilih database tersebut, lalu **Import** file `database.sql`.
6. Cek file pengaturan di folder `config/` dan sesuaikan nama database, username, dan password jika perlu.
7. Buka `http://localhost/sistem-penyewaan-alat-camping` di browser.

## Akun Contoh

| Peran | Username / Email | Password |
| --- | --- | --- |
| Admin | [ISI] | [ISI] |
| Penyewa | [ISI] | [ISI] |

## Pembuat

**Masyitah Elwinda, S.Kom.**
Lulusan Teknik Informatika (Cumlaude), Co-Founder PanDev

- LinkedIn: [linkedin.com/in/masyitahelwinda](https://www.linkedin.com/in/masyitahelwinda)
- GitHub: [github.com/masyitahelwinda](https://github.com/masyitahelwinda)
- Email: masyitahelwinda10@gmail.com
