<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "db_penggajian";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi database gagal");
}

$conn->set_charset("utf8mb4");

function rupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}

function e($text) {
    return htmlspecialchars(
        (string)$text,
        ENT_QUOTES,
        'UTF-8'
    );
}
?>