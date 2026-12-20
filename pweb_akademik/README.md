# PWeb Akademik – CRUD Update & Delete (Pertemuan 13)

## Cara menjalankan (XAMPP)
1. Jalankan **Apache** dan **MySQL** di XAMPP.
2. Salin folder `pweb_akademik` ke `C:\xampp\htdocs\`.
3. Buka phpMyAdmin → tab **SQL** → jalankan isi `database.sql`
   (jika tabel `users` sudah ada, jalankan perintah `ALTER TABLE` yang di-comment di file tersebut).
4. Buka `http://localhost/pweb_akademik/` → Register → Login.

## Struktur
```
pweb_akademik/
├── config/koneksi.php      koneksi + helper requireLogin(), e(), CSRF
├── assets/css/style.css
├── assets/js/script.js     konfirmasiHapus(), validasiEdit()
├── auth/   login.php  register.php  logout.php
├── users/  index.php  dataUser.php  detail.php
│           edit.php   hapus.php    arsip.php  pulihkan.php
├── index.php
└── database.sql
```

## Latihan
| Latihan | Implementasi |
|---|---|
| 1. Ganti password | `users/edit.php` – field *Password Baru*, di-hash `password_hash()`; kosong = tidak berubah |
| 2. Soft delete | `users/hapus.php` → `UPDATE is_deleted=1, deleted_at=NOW()`; `dataUser.php` filter `is_deleted=0`; bonus `arsip.php` + `pulihkan.php` |
| 3. Validasi | Nama 3–100, alamat ≥ 10 karakter; server-side (`edit.php`) dan client-side (`validasiEdit()`) |
| 4. Hak akses | `$id !== $_SESSION['user_id']` → "Akses ditolak" di `edit.php`, redirect `msg=forbidden` di `hapus.php`; tombol user lain dinonaktifkan |

## Catatan keamanan
- Prepared statement di semua query, `htmlspecialchars` untuk output, `exit;` setelah setiap `header()`.
- Form edit memakai token CSRF; link hapus/pulihkan membawa token CSRF di URL.
- Akun yang di-soft delete tidak bisa login; setelah menghapus akun sendiri sesi otomatis diakhiri.

## Uji coba (Checklist 7.3)
1. Edit data sendiri → tersimpan, redirect `?msg=updated`.
2. Ganti password (isi) vs kosong → login ulang untuk memastikan.
3. Klik Hapus → konfirmasi → akun masuk arsip (login lagi dengan akun lain, buka **Arsip** → **Pulihkan**).
4. Buka `users/edit.php?id=<id lain>` → "Akses ditolak".
5. Buka `users/edit.php` / `hapus.php` tanpa login → redirect ke login.
