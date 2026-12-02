[README.md](https://github.com/user-attachments/files/35731117/README.md)
# Lab10Web — Praktikum 10: PHP OOP dan Framework Modular

**Nama:** Mohamad Faiz Majid  
**NIM:** 312510338  
**Mata Kuliah:** Pemrograman Web  

---

## 1. Deskripsi Project
Repository **Lab10Web** merupakan implementasi lengkap Praktikum 10 Pemrograman Web mengenai **Object-Oriented Programming (OOP) pada PHP** dan **Framework Aplikasi Modular**. Project ini mencakup latihan dasar pembuatan class & object (`Mobil`, `Mahasiswa`, `Produk`), pengembangan class library dinamis (`Form` dan `Database` berbasis MySQLi *prepared statement*), serta integrasi aplikasi CRUD Artikel dan Kategori ke dalam arsitektur modular menggunakan pola *Front Controller*, *Routing Whitelist*, *URL Rewrite* (`.htaccess`), dan pemisahan *Template*.

---

## 2. Kebutuhan Perangkat
* **Web Server:** Apache 2.4+ (XAMPP / Laragon) dengan modul `mod_rewrite` aktif
* **PHP:** Versi 8.0 atau lebih baru (ekstensi `mysqli` aktif)
* **Database:** MySQL / MariaDB
* **Editor & Browser:** Visual Studio Code dan Google Chrome / Firefox

---

## 3. Instalasi dan Konfigurasi Database
1. Ekstrak folder `Lab10Web` ke dalam direktori root web server (`htdocs` pada XAMPP atau `www` pada Laragon).
2. Pastikan service **Apache** dan **MySQL/MariaDB** berjalan.
3. Buka **phpMyAdmin** (`http://localhost/phpmyadmin`), buat database baru bernama `latihan_oop`, lalu impor file `lab10_php_oop/database.sql` (atau jalankan query SQL yang ada di dalamnya).
4. Sesuaikan kredensial database pada file `lab10_php_oop/config.php`:
   ```php
   <?php
   $config = [
       "host" => "localhost",
       "username" => "root",
       "password" => "",
       "db_name" => "latihan_oop"
   ];
   ?>
   ```
5. Pastikan konfigurasi Apache mengizinkan `.htaccess` (`AllowOverride All` pada `httpd.conf`) dan `RewriteBase /lab10_php_oop/` sesuai dengan path folder di `htdocs`.

---

## 4. Struktur Folder
```text
Lab10Web/
├── README.md                          # Dokumentasi utama project
├── JAWABAN_PRAKTIKUM_10.md            # Jawaban lengkap 14 pertanyaan pemahaman
├── latihan/                           # File latihan mandiri & pengayaan
│   ├── mobil.php                      # Praktik class Mobil
│   ├── latihan1_mahasiswa.php         # Latihan 1: Class Mahasiswa
│   ├── latihan2_form.php              # Latihan 2: Form dinamis (date, required, default, POST)
│   ├── latihan3_database.php          # Latihan 3: Uji koneksi & query Database
│   └── latihan_pengayaan_produk.php   # Pengayaan A: Class Produk
├── screenshots/                       # Bukti screenshot hasil eksekusi program
│   ├── 01_class_mobil.png
│   ├── 02_class_form.png
│   ├── 03_penggunaan_form.png
│   ├── 04_koneksi_database.png
│   ├── 05_struktur_direktori.png
│   ├── 06_template_layout.png
│   ├── 07_routing_404.png
│   └── 08_hasil_crud.png
└── lab10_php_oop/                     # Aplikasi Framework Modular Utama
    ├── .htaccess                      # Konfigurasi URL Rewrite Apache
    ├── config.php                     # Konfigurasi koneksi database
    ├── database.sql                   # Skema & data awal tabel users, kategori, artikel
    ├── index.php                      # Front Controller & Router Whitelist
    ├── class/
    │   ├── Database.php               # Class library koneksi & CRUD (Prepared Statement)
    │   └── Form.php                   # Class library generator form dinamis
    ├── module/
    │   ├── artikel/                   # Modul CRUD Artikel (index, tambah, ubah, hapus)
    │   └── kategori/                  # Modul CRUD Kategori (index, tambah, ubah, hapus)
    └── template/                      # Layout bersama (header.php, sidebar.php, footer.php)
```

---

## 5. Daftar Route Aplikasi
Aplikasi menggunakan pola URL bersih (`/lab10_php_oop/{module}/{page}`) yang dipetakan melalui whitelist di `index.php`:

| Route URL | File Modul Tujuan | Keterangan |
| :--- | :--- | :--- |
| `/lab10_php_oop/artikel/index` | `module/artikel/index.php` | Menampilkan daftar artikel (Halaman default) |
| `/lab10_php_oop/artikel/tambah` | `module/artikel/tambah.php` | Form tambah artikel baru |
| `/lab10_php_oop/artikel/ubah?id={id}` | `module/artikel/ubah.php` | Form ubah data artikel berdasarkan ID |
| `/lab10_php_oop/artikel/hapus?id={id}` | `module/artikel/hapus.php` | Menghapus data artikel berdasarkan ID |
| `/lab10_php_oop/kategori/index` | `module/kategori/index.php` | Menampilkan daftar kategori artikel |
| `/lab10_php_oop/kategori/tambah` | `module/kategori/tambah.php` | Form tambah kategori baru |
| `/lab10_php_oop/kategori/ubah?id={id}` | `module/kategori/ubah.php` | Form ubah nama kategori berdasarkan ID |
| `/lab10_php_oop/kategori/hapus?id={id}` | `module/kategori/hapus.php` | Menghapus kategori berdasarkan ID |
| *Route tidak terdaftar* | HTTP 404 Handler (`index.php`) | Menampilkan pesan `404 Modul atau halaman tidak ditemukan` |

---

## 6. Langkah Pengujian
1. **Pengujian Latihan Dasar:**
   * Akses `http://localhost/Lab10Web/latihan/mobil.php` dan `latihan1_mahasiswa.php` untuk memastikan pembuatan object dan perubahan properti bersifat independen.
   * Akses `http://localhost/Lab10Web/latihan/latihan2_form.php` untuk menguji seluruh tipe input (`text`, `date`, `password`, `radio`, `select`, `checkbox`, `textarea`) beserta validasi `required` dan output *escaping* HTML.
2. **Pengujian Koneksi Database:**
   * Akses `http://localhost/Lab10Web/latihan/latihan3_database.php` dan pastikan muncul pesan `"Koneksi database berhasil!"`.
3. **Pengujian Framework Modular & CRUD:**
   * Buka `http://localhost/lab10_php_oop/artikel/index` untuk melihat daftar artikel.
   * Klik **Tambah Artikel**, isi form termasuk karakter khusus/tanda kutip (misal: `O'Reilly & PHP`), lalu simpan untuk memastikan *prepared statement* berjalan aman.
   * Uji fitur **Ubah** dan **Hapus** pada modul Artikel maupun Kategori.
4. **Pengujian Routing & Error 404:**
   * Akses `http://localhost/lab10_php_oop/admin/rahasia` dan pastikan sistem menolak akses dengan status HTTP `404` serta menampilkan pesan error yang sesuai.

---

## 7. Kendala dan Solusi
* **Kendala 1: URL bersih tanpa `index.php` menghasilkan error 404 bawaan Apache.**  
  *Solusi:* Mengaktifkan modul `mod_rewrite` pada konfigurasi Apache (`httpd.conf`), mengubah `AllowOverride None` menjadi `AllowOverride All`, serta memastikan `RewriteBase /lab10_php_oop/` pada `.htaccess` sesuai dengan nama folder di `htdocs`.
* **Kendala 2: Error `Cannot modify header information - headers already sent` saat melakukan `header("Location: ...")` setelah proses simpan/ubah data di dalam modul.**  
  *Solusi:* Menggunakan fungsi `ob_start()` dan `ob_end_flush()` di `index.php` serta memisahkan aksi `hapus` agar dieksekusi sebelum `template/header.php` dicetak ke browser.
* **Kendala 3: Nilai checkbox tidak terkirim semua saat memilih lebih dari satu opsi.**  
  *Solusi:* Menambahkan akhiran kurung siku `[]` pada atribut `name` elemen checkbox di `Form.php` (`name="tag[]"`) agar PHP menerimanya sebagai array.
