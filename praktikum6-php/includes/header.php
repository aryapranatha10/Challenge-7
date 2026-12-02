<?php
$judulHalaman = $judulHalaman ?? "Beranda";
$halamanAktif = $halamanAktif ?? "";
$flash = ambilFlash();
$menu = [
    "index.php" => "Menu Katalog",
    "keranjang.php" => "Keranjang (" . jumlahDiKeranjang() . ")",
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judulHalaman) ?> - <?= e($namaToko) ?></title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-stone-100 text-stone-800 min-h-screen flex flex-col">
<header class="bg-amber-950 text-amber-50 shadow-sm">
    <div class="max-w-5xl mx-auto px-4 py-4 flex flex-wrap items-center justify-between gap-3">
        <a href="index.php" class="text-xl font-bold tracking-tight text-amber-200 flex items-center gap-2">
            <span>☕</span>
            <span><?= e($namaToko) ?></span>
        </a>
        <nav class="flex items-center gap-2 text-sm font-medium">
            <?php foreach ($menu as $file => $teks): ?>
                <?php $kelas = ($file === $halamanAktif)
                    ? "bg-amber-600 text-white"
                    : "text-amber-100 hover:bg-amber-900"; ?>
                <a href="<?= $file ?>" class="px-3 py-2 rounded-lg transition <?= $kelas ?>"><?= e($teks) ?></a>
            <?php endforeach; ?>
            <?php if (isset($_SESSION["pengguna"])): ?>
                <span class="px-3 py-1.5 rounded-full bg-amber-900/80 text-amber-200 text-xs">
                    Halo, <?= e($_SESSION["pengguna"]["nama"]) ?>
                </span>
                <form action="logout.php" method="post">
                    <button type="submit" class="px-3 py-2 rounded-lg text-rose-300 hover:bg-rose-950/60 transition">
                        Logout
                    </button>
                </form>
            <?php else: ?>
                <a href="login.php" class="px-3 py-2 rounded-lg bg-amber-100 text-amber-950 font-semibold hover:bg-white transition">
                    Login
                </a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="max-w-5xl mx-auto px-4 py-8 w-full flex-1">
<?php if ($flash !== null): ?>
    <?php $warna = $flash["jenis"] === "sukses"
        ? "bg-emerald-50 text-emerald-800 border border-emerald-200"
        : "bg-rose-50 text-rose-800 border border-rose-200"; ?>
    <div class="rounded-xl p-3.5 mb-6 text-sm font-medium <?= $warna ?>">
        <?= e($flash["pesan"]) ?>
    </div>
<?php endif; ?>
