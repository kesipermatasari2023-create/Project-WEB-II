<?php
require "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$nama = trim($_POST['nama'] ?? '');
$jabatan = trim($_POST['jabatan'] ?? '');
$gaji = filter_var(
    $_POST['gaji_pokok'] ?? null,
    FILTER_VALIDATE_FLOAT
);
$tunjangan = filter_var(
    $_POST['tunjangan'] ?? null,
    FILTER_VALIDATE_FLOAT
);

if ($nama === '' || $jabatan === '' ||
    $gaji === false || $tunjangan === false ||
    $gaji < 0 || $tunjangan < 0) {
    exit("Data karyawan tidak valid.");
}

$stmt = $conn->prepare(
    "INSERT INTO karyawan
    (nama, jabatan, gaji_pokok, tunjangan)
    VALUES (?, ?, ?, ?)"
);

$stmt->bind_param(
    "ssdd", $nama, $jabatan, $gaji, $tunjangan
);
$stmt->execute();

header("Location: index.php");
exit;
?>