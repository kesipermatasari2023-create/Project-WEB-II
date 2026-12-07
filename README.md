
# 🖥️ SISTEM INFORMASI MANAJEMEN
## PayrollPro X & Kasir Minimarket

Aplikasi Sistem Informasi Manajemen berbasis web yang menggabungkan dua sistem utama, yaitu **PayrollPro X (Sistem Informasi Penggajian)** dan **Kasir Minimarket (Point of Sale & Manajemen Stok)**.

Proyek ini dikembangkan menggunakan PHP, MySQL/MariaDB, MySQLi, JavaScript, HTML, dan Tailwind CSS untuk membantu pengelolaan administrasi penggajian karyawan serta aktivitas penjualan dan persediaan barang minimarket.

---

# 📌 DAFTAR ISI

1. Deskripsi Proyek
2. Teknologi yang Digunakan
3. Modul PayrollPro X
4. Modul Kasir Minimarket
5. Struktur Folder Proyek
6. Persiapan Database
7. Instalasi dan Konfigurasi
8. Keamanan Sistem
9. Tujuan Pengembangan

---

# 1. DESKRIPSI PROYEK

Sistem Informasi Manajemen ini merupakan aplikasi berbasis web yang memiliki dua modul utama:

### A. PayrollPro X – Sistem Informasi Penggajian

Digunakan untuk mengelola data karyawan, memproses penggajian bulanan, menghitung gaji bersih, mencetak slip gaji, serta membuat laporan penggajian.

### B. Kasir Minimarket – POS & Manajemen Stok

Digunakan untuk mengelola data barang, memantau persediaan, melakukan transaksi penjualan, menghitung pembayaran dan kembalian, serta mencetak struk transaksi.

Kedua modul memiliki fungsi yang berbeda, tetapi sama-sama bertujuan membantu proses administrasi dan pengelolaan data agar lebih efektif, cepat, dan terstruktur.

---

# 2. TEKNOLOGI YANG DIGUNAKAN

| Teknologi | Fungsi |
|---|---|
| PHP | Bahasa pemrograman backend |
| MySQL / MariaDB | Penyimpanan database |
| MySQLi | Koneksi PHP dengan database |
| HTML | Struktur halaman web |
| CSS | Pengaturan tampilan |
| JavaScript | Interaksi dan perhitungan otomatis |
| Tailwind CSS | Desain antarmuka |
| XAMPP | Web server lokal |
| Visual Studio Code | Editor kode program |

---

# 3. MODUL PAYROLLPRO X
## Sistem Informasi Penggajian

PayrollPro X merupakan aplikasi penggajian yang membantu pengelolaan data karyawan dan transaksi pembayaran gaji secara terstruktur.

### Fitur Utama

#### 3.1 Dashboard Statistik
- Menampilkan total karyawan.
- Menampilkan jumlah transaksi slip gaji.
- Menampilkan total gaji bersih yang telah disalurkan.
- Menampilkan grafik akumulasi penerimaan gaji per karyawan.

#### 3.2 Manajemen Karyawan
- Menambahkan data karyawan.
- Mengelola nama dan jabatan.
- Mengatur gaji pokok dan tunjangan.
- Melihat status penggajian berdasarkan periode terakhir.
- Menghapus data karyawan dengan perlindungan riwayat transaksi.

#### 3.3 Proses Penggajian
- Menghitung estimasi gaji bersih secara real-time.
- Memvalidasi input angka, tanggal, dan potongan.
- Mencegah potongan melebihi total pendapatan.
- Mencegah penggajian ganda dalam bulan yang sama.
- Membatasi pemrosesan penggajian pada bulan Desember.

#### 3.4 Riwayat Penggajian
- Menampilkan riwayat transaksi gaji.
- Mencari berdasarkan nama karyawan.
- Memfilter berdasarkan bulan.
- Mereset pencarian dan filter.

#### 3.5 Slip Gaji
- Menampilkan nomor referensi transaksi.
- Menampilkan rincian gaji dan potongan.
- Menampilkan total gaji bersih.
- Mendukung cetak langsung dan penyimpanan PDF.

