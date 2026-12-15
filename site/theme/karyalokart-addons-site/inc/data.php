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
		'version'  => '1.2.0',
		'zip'      => home_url( '/unduh/karyalokart-addons-1.2.0.zip' ),
		'repo'     => 'https://github.com/lexyerresta/karyalokart-addons',
		'wp'       => '6.5',
		'php'      => '7.4',
		'el'       => '3.20',
		'tested'   => kls_t( 'WordPress 7.2, Elementor 4.4.3 dan PHP 8.3, dengan tema Hello Elementor dan Twenty Twenty-Five', 'WordPress 7.2, Elementor 4.4.3 and PHP 8.3, with the Hello Elementor and Twenty Twenty-Five themes' ),
	);
}

/**
 * The widgets, in catalogue order. `icon` names a file in /icons.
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
		'testimonials'     => array(
			'name'     => 'Testimonials',
			'short'    => 'Ulasan pelanggan dengan nama, keterangan, foto dan rating bintang opsional.',
			'lead'     => 'Kutipan pelanggan dengan nama, keterangan seperti nama trip, foto opsional dan rating 1 sampai 5 bintang. Rating ditunjukkan lewat bentuk bintang dan teks, bukan warna saja.',
			'settings' => array( 'Kutipan, nama dan keterangan', 'Rating 1 sampai 5 atau tanpa rating', 'Foto opsional', 'Jumlah kolom per layar' ),
			'limits'   => array( 'Tidak menambah data terstruktur ulasan, karena Google mengabaikan ulasan yang dipasang usaha tentang dirinya sendiri.' ),
		),
		'countdown'        => array(
			'name'     => 'Countdown',
			'short'    => 'Hitung mundur hari, jam, menit dan detik ke akhir promo atau tanggal berangkat.',
			'lead'     => 'Hitung mundur ke tanggal dan jam di zona waktu situs. Saat waktunya habis, widget menampilkan pesanmu atau menyembunyikan diri. Tanggal akhirnya juga tertulis sebagai teks.',
			'settings' => array( 'Tanggal dan jam berakhir', 'Teks di atas angka', 'Detik ditampilkan atau tidak', 'Pesan atau sembunyikan saat selesai', 'Nama satuan bisa diganti' ),
			'limits'   => array( 'Angka berjalan dengan JavaScript. Tanpa JavaScript, angkanya diam di nilai saat halaman dibuat, dan tanggal akhirnya tetap tertulis.' ),
		),
		'team-cards'       => array(
			'name'     => 'Team Cards',
			'short'    => 'Pemandu atau tim dengan foto, peran, bio singkat dan satu link kontak.',
			'lead'     => 'Kartu orang untuk pemandu, sopir atau staf: foto, nama, peran, bio singkat dan satu link seperti chat WhatsApp.',
			'settings' => array( 'Foto, nama, peran dan bio', 'Satu link dengan teks sendiri', 'Bentuk foto: potret, persegi atau lingkaran', 'Jumlah kolom per layar' ),
			'limits'   => array( 'Satu link per orang.' ),
		),
		'process-steps'    => array(
			'name'     => 'Process Steps',
			'short'    => 'Langkah pesan atau order bernomor, berjajar atau bersusun, dengan ikon opsional.',
			'lead'     => 'Alur cara memesan atau membeli sebagai langkah bernomor yang tersambung garis. Tiap langkah bisa memakai ikon, termasuk ikon Karyalokart.',
			'settings' => array( 'Judul, teks dan ikon per langkah', 'Berjajar atau bersusun', 'Warna dan ukuran penanda', 'Warna garis penghubung' ),
			'limits'   => array( 'Tampilan berjajar otomatis jadi bersusun di HP.' ),
		),
		'opening-hours'    => array(
			'name'     => 'Opening Hours',
			'short'    => 'Jam buka per hari dengan tanda hari ini dan status "Buka sekarang".',
			'lead'     => 'Jam buka per hari, dengan nama hari mengikuti bahasa situs. Baris hari ini ditandai dan status buka atau tutup dihitung di zona waktu situs, termasuk jam yang lewat tengah malam.',
			'settings' => array( 'Jam buka dan tutup per hari', 'Hari tutup', 'Status buka sekarang', 'Teks status dan catatan bisa diganti' ),
			'limits'   => array( 'Status buka sekarang butuh JavaScript. Hari libur nasional tidak dihitung, tulis di catatan.' ),
		),
		'feature-grid'     => array(
			'name'     => 'Feature Grid',
			'short'    => 'Alasan memilih kamu: ikon, judul dan teks dalam grid.',
			'lead'     => 'Keunggulan atau layanan sebagai grid ikon, judul dan teks. Ikonnya bisa dari pustaka mana pun di Elementor, termasuk ikon Karyalokart.',
			'settings' => array( 'Ikon, judul, teks dan link per item', 'Ikon polos atau di atas kotak', 'Warna dan ukuran ikon', 'Rata kiri atau tengah' ),
			'limits'   => array( 'Satu link per item, dipasang di judulnya.' ),
		),
	);
	$en  = 'en' === kls_lang() ? kls_widgets_en() : array();
	$out = array();
	foreach ( array( 'travel' => $travel, 'business' => $business ) as $group => $items ) {
		foreach ( $items as $slug => $item ) {
			$out[ $slug ] = array_merge( $item, $en[ $slug ] ?? array(), array( 'slug' => $slug, 'group' => $group ) );
		}
	}
	return $out;
}

/**
 * English text for kls_widgets(). Same keys; names are already English.
 */
