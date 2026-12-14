# addons.karyalokart.com

Landing page plugin ini. Tidak ikut ke ZIP plugin (`tools/build-zip.ps1` hanya memasukkan file plugin).

- `theme/karyalokart-addons-site/`: child theme Hello Elementor. Header, footer, gaya, dan shortcode teks.
  Daftar widget, changelog dan info rilis ada di satu tempat: `inc/data.php`.
- `build-site.php`: membuat halaman dalam dua bahasa, Indonesia (`/`, `/widget/<nama>/`) dan Inggris
  (`/en/`, `/en/widgets/<nama>/`): beranda, daftar widget, dan 14 halaman demo berisi widget asli. Aman dijalankan ulang.
  Teks dua bahasa ditulis berpasangan dengan `kls_t( 'Indonesia', 'English' )` di tema dan `$t( ... )` di skrip ini.
- `photos.json`: daftar foto demo beserta kredit fotografernya. File fotonya ada di server, di `private/share/photos/`.

## Server

WordPress + MariaDB di Docker Compose: `/srv/wordpress/addons.karyalokart.com` di VPS Oracle, port lokal 8082,
diteruskan oleh Cloudflare Tunnel `homeserver-production` ke `addons.karyalokart.com`.
Login admin tersimpan di `private/admin-login.txt` di server, bukan di repo.

## Deploy setelah mengubah tema atau halaman

```powershell
tar -C site/theme -czf $env:TEMP\kls-theme.tgz karyalokart-addons-site
scp $env:TEMP\kls-theme.tgz site/build-site.php site/photos.json oracle:/tmp/
ssh oracle "cd /srv/wordpress/addons.karyalokart.com && T=public_html/wp-content/themes && sudo rm -rf `$T/karyalokart-addons-site && sudo tar -C `$T -xzf /tmp/kls-theme.tgz && sudo chown -R 33:33 `$T/karyalokart-addons-site && sudo cp /tmp/build-site.php /tmp/photos.json private/share/ && docker compose run --rm -T wpcli wp eval-file /share/build-site.php"
```

## Rilis plugin baru

1. Naikkan versi di plugin, buat ZIP (`tools/build-zip.ps1`).
2. Salin ZIP ke `public_html/unduh/` di server.
3. Ubah `version`, `zip` dan changelog di `inc/data.php`, lalu deploy seperti di atas.

## Mengubah halaman lewat Elementor

Halaman dibuat ulang oleh `build-site.php` setiap kali skrip itu dijalankan. Perubahan yang dibuat di editor
Elementor akan tertimpa saat skrip dijalankan lagi. Untuk perubahan permanen, ubah skrip ini atau tema, lalu deploy.

## Lisensi dan aset

| Bagian | Lisensi | Catatan |
|---|---|---|
| Kode tema dan skrip | GPLv2 atau lebih baru | Sama dengan plugin; child theme dari Hello Elementor (GPL). |
| Ikon widget (`icons/`) | GPLv2 atau lebih baru | Dibuat untuk plugin ini, sama dengan `tools/icons/`. |
| Font Geist dan Geist Mono (`fonts/`) | SIL Open Font License 1.1 | Teks lisensinya di `fonts/OFL-Geist.txt`. |
| Logo Karyalokart dan favicon (`assets/`) | Tidak termasuk GPL | Merek Karyalokart, semua hak dilindungi. Ganti dengan logo sendiri kalau memakai ulang tema ini. |
| Logo GitHub di header | Merek GitHub | Dipakai hanya sebagai link ke repo, sesuai pedoman logo GitHub. |
| Foto demo | Unsplash License | Tidak ada di repo. Nama fotografer tercantum di `photos.json` dan di tiap halaman demo. |
