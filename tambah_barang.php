<?php
require_once "koneksi.php";

$pesan = "";
$kode = "";
$nama = "";
$harga_input = "";
$stok_input = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $kode = trim($_POST["kode_barang"] ?? "");
    $nama = trim($_POST["nama_barang"] ?? "");
    $harga_input = $_POST["harga"] ?? "";
    $stok_input = $_POST["stok"] ?? "";

    $harga = (int) $harga_input;
    $stok = (int) $stok_input;

    if ($kode === "" || $nama === "" || $harga <= 0 || $stok < 0) {
        $pesan = "Data tidak valid. Pastikan kode, nama, harga (> 0), dan stok (≥ 0) terisi benar.";
    } else {
        try {
            $stmt = mysqli_prepare(
                $koneksi,
                "INSERT INTO barang (kode_barang, nama_barang, harga, stok) VALUES (?, ?, ?, ?)"
            );
            mysqli_stmt_bind_param($stmt, "ssii", $kode, $nama, $harga, $stok);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            header("Location: index.php");
            exit;
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() === 1062) {
                $pesan = "Kode barang '$kode' sudah digunakan. Gunakan kode lain.";
            } else {
                $pesan = "Gagal menyimpan data: " . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen flex items-center justify-center p-4">
<div class="w-full max-w-lg bg-white p-6 sm:p-8 rounded-xl shadow-sm border border-slate-200">
    <h1 class="text-xl font-bold text-emerald-800 mb-1">Tambah Barang Baru</h1>
    <p class="text-sm text-slate-500 mb-5">Masukkan informasi produk ke dalam katalog minimarket.</p>

    <?php if ($pesan !== "") : ?>
        <div class="mb-4 p-3.5 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
            <?= htmlspecialchars($pesan); ?>
        </div>
    <?php endif; ?>

    <form method="POST" class="space-y-4">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Kode Barang</label>
            <input type="text" name="kode_barang" value="<?= htmlspecialchars($kode); ?>" required
                   placeholder="Contoh: BRG001"
                   class="w-full px-3.5 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-600">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Nama Barang</label>
            <input type="text" name="nama_barang" value="<?= htmlspecialchars($nama); ?>" required
                   placeholder="Contoh: Air Mineral 600ml"
                   class="w-full px-3.5 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-600">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Harga (Rp)</label>
                <input type="number" name="harga" min="1" value="<?= htmlspecialchars($harga_input); ?>" required
                       class="w-full px-3.5 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-600">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Stok Awal</label>
                <input type="number" name="stok" min="0" value="<?= htmlspecialchars($stok_input); ?>" required
                       class="w-full px-3.5 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-600">
            </div>
        </div>

        <div class="pt-2 flex items-center gap-3">
            <button type="submit" class="bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-medium px-5 py-2.5 rounded-lg transition cursor-pointer">
                Simpan Barang
            </button>
            <a href="index.php" class="bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium px-5 py-2.5 rounded-lg transition">
                Kembali
            </a>
        </div>
    </form>
</div>
</body>
</html>