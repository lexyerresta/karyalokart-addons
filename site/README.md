# addons.karyalokart.com

Landing page plugin ini. Tidak ikut ke ZIP plugin (`tools/build-zip.ps1` hanya memasukkan file plugin).

- `theme/karyalokart-addons-site/`: child theme Hello Elementor. Header, footer, gaya, dan shortcode teks.
  Daftar widget, changelog dan info rilis ada di satu tempat: `inc/data.php`.
- `build-site.php`: membuat beranda, `/widget/` dan 14 halaman demo berisi widget asli. Aman dijalankan ulang.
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
