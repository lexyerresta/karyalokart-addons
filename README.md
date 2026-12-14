# Karyalokart Addons for Elementor

Plugin WordPress berisi 14 widget Elementor (cukup Elementor gratis):

- Travel: Tour Card, Tour Grid, Tour Itinerary, Destination Gallery, Trip Facts, Inclusions / Exclusions,
  Best Time to Visit, Route Stops, Departure Dates, Packing Checklist.
- Bisnis: Pricing Table, WhatsApp CTA, Image Comparison, FAQ Accordion.

Tiap widget punya ikon garis sendiri di panel Elementor (hanya di editor). Sumber ikon ada di
`tools/icons/*.svg`; setelah mengubahnya jalankan `python tools/build-icons.py`.

- Cara pasang di WordPress: [docs/CARA-PASANG.md](docs/CARA-PASANG.md)
- Deskripsi plugin dan keterbatasan: [readme.txt](readme.txt)
- Arah desain: [DESIGN.md](DESIGN.md), kebutuhan produk: [KARYALOKART_ADDONS_PRD.md](KARYALOKART_ADDONS_PRD.md)
- Hasil uji dan Antislop Delivery Gate: [docs/QUALITY-REPORT.md](docs/QUALITY-REPORT.md)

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
