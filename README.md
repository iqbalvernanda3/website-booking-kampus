# Sistem Informasi Booking dan Manajemen Fasilitas Kampus

Aplikasi PHP Native + MySQL untuk XAMPP. Fitur: autentikasi 3 role, dashboard, CRUD fasilitas/pengguna, pengajuan dan persetujuan booking, pemeriksaan bentrok jadwal, kalender, notifikasi, riwayat, laporan CSV (Excel) dan cetak ke PDF, serta pemeliharaan.

## Instalasi
1. Ekstrak folder `booking_kampus` ke `C:\xampp\htdocs\`.
2. Jalankan Apache dan MySQL melalui XAMPP.
3. Buka `http://localhost/phpmyadmin`, import file `database.sql`.
4. Periksa `config/koneksi.php` (default XAMPP: user `root`, password kosong).
5. Buka `http://localhost/booking_kampus/`.

## Akun demo
| Role | Email | Password |
|---|---|---|
| Admin | admin@kampus.test | password |
| Mahasiswa | mahasiswa@kampus.test | password |
| Dosen | dosen@kampus.test | password |

## Catatan penggunaan
- Password demo disimpan dalam bentuk hash bcrypt pada database.
- Laporan Excel disediakan dalam format CSV yang dapat dibuka dengan Microsoft Excel. Tombol PDF membuka dialog cetak browser; pilih **Save as PDF**.
- Upload dokumen booking menerima PDF/JPG/PNG maksimal 5 MB; foto fasilitas menerima JPG/JPEG/PNG/WEBP maksimal 5 MB.
- Folder `uploads/` harus dapat ditulis oleh PHP.
- Booking menunggu juga memblokir pengajuan lain pada rentang yang sama agar tidak terjadi dua pengajuan yang saling berebut jadwal. Ketika admin menyetujui, sistem memeriksa ulang bentrok terhadap booking yang telah disetujui.
- Status booking yang sudah disetujui akan otomatis diperbarui menjadi selesai saat aplikasi diakses setelah waktu penggunaan berakhir.\n- Untuk produksi, aktifkan HTTPS, atur password database, batasi akses file upload, dan tambahkan audit log/backup rutin.

## Batas implementasi tahap awal
Versi ini merupakan fondasi aplikasi operasional. Pembaruan status selesai berjalan otomatis saat ada request/halaman aplikasi yang diakses setelah waktu booking berakhir. FullCalendar menampilkan booking yang sudah disetujui.
