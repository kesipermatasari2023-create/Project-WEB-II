
# 🛒 Kasir Minimarket (POS & Manajemen Stok)

Aplikasi Kasir Minimarket merupakan sistem informasi berbasis web yang digunakan untuk membantu pengelolaan stok barang dan transaksi penjualan pada minimarket.

Aplikasi ini dikembangkan menggunakan PHP, MySQLi, JavaScript, dan Tailwind CSS. Sistem dirancang agar proses pencatatan barang, pengelolaan persediaan, serta transaksi pembayaran dapat dilakukan dengan lebih mudah, cepat, dan terorganisir.

## ✨ Fitur Utama

### 1. Dashboard Inventaris
- Menampilkan jumlah seluruh jenis barang.
- Menampilkan jumlah barang dengan stok menipis.
- Menampilkan estimasi nilai keseluruhan stok barang.
- Menampilkan daftar barang beserta informasi harga dan stok.
- Memberikan status stok Aman, Menipis, dan Habis.
- Menyediakan fitur pencarian barang berdasarkan kode atau nama barang.

### 2. Tambah Barang
- Menambahkan barang baru ke dalam sistem.
- Menginput kode dan nama barang.
- Menginput harga dan jumlah stok.
- Melakukan validasi data sebelum disimpan.
- Mencegah penggunaan kode barang yang sama.

### 3. Transaksi Kasir (Point of Sale)
- Memilih beberapa barang untuk dimasukkan ke keranjang.
- Mengatur jumlah barang yang dibeli.
- Memeriksa ketersediaan stok secara otomatis.
- Menghitung subtotal dan total pembayaran.
- Menghitung uang kembalian secara otomatis.
- Menyimpan transaksi ke database.
- Mengurangi stok barang setelah transaksi berhasil.
- Menampilkan struk pembayaran yang dapat dicetak.

## 🛠️ Teknologi yang Digunakan

| Teknologi | Keterangan |
|---|---|
| PHP | Bahasa pemrograman backend |
| MySQL | Database penyimpanan data |
| MySQLi | Penghubung PHP dengan database |
| HTML | Struktur halaman web |
| Tailwind CSS | Desain dan tampilan aplikasi |
| JavaScript | Interaksi dan perhitungan transaksi |
| XAMPP | Web server lokal |
| Visual Studio Code | Editor kode program |

## 📁 Struktur Folder

```text
kasir-minimarket/
│
├── koneksi.php
│
├── index.php
│
├── tambah_barang.php
│
├── transaksi.php
│
└── README.md
```

## 🗄️ Persiapan Database

Sebelum menjalankan aplikasi, buat database dengan nama `db_minimarket`.

### 1. Membuat Database

```sql
CREATE DATABASE IF NOT EXISTS db_minimarket
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE db_minimarket;
```

### 2. Membuat Tabel Barang

```sql
CREATE TABLE barang (
    id_barang INT AUTO_INCREMENT PRIMARY KEY,
    kode_barang VARCHAR(50) NOT NULL UNIQUE,
    nama_barang VARCHAR(150) NOT NULL,
    harga INT NOT NULL,
    stok INT NOT NULL DEFAULT 0
);
```

### 3. Membuat Tabel Penjualan