#### 3.6 Export Laporan
- Mengekspor laporan ke format CSV.
- Mendukung laporan berdasarkan bulan.
- Mendukung ekspor seluruh periode.
- Menggunakan UTF-8 BOM agar kompatibel dengan Microsoft Excel.

#### 3.7 Dark Mode
- Menyediakan tema terang dan gelap.
- Menyimpan pilihan tema menggunakan localStorage.

### Rumus Perhitungan Gaji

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

### Struktur File PayrollPro X

```text
payrollpro-x/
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

*Catatan: File pendukung menyesuaikan fitur yang digunakan dalam aplikasi.*

---

# 4. MODUL KASIR MINIMARKET
## Point of Sale (POS) & Manajemen Stok

Kasir Minimarket merupakan aplikasi yang digunakan untuk mengelola persediaan barang dan memproses transaksi penjualan secara digital.

### Fitur Utama

#### 4.1 Dashboard Inventaris
- Menampilkan total jenis barang.
- Menampilkan jumlah barang dengan stok menipis.
- Menampilkan estimasi nilai keseluruhan stok.
- Menampilkan daftar barang.
- Menampilkan status stok Aman, Menipis, dan Habis.
- Menyediakan pencarian berdasarkan kode atau nama barang.

#### 4.2 Tambah Barang
- Menambahkan barang baru.
- Menginput kode dan nama barang.
- Mengatur harga dan jumlah stok.
- Memvalidasi data barang.
- Mencegah kode barang duplikat.

#### 4.3 Transaksi Kasir (POS)
- Menambahkan beberapa barang ke keranjang.
- Memeriksa ketersediaan stok.
- Menghitung subtotal dan total pembayaran.
- Menghitung uang kembalian secara otomatis.
- Menyimpan transaksi ke database.
- Mengurangi stok setelah transaksi berhasil.
- Menampilkan struk yang siap dicetak.

#### 4.4 Pengelolaan Transaksi
- Menyimpan data transaksi penjualan.
- Menyimpan rincian barang yang terjual.
- Menggunakan database transaction.
- Menggunakan BEGIN, COMMIT, dan ROLLBACK untuk menjaga konsistensi data.

### Status Persediaan Barang

| Status | Kondisi |
|---|---|
| Aman | Stok lebih dari 5 |
| Menipis | Stok 1 sampai 5 |
| Habis | Stok 0 |

### Struktur File Kasir Minimarket

```text
kasir-minimarket/
├── koneksi.php
├── index.php
├── tambah_barang.php
├── transaksi.php
└── README.md
```

---

# 5. STRUKTUR FOLDER PROYEK GABUNGAN

Jika kedua aplikasi disimpan dalam satu folder utama, struktur yang disarankan adalah:

```text
sistem-informasi-manajemen/
│
├── PayrollPro-X/
│   ├── index.php
│   ├── koneksi.php
│   ├── proses_gaji.php
│   ├── slip_gaji.php
│   ├── export_gaji.php
│   ├── hapus_karyawan.php
│   ├── tambah_karyawan.php
│   ├── edit_karyawan.php
│   ├── hapus_gaji.php
│   └── style.css
│
├── Kasir-Minimarket/
│   ├── index.php
│   ├── koneksi.php
│   ├── tambah_barang.php
│   └── transaksi.php
│
└── README.md
```

**Catatan:** Kedua aplikasi menggunakan database dan file koneksi masing-masing sehingga tidak saling mengganggu.

---

# 6. PERSIAPAN DATABASE

Proyek ini menggunakan dua database yang terpisah.

## A. Database PayrollPro X

Nama database:

```sql
CREATE DATABASE IF NOT EXISTS db_penggajian
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE db_penggajian;
```

### Tabel Karyawan

```sql
CREATE TABLE karyawan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(120) NOT NULL,
    jabatan VARCHAR(100) NOT NULL,
    gaji_pokok DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    tunjangan DECIMAL(15,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB;
```

### Tabel Penggajian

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

## B. Database Kasir Minimarket

Nama database:

```sql
CREATE DATABASE IF NOT EXISTS db_minimarket
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE db_minimarket;
```

### Tabel Barang

```sql
CREATE TABLE barang (
    id_barang INT AUTO_INCREMENT PRIMARY KEY,
    kode_barang VARCHAR(50) NOT NULL UNIQUE,
    nama_barang VARCHAR(150) NOT NULL,
    harga INT NOT NULL,
    stok INT NOT NULL DEFAULT 0
);
```

### Tabel Penjualan

```sql
CREATE TABLE penjualan (
    id_penjualan INT AUTO_INCREMENT PRIMARY KEY,
    total INT NOT NULL,
    bayar INT NOT NULL,
    kembalian INT NOT NULL,
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### Tabel Detail Penjualan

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

---

# 7. INSTALASI DAN KONFIGURASI

### 7.1 Persiapan Sistem

Pastikan perangkat sudah memiliki:
- XAMPP atau Laragon.
- PHP versi 7.4 atau 8.x.
- MySQL atau MariaDB.
- Visual Studio Code.
- Browser.

### 7.2 Menempatkan Folder Proyek

Simpan folder utama ke dalam direktori:

```text
C:\xampp\htdocs\sistem-informasi-manajemen
```

### 7.3 Membuka Proyek di VS Code

1. Buka Visual Studio Code.
2. Pilih File.
3. Klik Open Folder.
4. Pilih folder sistem-informasi-manajemen.

### 7.4 Mengaktifkan XAMPP

Jalankan XAMPP Control Panel, kemudian aktifkan:
- Apache
- MySQL

### 7.5 Membuat Database

Buka browser:

```text
http://localhost/phpmyadmin
```

Buat database `db_penggajian` dan `db_minimarket`, kemudian jalankan query SQL masing-masing.

### 7.6 Konfigurasi Koneksi PayrollPro X

Pada file `PayrollPro-X/koneksi.php`:

```php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_penggajian";
```

### 7.7 Konfigurasi Koneksi Kasir Minimarket

Pada file `Kasir-Minimarket/koneksi.php`:

```php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_minimarket";
```

### 7.8 Menjalankan Aplikasi

**PayrollPro X:**

```text
http://localhost/sistem-informasi-manajemen/PayrollPro-X/index.php
```

**Kasir Minimarket:**

```text
http://localhost/sistem-informasi-manajemen/Kasir-Minimarket/index.php
```

---

# 8. KEAMANAN SISTEM

Beberapa penerapan keamanan yang digunakan dalam pengembangan aplikasi:

### PayrollPro X
- Validasi data karyawan dan transaksi.
- Mencegah penggajian ganda.
- Memvalidasi jumlah potongan.
- Menggunakan prepared statement.
- Melindungi riwayat transaksi melalui foreign key.
- Melakukan escape pada output untuk membantu mencegah XSS.

### Kasir Minimarket
- Validasi data barang.
- Mencegah kode barang duplikat.
- Memeriksa ketersediaan stok.
- Menggunakan database transaction.
- Menggunakan prepared statement.
- Memastikan proses transaksi menjaga konsistensi data.

---

# 9. TUJUAN PENGEMBANGAN

Pengembangan kedua aplikasi ini bertujuan untuk mempermudah kegiatan administrasi dan operasional melalui pemanfaatan teknologi informasi.

PayrollPro X membantu pengelolaan data karyawan dan penggajian, sedangkan Kasir Minimarket membantu pengelolaan persediaan serta transaksi penjualan.

Dengan adanya kedua sistem ini, proses pengolahan data diharapkan menjadi lebih efektif, terstruktur, akurat, dan mudah digunakan.

---

# INFORMASI PROYEK

| Keterangan | Informasi |
|---|---|
| Nama Proyek | Sistem Informasi Manajemen |
| Modul 1 | PayrollPro X |
| Modul 2 | Kasir Minimarket |
| Jenis Aplikasi | Web Application |
| Backend | PHP |
| Database | MySQL / MariaDB |
| Frontend | HTML, CSS, JavaScript |
| Framework CSS | Tailwind CSS |
| Editor | Visual Studio Code |
| Web Server | Apache (XAMPP) |

---