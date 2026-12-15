# Rilis di WordPress.org

Langkah untuk menaruh Karyalokart Addons di direktori plugin WordPress.org, supaya orang bisa memasangnya
langsung dari **Plugin > Tambahkan Plugin**. Bagian yang butuh akun atau password dikerjakan pemilik akun.

## Yang sudah siap di repo ini

- `dist/karyalokart-addons-<versi>.zip` dari `tools/build-zip.ps1`: hanya file plugin, satu folder
  `karyalokart-addons/` di dalamnya.
- `readme.txt` dalam format WordPress.org, dengan `Stable tag`, `Tested up to`, FAQ, keterangan screenshot dan
  changelog.
- `.wordpress-org/`: gambar untuk halaman plugin. Folder ini tidak ikut ZIP; isinya masuk ke folder `assets/`
  di SVN.
  - `icon-128x128.png`, `icon-256x256.png`
  - `banner-772x250.png`, `banner-1544x500.png`
  - `screenshot-1.jpg` sampai `screenshot-7.jpg`, urutannya sama dengan `== Screenshots ==` di `readme.txt`.
    Dibuat ulang dengan `python tools/wporg-shots.py <id halaman uji>`.
- Plugin Check (plugin resmi tim review) sudah dijalankan pada ZIP 1.2.0: 0 error. Satu peringatan
  eksperimental di `ImageComparison.php` adalah opsi `exclude` milik kontrol ukuran gambar Elementor, bukan
  query database.

## Status

- 15 Desember 2026: versi 1.2.0 dikirim dari akun `karyalokart`. Slug sudah diganti ke `karyalokart-addons`
  lewat halaman pengiriman. Status: menunggu review. Email review datang ke alamat akun dengan subjek
  "[WordPress Plugin Directory] Review in Progress: Karyalokart Addons for Elementor".
- Perbaikan selama review diunggah lewat tombol "Upload updated ..." di https://wordpress.org/plugins/developers/add/,
  bukan dengan mengirim plugin baru.

## 1. Akun

1. Buat atau masuk ke akun di wordpress.org dan aktifkan two-factor authentication.
2. Pastikan baris `Contributors:` di `readme.txt` berisi username wordpress.org itu (sekarang `karyalokart`).
3. Di profil wordpress.org, bagian Account & Security, buat **SVN password**. Password ini berbeda dari password
   login dan hanya dipakai untuk commit SVN.

## 2. Kirim untuk review

1. Bangun ZIP terbaru: `powershell -NoProfile -File tools/build-zip.ps1`.
2. Buka https://wordpress.org/plugins/developers/add/, setujui pernyataannya, lalu unggah ZIP.
3. Slug diambil dari nama plugin, jadi kemungkinan `karyalokart-addons-for-elementor`. Text domain plugin ini
   `karyalokart-addons`, dan keduanya harus sama. Saat reviewer menghubungi, minta slug `karyalokart-addons`.
   Slug tidak bisa diganti setelah disetujui.
4. Tunggu email dari tim review. Kalau ada yang harus diperbaiki, perbaiki di repo, bangun ZIP baru, lalu balas
   email itu sesuai petunjuk mereka. Jangan klaim plugin sudah ada di WordPress.org sebelum disetujui.

## 3. Setelah disetujui: unggah lewat SVN

Alamat SVN ada di email persetujuan, bentuknya `https://plugins.svn.wordpress.org/<slug>/`.
Contoh di bawah memakai slug `karyalokart-addons` dan versi 1.2.0. Jalankan di folder kerja di luar repo ini.

```
svn checkout https://plugins.svn.wordpress.org/karyalokart-addons kl-svn
```

Isi `trunk/` dengan isi ZIP (isi folder `karyalokart-addons/`, bukan folder itu sendiri), salin gambar ke
`assets/`, lalu buat tag versi:

```
cd kl-svn
# kosongkan trunk lalu salin isi ZIP ke dalamnya
# salin semua file .wordpress-org/ ke assets/
svn add --force trunk assets
svn cp trunk tags/1.2.0
svn status
svn commit -m "Release 1.2.0" --username <username-wordpress-org>
```

SVN meminta password: isi dengan SVN password dari langkah 1.3. Dalam beberapa menit plugin muncul di
https://wordpress.org/plugins/karyalokart-addons/ dan bisa dicari dari dashboard WordPress.

Kalau gambar screenshot tampil sebagai unduhan di browser, set tipe filenya:

```
svn propset svn:mime-type image/png assets/*.png
svn propset svn:mime-type image/jpeg assets/*.jpg
svn commit -m "Set image types" --username <username-wordpress-org>
```

## 4. Rilis berikutnya

1. Naikkan versi di `karyalokart-addons.php` (header `Version` dan konstanta `KARYALOKART_ADDONS_VERSION`),
   di `Stable tag` pada `readme.txt`, lalu tambahkan entri changelog.
2. Jalankan pengujian dan Plugin Check, bangun ZIP.
3. Di SVN: ganti isi `trunk/` dengan isi ZIP baru, `svn cp trunk tags/<versi>`, lalu commit.
4. Situs yang memakai plugin akan mendapat notifikasi update otomatis.

Kalau WordPress versi baru keluar dan plugin tetap jalan, cukup ubah `Tested up to` di `readme.txt` pada
`trunk/` dan tag versi yang aktif, tanpa membuat versi baru.
