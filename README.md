# Portofolio (lokal)

Ringkasan: situs portofolio sederhana berbasis PHP + HTML + CSS.

Cara menjalankan (Windows + XAMPP):

1. Pastikan folder ini berada di `C:\xampp\htdocs\Portofolio`.
2. Jalankan Apache melalui XAMPP Control Panel.
3. Buka browser dan akses: `http://localhost/Portofolio/index.php` (atau ganti nama ke `index.php`).

Mengganti konten:
- Edit `index_new.php` untuk mengganti nama, email, foto default, dan pengalaman.
- Tambahkan gambar lokal di `assets/img/` (buat folder jika perlu) lalu update URL pada array `$photos` di `index_new.php`.

Catatan:
- Form kontak menggunakan `mailto:` (tidak menyimpan pesan). Untuk form backend, buat endpoint PHP atau gunakan layanan pihak ketiga.
- Gaya ada di `assets/css/style.css`. Silakan modifikasi warna/typography sesuai preferensi.
