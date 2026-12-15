# Mountain Explorer Indonesia — Booking Website

Website baru untuk bisnis Open Trip gunung. Struktur dibuat berdasarkan file website sumber PT. MOUNTAIN EXPLORE INDONESIA yang diberikan.

## Perbedaan penting dari website lama
- Website lama menyimpan booking di `localStorage` browser dan password admin berada di JavaScript (`admin123`). Itu **tidak aman untuk produksi**.
- Versi ini memakai **PHP 8+ + MySQL + session server**.
- Pengunjung hanya melihat katalog dan form booking.
- Dashboard booking berada di `/admin/` dan wajib login.
- Password admin disimpan sebagai `password_hash`, bukan plaintext.
- Booking masuk ke database dan memiliki status: baru, diproses, lunas, batal.
- Bukti transfer opsional disimpan di folder `uploads/`.

## Cara pasang di hosting cPanel
1. Buat database MySQL, user database, dan berikan semua privilege.
2. Import `database.sql` melalui phpMyAdmin.
3. Edit `config.php` sesuai database hosting.
4. Buka `seed.php` sekali untuk memasukkan 14 paket trip dari website sumber.
5. Buat akun admin. Jalankan sekali dari terminal/server:
   `php -r "echo password_hash('GANTI_PASSWORD_KUAT', PASSWORD_DEFAULT);"`
   lalu insert hasilnya ke tabel admins:
   `INSERT INTO admins(username,password_hash) VALUES('admin','HASH_HASIL_GENERATE');`
6. Setelah seed selesai, **hapus `seed.php`** dari hosting.
7. Pastikan folder `uploads/` writable oleh PHP.
8. Gunakan HTTPS/SSL.

## Catatan
- Data paket trip diambil dari website sumber: 7 One Day Trip dan 7 Camp 2D1N.
- DP default Rp200.000/orang.
- WhatsApp admin: 0896-8511-5908.
- Sebelum live, cek ulang rekening pembayaran dan seluruh ketentuan bisnis.
