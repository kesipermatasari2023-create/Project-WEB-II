
# PayrollPro X — Sistem Informasi Penggajian

PayrollPro X merupakan aplikasi web berbasis PHP dan MySQL/MariaDB yang digunakan untuk membantu proses pengelolaan data karyawan dan penggajian secara lebih mudah, cepat, dan terstruktur.

Aplikasi ini memiliki fitur pengelolaan karyawan, pemrosesan gaji bulanan, perhitungan gaji bersih, pencetakan slip gaji, riwayat penggajian, serta ekspor laporan ke format CSV yang dapat dibuka menggunakan Microsoft Excel.

## Fitur Utama

### 1. Dashboard Statistik
- Menampilkan total karyawan.
- Menampilkan jumlah transaksi penggajian.
- Menampilkan total gaji bersih yang telah dibayarkan.
- Menampilkan grafik akumulasi penerimaan gaji setiap karyawan.

### 2. Manajemen Karyawan
- Menambahkan data karyawan.
- Menampilkan nama, jabatan, gaji pokok, dan tunjangan.
- Melihat status penggajian berdasarkan periode terakhir.
- Menghapus data karyawan dengan perlindungan riwayat transaksi.

### 3. Proses Penggajian
- Menghitung estimasi gaji bersih secara real-time.
- Memvalidasi input gaji dan potongan.
- Mencegah potongan melebihi total pendapatan.
- Mencegah penggajian ganda dalam bulan yang sama.
- Membatasi pemrosesan penggajian pada bulan Desember.

### 4. Riwayat Penggajian
- Menampilkan riwayat transaksi penggajian.
- Mencari data berdasarkan nama karyawan.
- Memfilter transaksi berdasarkan bulan.
- Mereset pencarian dan filter.

### 5. Slip Gaji
- Menampilkan rincian gaji karyawan.
- Menampilkan nomor referensi transaksi.
- Menampilkan gaji pokok, tunjangan, potongan, dan gaji bersih.
- Mendukung cetak langsung dan penyimpanan PDF.

### 6. Export Laporan
- Mengekspor laporan penggajian ke format CSV.
- Mendukung ekspor berdasarkan bulan tertentu.
- Mendukung ekspor seluruh periode.
- Menggunakan UTF-8 BOM agar kompatibel dengan Microsoft Excel.

### 7. Dark Mode
- Menyediakan pilihan tema terang dan gelap.
- Menyimpan preferensi tema menggunakan localStorage.

## Teknologi yang Digunakan

- PHP 7.4 / 8.x
- MySQL / MariaDB
- HTML
- CSS
- JavaScript
- Apache Web Server
- XAMPP

## Struktur Folder

```text
penggajian/
│
├── index.php
├── koneksi.php
├── proses_gaji.php
├── slip_gaji.php
├── export_gaji.php
├── hapus_karyawan.php
├── tambah_karyawan.php
├── edit_karyawan.php
├── hapus_gaji.php
├── style.css
└── README.md
```

*Catatan: File pendukung seperti tambah_karyawan.php, edit_karyawan.php, dan hapus_gaji.php perlu tersedia apabila fitur tersebut digunakan.*

## Instalasi dan Konfigurasi

### 1. Persiapan
Pastikan komputer sudah memiliki:
- XAMPP.
- PHP.
- MySQL atau MariaDB.
- Visual Studio Code.
- Browser.

### 2. Menempatkan Folder Proyek

Salin folder proyek ke direktori:

```text
C:\xampp\htdocs\penggajian
```

### 3. Membuat Database

Buka phpMyAdmin melalui:

```text
http://localhost/phpmyadmin
```

Buat database dengan nama:

```sql
CREATE DATABASE IF NOT EXISTS db_penggajian
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE db_penggajian;
```

### 4. Membuat Tabel Karyawan

```sql
CREATE TABLE karyawan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(120) NOT NULL,
    jabatan VARCHAR(100) NOT NULL,
    gaji_pokok DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    tunjangan DECIMAL(15,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB;
```

### 5. Membuat Tabel Penggajian

```sql
CREATE TABLE penggajian (
    id INT AUTO_INCREMENT PRIMARY KEY,
    karyawan_id INT NOT NULL,
    tanggal DATE NOT NULL,
    gaji_pokok DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    tunjangan DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    potongan DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    gaji_bersih DECIMAL(15,2) NOT NULL DEFAULT 0.00,

    CONSTRAINT fk_penggajian_karyawan
    FOREIGN KEY (karyawan_id)
    REFERENCES karyawan(id)
    ON DELETE RESTRICT
    ON UPDATE CASCADE
) ENGINE=InnoDB;
```

### 6. Konfigurasi Koneksi Database

Sesuaikan file `koneksi.php` dengan konfigurasi database:

```php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_penggajian";
```

Pastikan koneksi MySQLi sudah aktif.

### 7. Menjalankan Aplikasi

- Buka XAMPP Control Panel.
- Aktifkan Apache.
- Aktifkan MySQL.
- Buka browser.
- Masukkan alamat berikut:

```text
http://localhost/penggajian/index.php
```

## Rumus Perhitungan Gaji

Perhitungan gaji bersih menggunakan rumus:

```text
Gaji Bersih = Gaji Pokok + Tunjangan - Potongan
```

Contoh:

```text
Gaji Pokok  : Rp3.000.000
Tunjangan   : Rp500.000
Potongan    : Rp200.000
-------------------------
Gaji Bersih : Rp3.300.000
```

## Ketentuan Sistem

1. Data karyawan harus diisi dengan benar.
2. Potongan tidak boleh melebihi total pendapatan.
3. Satu karyawan tidak dapat menerima proses penggajian dua kali pada periode bulan yang sama.
4. Proses penggajian bulan Desember dibatasi oleh sistem.
5. Data karyawan yang sudah memiliki riwayat penggajian tidak dapat dihapus secara langsung.
6. Laporan penggajian dapat diekspor ke format CSV.

## Keamanan Sistem

- Menggunakan validasi input untuk mengurangi kesalahan data.
- Menggunakan prepared statement untuk query database yang menerima input pengguna.
- Menggunakan fungsi escape output untuk membantu mencegah XSS.
- Mempertahankan riwayat transaksi melalui foreign key.
- Kredensial database produksi sebaiknya disimpan dalam konfigurasi lingkungan yang aman.

## Tujuan Pengembangan

PayrollPro X dikembangkan untuk mempermudah pengelolaan administrasi penggajian karyawan, mengurangi kesalahan perhitungan, mempercepat proses pencatatan transaksi, serta membantu penyusunan laporan penggajian secara sistematis.

---