```sql
CREATE TABLE penjualan (
    id_penjualan INT AUTO_INCREMENT PRIMARY KEY,
    total INT NOT NULL,
    bayar INT NOT NULL,
    kembalian INT NOT NULL,
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### 4. Membuat Tabel Detail Penjualan

```sql
CREATE TABLE detail_penjualan (
    id_detail INT AUTO_INCREMENT PRIMARY KEY,
    id_penjualan INT NOT NULL,
    id_barang INT NOT NULL,
    jumlah INT NOT NULL,
    harga INT NOT NULL,
    subtotal INT NOT NULL,

    CONSTRAINT fk_detail_penjualan
    FOREIGN KEY (id_penjualan)
    REFERENCES penjualan(id_penjualan)
    ON DELETE CASCADE,

    CONSTRAINT fk_detail_barang
    FOREIGN KEY (id_barang)
    REFERENCES barang(id_barang)
);
```

## 🚀 Cara Instalasi dan Menjalankan Aplikasi

### 1. Persiapan Aplikasi

Pastikan perangkat sudah memiliki:
- XAMPP atau Laragon.
- PHP versi 7.4 atau 8.x.
- MySQL atau MariaDB.
- Visual Studio Code.
- Web Browser.

### 2. Menempatkan Folder Proyek

Simpan folder proyek ke dalam direktori:

```text
C:\xampp\htdocs\kasir-minimarket
```

### 3. Membuka Proyek di VS Code

- Jalankan Visual Studio Code.
- Pilih menu File.
- Klik Open Folder.
- Pilih folder `kasir-minimarket`.

### 4. Mengaktifkan XAMPP

Buka XAMPP Control Panel, kemudian aktifkan:

- Apache
- MySQL

### 5. Membuat Database

- Buka browser.
- Masuk ke `http://localhost/phpmyadmin`.
- Buat database `db_minimarket`.
- Jalankan seluruh query SQL pada bagian persiapan database.

### 6. Mengatur Koneksi Database

Buka file `koneksi.php`, kemudian sesuaikan konfigurasi database:

```php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_minimarket";
```

Pastikan konfigurasi tersebut sesuai dengan pengaturan MySQL di komputer.

### 7. Menjalankan Aplikasi

Buka browser dan masukkan alamat berikut:

```text
http://localhost/kasir-minimarket/index.php
```

Aplikasi Kasir Minimarket siap digunakan.

## 💰 Alur Transaksi Penjualan

1. Kasir membuka halaman transaksi.
2. Kasir memilih barang yang akan dibeli.
3. Barang dimasukkan ke keranjang belanja.
4. Sistem menghitung total pembayaran secara otomatis.
5. Kasir memasukkan jumlah uang pembayaran.
6. Sistem menghitung uang kembalian.
7. Transaksi disimpan ke database.
8. Stok barang otomatis dikurangi.
9. Struk transaksi ditampilkan dan dapat dicetak.

## 📊 Status Persediaan Barang

Sistem menggunakan tiga kategori status stok:

| Status | Kondisi |
|---|---|
| Aman | Stok lebih dari 5 |
| Menipis | Stok 1 sampai 5 |
| Habis | Stok 0 |

## 🔐 Keamanan dan Validasi Sistem

- Melakukan validasi input sebelum data disimpan.
- Mencegah kode barang duplikat.
- Memeriksa ketersediaan stok sebelum transaksi.
- Menggunakan database transaction (BEGIN, COMMIT, ROLLBACK).
- Memastikan transaksi gagal tidak menyebabkan pengurangan stok yang tidak sesuai.
- Menggunakan prepared statement untuk query yang menerima input pengguna.

## 🔌 Rekomendasi Ekstensi VS Code

Untuk mempermudah proses pengembangan aplikasi, beberapa ekstensi yang dapat digunakan:

1. **PHP Intelephense** – Membantu penulisan dan pemeriksaan kode PHP.
2. **MySQL** – Membantu mengelola database.
3. **Tailwind CSS IntelliSense** – Memberikan bantuan autocomplete kelas Tailwind CSS.
4. **Prettier** – Membantu merapikan format kode.
5. **Auto Rename Tag** – Mempermudah pengeditan tag HTML.

## 🎯 Tujuan Pengembangan

Aplikasi Kasir Minimarket dikembangkan untuk membantu proses pengelolaan barang dan transaksi penjualan agar lebih efektif dan efisien.

Dengan adanya sistem ini, pengelola minimarket dapat mengetahui jumlah persediaan barang, memantau kondisi stok, melakukan transaksi penjualan, serta menyimpan data transaksi secara terstruktur.

---

**Nama Proyek:** Kasir Minimarket  
**Kategori:** Point of Sale (POS) dan Manajemen Stok  
**Platform:** Web Application  
**Backend:** PHP  
**Database:** MySQL / MariaDB  
**Frontend:** HTML, JavaScript, Tailwind CSS  
**Editor:** Visual Studio Code
