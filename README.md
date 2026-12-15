# Karyalokart Addons for Elementor

Plugin WordPress berisi 20 widget Elementor dan 2.508 ikon (cukup Elementor gratis):

- Travel: Tour Card, Tour Grid, Tour Itinerary, Destination Gallery, Trip Facts, Inclusions / Exclusions,
  Best Time to Visit, Route Stops, Departure Dates, Packing Checklist.
- Bisnis: Pricing Table, WhatsApp CTA, Image Comparison, FAQ Accordion, Testimonials, Countdown, Team Cards,
  Process Steps, Opening Hours, Feature Grid.
- Ikon: tab **Karyalokart** di pemilih ikon Elementor, 2.508 ikon dalam 24 kategori, bisa dipakai di widget apa
  pun yang punya pilihan ikon. Katalognya di https://addons.karyalokart.com/ikon/. Digambar sendiri di grid 24
  dengan garis 2px, dalam bentuk kode di `tools/icon-draw/`. Setelah menambah atau mengubah ikon jalankan
  `python tools/icon-draw/draw.py`, lalu `python tools/build-icon-library.py`.

Tiap widget punya ikon garis sendiri di panel Elementor (hanya di editor). Sumber ikon ada di
`tools/icons/*.svg`; setelah mengubahnya jalankan `python tools/build-icons.py`.

- Cara pasang di WordPress: [docs/CARA-PASANG.md](docs/CARA-PASANG.md), atau versi bergambar di
  [addons.karyalokart.com/panduan-pasang](https://addons.karyalokart.com/panduan-pasang/)
- Deskripsi plugin dan keterbatasan: [readme.txt](readme.txt)
- Arah desain: [DESIGN.md](DESIGN.md), kebutuhan produk: [KARYALOKART_ADDONS_PRD.md](KARYALOKART_ADDONS_PRD.md)
- Hasil uji dan Antislop Delivery Gate: [docs/QUALITY-REPORT.md](docs/QUALITY-REPORT.md)

## Cara pasang singkat

Butuh Elementor versi gratis yang sudah aktif. Unduh ZIP dari
[addons.karyalokart.com](https://addons.karyalokart.com/) atau buat sendiri (lihat di bawah), jangan diekstrak.

1. **Plugin > Tambahkan Plugin**, klik **Unggah Plugin**.

   ![Tombol Unggah Plugin](<site/theme/karyalokart-addons-site/assets/guide/id-1-upload.webp>)
2. Pilih file ZIP, klik **Instal Sekarang**.

   ![Tombol Instal Sekarang](<site/theme/karyalokart-addons-site/assets/guide/id-2-install.webp>)
3. Klik **Aktifkan Plugin**.

   ![Tombol Aktifkan Plugin](<site/theme/karyalokart-addons-site/assets/guide/id-3-activate.webp>)
4. Buka halaman dengan Elementor, ketik **Karyalokart** di kolom cari widget.

   ![Widget Karyalokart di panel Elementor](<site/theme/karyalokart-addons-site/assets/guide/id-5-panel.webp>)

Gambar diambil dari pemasangan sungguhan dengan `python tools/install-shots.py dist/karyalokart-addons-<versi>.zip`
(butuh WordPress uji dari `tests/e2e`). Jalankan lagi setelah tampilan dashboard atau plugin berubah.

## Membuat file ZIP

```powershell
powershell -NoProfile -File tools\build-zip.ps1
```

Hasilnya `dist/karyalokart-addons-<versi>.zip`, hanya berisi file yang dibutuhkan plugin.

## Menjalankan tes

Butuh Docker dan Python dengan Playwright (`pip install playwright` lalu `python -m playwright install chromium`).

1. `cd tests/e2e` lalu `docker compose up -d` (WordPress di http://localhost:8089).
2. Pasang WordPress, Elementor, dan ZIP plugin lewat `docker compose run --rm cli ...`, lalu buat halaman uji dengan `make-pages.php` (taruh file di `tests/e2e/share/`, yang di-mount ke `/share`).
3. Server: `docker compose run --rm cli eval-file /share/wp-checks.php`
4. Browser: `python browser-test.py` dan `python admin-test.py`

## Struktur

```
karyalokart-addons.php   bootstrap, konstanta versi, autoload
includes/Core/           Plugin, Compatibility, Assets
includes/Admin/          halaman Widget Manager
includes/Elementor/      kategori, daftar widget, bagian bersama (Tour, Price, Button)
includes/Elementor/Widgets/  satu class per widget
assets/css, assets/js    CSS per widget, satu JS (lightbox galeri)
.claude/skills/          Antislop (alat pengembangan, tidak masuk ZIP)
```
