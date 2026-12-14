<?php
/**
 * Site content that several templates share: the widget list, release facts and the changelog.
 *
 * @package Karyalokart\AddonsSite
 */

defined( 'ABSPATH' ) || exit;

/**
 * Release facts, copied from the plugin's readme.txt. Update both together.
 */
function kls_release(): array {
	return array(
		'version'  => '1.1.1',
		'zip'      => home_url( '/unduh/karyalokart-addons-1.1.1.zip' ),
		'repo'     => 'https://github.com/lexyerresta/karyalokart-addons',
		'wp'       => '6.5',
		'php'      => '7.4',
		'el'       => '3.20',
		'tested'   => 'WordPress 7.2, Elementor 4.4.3 dan PHP 8.3, dengan tema Hello Elementor dan Twenty Twenty-Five',
	);
}

/**
 * The fourteen widgets, in catalogue order. `icon` names a file in /icons.
 */
function kls_widgets(): array {
	$travel = array(
		'tour-card'           => array(
			'name'     => 'Tour Card',
			'short'    => 'Satu tur dengan foto, tujuan, durasi, harga mulai dan tombol.',
			'lead'     => 'Satu paket tur dalam satu kartu: foto, tujuan dan durasi dalam satu baris, deskripsi singkat, harga mulai, lalu tombol menuju halaman tur.',
			'settings' => array( 'Foto, judul, lokasi, durasi dan deskripsi', 'Harga, mata uang, harga coret dan label pendek', 'Tata letak foto di atas atau di samping', 'Garis tipis di atas baris harga bisa dimatikan' ),
			'limits'   => array(),
		),
		'tour-grid'           => array(
			'name'     => 'Tour Grid',
			'short'    => 'Katalog tur dengan jumlah kolom terpisah untuk desktop, tablet dan ponsel.',
			'lead'     => 'Katalog beberapa tur yang diketik langsung di widget. Tur pertama bisa ditampilkan selebar satu baris.',
			'settings' => array( 'Isi tiap tur sama seperti Tour Card', 'Jumlah kolom per ukuran layar', 'Tur pertama selebar baris', 'Tinggi kartu disamakan' ),
			'limits'   => array( 'Tur diketik di widget. Belum bisa mengambil tur dari post atau custom post type.' ),
		),
		'tour-itinerary'      => array(
			'name'     => 'Tour Itinerary',
			'short'    => 'Rencana per hari sebagai linimasa, bagian bertumpuk atau akordeon.',
			'lead'     => 'Rencana perjalanan hari demi hari. Pilih tampilan linimasa, bagian bertumpuk, atau akordeon yang bisa dibuka tutup.',
			'settings' => array( 'Label hari, judul, lokasi, ringkasan waktu, deskripsi dan foto', 'Tiga tampilan: linimasa, bertumpuk, akordeon', 'Hari pertama terbuka saat halaman dimuat' ),
			'limits'   => array( 'Tiap hari punya satu baris ringkasan waktu atau kegiatan, belum berupa daftar kegiatan bertingkat.' ),
		),
		'destination-gallery' => array(
			'name'     => 'Destination Gallery',
			'short'    => 'Grid foto dari Media Library dengan penampil di halaman.',
			'lead'     => 'Grid foto dari Media Library. Foto bisa dibuka di penampil yang dipakai dengan keyboard: panah untuk pindah, Escape untuk menutup.',
			'settings' => array( 'Tata letak seragam atau foto pertama besar', 'Jumlah kolom dan rasio foto', 'Keterangan foto diambil dari Media Library', 'Klik foto membuka penampil, file foto, atau tidak apa-apa' ),
			'limits'   => array( 'Penampil butuh elemen HTML dialog. Di browser lama, foto dibuka sebagai file gambar biasa.' ),
		),
		'trip-facts'          => array(
			'name'     => 'Trip Facts',
			'short'    => 'Durasi, ukuran grup, tingkat kesulitan, titik jemput dan fakta lain.',
			'lead'     => 'Fakta penting perjalanan dalam kolom yang mudah dipindai. Fakta yang nilainya kosong tidak ditampilkan.',
			'settings' => array( 'Label dan nilai tiap fakta, bebas diberi nama', 'Judul opsional', 'Jumlah kolom per ukuran layar' ),
			'limits'   => array(),
		),
		'inclusions'          => array(
			'name'     => 'Inclusions / Exclusions',
			'short'    => 'Apa yang sudah termasuk dalam harga dan apa yang belum.',
			'lead'     => 'Dua daftar berdampingan: yang sudah termasuk dalam harga dan yang belum. Ketik satu item per baris.',
			'settings' => array( 'Judul dan isi kedua daftar', 'Warna tanda centang dan tanda strip', 'Jarak antar daftar' ),
			'limits'   => array(),
		),
		'best-time'           => array(
			'name'     => 'Best Time to Visit',
			'short'    => 'Dua belas bulan dengan nilai Terbaik, Baik atau Tidak disarankan.',
			'lead'     => 'Strip dua belas bulan. Tiap nilai punya pola sendiri dan disebut dalam teks, jadi tidak bergantung pada warna.',
			'settings' => array( 'Nilai dan catatan per bulan', 'Nama ketiga nilai bisa diganti', 'Jumlah bulan per baris', 'Warna pola dan tinggi strip' ),
			'limits'   => array(),
		),
		'route-stops'         => array(
			'name'     => 'Route Stops',
			'short'    => 'Urutan perhentian dengan jarak atau waktu tempuh ke perhentian berikutnya.',
			'lead'     => 'Perhentian dalam urutan, dengan waktu tempuh atau jarak ke perhentian berikutnya. Atas ke bawah atau kiri ke kanan.',
			'settings' => array( 'Nama, catatan singkat dan waktu tempuh tiap perhentian', 'Arah vertikal atau horizontal', 'Warna nomor perhentian' ),
			'limits'   => array( 'Hanya teks, tanpa peta.' ),
		),
		'departure-dates'     => array(
			'name'     => 'Departure Dates',
			'short'    => 'Tabel tanggal keberangkatan dengan harga, status dan tombol pesan.',
			'lead'     => 'Tabel tanggal keberangkatan dengan harga, status yang diketik sendiri, dan tombol pesan per tanggal. Tanggal yang sudah lewat bisa disembunyikan otomatis.',
			'settings' => array( 'Tanggal berangkat dan pulang, harga, status dan link per baris', 'Tandai pemesanan ditutup untuk satu tanggal', 'Nama kolom dan teks tombol', 'Sembunyikan tanggal yang sudah lewat' ),
			'limits'   => array( 'Tanggal lewat disembunyikan saat halaman dibuat. Plugin cache bisa tetap menampilkannya sampai cache-nya habis.' ),
		),
		'packing-checklist'   => array(
			'name'     => 'Packing Checklist',
			'short'    => 'Daftar barang bawaan yang bisa dicentang pengunjung.',
			'lead'     => 'Daftar barang bawaan yang bisa dicentang sambil membaca, dengan tombol untuk menghapus semua centang. Tidak ada yang disimpan atau dikirim.',
			'settings' => array( 'Kelompok dan item, satu item per baris', 'Teks tombol hapus centang', 'Jumlah kelompok per baris', 'Coret item yang sudah dicentang' ),
			'limits'   => array( 'Centang hilang saat halaman dimuat ulang. Ini sengaja, supaya tidak ada data pengunjung yang disimpan.' ),
		),
	);
	$business = array(
		'pricing-table'    => array(
			'name'     => 'Pricing Table',
			'short'    => 'Satu paket dengan harga, periode dan daftar yang termasuk.',
			'lead'     => 'Satu paket per widget: harga, periode, dan daftar termasuk atau tidak termasuk. Pasang beberapa berdampingan untuk perbandingan.',
			'settings' => array( 'Nama paket, deskripsi, harga, mata uang dan periode', 'Item termasuk atau tidak termasuk', 'Tombol, link dan catatan di bawah tombol', 'Sorot satu paket dengan label pilihanmu' ),
			'limits'   => array( 'Satu paket per widget. Untuk tinggi yang sama, taruh semua paket dalam satu container Row dengan Align items: Stretch dan Size: Grow.' ),
		),
		'whatsapp-cta'     => array(
			'name'     => 'WhatsApp CTA',
			'short'    => 'Tombol yang membuka chat WhatsApp dengan pesan pembuka.',
			'lead'     => 'Tombol yang membuka chat WhatsApp ke nomormu, dengan pesan pembuka opsional.',
			'settings' => array( 'Nomor dengan kode negara', 'Pesan pembuka', 'Teks tombol, ikon dan posisinya', 'Buka di tab baru' ),
			'limits'   => array( 'Tombol tidak tampil sampai nomornya valid. Awali dengan kode negara dan buang angka 0 di depan, misalnya 62 812 ....' ),
		),
		'image-comparison' => array(
			'name'     => 'Image Comparison',
			'short'    => 'Dua foto dari sudut yang sama dengan garis pembatas yang bisa digeser.',
			'lead'     => 'Dua foto dari sudut yang sama dengan garis pembatas yang digeser pakai mouse, sentuhan, atau tombol panah keyboard.',
			'settings' => array( 'Dua foto, teks alternatif dan label di atas foto', 'Posisi awal garis pembatas', 'Warna garis dan panah' ),
			'limits'   => array( 'Paling bagus dengan dua foto yang ukurannya sama. Tanpa JavaScript, kedua foto tampil berurutan.' ),
		),
		'faq-accordion'    => array(
			'name'     => 'FAQ Accordion',
			'short'    => 'Pertanyaan dan jawaban yang bisa dibuka tutup, dengan data terstruktur opsional.',
			'lead'     => 'Pertanyaan dan jawaban yang bisa dibuka dan ditutup. Bisa diatur supaya hanya satu jawaban terbuka, dan bisa menambahkan data terstruktur FAQ.',
			'settings' => array( 'Pertanyaan dan jawaban', 'Jawaban pertama terbuka saat dimuat', 'Hanya satu jawaban terbuka', 'Data terstruktur FAQ untuk mesin pencari' ),
			'limits'   => array( 'Pengaturan satu jawaban terbuka butuh browser rilis 2024 atau lebih baru. Di browser lama, beberapa jawaban bisa terbuka bersamaan.' ),
		),
	);
	$out = array();
	foreach ( array( 'travel' => $travel, 'business' => $business ) as $group => $items ) {
		foreach ( $items as $slug => $item ) {
			$out[ $slug ] = array_merge( $item, array( 'slug' => $slug, 'group' => $group ) );
		}
	}
	return $out;
}

