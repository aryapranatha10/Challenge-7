# Praktikum 6 — Mini Toko dengan Login dan Keranjang Belanja

- **Nama:** I Putu Arya Pranatha
- **NIM:** (Isi NIM kamu di sini)
- **Mata Kuliah:** Pemrograman Web — Pertemuan 6
- **Nama Toko (Personalisasi):** Kopi & Roti Dewata

## Akun Uji

| Username | Password | Nama |
| :--- | :--- | :--- |
| `dewata` | `dewata123` | Putu Dewata |
| `kasir` | `kasir123` | Kasir Utama |

## Fitur & Tantangan yang Dikerjakan

1. **Autentikasi & Session:** Login dengan `password_hash()` dan `password_verify()`, `session_regenerate_id(true)`, proteksi halaman `wajibLogin()`, dan logout via `POST`.
2. **Cookie "Ingat Username":** Menyimpan username selama 30 hari jika dicentang.
3. **Keranjang Belanja & PRG:** Tambah, perbarui jumlah, hapus, kosongkan keranjang dengan validasi stok dan flash message sekali tampil.
4. **Tantangan 3 — Isi Jumlah Langsung:** Mengganti tombol `+/-` pada halaman keranjang dengan input angka (`<input type="number">`) dan tombol **Perbarui** lengkap dengan validasi batas stok.
5. **Tantangan 5 — Otomatis Logout:** Menyimpan `time()` aktivitas terakhir pada `$_SESSION["aktivitas_terakhir"]` di `includes/awal.php` dan otomatis menghapus session jika tidak aktif lebih dari 15 menit (900 detik).
