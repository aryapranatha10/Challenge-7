<?php
// ==========================================
// HALAMAN LOGIN
// ==========================================
require_once __DIR__ . '/includes/awal.php';

if (isset($_SESSION["pengguna"])) {
    pindahke("index.php");
}

$judulHalaman = "Login";
$halamanAktif = "login.php";
$error = "";

// Isi otomatis dari cookie "ingat username" (jika pernah dicentang)
$username = $_COOKIE["ingat_username"] ?? "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    $akun = $pengguna[$username] ?? null;

    if ($akun !== null && password_verify($password, $akun["password"])) {
        session_regenerate_id(true);

        $_SESSION["pengguna"] = [
            "username" => $username,
            "nama" => $akun["nama"],
        ];
        $_SESSION["aktivitas_terakhir"] = time();

        if (isset($_POST["ingat"])) {
            setcookie("ingat_username", $username, time() + 60 * 60 * 24 * 30, "/");
        } else {
            setcookie("ingat_username", "", time() - 3600, "/");
        }

        aturFlash("Selamat datang, " . $akun["nama"] . "!");
        pindahke("index.php");
    }

    $error = "Username atau password salah.";
}

require __DIR__ . '/includes/header.php';
?>
<div class="bg-white rounded-2xl border border-stone-200 shadow-sm p-6 max-w-sm mx-auto">
    <h1 class="text-2xl font-bold text-stone-900 mb-1">Masuk Akun</h1>
    <p class="text-xs text-stone-500 mb-5">Silakan login untuk mengelola keranjang belanja.</p>

    <?php if ($error !== ""): ?>
        <p class="bg-rose-50 text-rose-700 border border-rose-200 rounded-xl p-3 mb-4 text-sm"><?= e($error) ?></p>
    <?php endif; ?>

    <form action="login.php" method="post" class="space-y-4">
        <div>
            <label for="username" class="block text-sm font-semibold text-stone-700 mb-1">Username</label>
            <input type="text" id="username" name="username" value="<?= e($username) ?>" class="w-full border border-stone-300 rounded-xl px-3 py-2 focus:outline-none focus:border-amber-600" required>
        </div>
        <div>
            <label for="password" class="block text-sm font-semibold text-stone-700 mb-1">Password</label>
            <input type="password" id="password" name="password" class="w-full border border-stone-300 rounded-xl px-3 py-2 focus:outline-none focus:border-amber-600" required>
        </div>
        <label class="flex items-center gap-2 text-sm text-stone-600">
            <input type="checkbox" name="ingat" <?= isset($_COOKIE["ingat_username"]) ? "checked" : "" ?>>
            <span>Ingat username saya</span>
        </label>
        <button type="submit" class="w-full bg-amber-700 hover:bg-amber-800 text-white font-semibold px-4 py-2.5 rounded-xl transition">
            Masuk
        </button>
    </form>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
