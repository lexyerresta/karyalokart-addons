# Cara memasang Karyalokart Addons di WordPress

Panduan ini untuk pemilik atau pengelola situs. Tidak perlu akses kode, cukup login sebagai
**Administrator**.

Nama menu ditulis dalam bahasa Inggris dulu, lalu versi Indonesianya dalam kurung, karena
tampilan dashboard mengikuti bahasa yang dipilih di situs.

## 1. Pastikan syaratnya terpenuhi

| Kebutuhan | Versi minimum | Cara mengecek |
| --- | --- | --- |
| WordPress | 6.5 | **Dashboard > Updates** (Pembaruan) |
| PHP | 7.4 | **Tools > Site Health > Info > Server** (Alat > Kesehatan Situs) |
| Elementor (gratis) | 3.20 | **Plugins** (Plugin), cari "Elementor" |

Elementor Pro tidak diperlukan.

Versi yang sudah diuji: WordPress 6.9.4 dan 7.2, Elementor 3.20.0 dan 4.4.3, PHP 8.3, dengan tema
Hello Elementor dan Twenty Twenty-Five. Versi lain kemungkinan besar jalan, tapi belum diuji.

## 2. Siapkan file ZIP

File yang dipasang: `karyalokart-addons-1.2.0.zip` (ada di folder `dist/` proyek ini).

**Jangan ekstrak ZIP-nya.** WordPress membutuhkan file ZIP utuh.

Kalau kode diubah dan perlu ZIP baru, jalankan ini dari folder proyek di terminal VS Code:

```powershell
powershell -NoProfile -File tools\build-zip.ps1
```

Skrip itu hanya memasukkan file yang dibutuhkan plugin. File pengembangan seperti Antislop,
PRD dan tes tidak ikut masuk.

## 3. Pasang Elementor dulu

1. Buka **Plugins > Add New Plugin** (Plugin > Tambah Plugin Baru).
2. Cari **Elementor**, klik **Install Now** (Pasang Sekarang), lalu **Activate** (Aktifkan).

Kalau Elementor sudah aktif, lewati langkah ini. WordPress akan menolak mengaktifkan Karyalokart
Addons selama Elementor belum aktif.

## 4. Unggah dan aktifkan plugin

1. Buka **Plugins > Add New Plugin** (Plugin > Tambah Plugin Baru).
2. Klik tombol **Upload Plugin** (Unggah Plugin) di bagian atas.
3. Klik **Choose File** (Pilih Berkas), pilih `karyalokart-addons-1.2.0.zip`.
4. Klik **Install Now** (Pasang Sekarang).
5. Setelah muncul "Plugin installed successfully", klik **Activate Plugin** (Aktifkan Plugin).

![Tombol Unggah Plugin](<../site/theme/karyalokart-addons-site/assets/guide/id-1-upload.webp>)
![Pilih ZIP lalu Instal Sekarang](<../site/theme/karyalokart-addons-site/assets/guide/id-2-install.webp>)
![Tombol Aktifkan Plugin](<../site/theme/karyalokart-addons-site/assets/guide/id-3-activate.webp>)

Versi bergambar yang sama ada di https://addons.karyalokart.com/panduan-pasang/.

## 5. Cek hasilnya

- Di menu kiri dashboard muncul **Karyalokart Addons**.
- Buka halaman mana saja dengan **Edit with Elementor**. Di panel kiri, ketik "Karyalokart" di
  kolom pencarian widget. Semua widget akan muncul di kategori **Karyalokart**, masing-masing dengan
  ikon garisnya sendiri: Tour Card, Tour Grid, Tour Itinerary, Destination Gallery, Trip Facts,
  Inclusions / Exclusions, Best Time to Visit, Route Stops, Departure Dates, Packing Checklist,
  Pricing Table, WhatsApp CTA, Image Comparison, FAQ Accordion.
  Tiap kartu widget punya label kecil **KL** di pojok kanan atas sebagai penanda widget
  Karyalokart. Label ini hanya ada di panel editor, tidak tampil di website.

## 6. Mulai memakai widget

Seret widget ke halaman, lalu isi tab **Content**. Widget yang masih kosong hanya menampilkan
petunjuk di editor dan **tidak tampil sama sekali** di halaman publik, jadi tidak ada data contoh
yang bocor ke situs.

