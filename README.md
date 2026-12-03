# Lab10Web – PHP OOP dan Framework Modular

Project ini merupakan hasil Praktikum 10 Pemrograman Web yang membahas konsep Object-Oriented Programming (OOP) menggunakan PHP serta penerapannya dalam struktur aplikasi modular.

Project ini mengintegrasikan class dan object, class library, form dinamis, koneksi database, routing, template, serta operasi CRUD (Create, Read, Update, Delete) untuk pengelolaan data barang.

## 1. Tujuan Project

- Memahami konsep dasar Object-Oriented Programming (OOP) pada PHP.
- Menerapkan penggunaan class, object, property, method, constructor, dan visibility.
- Membuat class library menggunakan `Form.php` dan `Database.php`.
- Mengimplementasikan form dinamis dengan berbagai jenis input.
- Mengelola koneksi dan operasi database menggunakan MySQLi.
- Menerapkan struktur aplikasi modular.
- Menggunakan front controller dan routing dengan whitelist.
- Mengintegrasikan operasi CRUD pada pengelolaan data barang.

## 2. Teknologi yang Digunakan

- PHP 8.0 atau lebih baru
- MySQL / MariaDB
- HTML5
- CSS3
- Apache Web Server
- XAMPP atau Laragon
- Visual Studio Code

## 3. Struktur Direktori

```text
lab10_php_OOP/
├── .htaccess
├── config.php
├── index.php
├── database_test.php
│
├── class/
│   ├── Database.php
│   └── Form.php
│
├── database/
│   └── latihan_oop.sql
│
├── assets/
│   ├── css/
│   │   └── style.css
│   └── images/
│
├── module/
│   ├── barang/
│   │   ├── index.php
│   │   ├── tambah.php
│   │   ├── ubah.php
│   │   └── hapus.php
│   │
│   └── latihan/
│       ├── mobil.php
│       ├── mahasiswa.php
│       ├── produk.php
│       └── form.php
│
└── template/
    ├── header.php
    ├── sidebar.php
    └── footer.php
```

## 4. Penjelasan Direktori dan File

| Direktori/File | Fungsi |
|---|---|
| `class/` | Menyimpan class library yang digunakan aplikasi. |
| `Database.php` | Mengelola koneksi dan operasi database. |
| `Form.php` | Menghasilkan elemen form secara dinamis. |
| `module/barang/` | Menangani pengelolaan data barang. |
| `module/latihan/` | Menyimpan halaman latihan OOP dan form. |
| `template/` | Menyimpan komponen tampilan bersama. |
| `assets/css/` | Menyimpan stylesheet aplikasi. |
| `assets/images/` | Menyimpan gambar barang. |
| `database/` | Menyimpan file SQL untuk pembuatan database. |
| `config.php` | Menyimpan konfigurasi koneksi database. |
| `index.php` | Menjadi front controller dan pengelola routing. |
| `.htaccess` | Mengatur URL rewrite pada Apache. |

## 5. Fitur Aplikasi

### A. Manajemen Data Barang

Aplikasi menyediakan fungsi CRUD untuk mengelola data barang, meliputi:

- Menampilkan seluruh data barang.
- Menambahkan barang baru.
- Mengubah informasi barang.
- Menghapus data barang.
- Mengunggah dan mengganti gambar barang.

Informasi barang meliputi nama, kategori, harga beli, harga jual, stok, dan gambar.

### B. Class Library

**Form.php**

Digunakan untuk membuat elemen form secara dinamis melalui method `addField()` dan menampilkannya menggunakan `displayForm()`.

Jenis input yang didukung:

- Text
- Password
- Email
- Number
- Date
- Textarea
- Select
- Radio
- Checkbox
- File

**Database.php**

Digunakan untuk mengelola koneksi database serta operasi pengolahan data menggunakan MySQLi dan prepared statement pada operasi yang menerima input.

### C. Latihan OOP