function kls_groups(): array {
	return array(
		'travel'   => array( 'name' => 'Travel', 'intro' => 'Untuk agen tur, operator lokal dan situs destinasi.' ),
		'business' => array( 'name' => 'Bisnis', 'intro' => 'Untuk situs usaha apa pun.' ),
	);
}

function kls_changelog(): array {
	return array(
		'1.1.1' => array(
			'Menyertakan teks lengkap lisensi GPLv2 sebagai file LICENSE.',
			'Terjemahan dimuat dengan cara standar WordPress, tanpa kode tambahan di plugin.',
			'Deskripsi plugin dipendekkan supaya muat di direktori WordPress.org.',
		),
		'1.1.0' => array(
			'Delapan widget baru: Trip Facts, Inclusions / Exclusions, Best Time to Visit, Route Stops, Departure Dates, Packing Checklist, Image Comparison dan FAQ Accordion.',
			'Tiap widget punya ikon garis sendiri di panel Elementor (hanya di editor).',
		),
		'1.0.0' => array(
			'Rilis pertama: Tour Card, Tour Grid, Tour Itinerary, Destination Gallery, Pricing Table dan WhatsApp CTA.',
			'Widget Manager di Dashboard > Karyalokart Addons untuk mematikan widget yang tidak dipakai.',
		),
	);
}

function kls_icon( string $name ): string {
	$file = get_stylesheet_directory() . '/icons/' . sanitize_file_name( $name ) . '.svg';
	if ( ! is_readable( $file ) ) {
		return '';
	}
	$svg = (string) file_get_contents( $file );
	$svg = str_replace( 'stroke="#000"', 'stroke="currentColor"', $svg );
	$svg = str_replace( "fill='%23000'", '', $svg );
	$svg = str_replace( 'fill="#000"', 'fill="currentColor"', $svg );
	return str_replace( '<svg ', '<svg class="kls-icon" aria-hidden="true" focusable="false" width="32" height="32" ', $svg );
}