| Widget | Yang perlu diisi supaya tampil |
| --- | --- |
| Tour Card | Minimal judul, gambar, atau harga. Tombol baru muncul setelah link diisi. |
| Tour Grid | Buka item di daftar **Tours** dan isi seperti Tour Card. Item kosong dilewati. |
| Tour Itinerary | Isi judul atau deskripsi tiap hari. Label "Day 1, Day 2" dibuat otomatis. |
| Destination Gallery | Pilih gambar dari Media Library. Alt text dan caption diambil dari Media Library. |
| Pricing Table | Nama paket, harga, atau daftar item. Untuk membandingkan paket, taruh beberapa Pricing Table berdampingan dalam satu container (Direction: Row, Align Items: Stretch, Size tiap widget: Grow). |
| WhatsApp CTA | Nomor WhatsApp dengan kode negara, contoh `62 812 xxxx xxxx` (tanpa angka 0 di depan). |
| Trip Facts | Isi kolom **Value** di baris yang dipakai (Duration, Group size, dst.). Baris tanpa value tidak tampil. Label bisa diganti dan baris bisa ditambah. |
| Inclusions / Exclusions | Ketik item satu per baris di kotak Included dan/atau Not included. Daftar kosong tidak tampil. |
| Best Time to Visit | Pilih penilaian untuk bulan yang kamu tahu (Best, Good, Not recommended). Catatan per bulan opsional. |
| Route Stops | Nama tiap pemberhentian, urut. Waktu tempuh ke stop berikutnya opsional. |
| Departure Dates | Tanggal berangkat (tanggal pulang, harga, status, link booking opsional). Tanggal yang sudah lewat otomatis disembunyikan, bisa dimatikan. Status ditulis sendiri, misalnya "Masih tersedia". |
| Packing Checklist | Item satu per baris, bisa dikelompokkan. Centang pengunjung tidak disimpan ke mana pun. |
| Image Comparison | Dua gambar, sebaiknya ukuran sama dan diambil dari titik yang sama. |
| FAQ Accordion | Pertanyaan dan jawaban. Pertanyaan tanpa jawaban tidak tampil. |

Warna dan font mengikuti tema serta Global Colors/Fonts Elementor. Semuanya bisa diubah di tab
**Style** tiap widget.

## 7. Mematikan widget yang tidak dipakai

Buka **Karyalokart Addons** di menu dashboard, hilangkan centang widget yang tidak dipakai, lalu
klik **Save widget settings**. Widget yang dimatikan hilang dari panel Elementor, dan CSS/JS-nya
tidak dimuat. Konten tidak terhapus: nyalakan lagi dan halaman yang memakainya tampil kembali.

## 8. Memperbarui ke versi baru

1. **Plugins > Add New Plugin > Upload Plugin**, pilih ZIP versi baru, **Install Now**.
2. WordPress akan menanyakan apakah plugin yang ada mau diganti. Pilih
   **Replace current with uploaded** (Ganti yang terpasang dengan yang diunggah).

Pengaturan widget tetap tersimpan.

## 9. Cara lain: lewat File Manager atau FTP

Pakai ini kalau unggah lewat dashboard diblokir oleh hosting.

1. Ekstrak ZIP di komputer. Hasilnya satu folder bernama `karyalokart-addons`.
2. Unggah folder itu ke `wp-content/plugins/` di server.
3. Buka **Plugins** di dashboard dan klik **Activate** pada Karyalokart Addons.

## 10. Menghapus plugin

**Plugins** > **Deactivate** (Nonaktifkan) > **Delete** (Hapus). Saat dihapus, satu-satunya data
yang disimpan plugin (daftar widget yang dimatikan) ikut dihapus. Halaman yang memakai widget ini
tidak lagi menampilkan widget tersebut.

## Masalah yang sering muncul

**"Karyalokart Addons needs Elementor" atau plugin tidak bisa diaktifkan**
Elementor belum aktif. Aktifkan Elementor dulu (langkah 3).

**"Destination folder already exists"**
Versi lama sudah terpasang. Ikuti langkah 8 untuk menggantinya.

**Tombol WhatsApp tidak muncul di halaman**
Nomornya belum valid. Buka widget di editor Elementor; di sana ada pesan yang menjelaskan apa yang
perlu dibetulkan. Nomor harus diawali kode negara (Indonesia: 62), tanpa 0 di depan, 8 sampai 15
digit.

**Widget tidak ada di panel Elementor**
Cek apakah widget itu dimatikan di **Karyalokart Addons** (langkah 7).

**Gambar galeri tidak punya keterangan untuk pembaca layar**
Isi **Alternative Text** pada gambar di **Media > Library**.
