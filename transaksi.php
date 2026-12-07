<?php
require_once "koneksi.php";

$pesan = "";
$struk = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $items_raw = json_decode($_POST["items_json"] ?? "[]", true);
    $bayar = (int) ($_POST["bayar"] ?? 0);

    // Gabungkan item jika id_barang duplikat
    $keranjang = [];
    if (is_array($items_raw)) {
        foreach ($items_raw as $it) {
            $id_b = (int) ($it["id_barang"] ?? 0);
            $jml  = (int) ($it["jumlah"] ?? 0);
            if ($id_b > 0 && $jml > 0) {
                $keranjang[$id_b] = ($keranjang[$id_b] ?? 0) + $jml;
            }
        }
    }

    mysqli_begin_transaction($koneksi);

    try {
        if (empty($keranjang)) {
            throw new Exception("Keranjang belanja masih kosong.");
        }

        $total_transaksi = 0;
        $detail_siap = [];

        foreach ($keranjang as $id_barang => $jumlah) {
            $stmt = mysqli_prepare($koneksi, "SELECT * FROM barang WHERE id_barang = ? FOR UPDATE");
            mysqli_stmt_bind_param($stmt, "i", $id_barang);
            mysqli_stmt_execute($stmt);
            $barang = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
            mysqli_stmt_close($stmt);

            if (!$barang) {
                throw new Exception("Salah satu barang tidak ditemukan.");
            }
            if ((int)$barang["stok"] < $jumlah) {
                throw new Exception("Stok '{$barang['nama_barang']}' tidak mencukupi (tersisa {$barang['stok']}).");
            }

            $harga = (int) $barang["harga"];
            $subtotal = $harga * $jumlah;
            $total_transaksi += $subtotal;

            $detail_siap[] = [
                "id_barang" => $id_barang,
                "nama"      => $barang["nama_barang"],
                "jumlah"    => $jumlah,
                "harga"     => $harga,
                "subtotal"  => $subtotal
            ];
        }

        if ($bayar < $total_transaksi) {
            throw new Exception("Uang pembayaran kurang dari total Rp " . number_format($total_transaksi, 0, ',', '.') . ".");
        }

        $kembalian = $bayar - $total_transaksi;

        // Simpan header penjualan
        $stmt = mysqli_prepare($koneksi, "INSERT INTO penjualan (total, bayar, kembalian) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "iii", $total_transaksi, $bayar, $kembalian);
        mysqli_stmt_execute($stmt);
        $id_penjualan = mysqli_insert_id($koneksi);
        mysqli_stmt_close($stmt);

        // Simpan detail & kurangi stok
        $stmt_detail = mysqli_prepare(
            $koneksi,
            "INSERT INTO detail_penjualan (id_penjualan, id_barang, jumlah, harga, subtotal) VALUES (?, ?, ?, ?, ?)"
        );
        $stmt_stok = mysqli_prepare(
            $koneksi,
            "UPDATE barang SET stok = stok - ? WHERE id_barang = ?"
        );

        foreach ($detail_siap as $d) {
            mysqli_stmt_bind_param($stmt_detail, "iiiii", $id_penjualan, $d["id_barang"], $d["jumlah"], $d["harga"], $d["subtotal"]);
            mysqli_stmt_execute($stmt_detail);

            mysqli_stmt_bind_param($stmt_stok, "ii", $d["jumlah"], $d["id_barang"]);
            mysqli_stmt_execute($stmt_stok);
        }

        mysqli_stmt_close($stmt_detail);
        mysqli_stmt_close($stmt_stok);

        mysqli_commit($koneksi);

        $struk = [
            "id"        => $id_penjualan,
            "tanggal"   => date("d/m/Y H:i"),
            "items"     => $detail_siap,
            "total"     => $total_transaksi,
            "bayar"     => $bayar,
            "kembalian" => $kembalian
        ];
    } catch (Throwable $e) {
        mysqli_rollback($koneksi);
        $pesan = $e->getMessage();
    }
}

