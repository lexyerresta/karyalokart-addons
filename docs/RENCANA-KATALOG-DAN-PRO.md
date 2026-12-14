# Rencana: katalog ikon dan paket berbayar

Status: rencana, belum dikerjakan. Referensinya halaman ikon shadcn.io (kartu pustaka, jelajah per kategori/tag,
tabel harga). Yang diambil adalah polanya, bukan desain atau isinya.

## 1. Tujuan

- Situs punya halaman ikon yang enak dijelajahi: cari, filter per kategori, salin nama ikon.
- Ada jalur ke paket berbayar nanti, tanpa membuat versi gratis jadi setengah jadi.

## 2. Aturan yang membatasi desain

Ini perlu diputuskan dulu karena menentukan bentuk produknya.

- **WordPress.org melarang trialware.** Plugin gratis di direktori tidak boleh punya fitur terkunci, batas waktu,
  atau tombol "upgrade" yang mengganggu. Fitur berbayar harus ada di **plugin terpisah**, misalnya
  `karyalokart-addons-pro`, yang dijual di situs sendiri. Plugin gratis boleh menyebut Pro secukupnya
  (satu tautan di halaman plugin atau readme).
- **Kode Pro tetap GPL**, karena memakai API WordPress dan Elementor. Yang dijual sebenarnya adalah unduhan,
  pembaruan otomatis dan dukungan, bukan hak memakai kode. License key mengatur pembaruan dan dukungan saja.
- **Tidak ada angka palsu.** Pola seperti "4.9 dari 5, 150+ pengguna" atau harga coret dengan hitung mundur
  hanya dipakai kalau datanya ada. Sampai ada pembeli dan ulasan asli, baris itu tidak ditampilkan.
- **Ikon tetap gambar sendiri.** Tidak menyalin dari Lucide, Tabler, Heroicons atau set lain, supaya bisa
  dijual tanpa masalah lisensi.

## 3. Halaman ikon di situs

URL: `/ikon/` dan `/en/icons/`.

### 3.1 Susunan

1. **Hero pendek:** judul, jumlah ikon dihitung dari data (bukan diketik), tombol unduh plugin.
2. **Kartu set ikon** (seperti kartu pustaka di shadcn.io): satu kartu per set, berisi nama, jumlah ikon, lisensi,
   lalu 8 contoh ikon dalam kisi. Awalnya:
   - Karyalokart Line (gratis, yang sekarang)
   - Karyalokart Line Pro, Duotone, dan seterusnya (berbayar, nanti). Kartu set Pro hanya dipasang kalau setnya
     sudah jadi.
3. **Jelajah per kategori:** Travel, Bisnis, Antarmuka, lalu Kuliner, Kesehatan, Pendidikan, Properti,
   Cuaca, Media sosial (tanpa logo merek) seiring bertambah. Tiap kartu menampilkan jumlah dan 4 sampai 5 ikon.
4. **Jelajah per tag:** daftar tag dengan jumlah (komunikasi, keuangan, transportasi, arah, status, dst.).
   Satu ikon bisa punya banyak tag.
5. **Kisi semua ikon** dengan kotak cari dan filter kategori. Klik ikon untuk membuka panel:
   pratinjau 16/24/48 px, nama untuk dicari di Elementor, tombol salin SVG, tombol unduh SVG.

### 3.2 Data

- `tools/icon-library/groups.json` diganti `icons.json`, isinya per ikon: `name`, `category`, `tags[]`,
  `set` (`free` atau `pro`), `added` (versi).
- Build script menghasilkan file data untuk plugin seperti sekarang, plus `icons-index.json` untuk situs.
- Pencarian jalan di browser dari indeks itu, tanpa server. Dengan sekitar 1.000 ikon, ukurannya masih kecil.

### 3.3 Catatan tampilan (antislop)

- Ikuti gaya situs yang sudah ada (putih, kuning merek), bukan tema gelap shadcn.
- Kisi responsif: 4 kolom di HP, 8 sampai 10 di desktop; target sentuh minimal 44px; tanpa overflow di 320px.
- Panel detail bisa dibuka dengan keyboard; tombol salin memberi tahu "Tersalin" lewat `aria-live`.

