<?php
// ==========================================
// HALAMAN KERANJANG (wajib login)
// ==========================================
require_once __DIR__ . '/includes/awal.php';

wajibLogin();

$judulHalaman = "Keranjang";
$halamanAktif = "keranjang.php";

$keranjang = $_SESSION["keranjang"] ?? [];
$totalBelanja = 0;

foreach ($keranjang as $kode => $jumlah) {
    if (!isset($produk[$kode])) {
        continue;
    }
    $totalBelanja += hargaSetelahDiskon($produk[$kode]["harga"], $produk[$kode]["diskon"]) * $jumlah;
}

$potongan = diskonBelanja($totalBelanja);
$totalBayar = $totalBelanja - $potongan;

require __DIR__ . '/includes/header.php';
?>
<h1 class="text-3xl font-bold text-stone-900 mb-6">Keranjang Belanja</h1>

<?php if (count($keranjang) === 0): ?>
    <div class="bg-white rounded-2xl border border-stone-200 shadow-sm p-6 max-w-2xl">
        <p class="mb-3 text-stone-600">Keranjang masih kosong.</p>
        <a href="index.php" class="text-amber-700 font-semibold underline">Lihat katalog menu</a>
    </div>
<?php else: ?>
    <div class="grid lg:grid-cols-3 gap-6 items-start">
        <div class="lg:col-span-2 bg-white rounded-2xl border border-stone-200 shadow-sm p-6">
            <table class="w-full text-left">
                <tr class="border-b border-stone-200 text-xs uppercase tracking-wider text-stone-400">
                    <th class="py-2">Produk</th>
                    <th class="text-center">Jumlah (Tantangan 3)</th>
                    <th class="text-right">Subtotal</th>
                    <th></th>
                </tr>
                <?php foreach ($keranjang as $kode => $jumlah): ?>
                    <?php if (!isset($produk[$kode])) continue; ?>
                    <?php
                    $hargaAkhir = hargaSetelahDiskon($produk[$kode]["harga"], $produk[$kode]["diskon"]);
                    $subtotal = $hargaAkhir * $jumlah;
                    $stokTersedia = (int) $produk[$kode]["stok"];
                    $stokKurang = $jumlah > $stokTersedia;
                    ?>
                    <tr class="border-b border-stone-100 <?= $stokKurang ? 'bg-rose-50/60' : '' ?>">
                        <td class="py-3">
                            <div class="font-semibold text-stone-800"><?= $produk[$kode]["ikon"] ?> <?= e($produk[$kode]["nama"]) ?></div>
                            <div class="text-xs <?= $stokKurang ? 'text-rose-600 font-semibold' : 'text-stone-400' ?>">
                                Stok tersedia: <?= $stokTersedia ?>
                                <?= $stokKurang ? ' (Stok kurang!)' : '' ?>
                            </div>
                        </td>
                        <td class="text-center py-3">
                            <form action="keranjang-aksi.php" method="post" class="inline-flex items-center gap-1.5">
                                <input type="hidden" name="kode" value="<?= e($kode) ?>">
                                <input type="number" name="jumlah" value="<?= (int) $jumlah ?>" min="0" class="w-16 border <?= $stokKurang ? 'border-rose-400 text-rose-700' : 'border-stone-300' ?> rounded-lg px-2 py-1 text-center text-sm">
                                <button name="aksi" value="perbarui" class="px-2.5 py-1 bg-amber-100 hover:bg-amber-200 text-amber-900 font-semibold rounded-lg text-xs">
                                    Perbarui
                                </button>
                            </form>
                        </td>
                        <td class="text-right font-medium text-stone-800"><?= formatRupiah($subtotal) ?></td>
                        <td class="text-right">
                            <form action="keranjang-aksi.php" method="post">
                                <input type="hidden" name="kode" value="<?= e($kode) ?>">
                                <button name="aksi" value="hapus" class="text-rose-600 hover:underline text-xs pl-3">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>

            <form action="keranjang-aksi.php" method="post" class="mt-4">
                <button name="aksi" value="kosongkan" class="text-xs text-stone-500 hover:text-stone-700 underline">
                    Kosongkan keranjang
                </button>
            </form>
        </div>

        <div class="bg-white rounded-2xl border border-stone-200 shadow-sm p-6 space-y-2">
            <h2 class="font-bold text-lg text-stone-900 border-b border-stone-100 pb-2 mb-3">Ringkasan Belanja</h2>
            <p class="flex justify-between text-sm text-stone-600">
                <span>Total belanja</span>
                <span><?= formatRupiah($totalBelanja) ?></span>
            </p>
            <p class="flex justify-between text-sm text-rose-600">
                <span>Diskon belanja</span>
                <span>- <?= formatRupiah($potongan) ?></span>
            </p>
            <p class="flex justify-between text-lg font-bold text-stone-900 border-t border-stone-200 pt-3 mt-2">
                <span>Total bayar</span>
                <span class="text-amber-800"><?= formatRupiah($totalBayar) ?></span>
            </p>

            <form action="keranjang-aksi.php" method="post" class="pt-3">
                <button type="submit" name="aksi" value="checkout" class="w-full bg-amber-700 hover:bg-amber-800 text-white font-semibold px-4 py-2.5 rounded-xl transition cursor-pointer">
                    Checkout Sekarang
                </button>
            </form>

            <p class="text-xs text-stone-400 pt-2">
                *Sesi otomatis logout jika tidak aktif selama 15 menit.
            </p>
        </div>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