Project menyediakan beberapa halaman latihan:

- **Class Mobil:** Mempraktikkan constructor, property private, dan method.
- **Class Mahasiswa:** Mempraktikkan pembuatan beberapa object dan perubahan data object.
- **Class Produk:** Mempraktikkan pengelolaan harga dan stok melalui method.
- **Form Dinamis:** Mempraktikkan penggunaan berbagai jenis input, validasi, dan pengiriman data menggunakan POST.

### D. Sistem Modular dan Routing

Aplikasi menggunakan `index.php` sebagai front controller untuk menerima request dan menentukan halaman yang akan ditampilkan.

Routing menggunakan whitelist agar hanya halaman yang telah didaftarkan dapat diakses melalui router.

Template header, sidebar, dan footer digunakan bersama agar tampilan antarhalaman tetap konsisten.

## 6. Instalasi dan Konfigurasi

1. Pastikan XAMPP atau Laragon sudah terpasang.
2. Aktifkan Apache dan MySQL.
3. Salin folder project ke direktori web server.

Untuk XAMPP:

```text
C:\xampp\htdocs\
```

4. Buka phpMyAdmin melalui:

```text
http://localhost/phpmyadmin
```

5. Impor file `database/latihan_oop.sql`.
6. Pastikan database `latihan_oop` berhasil dibuat beserta tabel `users` dan `data_barang`.
7. Periksa konfigurasi database pada `config.php`.

Contoh konfigurasi:

```php
<?php
$config = [
    "host" => "localhost",
    "username" => "root",
    "password" => "",
    "db_name" => "latihan_oop"
];
```

Sesuaikan username dan password dengan konfigurasi MySQL pada komputer masing-masing.

8. Pastikan Apache mengaktifkan `mod_rewrite` dan mengizinkan penggunaan `.htaccess` melalui `AllowOverride All`.
9. Jalankan aplikasi melalui browser.

```text
http://localhost/lab10_php_OOP/barang/index
```

Sesuaikan `lab10_php_OOP` dengan nama folder project yang digunakan.

## 7. Daftar Route

| Route | Keterangan |
|---|---|
| `/barang/index` | Menampilkan daftar barang. |
| `/barang/tambah` | Menambahkan barang. |
| `/barang/ubah?id=ID` | Mengubah data barang berdasarkan ID. |
| `/barang/hapus` | Menghapus data barang melalui POST. |
| `/latihan/mobil` | Menampilkan latihan class Mobil. |
| `/latihan/mahasiswa` | Menampilkan latihan class Mahasiswa. |
| `/latihan/produk` | Menampilkan latihan class Produk. |
| `/latihan/form` | Menampilkan latihan Form Dinamis. |

## 8. Pengujian Aplikasi

Pengujian dilakukan untuk memastikan setiap bagian aplikasi berjalan sesuai fungsinya.

1. Menguji koneksi database menggunakan `database_test.php`.
2. Memastikan daftar barang dapat ditampilkan.
3. Menguji penambahan data barang.
4. Menguji perubahan data barang.
5. Menguji penghapusan data barang.
6. Menguji unggah dan penggantian gambar.
7. Menguji halaman latihan OOP.
8. Menguji setiap jenis input pada Form Dinamis.
9. Menguji validasi data yang dikirim melalui POST.
10. Menguji routing dan memastikan route yang tidak terdaftar menghasilkan halaman 404.

## 9. Kesimpulan

Melalui project Praktikum 10 ini, konsep Object-Oriented Programming pada PHP diterapkan dalam pembangunan aplikasi modular.

Penggunaan class library membantu memisahkan pengelolaan form dan database, sedangkan sistem routing dan template membuat struktur aplikasi lebih terorganisasi.

Selain memahami konsep OOP, project ini juga memberikan pengalaman dalam mengintegrasikan operasi CRUD, pengelolaan form, koneksi database, serta navigasi aplikasi berbasis PHP.
