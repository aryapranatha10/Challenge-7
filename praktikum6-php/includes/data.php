<?php
$namaToko = "Kopi & Roti Dewata";

// Data produk personalisasi (Kedai Kopi & Bakery)
$produk = [
    "ESP01" => [
        "nama" => "Espresso Double Shot",
        "kategori" => "Minuman",
        "harga" => 28000,
        "diskon" => 0,
        "stok" => 12,
        "ikon" => "☕"
    ],
    "MAT01" => [
        "nama" => "Iced Matcha Latte",
        "kategori" => "Minuman",
        "harga" => 38000,
        "diskon" => 10, // Rp 34.200
        "stok" => 8,
        "ikon" => "🍵"
    ],
    "CRS01" => [
        "nama" => "Butter Croissant",
        "kategori" => "Pastry",
        "harga" => 32000,
        "diskon" => 0,
        "stok" => 3, // cocok untuk uji batas stok 3
        "ikon" => "🥐"
    ],
    "BRW01" => [
        "nama" => "Fudgy Choco Brownie",
        "kategori" => "Pastry",
        "harga" => 35000,
        "diskon" => 15, // Rp 29.750
        "stok" => 6,
        "ikon" => "🍫"
    ],
    "SND01" => [
        "nama" => "Smoked Beef Ciabatta",
        "kategori" => "Makanan",
        "harga" => 48000,
        "diskon" => 0,
        "stok" => 0, // stok habis
        "ikon" => "🥪"
    ]
];

// Data pengguna: password disimpan dalam bentuk HASH asli (bcrypt), bukan teks asli.
// Akun uji: dewata / dewata123 dan kasir / kasir123
$pengguna = [
    "dewata" => [
        "nama" => "Putu Dewata",
        "password" => '$2y$10$KC2RIBTYze1odHGR4evfcuuA32fIBxMZ4CcrM7qSx8CcljQ4lBnyO',
    ],
    "kasir" => [
        "nama" => "Kasir Utama",
        "password" => '$2y$10$dhoHl0h9WnnLe/wPSq2.Fu13RlB7NGAb0I2/ngUTACSUkjHrLxBhS',
    ],
];
