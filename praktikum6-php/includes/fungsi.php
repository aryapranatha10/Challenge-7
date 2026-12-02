<?php
// ==========================================
// FUNGSI BANTU UMUM & HARGA
// ==========================================
function e(string $teks): string
{
    return htmlspecialchars($teks, ENT_QUOTES, 'UTF-8');
}

function formatRupiah(float|int $angka): string
{
    return "Rp " . number_format($angka, 0, ',', '.');
}

function hargaSetelahDiskon(float|int $harga, float|int $diskon): float|int
{
    return $harga - ($harga * ($diskon / 100));
}

function diskonBelanja(float|int $total): float|int
{
    // Potongan Rp 10.000 jika total belanja minimal Rp 100.000
    return $total >= 100000 ? 10000 : 0;
}

// ==========================================
// FUNGSI SESSION
// ==========================================
function pindahke(string $alamat): void
{
    header("Location: $alamat");
    exit;
}

function aturFlash(string $pesan, string $jenis = "sukses"): void
{
    $_SESSION["flash"] = ["pesan" => $pesan, "jenis" => $jenis];
}

function ambilFlash(): ?array
{
    $flash = $_SESSION["flash"] ?? null;
    unset($_SESSION["flash"]);
    return $flash;
}

function wajibLogin(): void
{
    if (!isset($_SESSION["pengguna"])) {
        aturFlash("Silakan login terlebih dahulu.", "gagal");
        pindahke("login.php");
    }
}

// Tantangan 5: Otomatis Logout setelah tidak aktif selama $batasDetik (default 15 menit)
function cekTimeoutSesi(int $batasDetik = 900): void
{
    if (isset($_SESSION["pengguna"])) {
        $sekarang = time();
        $terakhir = $_SESSION["aktivitas_terakhir"] ?? $sekarang;

        if (($sekarang - $terakhir) > $batasDetik) {
            $_SESSION = [];
            session_destroy();
            session_start();
            aturFlash("Sesi berakhir karena tidak aktif selama 15 menit. Silakan login kembali.", "gagal");
            pindahke("login.php");
        }

        $_SESSION["aktivitas_terakhir"] = $sekarang;
    }
}

// Menghitung jumlah seluruh barang di keranjang
function jumlahDiKeranjang(): int
{
    return array_sum($_SESSION["keranjang"] ?? []);
}
