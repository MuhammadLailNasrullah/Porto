# Portofolio 2026 — Muhammad Lail Nasrullah

Situs portofolio personal bergaya **Swiss-Editorial & Tech-Bento** (terinspirasi referensi *Portofolio Graphic Design 2026*) yang responsif untuk Desktop, Tablet, dan Mobile, lengkap dengan **smooth scrolling**, **6 project nyata**, **modal detail project**, **video banner interaktif**, dan **preview CV Google Drive**.

- **Repository GitHub:** https://github.com/MuhammadLailNasrullah/Porto

## Struktur File
- `index.php` — Sumber utama halaman portofolio (PHP, mudah diedit lewat array `$site`, `$education`, `$tools`, `$experience`, `$projects`).
- `index.html` — Versi statis hasil build dari `index.php` (siap deploy di mode **Static / Caddy / HomeDroid / GitHub Pages** tanpa PHP).
- `assets/style.css` — Stylesheet desain Swiss-Bento (`#F2F3F5`, `#1433CC`, `#111111`), responsif multi-device, dan Mobile Floating Dock.
- `assets/index.js` — Smooth scrolling (wheel momentum + anchor), scroll spy, filter kategori project, modal CV & detail project, 3D tilt, cursor spotlight, serta kontrol video banner.
- `assets/img/saya.jpg` — Foto profil.
- `assets/media/about-banner.mp4` — Video banner animasi pada bagian About Me.
- `assets/berkas/CV_MLN.pdf` — Cadangan berkas CV lokal.

## Cara Menjalankan Lokal
1. **Via PHP Built-in Server:**
   ```powershell
   php -S localhost:8080 -t d:\htdocs\Portofolio
   ```
   Lalu buka `http://localhost:8080`.
2. **Via Mode Statis / HomeDroid:**
   - Pilih runtime **`Static`** (menggunakan `index.html`) atau **`PHP`** (menggunakan `index.php`) dari repository GitHub branch `main`.

## Update Konten & Sinkronisasi `index.html`
Jika kamu mengedit data di `index.php`, perbarui `index.html` dengan:
```powershell
php d:\htdocs\Portofolio\index.php | Set-Content -Encoding UTF8 d:\htdocs\Portofolio\index.html
```