function kls_widgets_en(): array {
	return array(
		'tour-card'           => array(
			'short'    => 'One tour with photo, destination, duration, starting price and a button.',
			'lead'     => 'One tour package in one card: photo, destination and duration on one line, a short description, the starting price, then a button to the tour page.',
			'settings' => array( 'Photo, title, location, duration and description', 'Price, currency, struck-through price and a short label', 'Photo on top or at the side', 'The thin rule above the price row can be turned off' ),
			'limits'   => array(),
		),
		'tour-grid'           => array(
			'short'    => 'Tour catalogue with separate column counts for desktop, tablet and phone.',
			'lead'     => 'A catalogue of tours typed straight into the widget. The first tour can span the full row.',
			'settings' => array( 'Each tour has the same fields as Tour Card', 'Columns per screen size', 'First tour spans the row', 'Equal card heights' ),
			'limits'   => array( 'Tours are typed into the widget. It cannot pull tours from posts or a custom post type yet.' ),
		),
		'tour-itinerary'      => array(
			'short'    => 'Day-by-day plan as a timeline, stacked sections or an accordion.',
			'lead'     => 'A day-by-day travel plan. Show it as a timeline, stacked sections, or an accordion that opens and closes.',
			'settings' => array( 'Day label, title, location, time summary, description and photo', 'Three layouts: timeline, stacked, accordion', 'First day open when the page loads' ),
			'limits'   => array( 'Each day has one line for times or activities, not a nested list of activities.' ),
		),
		'destination-gallery' => array(
			'short'    => 'Photo grid from the Media Library with an on-page viewer.',
			'lead'     => 'A photo grid from the Media Library. Photos open in a viewer that works with the keyboard: arrows to move, Escape to close.',
			'settings' => array( 'Even grid or a large first photo', 'Columns and photo ratio', 'Captions come from the Media Library', 'A click opens the viewer, the image file, or nothing' ),
			'limits'   => array( 'The viewer needs the HTML dialog element. In old browsers, photos open as plain image files.' ),
		),
		'trip-facts'          => array(
			'short'    => 'Duration, group size, difficulty, pickup point and other facts.',
			'lead'     => 'Key trip facts in columns that are quick to scan. A fact with an empty value is not shown.',
			'settings' => array( 'A label and value per fact, named freely', 'Optional heading', 'Columns per screen size' ),
			'limits'   => array(),
		),
		'inclusions'          => array(
			'short'    => 'What the price includes and what it does not.',
			'lead'     => 'Two lists side by side: what the price includes and what it does not. Type one item per line.',
			'settings' => array( 'Heading and items of both lists', 'Colour of the tick and dash marks', 'Space between the lists' ),
			'limits'   => array(),
		),
		'best-time'           => array(
			'short'    => 'Twelve months rated Best, Good or Not recommended.',
			'lead'     => 'A twelve-month strip. Each rating has its own pattern and is named in text, so it does not rely on colour.',
			'settings' => array( 'Rating and note per month', 'The three rating names can be changed', 'Months per row', 'Pattern colours and strip height' ),
			'limits'   => array(),
		),
		'route-stops'         => array(
			'short'    => 'Stops in order with the distance or travel time to the next one.',
			'lead'     => 'Stops in order, with the travel time or distance to the next stop. Top to bottom or left to right.',
			'settings' => array( 'Name, short note and travel time per stop', 'Vertical or horizontal', 'Colour of the stop numbers' ),
			'limits'   => array( 'Text only, no map.' ),
		),
		'departure-dates'     => array(
			'short'    => 'Departure date table with price, status and a booking button.',
			'lead'     => 'A table of departure dates with price, a status you type yourself, and a booking button per date. Past dates can be hidden automatically.',
			'settings' => array( 'Start and end date, price, status and link per row', 'Mark one date as closed for booking', 'Column names and button text', 'Hide dates that have passed' ),
			'limits'   => array( 'Past dates are hidden when the page is generated. A cache plugin may keep showing them until its cache expires.' ),
		),
		'packing-checklist'   => array(
			'short'    => 'Packing list visitors can tick off.',
			'lead'     => 'A packing list visitors can tick while they read, with a button that clears every tick. Nothing is stored or sent.',
			'settings' => array( 'Groups and items, one item per line', 'Text of the clear button', 'Groups per row', 'Strike through ticked items' ),
			'limits'   => array( 'Ticks are gone after a reload. That is on purpose, so no visitor data is stored.' ),
		),
		'pricing-table'       => array(
			'short'    => 'One plan with price, period and what it includes.',
			'lead'     => 'One plan per widget: price, period, and a list of what is and is not included. Place several side by side to compare.',
			'settings' => array( 'Plan name, description, price, currency and period', 'Included or not included items', 'Button, link and a note under the button', 'Highlight one plan with a label of your choice' ),
			'limits'   => array( 'One plan per widget. For equal heights, put all plans in one Row container with Align items: Stretch and Size: Grow.' ),
		),
		'whatsapp-cta'        => array(
			'short'    => 'A button that opens a WhatsApp chat with a first message.',
			'lead'     => 'A button that opens a WhatsApp chat with your number, with an optional first message.',
			'settings' => array( 'Number with country code', 'First message', 'Button text, icon and its position', 'Open in a new tab' ),
			'limits'   => array( 'The button stays hidden until the number is valid. Start with the country code and drop the leading 0, for example 62 812 ....' ),
		),
		'image-comparison'    => array(
			'short'    => 'Two photos from the same angle with a divider you can drag.',
			'lead'     => 'Two photos from the same angle with a divider you drag with a mouse, by touch, or with the arrow keys.',
			'settings' => array( 'Two photos, alt text and labels on the photos', 'Starting position of the divider', 'Colour of the line and arrows' ),
			'limits'   => array( 'Works best with two photos of the same size. Without JavaScript, both photos show one after the other.' ),
		),
		'faq-accordion'       => array(
			'short'    => 'Questions and answers that open and close, with optional structured data.',
			'lead'     => 'Questions and answers that open and close. You can keep only one answer open at a time, and add FAQ structured data.',
			'settings' => array( 'Questions and answers', 'First answer open on load', 'Only one answer open at a time', 'FAQ structured data for search engines' ),
			'limits'   => array( 'Keeping one answer open needs a browser released in 2024 or later. In older browsers, several answers can be open at once.' ),
		),
		'testimonials'        => array(
			'short'    => 'Customer quotes with name, detail, photo and an optional star rating.',
			'lead'     => 'Customer quotes with name, a detail such as the trip, an optional photo and a 1 to 5 star rating. The rating shows in star shapes and in text, not color alone.',
			'settings' => array( 'Quote, name and detail', 'Rating 1 to 5 or none', 'Optional photo', 'Columns per screen size' ),
			'limits'   => array( 'Adds no review structured data, because Google ignores reviews a business publishes about itself.' ),
		),
		'countdown'           => array(
			'short'    => 'Days, hours, minutes and seconds to a promo end or departure.',
			'lead'     => 'Counts down to a date and time in the site time zone. When time is up it shows your message or hides itself. The end date is written out in text too.',
			'settings' => array( 'End date and time', 'Text above the numbers', 'Seconds on or off', 'Message or hide when finished', 'Unit names can be changed' ),
			'limits'   => array( 'The numbers run with JavaScript. Without it they stay at the value from when the page was built, and the end date is still written out.' ),
		),
		'team-cards'          => array(
			'short'    => 'Guides or staff with photo, role, short bio and one contact link.',
			'lead'     => 'People cards for guides, drivers or staff: photo, name, role, a short bio and one link such as a WhatsApp chat.',
			'settings' => array( 'Photo, name, role and bio', 'One link with its own text', 'Photo shape: portrait, square or circle', 'Columns per screen size' ),
			'limits'   => array( 'One link per person.' ),
		),
		'process-steps'       => array(
			'short'    => 'Numbered booking or order steps in a row or column, with optional icons.',
			'lead'     => 'How to book or buy, as numbered steps joined by a line. Each step can use an icon, including the Karyalokart icons.',
			'settings' => array( 'Title, text and icon per step', 'In a row or a column', 'Marker color and size', 'Connecting line color' ),
			'limits'   => array( 'A row turns into a column on phones.' ),
		),
		'opening-hours'       => array(
			'short'    => 'Hours per day with today marked and an "Open now" status.',
			'lead'     => 'Opening hours per day, with day names in the site language. Today is marked and the open or closed status is worked out in the site time zone, including hours past midnight.',
			'settings' => array( 'Opening and closing time per day', 'Closed days', 'Open now status', 'Status text and note can be changed' ),
			'limits'   => array( 'The open now status needs JavaScript. Public holidays are not known; mention them in the note.' ),
		),
		'feature-grid'        => array(
			'short'    => 'Reasons to choose you: icon, title and text in a grid.',
			'lead'     => 'Benefits or services as a grid of icon, title and text. Icons can come from any Elementor library, including the Karyalokart icons.',
			'settings' => array( 'Icon, title, text and link per item', 'Plain icon or on a tile', 'Icon color and size', 'Left or centered' ),
			'limits'   => array( 'One link per item, on its title.' ),
		),
	);
}

