<?php
// ==========================================
// HALAMAN KATALOG + TOMBOL TAMBAH KE KERANJANG
// ==========================================
require_once __DIR__ . '/includes/awal.php';

$judulHalaman = "Katalog Menu";
$halamanAktif = "index.php";

require __DIR__ . '/includes/header.php';
?>
<div class="flex flex-wrap items-end justify-between gap-2 mb-6">
    <div>
        <h1 class="text-3xl font-bold text-stone-900">Menu & Katalog</h1>
        <p class="text-sm text-stone-500 mt-1">Pilih kopi dan roti segar favoritmu hari ini.</p>
    </div>
</div>

<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php foreach ($produk as $kode => $item): ?>
        <?php $hargaAkhir = hargaSetelahDiskon($item["harga"], $item["diskon"]); ?>
        <article class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden flex flex-col">
            <div class="bg-amber-50/80 text-6xl text-center py-8 border-b border-stone-100 relative">
                <?= $item["ikon"] ?>
                <span class="absolute top-3 left-3 text-xs font-semibold px-2.5 py-1 rounded-full bg-white text-stone-600 border border-stone-200">
                    <?= e($item["kategori"]) ?>
                </span>
                <?php if ($item["diskon"] > 0): ?>
                    <span class="absolute top-3 right-3 text-xs font-bold px-2.5 py-1 rounded-full bg-rose-600 text-white">
                        Hemat <?= $item["diskon"] ?>%
                    </span>
                <?php endif; ?>
            </div>
            <div class="p-5 flex flex-col flex-1">
                <h2 class="font-bold text-lg text-stone-900 mb-1"><?= e($item["nama"]) ?></h2>
                <p class="text-xs text-stone-500 mb-3">Tersedia: <?= (int) $item["stok"] ?> porsi</p>
                <div class="mb-4">
                    <?php if ($item["diskon"] > 0): ?>
                        <p class="text-xs text-stone-400 line-through"><?= formatRupiah($item["harga"]) ?></p>
                    <?php endif; ?>
                    <p class="text-xl font-bold text-amber-800"><?= formatRupiah($hargaAkhir) ?></p>
                </div>
                <?php if ($item["stok"] > 0): ?>
                    <form action="keranjang-aksi.php" method="post" class="mt-auto">
                        <input type="hidden" name="kode" value="<?= e($kode) ?>">
                        <button name="aksi" value="tambah" class="w-full bg-amber-700 hover:bg-amber-800 text-white font-semibold px-4 py-2.5 rounded-xl transition">
                            + Tambah ke Keranjang
                        </button>
                    </form>
                <?php else: ?>
                    <p class="mt-auto text-center text-rose-600 bg-rose-50 rounded-xl font-semibold py-2.5 text-sm">
                        Stok Habis
                    </p>
                <?php endif; ?>
            </div>
        </article>
    <?php endforeach; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
