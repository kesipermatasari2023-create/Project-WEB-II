<?php
require "koneksi.php";

$bulan = $_GET['bulan'] ?? '';
$namaFile = 'Laporan_Penggajian_' . ($bulan !== '' ? $bulan : 'Semua') . '.csv';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $namaFile . '"');
header('Pragma: no-cache');
header('Expires: 0');

$output = fopen('php://output', 'w');

// BOM UTF-8 agar huruf dan angka terbaca rapi di Excel
fwrite($output, "\xEF\xBB\xBF");

$delimiter = ';';

fputcsv(
    $output,
    ['No', 'Tanggal', 'Nama Karyawan', 'Jabatan', 'Gaji Pokok', 'Tunjangan', 'Potongan', 'Gaji Bersih'],
    $delimiter
);

if ($bulan !== '' && preg_match('/^\d{4}-\d{2}$/', $bulan)) {
    $stmt = $conn->prepare(
        "SELECT p.*, k.nama, k.jabatan
         FROM penggajian p
         JOIN karyawan k ON p.karyawan_id = k.id
         WHERE DATE_FORMAT(p.tanggal, '%Y-%m') = ?
         ORDER BY p.tanggal DESC"
    );
    $stmt->bind_param("s", $bulan);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query(
        "SELECT p.*, k.nama, k.jabatan
         FROM penggajian p
         JOIN karyawan k ON p.karyawan_id = k.id
         ORDER BY p.tanggal DESC"
    );
}

$no = 1;
while ($row = $result->fetch_assoc()) {
    fputcsv(
        $output,
        [
            $no++,
            $row['tanggal'],
            $row['nama'],
            $row['jabatan'],
            $row['gaji_pokok'],
            $row['tunjangan'],
            $row['potongan'],
            $row['gaji_bersih']
        ],
        $delimiter
    );
}

fclose($output);
exit;