/**
 * How many widgets there are, in total or in one group. Pages show this number, so adding a widget to
 * kls_widgets() updates every count on the site.
 */
function kls_count( string $group = '' ): int {
	$all = kls_widgets();
	return $group ? count( array_filter( $all, static fn( $w ) => $w['group'] === $group ) ) : count( $all );
}

function kls_groups(): array {
	return array(
		'travel'   => array( 'name' => 'Travel', 'intro' => kls_t( 'Untuk agen tur, operator lokal dan situs destinasi.', 'For tour agencies, local operators and destination sites.' ) ),
		'business' => array( 'name' => kls_t( 'Bisnis', 'Business' ), 'intro' => kls_t( 'Untuk situs usaha apa pun.', 'For any business site.' ) ),
	);
}

function kls_changelog(): array {
	if ( 'en' === kls_lang() ) {
		return array(
			'1.2.0' => array(
				'Six new widgets: Testimonials, Countdown, Team Cards, Process Steps, Opening Hours and Feature Grid.',
				'A Karyalokart tab in Elementor\'s icon picker with 2,508 icons, usable in any widget that has an icon setting. On the site they are inline SVG, so no icon font loads.',
			),
			'1.1.1' => array(
				'Ships the full GPLv2 licence text as a LICENSE file.',
				'Translations load the standard WordPress way, with no extra code in the plugin.',
				'Shorter plugin description so it fits the WordPress.org directory.',
			),
			'1.1.0' => array(
				'Eight new widgets: Trip Facts, Inclusions / Exclusions, Best Time to Visit, Route Stops, Departure Dates, Packing Checklist, Image Comparison and FAQ Accordion.',
				'Every widget has its own line icon in the Elementor panel (editor only).',
			),
			'1.0.0' => array(
				'First release: Tour Card, Tour Grid, Tour Itinerary, Destination Gallery, Pricing Table and WhatsApp CTA.',
				'Widget Manager under Dashboard > Karyalokart Addons to turn off widgets you do not use.',
			),
		);
	}
	return array(
		'1.2.0' => array(
			'Enam widget baru: Testimonials, Countdown, Team Cards, Process Steps, Opening Hours dan Feature Grid.',
			'Tab Karyalokart di pemilih ikon Elementor berisi 2.508 ikon, bisa dipakai di widget apa pun yang punya pilihan ikon. Di situs ikonnya berupa SVG inline, tanpa memuat font ikon.',
		),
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

/**
 * Page templates built by site/build-site.php. Each has a demo page at /template/<slug>/ and an Elementor
 * template file per language in /unduh/templates/.
 */
function kls_templates(): array {
	return array(
		'tour-detail'    => array(
			'name'    => kls_t( 'Detail tur', 'Tour detail' ),
			'summary' => kls_t( 'Satu halaman untuk satu paket tur: foto besar, fakta perjalanan, galeri, itinerary per hari, rute, yang termasuk, waktu terbaik, tanggal keberangkatan, harga, barang bawaan, FAQ dan tombol WhatsApp.', 'One page for one tour package: a large photo, trip facts, gallery, day-by-day itinerary, route, what is included, best time to go, departure dates, prices, packing list, FAQ and a WhatsApp button.' ),
			'sample'  => kls_t( 'Contoh isi: tur 3 hari di Ubud, Bali.', 'Sample content: a 3-day tour in Ubud, Bali.' ),
			'widgets' => array( 'trip-facts', 'destination-gallery', 'tour-itinerary', 'route-stops', 'inclusions', 'best-time', 'departure-dates', 'pricing-table', 'packing-checklist', 'faq-accordion', 'testimonials', 'whatsapp-cta' ),
		),
		'tour-list'      => array(
			'name'    => kls_t( 'Daftar paket tur', 'Tour package list' ),
			'summary' => kls_t( 'Halaman yang memuat semua paket tur dalam kartu, lalu yang selalu termasuk, cara pesan, ulasan dan tombol WhatsApp. Pasangkan dengan template Detail tur untuk tiap paket.', 'A page with every tour package as a card, then what is always included, how to book, reviews and a WhatsApp button. Pair it with the Tour detail template for each package.' ),
			'sample'  => kls_t( 'Contoh isi: empat tur di Bali dan Jawa Timur.', 'Sample content: four tours in Bali and East Java.' ),
			'widgets' => array( 'tour-grid', 'feature-grid', 'process-steps', 'testimonials', 'whatsapp-cta' ),
		),
		'small-business' => array(
			'name'    => kls_t( 'Landing page UMKM', 'Small-business landing page' ),
			'summary' => kls_t( 'Satu halaman untuk usaha jasa: judul dan tombol pesan, jam buka, layanan, daftar harga, cara pesan, ulasan, FAQ dan tombol WhatsApp. Ikonnya dari pustaka Karyalokart, jadi bisa langsung dipakai tanpa foto.', 'One page for a service business: headline and order button, opening hours, services, price list, how to order, reviews, FAQ and a WhatsApp button. The icons come from the Karyalokart library, so it works before you have photos.' ),
			'sample'  => kls_t( 'Contoh isi: laundry kiloan dengan jemput antar.', 'Sample content: a laundry service with pickup and delivery.' ),
			'widgets' => array( 'opening-hours', 'feature-grid', 'pricing-table', 'process-steps', 'testimonials', 'faq-accordion', 'whatsapp-cta' ),
		),
		'cafe-menu'      => array(
			'name'    => kls_t( 'Menu kafe atau warung', 'Café menu' ),
			'summary' => kls_t( 'Menu dengan nama, harga dan keterangan tiap hidangan, dikelompokkan dengan ikon, plus jam buka, fasilitas, FAQ dan tombol pesan lewat WhatsApp. Tidak perlu foto makanan.', 'A menu with the name, price and description of each dish, grouped under icons, plus opening hours, facilities, FAQ and a WhatsApp order button. No food photos needed.' ),
			'sample'  => kls_t( 'Contoh isi: warung kopi dan makan siang.', 'Sample content: a coffee and lunch café.' ),
			'widgets' => array( 'opening-hours', 'feature-grid', 'faq-accordion', 'whatsapp-cta' ),
		),
		'contact'        => array(
			'name'    => kls_t( 'Kontak dan jam buka', 'Contact and opening hours' ),
			'summary' => kls_t( 'Halaman kontak tanpa formulir: WhatsApp, telepon, email dan alamat, jam buka dengan status buka sekarang, petunjuk arah, FAQ dan tombol WhatsApp. Tidak menyimpan data pengunjung.', 'A contact page without a form: WhatsApp, phone, email and address, opening hours with an open-now status, directions, FAQ and a WhatsApp button. It stores no visitor data.' ),
			'sample'  => kls_t( 'Contoh isi: kantor kecil dengan jam kerja biasa.', 'Sample content: a small office with regular hours.' ),
			'widgets' => array( 'feature-grid', 'opening-hours', 'faq-accordion', 'whatsapp-cta' ),
		),
	);
}

/**
 * File name of a template's Elementor export in the given language.
 */
function kls_template_file( string $slug, string $lang = '' ): string {
	return 'karyalokart-' . $slug . '-' . ( $lang ? $lang : kls_lang() ) . '.json';
}

/**
 * Questions about the plugin itself, for the FAQ on the home page.
 *
 * @return array<int, array{0: string, 1: string}> Question and answer (HTML).
 */
function kls_plugin_faq(): array {
	$r      = kls_release();
	$issues = esc_url( $r['repo'] . '/issues' );
	return array(
		array(
			kls_t( 'Benar gratis? Ada versi Pro?', 'Is it really free? Is there a Pro version?' ),
			kls_t( '<p>Gratis. Tidak ada versi berbayar, tidak ada fitur yang dikunci, dan tidak perlu akun atau license key. Lisensinya GPL-2.0-or-later dan kodenya ada di GitHub.</p>', '<p>Yes. There is no paid version, no locked feature, and no account or licence key. It is licensed GPL-2.0-or-later and the code is on GitHub.</p>' ),
		),
		array(
			kls_t( 'Perlu Elementor Pro?', 'Do I need Elementor Pro?' ),
			kls_t( '<p>Tidak. Semua widget, ikon dan template di situs ini jalan dengan Elementor versi gratis.</p>', '<p>No. Every widget, icon and template on this site works with the free version of Elementor.</p>' ),
		),
		array(
			kls_t( 'Apakah plugin ini menyimpan data pengunjung?', 'Does the plugin store visitor data?' ),
			kls_t( '<p>Tidak. Plugin ini tidak memasang cookie, tidak menyimpan isian pengunjung, dan tidak memanggil server lain. Tombol WhatsApp hanya membuka link wa.me di perangkat pengunjung.</p>', '<p>No. It sets no cookies, stores nothing visitors enter, and calls no other servers. The WhatsApp button only opens a wa.me link on the visitor\'s device.</p>' ),
		),
		array(
			kls_t( 'Boleh dipakai untuk situs klien?', 'Can I use it on client sites?' ),
			kls_t( '<p>Boleh, di berapa pun situs, termasuk situs klien dan proyek berbayar. Lisensi GPL membolehkan plugin ini dipakai, diubah dan dibagikan ulang.</p>', '<p>Yes, on as many sites as you like, client sites and paid projects included. The GPL lets you use, change and share the plugin.</p>' ),
		),
		array(
			kls_t( 'Bagaimana cara update?', 'How do I update?' ),
			kls_t( '<p>Unduh ZIP versi terbaru dari situs ini, lalu buka Plugin &gt; Tambahkan Plugin &gt; Unggah Plugin. WordPress akan menawarkan untuk mengganti versi lama; pilih ganti. Widget yang sudah ada di halamanmu tetap di tempatnya.</p>', '<p>Download the latest ZIP from this site, then go to Plugins &gt; Add Plugin &gt; Upload Plugin. WordPress offers to replace the old version; choose replace. Widgets already on your pages stay where they are.</p>' ),
		),
		array(
			kls_t( 'Butuh versi WordPress dan PHP berapa?', 'Which WordPress and PHP versions does it need?' ),
			sprintf( kls_t( '<p>WordPress %1$s, PHP %2$s dan Elementor %3$s atau lebih baru. Terakhir diuji dengan %4$s.</p>', '<p>WordPress %1$s, PHP %2$s and Elementor %3$s or newer. Last tested with %4$s.</p>' ), esc_html( $r['wp'] ), esc_html( $r['php'] ), esc_html( $r['el'] ), esc_html( $r['tested'] ) ),
		),
		array(
			kls_t( 'Menemukan bug atau punya ide?', 'Found a bug or have an idea?' ),
			sprintf( kls_t( '<p>Tulis di <a href="%s">GitHub Issues</a>. Sebutkan versi WordPress, Elementor dan langkah untuk memunculkan masalahnya.</p>', '<p>Write it up in <a href="%s">GitHub Issues</a>. Include your WordPress and Elementor versions and the steps that show the problem.</p>' ), $issues ),
		),
	);
}

/**
 * What is planned. Plain plans, no dates: the order can change.
 *
 * @return array<string, array{title: string, items: string[]}>
 */
function kls_roadmap(): array {
	return array(
		'done' => array(
			'title' => kls_t( 'Baru selesai', 'Just done' ),
			'items' => array(
				kls_t( 'Lima template halaman: detail tur, daftar paket tur, landing page UMKM, menu kafe, kontak', 'Five page templates: tour detail, tour list, small-business landing page, café menu, contact' ),
				kls_t( 'Katalog ikon dengan pencarian dan unduh SVG', 'Icon catalogue with search and SVG download' ),
			),
		),
		'next' => array(
			'title' => kls_t( 'Berikutnya', 'Next' ),
			'items' => array(
				kls_t( 'Bentuk pembatas section (Shape Divider) yang digambar sendiri', 'Hand-drawn section dividers (Shape Divider)' ),
				kls_t( 'Alat gratis: pembuat link WhatsApp dan kode QR', 'Free tools: WhatsApp link and QR code makers' ),
			),
		),
		'later' => array(
			'title' => kls_t( 'Direncanakan', 'Planned' ),
			'items' => array(
				kls_t( 'Template promo dengan hitung mundur', 'Promotion template with a countdown' ),
				kls_t( 'Tutorial Elementor berbahasa Indonesia', 'Elementor tutorials in Indonesian' ),
			),
		),
	);
}
