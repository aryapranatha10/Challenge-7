<?php
// File ini dipanggil PERTAMA KALI oleh setiap halaman.
session_start();
require_once __DIR__ . '/data.php';
require_once __DIR__ . '/fungsi.php';

// Tantangan 5: Otomatis Logout setelah 15 menit (900 detik) tidak aktif
cekTimeoutSesi(900);
