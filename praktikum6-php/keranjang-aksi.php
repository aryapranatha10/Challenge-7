<?php
// ==========================================
// PROSES KERANJANG (Post/Redirect/Get)
// ==========================================
require_once __DIR__ . '/includes/awal.php';

wajibLogin();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    pindahke("keranjang.php");
}

$aksi = $_POST["aksi"] ?? "";
$kode = $_POST["kode"] ?? "";

$aksiTanpaKode = ["kosongkan", "checkout"];
if (!in_array($aksi, $aksiTanpaKode, true) && !isset($produk[$kode])) {
    aturFlash("Produk tidak ditemukan.", "gagal");
    pindahke("keranjang.php");
}

$keranjang = $_SESSION["keranjang"] ?? [];

switch ($aksi) {
    case "tambah":
        $jumlahBaru = ($keranjang[$kode] ?? 0) + 1;
        if ($jumlahBaru > $produk[$kode]["stok"]) {
            aturFlash("Stok " . $produk[$kode]["nama"] . " tidak mencukupi (tersedia: " . $produk[$kode]["stok"] . ").", "gagal");
        } else {
            $keranjang[$kode] = $jumlahBaru;
            aturFlash($produk[$kode]["nama"] . " ditambahkan ke keranjang.");
        }
        break;

    // Tantangan 3: Isi Jumlah Langsung + validasi stok
    case "perbarui":
        $jumlahInput = (int) ($_POST["jumlah"] ?? 0);
        if ($jumlahInput <= 0) {
            unset($keranjang[$kode]);
            aturFlash($produk[$kode]["nama"] . " dihapus dari keranjang.");
        } elseif ($jumlahInput > $produk[$kode]["stok"]) {
            aturFlash("Stok " . $produk[$kode]["nama"] . " tidak mencukupi (maksimal " . $produk[$kode]["stok"] . ").", "gagal");
        } else {
            $keranjang[$kode] = $jumlahInput;
            aturFlash("Jumlah " . $produk[$kode]["nama"] . " diperbarui menjadi " . $jumlahInput . ".");
        }
        break;

    case "hapus":
        unset($keranjang[$kode]);
        aturFlash($produk[$kode]["nama"] . " dihapus dari keranjang.");
        break;

    case "kosongkan":
        $keranjang = [];
        aturFlash("Keranjang dikosongkan.");
        break;

    case "checkout":
        if (empty($keranjang)) {
            aturFlash("Keranjang masih kosong, tidak bisa melakukan checkout.", "gagal");
            pindahke("keranjang.php");
        }

        $daftarStokKurang = [];
        foreach ($keranjang as $kodeItem => $qtyDiminta) {
            if (!isset($produk[$kodeItem])) {
                $daftarStokKurang[] = "Produk ($kodeItem) tidak tersedia";
                continue;
            }
            $stokTersedia = (int) $produk[$kodeItem]["stok"];
            if ((int) $qtyDiminta > $stokTersedia) {
                $daftarStokKurang[] = $produk[$kodeItem]["nama"] . " (diminta: " . (int) $qtyDiminta . ", stok: " . $stokTersedia . ")";
            }
        }

        if (!empty($daftarStokKurang)) {
            aturFlash("Checkout gagal! Stok barang kurang: " . implode(", ", $daftarStokKurang) . ".", "gagal");
            pindahke("keranjang.php");
        }

        $keranjang = [];
        aturFlash("Checkout berhasil! Terima kasih telah berbelanja di " . $namaToko . ".");
        break;

    default:
        aturFlash("Aksi tidak dikenali.", "gagal");
        break;
}

$_SESSION["keranjang"] = $keranjang;
pindahke("keranjang.php");
