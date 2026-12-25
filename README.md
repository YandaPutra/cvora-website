# CVORA — Human-Crafted CV Studio

Website jasa pembuatan CV profesional menggunakan PHP, MySQL, CSS, dan JavaScript vanilla.

## Instalasi XAMPP

1. Salin folder project ke `C:\xampp\htdocs\cv-website`.
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Buka `phpMyAdmin`, lalu impor file `database.sql`.
4. Sesuaikan koneksi database di `config/database.php` jika diperlukan.
5. Buka `http://localhost/cv-website/`.

## Bahasa Website

Website pelanggan dan dashboard admin mendukung Bahasa Indonesia dan English. Bahasa Indonesia digunakan saat pertama kali dibuka; pilihan bahasa disimpan secara lokal di browser dan dapat diubah kapan saja melalui tombol ID/EN. Preferensi admin dipisahkan dari preferensi pengunjung. Kamus terpusat berada di `assets/js/translations.js`; nama template, catatan pelanggan, dan instruksi merchant yang diisi sendiri tetap ditampilkan sesuai teks yang tersimpan.

### Memperbarui instalasi yang sudah ada

Jika database dibuat sebelum fitur harga template ditambahkan, impor `database-price-migration.sql` melalui phpMyAdmin atau jalankan sekali dengan MySQL CLI. Jangan jalankan file migrasi berulang kali karena kolomnya sudah ditambahkan pada pemakaian pertama.

Jika mengaktifkan fitur pembayaran pada database yang sudah digunakan, impor `database-payment-migration.sql` satu kali setelah migrasi harga template. File migrasi ini menambahkan data pembayaran dan status Paid tanpa menghapus pesanan lama.

Untuk database yang sudah digunakan, impor `database-hero-showcase-migration.sql` satu kali agar tabel showcase Hero dibuat dan CV dari template aktif tersedia untuk dikelola. Instalasi baru mendapatkan tabel dan data awal tersebut saat mengimpor `database.sql`.

Untuk mengaktifkan halaman preview tambahan template pada database yang sudah digunakan, impor `database-template-preview-pages-migration.sql` satu kali.

## Pembayaran QRIS

1. Masuk ke `http://localhost/cv-website/admin/login.php`.
2. Buka menu **Pengaturan Pembayaran**.
3. Upload gambar QRIS resmi milik Anda sendiri, isi merchant/instruksi, lalu aktifkan pembayaran.
4. Pesanan baru akan diarahkan ke halaman pembayaran setelah checkout. Pelanggan mengunggah bukti bayar; status baru berubah menjadi Paid setelah admin menyetujui bukti di detail pesanan.

Tidak ada gambar QRIS bawaan. Pembayaran tetap nonaktif sampai admin mengunggah dan mengaktifkan QRIS.

## Hero CV Showcase

1. Masuk ke Admin Dashboard dan buka **Pengelolaan Showcase Hero**.
2. Pilih template yang sudah ada, lalu atur judul, deskripsi, urutan, CV utama, status, dan opsional gambar preview JPG/PNG/WebP (maks. 3 MB).
3. Atur jumlah maksimum dan aktifkan/nonaktifkan Hero Showcase. Perubahan template asal tidak ikut menghapus template; showcase akan mengikuti gambar template selama gambar khusus tidak diunggah.
4. Gambar khusus disimpan di `uploads/hero-showcases`, yang membatasi eksekusi file PHP.

Pada **Manajemen Template**, bagian **Halaman Preview CV** mengatur gambar halaman tambahan, urutan, dan status aktif untuk lightbox preview. Gambar utama template selalu menjadi halaman pertama. Gambar tambahan disimpan di `uploads/template-previews`.

## Login Admin

Alamat: `http://localhost/cv-website/admin/login.php`

Username dan password awal dibuat otomatis saat database tersedia:

- Username: `admin`
- Password: `admin123`

Segera ubah password melalui pengelolaan database setelah instalasi.

## Hosting

- Unggah seluruh file ke public_html atau folder project.
- Buat database MySQL dan impor `database.sql`.
- Untuk database lama, jalankan migrasi yang belum diterapkan satu kali secara berurutan: `database-price-migration.sql`, lalu `database-payment-migration.sql`.
- Ubah konstanta database di `config/database.php`.
- Pastikan folder `uploads` dan `private-data` dapat ditulis oleh web server. Folder `private-data` berisi QRIS dan bukti pembayaran yang hanya dilayani melalui endpoint PHP terproteksi; pertahankan aturan akses-deny `.htaccess` atau letakkan folder tersebut di luar document root pada server Nginx.
- Aktifkan HTTPS dan PHP file uploads.