$daftar_res = mysqli_query($koneksi, "SELECT id_barang, kode_barang, nama_barang, harga, stok FROM barang WHERE stok > 0 ORDER BY nama_barang");
$barang_tersedia = [];
while ($b = mysqli_fetch_assoc($daftar_res)) {
    $barang_tersedia[] = [
        "id_barang"   => (int)$b["id_barang"],
        "kode_barang" => $b["kode_barang"],
        "nama_barang" => $b["nama_barang"],
        "harga"       => (int)$b["harga"],
        "stok"        => (int)$b["stok"]
    ];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi Kasir (POS)</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; }
            .struk-box { box-shadow: none !important; border: 1px dashed #333 !important; }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen py-8 px-4">
<div class="max-w-5xl mx-auto">
    <div class="flex items-center justify-between mb-6 no-print">
        <div>
            <h1 class="text-2xl font-bold text-emerald-800">Transaksi Kasir</h1>
            <p class="text-sm text-slate-500">Tambahkan beberapa barang ke keranjang lalu selesaikan pembayaran.</p>
        </div>
        <a href="index.php" class="bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 text-sm font-medium px-4 py-2 rounded-lg">
            &larr; Kembali
        </a>
    </div>

    <?php if ($pesan !== "") : ?>
        <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm no-print">
            <?= htmlspecialchars($pesan); ?>
        </div>
    <?php endif; ?>

    <?php if ($struk !== null) : ?>
        <div class="struk-box max-w-md mx-auto bg-white p-6 rounded-xl shadow-sm border border-emerald-200 mb-8">
            <div class="text-center border-b border-dashed border-slate-300 pb-3 mb-4">
                <h2 class="font-bold text-lg text-emerald-800">STRUK MINIMARKET</h2>
                <p class="text-xs text-slate-500">No. Transaksi: #<?= $struk["id"]; ?> &bull; <?= $struk["tanggal"]; ?></p>
            </div>

            <div class="space-y-2 text-sm border-b border-dashed border-slate-300 pb-3 mb-3">
                <?php foreach ($struk["items"] as $item) : ?>
                    <div class="flex justify-between">
                        <div>
                            <p class="font-medium text-slate-800"><?= htmlspecialchars($item["nama"]); ?></p>
                            <p class="text-xs text-slate-500"><?= $item["jumlah"]; ?> x Rp <?= number_format($item["harga"], 0, ',', '.'); ?></p>
                        </div>
                        <p class="font-semibold">Rp <?= number_format($item["subtotal"], 0, ',', '.'); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="space-y-1.5 text-sm">
                <div class="flex justify-between font-bold text-base text-slate-900">
                    <span>Total</span>
                    <span>Rp <?= number_format($struk["total"], 0, ',', '.'); ?></span>
                </div>
                <div class="flex justify-between text-slate-600">
                    <span>Bayar</span>
                    <span>Rp <?= number_format($struk["bayar"], 0, ',', '.'); ?></span>
                </div>
                <div class="flex justify-between font-semibold text-emerald-700">
                    <span>Kembalian</span>
                    <span>Rp <?= number_format($struk["kembalian"], 0, ',', '.'); ?></span>
                </div>
            </div>

            <div class="mt-6 flex gap-2 no-print">
                <button onclick="window.print()" class="flex-1 bg-slate-900 hover:bg-slate-800 text-white text-sm font-medium py-2.5 rounded-lg cursor-pointer">
                    Cetak Struk
                </button>
                <a href="transaksi.php" class="flex-1 text-center bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-medium py-2.5 rounded-lg">
                    Transaksi Baru
                </a>
            </div>
        </div>
    <?php else : ?>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Pilih Barang -->
            <div class="lg:col-span-2 bg-white p-5 rounded-xl shadow-sm border border-slate-200 space-y-4">
                <h2 class="font-semibold text-lg text-slate-800">Pilih Barang</h2>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-medium text-slate-600 mb-1">Barang</label>
                        <select id="pilihBarang" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg bg-white">
                            <option value="">-- Pilih Barang --</option>
                            <?php foreach ($barang_tersedia as $b) : ?>
                                <option value="<?= $b["id_barang"]; ?>">
                                    <?= htmlspecialchars($b["kode_barang"] . " - " . $b["nama_barang"]); ?> (Stok: <?= $b["stok"]; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Jumlah</label>
                        <div class="flex gap-2">
                            <input type="number" id="inputJumlah" min="1" value="1" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                            <button type="button" onclick="tambahKeKeranjang()" class="bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-medium px-4 py-2 rounded-lg shrink-0 cursor-pointer">
                                + Add
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Tabel Keranjang -->
                <div class="overflow-x-auto pt-2">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-y border-slate-200">
                            <tr>
                                <th class="py-2.5 px-3">Barang</th>
                                <th class="py-2.5 px-3">Harga</th>
                                <th class="py-2.5 px-3">Qty</th>
                                <th class="py-2.5 px-3">Subtotal</th>
                                <th class="py-2.5 px-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="bodyKeranjang" class="divide-y divide-slate-100">
                            <tr>
                                <td colspan="5" class="py-6 text-center text-slate-400">Belum ada barang di keranjang.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pembayaran -->
            <form method="POST" id="formBayar" class="bg-white p-5 rounded-xl shadow-sm border border-slate-200 h-fit space-y-4">
                <h2 class="font-semibold text-lg text-slate-800">Ringkasan Pembayaran</h2>

                <div class="bg-emerald-50 p-4 rounded-lg">
                    <p class="text-xs text-emerald-800 font-medium">Total Tagihan</p>
                    <p id="labelTotal" class="text-2xl font-bold text-emerald-900 mt-0.5">Rp 0</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Uang Bayar (Rp)</label>
                    <input type="number" name="bayar" id="inputBayar" min="0" required
                           class="w-full px-3.5 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-600">
                </div>

                <div class="flex justify-between text-sm pt-1">
                    <span class="text-slate-600">Kembalian:</span>
                    <span id="labelKembalian" class="font-bold text-slate-900">Rp 0</span>
                </div>

                <input type="hidden" name="items_json" id="itemsJson">

                <button type="submit" class="w-full bg-emerald-700 hover:bg-emerald-800 text-white font-medium py-2.5 rounded-lg transition cursor-pointer">
                    Proses Transaksi
                </button>
            </form>
        </div>
    <?php endif; ?>
</div>

<script>
const katalog = <?= json_encode($barang_tersedia, JSON_UNESCAPED_UNICODE); ?>;
let keranjang = [];

const formatRp = (num) => "Rp " + Number(num || 0).toLocaleString("id-ID");

function tambahKeKeranjang() {
    const id = parseInt(document.getElementById("pilihBarang").value, 10);
    const qty = parseInt(document.getElementById("inputJumlah").value, 10);

    if (!id || qty <= 0) {
        alert("Pilih barang dan masukkan jumlah minimal 1.");
        return;
    }

    const produk = katalog.find(item => item.id_barang === id);
    if (!produk) return;

    const existing = keranjang.find(item => item.id_barang === id);
    const totalQty = (existing ? existing.jumlah : 0) + qty;

    if (totalQty > produk.stok) {
        alert(`Stok ${produk.nama_barang} hanya tersisa ${produk.stok}.`);
        return;
    }

    if (existing) {
        existing.jumlah = totalQty;
    } else {
        keranjang.push({
            id_barang: produk.id_barang,
            nama_barang: produk.nama_barang,
            harga: produk.harga,
            jumlah: qty
        });
    }

    document.getElementById("inputJumlah").value = 1;
    renderKeranjang();
}

function hapusItem(index) {
    keranjang.splice(index, 1);
    renderKeranjang();
}

function renderKeranjang() {
    const tbody = document.getElementById("bodyKeranjang");
    let total = 0;

    if (keranjang.length === 0) {
        tbody.innerHTML = `<tr><td colspan="5" class="py-6 text-center text-slate-400">Belum ada barang di keranjang.</td></tr>`;
    } else {
        tbody.innerHTML = keranjang.map((item, idx) => {
            const sub = item.harga * item.jumlah;
            total += sub;
            return `
                <tr>
                    <td class="py-2.5 px-3 font-medium">${item.nama_barang}</td>
                    <td class="py-2.5 px-3">${formatRp(item.harga)}</td>
                    <td class="py-2.5 px-3">${item.jumlah}</td>
                    <td class="py-2.5 px-3 font-semibold">${formatRp(sub)}</td>
                    <td class="py-2.5 px-3 text-right">
                        <button type="button" onclick="hapusItem(${idx})" class="text-red-600 hover:underline text-xs cursor-pointer">Hapus</button>
                    </td>
                </tr>
            `;
        }).join("");
    }

    document.getElementById("labelTotal").innerText = formatRp(total);
    document.getElementById("itemsJson").value = JSON.stringify(keranjang);
    hitungKembalian(total);
}

function hitungKembalian(totalOverride = null) {
    const total = totalOverride !== null
        ? totalOverride
        : keranjang.reduce((acc, item) => acc + (item.harga * item.jumlah), 0);
    const bayar = parseInt(document.getElementById("inputBayar").value || 0, 10);
    const kembali = bayar - total;
    const label = document.getElementById("labelKembalian");

    if (kembali < 0) {
        label.innerText = "Kurang " + formatRp(Math.abs(kembali));
        label.className = "font-bold text-red-600";
    } else {
        label.innerText = formatRp(kembali);
        label.className = "font-bold text-emerald-700";
    }
}

document.getElementById("inputBayar").addEventListener("input", () => hitungKembalian());
document.getElementById("formBayar").addEventListener("submit", function (e) {
    if (keranjang.length === 0) {
        e.preventDefault();
        alert("Tambahkan minimal satu barang ke keranjang terlebih dahulu.");
    }
});
</script>
</body>
</html>