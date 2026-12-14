NUSATIX - SISTEM PEMESANAN TIKET WISATA

CARA INSTALL DI XAMPP:
1. Ekstrak folder NusaTix ke C:\xampp\htdocs\
2. Jalankan Apache dan MySQL.
3. Buka http://localhost/phpmyadmin lalu import database.sql.
4. Periksa config/koneksi.php (default XAMPP: localhost, db_nusatix, root, password kosong).
5. Buka http://localhost/NusaTix/
6. Buka http://localhost/NusaTix/admin/buat_admin.php satu kali untuk membuat admin.
7. HAPUS admin/buat_admin.php setelah berhasil.
8. Login admin: username admin, password admin123.

FITUR:
- Katalog destinasi dengan harga, kuota, dan poster.
- Form pemesanan dan upload bukti transfer.
- Validasi JPG/JPEG/PNG, maksimal 2 MB.
- Nama file upload dibuat acak.
- Admin melihat pesanan dan bukti pembayaran.
- Admin mengubah status Menunggu Verifikasi / Lunas / Ditolak.
- Kuota dikurangi satu kali ketika status diubah menjadi Lunas.

CATATAN:
- Dibutuhkan PHP 7.4+ dengan PDO MySQL dan fileinfo aktif.
- Untuk hosting, ubah host, nama database, username, dan password di config/koneksi.php sesuai data hosting.
- Ganti password admin untuk penggunaan nyata.
