# Lab10Web – PHP OOP dan Framework Modular

Aplikasi CRUD **Artikel** dan **Kategori** dengan struktur modular: class library (`Form`, `Database`),
front controller + routing whitelist, template bersama, dan URL rewrite `.htaccess`.

## Kebutuhan Perangkat
- PHP 7.4+ (disarankan 8.x) dengan ekstensi `mysqli`
- Apache dengan `mod_rewrite` aktif dan `AllowOverride All` (XAMPP/Laragon)
- MySQL/MariaDB
- Browser dan Visual Studio Code

## Instalasi
1. Salin folder `lab10_php_oop` ke docroot (`htdocs` XAMPP / `www` Laragon).
2. Jalankan Apache dan MySQL.
3. Impor `database.sql` melalui phpMyAdmin (atau `mysql -u root < database.sql`).

## Konfigurasi
Edit `config.php`:
```php
"host" => "localhost", "username" => "root", "password" => "",
"db_name" => "latihan_oop", "base_url" => "/lab10_php_oop"
```
Jika nama folder berbeda, ubah juga `RewriteBase` pada `.htaccess` dan `base_url` di `config.php`.

## Struktur Folder
```
lab10_php_oop/
├── .htaccess          # URL rewrite ke index.php
├── config.php         # konfigurasi database & base_url
├── index.php          # front controller + router (whitelist)
├── database.sql       # skema + data awal
├── class/
│   ├── Form.php       # form dinamis (text, password, textarea, select, radio, checkbox, date, email, number)
│   └── Database.php   # koneksi mysqli + prepared statement
├── module/
│   ├── artikel/       # index, tambah, ubah, hapus (+ _form.php)
│   └── kategori/      # index, tambah, ubah, hapus (+ _form.php)
├── template/          # header, sidebar, footer
├── assets/style.css
├── latihan/           # mobil.php, mahasiswa.php, produk.php
├── form_input.php     # Latihan 2 (Form)
├── test_koneksi.php   # Latihan 3 (Database)
└── form_user.php      # Integrasi Form + Database
```

## Daftar Route
| URL | Fungsi |
|-----|--------|
| `/lab10_php_oop/` | Default → daftar artikel |
| `/artikel/index` | Daftar artikel |
| `/artikel/tambah` | Form tambah artikel |
| `/artikel/ubah?id=N` | Form ubah artikel |
| `/artikel/hapus` | Hapus artikel (POST + token CSRF) |
| `/kategori/index` · `tambah` · `ubah?id=N` · `hapus` | CRUD kategori |
| selain di atas | Halaman 404 |

## Langkah Pengujian
1. Latihan OOP: buka `/lab10_php_oop/latihan/mobil.php`, `mahasiswa.php`, `produk.php`.
2. Form: buka `/lab10_php_oop/form_input.php`, isi semua jenis input (checkbox boleh banyak), submit.
3. Database: buka `/lab10_php_oop/test_koneksi.php` → "Koneksi database berhasil".
4. Integrasi: `/lab10_php_oop/form_user.php`, simpan user (coba email tidak valid dan nama dengan tanda kutip).
5. Routing: `/lab10_php_oop/artikel/index`, `/artikel/tambah`, `/artikel/ubah?id=1`.
6. Tambah, ubah, hapus artikel dan kategori; uji validasi (kosongkan judul → data input tetap).
7. Uji 404: `/lab10_php_oop/admin/rahasia` harus menampilkan "404".

## Fitur Keamanan
- Prepared statement pada semua operasi input; whitelist tabel dan validasi nama kolom.
- Escaping HTML (`htmlspecialchars`) pada semua output.
- Route whitelist (tidak membentuk path file dari input URL).
- Token CSRF dan metode POST untuk operasi hapus/simpan.

## Kendala dan Solusi
(Isi sesuai pengalaman pribadi, contoh di bawah)
- **URL 404 padahal route benar** → `RewriteBase` tidak cocok dengan nama folder; disesuaikan dengan `/lab10_php_oop/`.
- **`.htaccess` tidak bekerja** → mengaktifkan `mod_rewrite` dan `AllowOverride All`.
- **Koneksi database gagal** → memeriksa service MySQL dan kredensial di `config.php`.
