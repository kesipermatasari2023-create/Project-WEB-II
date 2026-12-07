<?php
require_once "koneksi.php";

$query = mysqli_query($koneksi, "SELECT * FROM barang ORDER BY id_barang DESC");

$total_jenis = 0;
$stok_menipis = 0;
$total_aset = 0;
$daftar_barang = [];

while ($row = mysqli_fetch_assoc($query)) {
    $daftar_barang[] = $row;
    $total_jenis++;
    if ((int)$row['stok'] <= 5) {
        $stok_menipis++;
    }
    $total_aset += ((int)$row['harga'] * (int)$row['stok']);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir Minimarket — Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen">
<div class="max-w-6xl mx-auto px-4 py-8">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-emerald-800">Kasir Minimarket</h1>
            <p class="text-sm text-slate-500">Kelola stok barang dan proses transaksi kasir dengan cepat.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="tambah_barang.php" class="bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-medium px-4 py-2.5 rounded-lg transition">
                + Tambah Barang
            </a>
            <a href="transaksi.php" class="bg-slate-900 hover:bg-slate-800 text-white text-sm font-medium px-4 py-2.5 rounded-lg transition">
                Buka Kasir (POS)
            </a>
        </div>
    </div>

    <!-- Ringkasan -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
            <p class="text-xs uppercase tracking-wider text-slate-400 font-semibold">Total Jenis Barang</p>
            <p class="text-2xl font-bold text-slate-800 mt-1"><?= $total_jenis; ?> <span class="text-sm font-normal text-slate-500">item</span></p>
        </div>
        <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
            <p class="text-xs uppercase tracking-wider text-slate-400 font-semibold">Stok Menipis (&le; 5)</p>
            <p class="text-2xl font-bold <?= $stok_menipis > 0 ? 'text-amber-600' : 'text-emerald-700'; ?> mt-1"><?= $stok_menipis; ?> <span class="text-sm font-normal text-slate-500">item</span></p>
        </div>
        <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
            <p class="text-xs uppercase tracking-wider text-slate-400 font-semibold">Estimasi Nilai Stok</p>
            <p class="text-2xl font-bold text-emerald-700 mt-1">Rp <?= number_format($total_aset, 0, ',', '.'); ?></p>
        </div>
    </div>

    <!-- Tabel Barang -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <h2 class="font-semibold text-lg text-slate-800">Daftar Barang</h2>
            <input type="text" id="cariBarang" placeholder="Cari kode atau nama barang..."
                   class="w-full sm:w-72 px-3.5 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-600">
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left" id="tabelBarang">
                <thead class="bg-emerald-50 text-emerald-900 uppercase text-xs">
                    <tr>
                        <th class="px-4 py-3">No.</th>
                        <th class="px-4 py-3">Kode</th>
                        <th class="px-4 py-3">Nama Barang</th>
                        <th class="px-4 py-3">Harga</th>
                        <th class="px-4 py-3">Stok</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php if (empty($daftar_barang)) : ?>
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-slate-400">Belum ada data barang.</td>
                        </tr>
                    <?php else : ?>
                        <?php $no = 1; foreach ($daftar_barang as $barang) :
                            $stok = (int)$barang['stok'];
                            if ($stok === 0) {
                                $badge = '<span class="px-2.5 py-1 text-xs font-medium rounded-full bg-red-100 text-red-700">Habis</span>';
                            } elseif ($stok <= 5) {
                                $badge = '<span class="px-2.5 py-1 text-xs font-medium rounded-full bg-amber-100 text-amber-700">Menipis</span>';
                            } else {
                                $badge = '<span class="px-2.5 py-1 text-xs font-medium rounded-full bg-emerald-100 text-emerald-700">Aman</span>';
                            }
                        ?>
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 text-slate-500"><?= $no++; ?></td>
                            <td class="px-4 py-3 font-mono text-xs font-semibold text-slate-700"><?= htmlspecialchars($barang['kode_barang']); ?></td>
                            <td class="px-4 py-3 font-medium text-slate-900"><?= htmlspecialchars($barang['nama_barang']); ?></td>
                            <td class="px-4 py-3 text-slate-700">Rp <?= number_format((int)$barang['harga'], 0, ',', '.'); ?></td>
                            <td class="px-4 py-3 font-semibold"><?= $stok; ?></td>
                            <td class="px-4 py-3"><?= $badge; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.getElementById("cariBarang").addEventListener("input", function () {
    const keyword = this.value.toLowerCase().trim();
    const rows = document.querySelectorAll("#tabelBarang tbody tr");
    rows.forEach(row => {
        const text = row.innerText.toLowerCase();
        row.style.display = text.includes(keyword) ? "" : "none";
    });
});
</script>
</body>
</html>