## 4. Paket berbayar

### 4.1 Isi Pro (calon)

Isi pastinya ditentukan setelah melihat apa yang paling diminta pengguna versi gratis. Kandidat:

- Set ikon tambahan: lebih banyak kategori, gaya duotone atau solid.
- Widget lanjutan: Destination Slider, Booking Form ke WhatsApp dengan pilihan tanggal dan jumlah orang,
  Tour Filter (filter tur per destinasi/harga), Before/After yang bisa diambil dari galeri.
- Template halaman jadi: halaman tur, halaman agen travel, halaman UMKM.
- Dukungan lewat email dan pembaruan otomatis.

Semua yang sudah gratis tetap gratis. Tidak ada widget yang dipindah dari gratis ke Pro.

### 4.2 Bentuk harga

Usulan awal, bisa diubah:

| Paket | Untuk | Situs | Isi |
|---|---|---|---|
| Gratis | semua | tak terbatas | 20 widget, 70 ikon (dari WordPress.org) |
| Personal | satu situs sendiri | 1 | semua Pro, pembaruan dan dukungan 1 tahun |
| Agensi | freelancer/agensi | 25 | sama, untuk situs klien |
| Lifetime | bayar sekali | 25 | pembaruan selamanya |

- Tagihan tahunan, dalam Rupiah dan USD.
- Masa pembaruan habis: plugin tetap jalan, hanya pembaruan dan dukungan yang berhenti.
- Harga ditulis apa adanya; diskon hanya kalau benar-benar ada periodenya.

### 4.3 Tabel harga di situs

Polanya seperti shadcn.io: kolom kiri daftar fitur dengan penjelasan singkat (ikon info), lalu kolom per paket
dengan tanda centang atau "tidak termasuk". Pilihan Tahunan / Lifetime sebagai radio. Satu paket boleh diberi
label "Paling cocok untuk agensi", tapi bukan "Paling laris" sebelum ada datanya.
Di HP tabel berubah jadi kartu per paket, bukan tabel yang digeser ke samping.

### 4.4 Pembayaran dan lisensi

Perlu dipilih. Pilihan yang masuk akal:

- **Lemon Squeezy atau Paddle** (merchant of record): mengurus pajak luar negeri, ada license key dan
  pembaruan. Cocok kalau banyak pembeli dari luar negeri.
- **Midtrans atau Xendit** untuk QRIS dan transfer bank Indonesia, ditambah sistem lisensi sendiri
  (misalnya plugin pembaruan di server addons.karyalokart.com). Lebih banyak pekerjaan, tapi biaya lebih rendah
  dan pembeli lokal lebih nyaman.
- Bisa juga keduanya: lokal lewat Midtrans/Xendit, luar negeri lewat Lemon Squeezy.

Untuk pembaruan otomatis, plugin Pro memeriksa server lisensi lewat hook `pre_set_site_transient_update_plugins`.
Data yang dikirim hanya license key dan alamat situs, dan ini disebutkan di halaman privasi.

## 5. Urutan pengerjaan

1. Halaman ikon versi gratis: data per ikon, kartu kategori, kisi dengan cari dan salin. Tidak bergantung
   pada keputusan harga, jadi bisa dikerjakan duluan.
2. Tambah ikon gratis sampai kategori utama terisi (target 150 sampai 200), dengan grid dan garis yang sama.
3. Putuskan isi Pro dan penyedia pembayaran (bagian 4.1 dan 4.4).
4. Buat plugin `karyalokart-addons-pro` terpisah, server lisensi, dan halaman harga.
5. Halaman harga baru tampil setelah Pro benar-benar bisa dibeli dan diunduh.

## 6. Yang perlu diputuskan

- Isi Pro yang pertama: set ikon, widget lanjutan, atau template?
- Penyedia pembayaran: Lemon Squeezy/Paddle, Midtrans/Xendit, atau keduanya?
- Harga per paket dan mata uang utama.
- Nama produk: "Karyalokart Addons Pro" atau nama lain.
