<?php
require "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$id = filter_var(
    $_POST['karyawan_id'] ?? null,
    FILTER_VALIDATE_INT
);

$potongan = filter_var(
    $_POST['potongan'] ?? null,
    FILTER_VALIDATE_FLOAT
);

$tanggal = $_POST['tanggal'] ?? '';

$date = DateTimeImmutable::createFromFormat(
    '!Y-m-d', $tanggal
);

if (
    !$id ||
    $potongan === false ||
    $potongan < 0 ||
    !$date ||
    $date->format('Y-m-d') !== $tanggal
) {
    exit("Data penggajian tidak valid.");
}

// VALIDASI KHUSUS BULAN 12 (DESEMBER)
if ($date->format('m') === '12') {
    echo "<script>
        alert('Penggajian untuk bulan Desember (Bulan 12) belum bisa diproses karena belum waktunya!');
        window.location='index.php';
    </script>";
    exit;
}

// Ambil periode bulan dan tahun
$periode = $date->format('Y-m');

// CEK APAKAH KARYAWAN SUDAH GAJIAN
$cek = $conn->prepare(
    "SELECT id FROM penggajian
     WHERE karyawan_id = ?
     AND DATE_FORMAT(tanggal, '%Y-%m') = ?"
);

$cek->bind_param("is", $id, $periode);
$cek->execute();

$hasil = $cek->get_result();

if ($hasil->num_rows > 0) {
    echo "<script>
        alert('Karyawan ini sudah menerima gaji pada bulan tersebut!');
        window.location='index.php';
    </script>";
    exit;
}

// Ambil data karyawan
$stmt = $conn->prepare(
    "SELECT gaji_pokok, tunjangan
     FROM karyawan WHERE id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$karyawan = $stmt->get_result()->fetch_assoc();

if (!$karyawan) {
    exit("Karyawan tidak ditemukan.");
}

$gaji_pokok = (float)$karyawan['gaji_pokok'];
$tunjangan = (float)$karyawan['tunjangan'];

if ($potongan > $gaji_pokok + $tunjangan) {
    exit("Potongan melebihi total gaji.");
}

// Hitung gaji bersih
$gaji_bersih = $gaji_pokok + $tunjangan - $potongan;

// Simpan penggajian
$simpan = $conn->prepare(
    "INSERT INTO penggajian
    (karyawan_id, tanggal, gaji_pokok,
     tunjangan, potongan, gaji_bersih)
    VALUES (?, ?, ?, ?, ?, ?)"
);

$simpan->bind_param(
    "isdddd",
    $id,
    $tanggal,
    $gaji_pokok,
    $tunjangan,
    $potongan,
    $gaji_bersih
);

$simpan->execute();

header("Location: index.php");
exit;
?>