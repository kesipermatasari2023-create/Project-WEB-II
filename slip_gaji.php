<?php
require "koneksi.php";

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: index.php");
    exit;
}

// Ambil detail penggajian dan data karyawan
$stmt = $conn->prepare(
    "SELECT p.*, k.nama, k.jabatan 
     FROM penggajian p 
     JOIN karyawan k ON p.karyawan_id = k.id 
     WHERE p.id = ?"
);
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    exit("Data slip gaji tidak ditemukan.");
}

$total_pendapatan = $data['gaji_pokok'] + $data['tunjangan'];
$periode_bulan = date('F Y', strtotime($data['tanggal']));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Slip Gaji - <?= e($data['nama']) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: #f3f6f5;
            color: #263b42;
            padding: 30px 15px;
        }
        .slip-container {
            max-width: 680px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 14px;
            padding: 35px 40px;
            box-shadow: 0 8px 25px rgba(16, 28, 44, 0.08);
            border: 1px solid #e2ece9;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #101c2c;
            padding-bottom: 18px;
            margin-bottom: 25px;
        }
        .company h1 {
            font-size: 20px;
            color: #101c2c;
            letter-spacing: 1px;
        }
        .company span {
            color: #087e75;
        }
        .company p {
            font-size: 11px;
            color: #758d9b;
        }
        .slip-title {
            text-align: right;
        }
        .slip-title h2 {
            font-size: 16px;
            color: #087e75;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .slip-title p {
            font-size: 11px;
            color: #52666c;
        }
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            background: #f8fbfa;
            padding: 16px 20px;
            border-radius: 10px;
            border: 1px solid #e5efec;
            margin-bottom: 25px;
            font-size: 12px;
        }
        .info-item span {
            display: block;
            font-size: 10px;
            color: #829399;
        }
        .info-item strong {
            color: #101c2c;
            font-size: 13px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 12px;
        }
        th {
            background: #101c2c;
            color: #ffffff;
            text-align: left;
            padding: 10px 14px;
            font-size: 11px;
        }
        th:last-child, td:last-child {
            text-align: right;
        }
        td {
            padding: 11px 14px;
            border-bottom: 1px solid #edf1ef;
        }
        .section-row td {
            background: #f4f9f7;
            font-weight: 600;
            color: #087e75;
            font-size: 11px;
        }
        .total-box {
            background: linear-gradient(135deg, #101c2c, #087e75);
            color: white;
            padding: 16px 20px;
            border-radius: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        .total-box span {
            font-size: 12px;
            opacity: 0.9;
        }
        .total-box strong {
            font-size: 20px;
            letter-spacing: 0.5px;
        }
        .signatures {
            display: flex;
            justify-content: space-between;
            margin-top: 35px;
            font-size: 11px;
            text-align: center;
        }
        .sig-box {
            width: 180px;
        }
        .sig-space {
            height: 60px;
            border-bottom: 1px dashed #98a9a8;
            margin-bottom: 6px;
        }
        .actions {
            max-width: 680px;
            margin: 0 auto 15px;
            display: flex;
            justify-content: space-between;
        }
        .btn {
            padding: 10px 18px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: none;
            font-family: inherit;
        }
        .btn-back {
            background: #e2ece9;
            color: #263b42;
        }
        .btn-print {
            background: #087e75;
            color: white;
        }
        @media print {
            body {
                background: white;
                padding: 0;
            }
            .actions {
                display: none;
            }
            .slip-container {
                box-shadow: none;
                border: none;
                padding: 10px;
            }
        }
    </style>
</head>
<body>

<div class="actions">
    <a href="index.php#riwayat" class="btn btn-back">← Kembali ke Dashboard</a>
    <button onclick="window.print()" class="btn btn-print">🖨 Cetak / Simpan PDF</button>
</div>

<div class="slip-container">
    <div class="header">
        <div class="company">
            <h1>PAYROLL<span>PRO</span></h1>
            <p>Penggajian Keysi • Sistem Informasi Penggajian</p>
        </div>
        <div class="slip-title">
            <h2>SLIP GAJI KARYAWAN</h2>
            <p>No. Referensi: #SLIP-<?= str_pad((string)$data['id'], 5, '0', STR_PAD_LEFT) ?></p>
        </div>
    </div>

    <div class="info-grid">
        <div class="info-item">
            <span>Nama Karyawan</span>
            <strong><?= e($data['nama']) ?></strong>
        </div>
        <div class="info-item">
            <span>Tanggal Pembayaran</span>
            <strong><?= date('d M Y', strtotime($data['tanggal'])) ?></strong>
        </div>
        <div class="info-item">
            <span>Jabatan</span>
            <strong><?= e($data['jabatan']) ?></strong>
        </div>
        <div class="info-item">
            <span>Periode Gaji</span>
            <strong><?= e($periode_bulan) ?></strong>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Keterangan</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            <tr class="section-row">
                <td colspan="2">PENERIMAAN</td>
            </tr>
            <tr>
                <td>Gaji Pokok</td>
                <td><?= rupiah($data['gaji_pokok']) ?></td>
            </tr>
            <tr>
                <td>Tunjangan</td>
                <td><?= rupiah($data['tunjangan']) ?></td>
            </tr>
            <tr>
                <td><strong>Total Penerimaan</strong></td>
                <td><strong><?= rupiah($total_pendapatan) ?></strong></td>
            </tr>

            <tr class="section-row">
                <td colspan="2">POTONGAN</td>
            </tr>
            <tr>
                <td>Potongan Gaji</td>
                <td style="color: #c83d4c;">- <?= rupiah($data['potongan']) ?></td>
            </tr>
        </tbody>
    </table>

    <div class="total-box">
        <span>GAJI BERSIH DITERIMA (TAKE HOME PAY)</span>
        <strong><?= rupiah($data['gaji_bersih']) ?></strong>
    </div>

    <div class="signatures">
        <div class="sig-box">
            <p>Penerima,</p>
            <div class="sig-space"></div>
            <strong><?= e($data['nama']) ?></strong>
        </div>
        <div class="sig-box">
            <p>Mengetahui, Admin</p>
            <div class="sig-space"></div>
            <strong>Administrator</strong>
        </div>
    </div>
</div>

</body>
</html>