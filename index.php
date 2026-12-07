<?php
require "koneksi.php";

// Mengambil data karyawan
$data = $conn->query(
    "SELECT * FROM karyawan ORDER BY id DESC"
);

// Mengambil riwayat penggajian
$riwayat = $conn->query(
    "SELECT p.*, k.nama, k.jabatan
     FROM penggajian p
     JOIN karyawan k ON p.karyawan_id = k.id
     ORDER BY p.id DESC"
);

// Ambil periode transaksi terakhir dari database agar status gajian akurat
$sudahGajianIds = [];
$periodeRow = $conn->query(
    "SELECT DATE_FORMAT(MAX(tanggal), '%Y-%m') AS periode FROM penggajian"
);
$periodeAktif = $periodeRow ? ($periodeRow->fetch_assoc()['periode'] ?? '') : '';

if ($periodeAktif !== '') {
    $stmtPeriode = $conn->prepare(
        "SELECT DISTINCT karyawan_id FROM penggajian WHERE DATE_FORMAT(tanggal, '%Y-%m') = ?"
    );
    $stmtPeriode->bind_param("s", $periodeAktif);
    $stmtPeriode->execute();
    $resPeriode = $stmtPeriode->get_result();
    while ($rowCek = $resPeriode->fetch_assoc()) {
        $sudahGajianIds[] = (int)$rowCek['karyawan_id'];
    }
}

// Statistik dashboard
$totalKaryawan = $conn->query(
    "SELECT COUNT(*) AS total FROM karyawan"
)->fetch_assoc()['total'];

$totalTransaksi = $conn->query(
    "SELECT COUNT(*) AS total FROM penggajian"
)->fetch_assoc()['total'];

$totalGaji = $conn->query(
    "SELECT COALESCE(SUM(gaji_bersih), 0) AS total
     FROM penggajian"
)->fetch_assoc()['total'];

