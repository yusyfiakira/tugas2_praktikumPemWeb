# Manajemen Film (PHP + MySQLi + Bootstrap)

Aplikasi CRUD sederhana untuk mendata koleksi film.

## Cara Menjalankan
1. Import database:
   - Buat database **db_film** di MySQL/MariaDB.
   - Import file `db_film.sql` (sudah disertakan di folder ini).
2. Salin folder ini ke webroot (mis. `htdocs/film_manager` untuk XAMPP).
3. Jalankan Apache dan MySQL, lalu buka: `http://localhost/film_manager`.
4. Jika kredensial DB berbeda, sunting `connection.php` (HOST/USER/PASS/DB).

## Teknologi
- PHP 8+, MySQLi (Prepared Statements), Bootstrap 5.

## Catatan
- Field **genre** harus salah satu dari: `romance`, `action`, `horror`, `comedy`.
- Validasi tahun: 1888 — 2025.