// Data untuk grafik ringkasan gaji per karyawan
$chartQuery = $conn->query(
    "SELECT k.nama, COALESCE(SUM(p.gaji_bersih), 0) AS total_diterima
     FROM karyawan k
     LEFT JOIN penggajian p ON k.id = p.karyawan_id
     GROUP BY k.id, k.nama
     ORDER BY total_diterima DESC
     LIMIT 6"
);
$chartData = [];
$maxChart = 1;
if ($chartQuery) {
    while ($c = $chartQuery->fetch_assoc()) {
        $chartData[] = $c;
        if ((float)$c['total_diterima'] > $maxChart) {
            $maxChart = (float)$c['total_diterima'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PayrollPro X — Modern Payroll Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
:root {
    --bg: #eef2ff;
    --bg-gradient: radial-gradient(circle at 10% 10%, #e0e7ff 0%, #f8fafc 45%, #ede9fe 100%);
    --surface: rgba(255, 255, 255, 0.85);
    --surface-solid: #ffffff;
    --border: rgba(99, 102, 241, 0.16);
    --text: #0f172a;
    --muted: #64748b;
    --primary: #4f46e5;
    --primary-2: #7c3aed;
    --accent: #06b6d4;
    --success: #10b981;
    --warning: #f59e0b;
    --danger: #ef4444;
    --gold: #d97706;
    --shadow: 0 12px 32px -8px rgba(79, 70, 229, 0.14);
}

body.dark-mode {
    --bg: #090d16;
    --bg-gradient: radial-gradient(circle at 15% 15%, #1e1b4b 0%, #090d16 50%, #0f172a 100%);
    --surface: rgba(17, 24, 39, 0.78);
    --surface-solid: #111827;
    --border: rgba(129, 140, 248, 0.18);
    --text: #f1f5f9;
    --muted: #94a3b8;
    --shadow: 0 14px 36px -8px rgba(0, 0, 0, 0.55);
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Plus Jakarta Sans', sans-serif;
    background: var(--bg-gradient);
    background-attachment: fixed;
    color: var(--text);
    min-height: 100vh;
    transition: all 0.3s ease;
}

/* GLASS NAVBAR */
.navbar {
    position: sticky;
    top: 14px;
    z-index: 50;
    max-width: 1220px;
    margin: 14px auto 0;
    padding: 14px 24px;
    background: var(--surface);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid var(--border);
    border-radius: 18px;
    box-shadow: var(--shadow);
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
}

.brand {
    display: flex;
    align-items: center;
    gap: 12px;
}

.brand-logo {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    background: linear-gradient(135deg, var(--primary), var(--primary-2), var(--accent));
    display: grid;
    place-items: center;
    color: white;
    font-weight: 800;
    font-size: 18px;
    box-shadow: 0 6px 18px rgba(79, 70, 229, 0.35);
}

.brand h1 {
    font-size: 18px;
    font-weight: 800;
    letter-spacing: -0.3px;
}

.brand h1 span {
    background: linear-gradient(90deg, var(--primary), var(--accent));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.brand small {
    display: block;
    font-size: 11px;
    color: var(--muted);
}

.nav-links {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.nav-links a {
    text-decoration: none;
    color: var(--muted);
    font-size: 12.5px;
    font-weight: 600;
    padding: 8px 14px;
    border-radius: 10px;
    transition: 0.25s;
}

.nav-links a:hover {
    color: var(--primary);
    background: rgba(79, 70, 229, 0.1);
}

.theme-toggle {
    background: linear-gradient(135deg, var(--primary), var(--primary-2));
    color: white;
    border: none;
    padding: 9px 15px;
    border-radius: 11px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    font-family: inherit;
    box-shadow: 0 4px 14px rgba(79, 70, 229, 0.3);
    transition: 0.25s;
}

.theme-toggle:hover {
    transform: translateY(-2px);
}

/* CONTAINER */
.container {
    max-width: 1220px;
    margin: 26px auto 50px;
    padding: 0 18px;
}

/* HERO BANNER */
.hero {
    background: linear-gradient(125deg, #1e1b4b 0%, #4338ca 50%, #0284c7 100%);
    border-radius: 22px;
    padding: 32px 36px;
    color: white;
    margin-bottom: 26px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 16px 36px -10px rgba(67, 56, 202, 0.45);
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
}

.hero::after {
    content: "";
    position: absolute;
    width: 300px;
    height: 300px;
    background: radial-gradient(circle, rgba(56, 189, 248, 0.35), transparent 70%);
    right: -60px;
    top: -90px;
    border-radius: 50%;
}

.hero-tag {
    display: inline-block;
    background: rgba(255, 255, 255, 0.16);
    border: 1px solid rgba(255, 255, 255, 0.25);
    padding: 5px 12px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 600;
    margin-bottom: 10px;
}

.hero h2 {
    font-size: 25px;
    font-weight: 800;
    margin-bottom: 6px;
}

.hero p {
    font-size: 13px;
    color: #dbeafe;
    max-width: 540px;
}

.hero-date {
    background: rgba(15, 23, 42, 0.35);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    padding: 14px 20px;
    border-radius: 16px;
    text-align: right;
    z-index: 1;
}

.hero-date span {
    display: block;
    font-size: 11px;
    color: #93c5fd;
}

.hero-date strong {
    font-size: 16px;
    font-weight: 700;
}

/* KPI STATS */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 26px;
}

.stat-box {
    background: var(--surface);
    backdrop-filter: blur(14px);
    border: 1px solid var(--border);
    border-radius: 20px;
    padding: 22px 24px;
    box-shadow: var(--shadow);
    display: flex;
    align-items: center;
    gap: 18px;
    transition: transform 0.25s ease;
}

.stat-box:hover {
    transform: translateY(-4px);
}

.stat-icon {
    width: 54px;
    height: 54px;
    border-radius: 16px;
    display: grid;
    place-items: center;
    font-size: 24px;
    flex-shrink: 0;
}

.ic-purple { background: rgba(99, 102, 241, 0.15); }
.ic-cyan   { background: rgba(6, 182, 212, 0.15); }
.ic-green  { background: rgba(16, 185, 129, 0.15); }

.stat-info span {
    font-size: 12px;
    color: var(--muted);
    font-weight: 600;
}

.stat-info h3 {
    font-size: 22px;
    font-weight: 800;
    margin-top: 3px;
}

/* GRID 2 KOLOM ATAS */
.two-col {
    display: grid;
    grid-template-columns: 1.15fr 0.85fr;
    gap: 22px;
    margin-bottom: 26px;
}

/* GLASS CARD */
.card {
    background: var(--surface);
    backdrop-filter: blur(14px);
    border: 1px solid var(--border);
    border-radius: 20px;
    padding: 26px;
    box-shadow: var(--shadow);
    margin-bottom: 26px;
}

.two-col .card {
    margin-bottom: 0;
}

.card-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 20px;
    padding-bottom: 14px;
    border-bottom: 1px solid var(--border);
}

.card-head h2 {
    font-size: 17px;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 9px;
}

.card-head p {
    font-size: 11.5px;
    color: var(--muted);
    margin-top: 2px;
}

/* FORM */
.form-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 14px 18px;
}

.form-group label {
    display: block;
    font-size: 11.5px;
    font-weight: 600;
    color: var(--muted);
    margin-bottom: 6px;
}

input, select {
    width: 100%;
    padding: 12px 14px;
    border-radius: 12px;
    border: 1.5px solid var(--border);
    background: var(--surface-solid);
    color: var(--text);
    font-family: inherit;
    font-size: 13px;
    outline: none;
    transition: 0.25s;
}

input:focus, select:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.14);
}

/* LIVE PREVIEW GAJI */
.preview-box {
    margin-top: 16px;
    padding: 15px 18px;
    border-radius: 14px;
    background: linear-gradient(135deg, rgba(79, 70, 229, 0.08), rgba(6, 182, 212, 0.08));
    border: 1px dashed var(--primary);
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
}

.preview-box span {
    font-size: 12px;
    color: var(--muted);
    font-weight: 600;
}

.preview-box strong {
    font-size: 18px;
    font-weight: 800;
    color: var(--primary);
}

/* CHART BAR */
.chart-list {
    display: flex;
    flex-direction: column;
    gap: 14px;
}

.chart-item-top {
    display: flex;
    justify-content: space-between;
    font-size: 12px;
    font-weight: 600;
    margin-bottom: 6px;
}

.chart-track {
    width: 100%;
    height: 10px;
    background: rgba(99, 102, 241, 0.12);
    border-radius: 999px;
    overflow: hidden;
}

.chart-fill {
    height: 100%;
    border-radius: 999px;
    background: linear-gradient(90deg, var(--primary), var(--accent));
    transition: width 0.5s ease;
}

/* BUTTONS */
.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 11px 18px;
    border-radius: 12px;
    border: none;
    font-family: inherit;
    font-size: 12.5px;
    font-weight: 600;
    color: white;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.25s ease;
}

.btn:hover {
    transform: translateY(-2px);
    filter: brightness(1.06);
}

.btn-primary { background: linear-gradient(135deg, #4f46e5, #7c3aed); box-shadow: 0 6px 16px rgba(79, 70, 229, 0.28); }
.btn-success { background: linear-gradient(135deg, #059669, #10b981); box-shadow: 0 6px 16px rgba(16, 185, 129, 0.28); }
.btn-gold    { background: linear-gradient(135deg, #d97706, #f59e0b); }
.btn-blue    { background: linear-gradient(135deg, #2563eb, #06b6d4); }
.btn-danger  { background: linear-gradient(135deg, #dc2626, #ef4444); }
.btn-ghost   { background: rgba(100, 116, 139, 0.14); color: var(--text); }

/* FILTER BAR */
.filter-group {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    align-items: center;
}

.filter-group input {
    width: auto;
    min-width: 175px;
    padding: 9px 13px;
    font-size: 12px;
}

/* TABLE */
.table-wrap {
    width: 100%;
    overflow-x: auto;
    border-radius: 14px;
    border: 1px solid var(--border);
}

table {
    width: 100%;
    border-collapse: collapse;
    white-space: nowrap;
}

th {
    background: linear-gradient(90deg, #1e1b4b, #312e81);
    color: #e0e7ff;
    padding: 14px 15px;
    text-align: left;
    font-size: 11.5px;
    font-weight: 700;
    letter-spacing: 0.4px;
}

td {
    padding: 14px 15px;
    font-size: 12.5px;
    border-bottom: 1px solid var(--border);
}

tbody tr:hover {
    background: rgba(79, 70, 229, 0.05);
}

.badge {
    padding: 5px 11px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
    display: inline-block;
}

.badge-role    { background: rgba(79, 70, 229, 0.12); color: var(--primary); }
.badge-paid    { background: rgba(16, 185, 129, 0.15); color: #059669; }
.badge-unpaid  { background: rgba(245, 158, 11, 0.16); color: #d97706; }

body.dark-mode .badge-role   { color: #a5b4fc; }
body.dark-mode .badge-paid   { color: #34d399; }
body.dark-mode .badge-unpaid { color: #fbbf24; }

.aksi {
    display: flex;
    gap: 6px;
    align-items: center;
}

.aksi .btn {
    padding: 7px 11px;
    font-size: 11px;
    border-radius: 9px;
}

.empty {
    text-align: center;
    padding: 28px;
    color: var(--muted);
}

footer {
    text-align: center;
    color: var(--muted);
    font-size: 12px;
    padding-top: 10px;
}

@media (max-width: 920px) {
    .two-col, .stats-grid {
        grid-template-columns: 1fr;
    }
    .nav-links {
        display: none;
    }
}

@media (max-width: 640px) {
    .form-grid {
        grid-template-columns: 1fr;
    }
    .hero h2 {
        font-size: 20px;
    }
}
</style>
</head>
<body>

<!-- GLASS NAVBAR -->
<nav class="navbar">
    <div class="brand">
        <div class="brand-logo">⚡</div>
        <div>
            <h1>Payroll<span>Pro X</span></h1>
            <small>Penggajian Keysi • Modern System</small>
        </div>
    </div>

    <div class="nav-links">
        <a href="#penggajian">💰 Proses Gaji</a>
        <a href="#karyawan">👥 Karyawan</a>
        <a href="#riwayat">📊 Riwayat & Slip</a>
    </div>

    <button type="button" class="theme-toggle" id="themeBtn">🌙 Dark Mode</button>
</nav>

<div class="container">

    <!-- HERO -->
    <section class="hero">
        <div>
            <span class="hero-tag">✨ SMART PAYROLL SYSTEM</span>
            <h2>Selamat Datang di Penggajian Keysi</h2>
            <p>Hitung gaji otomatis dengan kalkulator langsung, pantau status gajian, cetak slip gaji, dan unduh laporan Excel.</p>
        </div>
        <div class="hero-date">
            <span>Periode Aktif</span>
            <strong><?= $periodeAktif ? e($periodeAktif) : date('Y-m') ?></strong>
        </div>
    </section>

    <!-- STATISTIK -->
    <section class="stats-grid">
        <div class="stat-box">
            <div class="stat-icon ic-purple">👥</div>
            <div class="stat-info">
                <span>Total Karyawan</span>
                <h3><?= number_format($totalKaryawan) ?> Orang</h3>
            </div>
        </div>

        <div class="stat-box">
            <div class="stat-icon ic-cyan">🧾</div>
            <div class="stat-info">
                <span>Total Transaksi Gaji</span>
                <h3><?= number_format($totalTransaksi) ?> Slip</h3>
            </div>
        </div>

        <div class="stat-box">
            <div class="stat-icon ic-green">💎</div>
            <div class="stat-info">
                <span>Total Gaji Disalurkan</span>
                <h3><?= rupiah($totalGaji) ?></h3>
            </div>
        </div>
    </section>

    <!-- PROSES GAJI + GRAFIK -->
    <div class="two-col" id="penggajian">

        <!-- FORM PROSES GAJI DENGAN LIVE PREVIEW -->
        <section class="card">
            <div class="card-head">
                <div>
                    <h2>💰 Proses Penggajian Cepat</h2>
                    <p>Pilih karyawan untuk melihat kalkulasi gaji bersih secara langsung (Bulan 12 dikunci).</p>
                </div>
            </div>

            <form action="proses_gaji.php" method="POST">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Pilih Karyawan</label>
                        <select name="karyawan_id" id="selectKaryawan" required>
                            <option value="" data-pokok="0" data-tunjangan="0">-- Pilih Karyawan --</option>
                            <?php
                            $list = $conn->query("SELECT id, nama, gaji_pokok, tunjangan FROM karyawan ORDER BY nama");
                            if ($list):
                                while ($k = $list->fetch_assoc()):
                            ?>
                            <option value="<?= (int)$k['id'] ?>"
                                    data-pokok="<?= (float)$k['gaji_pokok'] ?>"
                                    data-tunjangan="<?= (float)$k['tunjangan'] ?>">
                                <?= e($k['nama']) ?>
                            </option>
                            <?php
                                endwhile;
                            endif;
                            ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Tanggal Penggajian</label>
                        <input type="date" name="tanggal" value="<?= date('Y-m-d') ?>" required>
                    </div>

                    <div class="form-group" style="grid-column: 1 / -1;">
                        <label>Potongan (Rp)</label>
                        <input type="number" name="potongan" id="inputPotongan" value="0" min="0" step="0.01" required>
                    </div>
                </div>

                <!-- LIVE ESTIMASI GAJI BERSIH -->
                <div class="preview-box">
                    <div>
                        <span>Estimasi Gaji Bersih Diterima:</span>
                        <div style="font-size:11px; color:var(--muted);" id="rincianPreview">
                            Pokok: Rp 0 + Tunjangan: Rp 0 - Potongan: Rp 0
                        </div>
                    </div>
                    <strong id="totalPreview">Rp 0</strong>
                </div>

                <div style="margin-top: 16px;">
                    <button type="submit" class="btn btn-success" style="width: 100%;">
                        🚀 Proses & Simpan Gaji Sekarang
                    </button>
                </div>
            </form>
        </section>

        <!-- GRAFIK RINGKASAN GAJI PER KARYAWAN -->
        <section class="card">
            <div class="card-head">
                <div>
                    <h2>📈 Top Penerimaan Gaji</h2>
                    <p>Akumulasi total gaji bersih per karyawan.</p>
                </div>
            </div>

            <div class="chart-list">
                <?php if (!empty($chartData)): ?>
                    <?php foreach ($chartData as $c): ?>
                        <?php
                        $persen = ($maxChart > 0) ? round(((float)$c['total_diterima'] / $maxChart) * 100) : 0;
                        ?>
                        <div>
                            <div class="chart-item-top">
                                <span><?= e($c['nama']) ?></span>
                                <span style="color: var(--primary);"><?= rupiah($c['total_diterima']) ?></span>
                            </div>
                            <div class="chart-track">
                                <div class="chart-fill" style="width: <?= $persen ?>%;"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="empty">Belum ada data grafik.</p>
                <?php endif; ?>
            </div>
        </section>

    </div>

    <!-- DATA KARYAWAN & TAMBAH -->
    <section class="card" id="karyawan">
        <div class="card-head">
            <div>
                <h2>👥 Manajemen Karyawan & Status Gajian</h2>
                <p>Status mengacu pada periode gajian terakhir tercatat: <strong><?= $periodeAktif ? e($periodeAktif) : 'Belum ada transaksi' ?></strong>.</p>
            </div>
        </div>

        <form action="tambah_karyawan.php" method="POST" style="margin-bottom: 24px;">
            <div class="form-grid">
                <div class="form-group">
                    <label>Nama Karyawan</label>
                    <input type="text" name="nama" placeholder="Contoh: Keysi Putri" required>
                </div>
                <div class="form-group">
                    <label>Jabatan</label>
                    <input type="text" name="jabatan" placeholder="Contoh: UI/UX Designer" required>
                </div>
                <div class="form-group">
                    <label>Gaji Pokok (Rp)</label>
                    <input type="number" name="gaji_pokok" placeholder="5000000" min="0" step="0.01" required>
                </div>
                <div class="form-group">
                    <label>Tunjangan (Rp)</label>
                    <input type="number" name="tunjangan" placeholder="1000000" min="0" step="0.01" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary" style="margin-top: 12px;">
                ➕ Tambah Karyawan Baru
            </button>
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Karyawan</th>
                        <th>Jabatan</th>
                        <th>Gaji Pokok</th>
                        <th>Tunjangan</th>
                        <th>Status Gajian</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($data && $data->num_rows > 0): ?>
                    <?php $no = 1; while ($row = $data->fetch_assoc()): ?>
                    <?php $sudah = in_array((int)$row['id'], $sudahGajianIds, true); ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><strong><?= e($row['nama']) ?></strong></td>
                        <td><span class="badge badge-role"><?= e($row['jabatan']) ?></span></td>
                        <td><?= rupiah($row['gaji_pokok']) ?></td>
                        <td><?= rupiah($row['tunjangan']) ?></td>
                        <td>
                            <?php if ($sudah): ?>
                                <span class="badge badge-paid">✔ Sudah Gajian</span>
                            <?php else: ?>
                                <span class="badge badge-unpaid">⏳ Belum Gajian</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="aksi">
                                <a href="edit_karyawan.php?id=<?= (int)$row['id'] ?>" class="btn btn-blue">✏️ Edit</a>
                                <form action="hapus_karyawan.php" method="POST" onsubmit="return confirm('Hapus karyawan ini?')">
                                    <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                                    <button type="submit" class="btn btn-danger">🗑</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="7" class="empty">Belum ada data karyawan.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- RIWAYAT PENGGAJIAN -->
    <section class="card" id="riwayat">
        <div class="card-head">
            <div>
                <h2>📊 Riwayat Penggajian & Cetak Slip</h2>
                <p>Filter data berdasarkan nama atau bulan, cetak slip resmi, atau export ke Excel.</p>
            </div>

            <div class="filter-group">
                <input type="text" id="searchNama" placeholder="🔍 Cari nama...">
                <input type="month" id="filterBulan">
                <button type="button" id="resetFilter" class="btn btn-ghost">Reset</button>
                <a href="export_gaji.php" id="btnExport" class="btn btn-primary">📥 Export Excel</a>
            </div>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Karyawan</th>
                        <th>Jabatan</th>
                        <th>Gaji Pokok</th>
                        <th>Tunjangan</th>
                        <th>Potongan</th>
                        <th>Gaji Bersih</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($riwayat && $riwayat->num_rows > 0): ?>
                    <?php while ($g = $riwayat->fetch_assoc()): ?>
                    <tr class="row-riwayat"
                        data-nama="<?= strtolower(e($g['nama'])) ?>"
                        data-bulan="<?= substr($g['tanggal'], 0, 7) ?>">
                        <td><?= e($g['tanggal']) ?></td>
                        <td><strong><?= e($g['nama']) ?></strong></td>
                        <td><span class="badge badge-role"><?= e($g['jabatan']) ?></span></td>
                        <td><?= rupiah($g['gaji_pokok']) ?></td>
                        <td><?= rupiah($g['tunjangan']) ?></td>
                        <td style="color: var(--danger);">- <?= rupiah($g['potongan']) ?></td>
                        <td><strong style="color: var(--success);"><?= rupiah($g['gaji_bersih']) ?></strong></td>
                        <td>
                            <div class="aksi">
                                <a href="slip_gaji.php?id=<?= (int)$g['id'] ?>" class="btn btn-gold">📄 Slip Gaji</a>
                                <form action="hapus_gaji.php" method="POST" onsubmit="return confirm('Hapus transaksi ini?')">
                                    <input type="hidden" name="id" value="<?= (int)$g['id'] ?>">
                                    <button type="submit" class="btn btn-danger">🗑</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="8" class="empty">Belum ada riwayat penggajian.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <footer>
        © 2026 <strong>PayrollPro X</strong> • Penggajian Keysi
    </footer>

</div>

<script>
// 1. Dark Mode Toggle
const themeBtn = document.getElementById('themeBtn');
if (localStorage.getItem('payrollx_theme') === 'dark') {
    document.body.classList.add('dark-mode');
    themeBtn.textContent = '☀️ Light Mode';
}
themeBtn.addEventListener('click', () => {
    document.body.classList.toggle('dark-mode');
    const dark = document.body.classList.contains('dark-mode');
    localStorage.setItem('payrollx_theme', dark ? 'dark' : 'light');
    themeBtn.textContent = dark ? '☀️ Light Mode' : '🌙 Dark Mode';
});

// 2. Live Kalkulator Estimasi Gaji Bersih
const selectKaryawan = document.getElementById('selectKaryawan');
const inputPotongan = document.getElementById('inputPotongan');
const totalPreview = document.getElementById('totalPreview');
const rincianPreview = document.getElementById('rincianPreview');

function formatRp(num) {
    return 'Rp ' + Math.max(0, num).toLocaleString('id-ID');
}

function updatePreview() {
    const opt = selectKaryawan.options[selectKaryawan.selectedIndex];
    const pokok = parseFloat(opt.getAttribute('data-pokok')) || 0;
    const tunjangan = parseFloat(opt.getAttribute('data-tunjangan')) || 0;
    const potongan = parseFloat(inputPotongan.value) || 0;
    const bersih = pokok + tunjangan - potongan;

    rincianPreview.textContent = `Pokok: ${formatRp(pokok)} + Tunjangan: ${formatRp(tunjangan)} - Potongan: ${formatRp(potongan)}`;
    totalPreview.textContent = formatRp(bersih);
}

selectKaryawan.addEventListener('change', updatePreview);
inputPotongan.addEventListener('input', updatePreview);

// 3. Filter & Pencarian Riwayat
const searchInput = document.getElementById('searchNama');
const bulanInput = document.getElementById('filterBulan');
const resetBtn = document.getElementById('resetFilter');
const btnExport = document.getElementById('btnExport');
const rows = document.querySelectorAll('.row-riwayat');

function applyFilter() {
    const kw = searchInput.value.toLowerCase().trim();
    const bln = bulanInput.value;
    btnExport.href = bln ? `export_gaji.php?bulan=${bln}` : 'export_gaji.php';

    rows.forEach(r => {
        const matchName = r.dataset.nama.includes(kw);
        const matchMonth = !bln || r.dataset.bulan === bln;
        r.style.display = (matchName && matchMonth) ? '' : 'none';
    });
}

searchInput.addEventListener('input', applyFilter);
bulanInput.addEventListener('change', applyFilter);
resetBtn.addEventListener('click', () => {
    searchInput.value = '';
    bulanInput.value = '';
    applyFilter();
});
</script>

</body>
</html>