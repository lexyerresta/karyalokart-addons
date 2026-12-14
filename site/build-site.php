<?php
/**
 * Builds addons.karyalokart.com: home, /widget/ and one demo page per widget.
 * Run with WP-CLI: wp eval-file /share/build-site.php
 * Safe to run again: pages are updated in place, photos are imported once.
 *
 * Demo content is example data and every demo page says so. Photos come from
 * /share/photos (see site/photos.json) with credits stored on each attachment.
 *
 * @package Karyalokart\AddonsSite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$share = '/share';

// ---------------------------------------------------------------- photos
require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';

$photos   = array();
$manifest = json_decode( (string) @file_get_contents( $share . '/photos.json' ), true ) ?: array();
foreach ( $manifest as $key => $p ) {
	$found = get_posts( array( 'post_type' => 'attachment', 'meta_key' => '_kls_photo_key', 'meta_value' => $key, 'fields' => 'ids', 'numberposts' => 1 ) );
	if ( $found ) {
		$id = $found[0];
	} else {
		$path = $share . '/photos/' . $p['file'];
		if ( ! is_readable( $path ) ) {
			WP_CLI::warning( "Photo missing: $path" );
			continue;
		}
		$tmp = wp_tempnam( $p['file'] );
		copy( $path, $tmp );
		$id = media_handle_sideload( array( 'name' => $p['file'], 'tmp_name' => $tmp ), 0, $p['caption'] );
		if ( is_wp_error( $id ) ) {
			WP_CLI::warning( $id->get_error_message() );
			continue;
		}
		update_post_meta( $id, '_kls_photo_key', $key );
	}
	wp_update_post( array( 'ID' => $id, 'post_excerpt' => $p['caption'], 'post_title' => $p['caption'] ) );
	update_post_meta( $id, '_wp_attachment_image_alt', $p['alt'] );
	update_post_meta( $id, '_kls_credit_name', $p['author'] );
	update_post_meta( $id, '_kls_credit_url', $p['author_url'] );
	$photos[ $key ] = (int) $id;
}

$img = function ( $key ) use ( $photos ) {
	if ( empty( $photos[ $key ] ) ) {
		return array( 'id' => '', 'url' => '' );
	}
	return array( 'id' => $photos[ $key ], 'url' => wp_get_attachment_url( $photos[ $key ] ) );
};

// ---------------------------------------------------------------- element helpers
$n  = 0;
$id = function () use ( &$n ) {
	$n++;
	return substr( md5( 'kls' . $n ), 0, 7 );
};
$w = function ( $type, $settings ) use ( $id ) {
	return array( 'id' => $id(), 'elType' => 'widget', 'widgetType' => $type, 'settings' => $settings, 'elements' => array() );
};
$box = function ( $class, $children, $settings = array() ) use ( $id ) {
	return array( 'id' => $id(), 'elType' => 'container', 'settings' => array_merge( array( 'css_classes' => $class, 'flex_direction' => 'column' ), $settings ), 'elements' => $children );
};
$inner = function ( $class, $children, $settings = array() ) use ( $box ) {
	return $box( $class, $children, array_merge( array( 'content_width' => 'full' ), $settings ) );
};
$sc   = function ( $code ) use ( $w ) {
	return $w( 'shortcode', array( 'shortcode' => $code ) );
};
$text = function ( $html ) use ( $w ) {
	return $w( 'text-editor', array( 'editor' => $html ) );
};
$link = function ( $path ) {
	return array( 'url' => home_url( $path ), 'is_external' => '', 'nofollow' => '' );
};

// ---------------------------------------------------------------- shared demo content
$tours = array(
	array(
		'_id' => 't1', 'image' => $img( 'rice' ), 'title' => 'Sawah dan pura di Ubud', 'location' => 'Ubud, Bali', 'duration' => '3 hari 2 malam',
		'description' => 'Jalan pagi di sawah Tegallalang, mandi di pura air Tirta Empul, malam di pasar seni Ubud.',
		'price_prefix' => 'Mulai', 'price' => '2.450.000', 'currency' => 'Rp', 'currency_place' => 'before', 'label' => 'Grup kecil',
		'cta_label' => 'Lihat itinerary', 'cta_link' => $link( '/widget/tour-itinerary/' ),
	),
	array(
		'_id' => 't2', 'image' => $img( 'cliff' ), 'title' => 'Satu hari di Nusa Penida', 'location' => 'Nusa Penida, Bali', 'duration' => '1 hari',
		'description' => 'Menyeberang pagi dari Sanur, melihat tebing Kelingking, lalu snorkeling sebelum kapal sore.',
		'price_prefix' => 'Mulai', 'price' => '1.150.000', 'original_price' => '1.350.000', 'currency' => 'Rp', 'currency_place' => 'before',
		'cta_label' => 'Lihat tanggal', 'cta_link' => $link( '/widget/departure-dates/' ),
	),
	array(
		'_id' => 't3', 'image' => $img( 'volcano' ), 'title' => 'Matahari terbit di Bromo', 'location' => 'Probolinggo, Jawa Timur', 'duration' => '2 hari 1 malam',
		'description' => 'Jip ke titik pandang sebelum subuh, lalu berjalan kaki ke bibir kawah.',
		'price_prefix' => 'Mulai', 'price' => '1.800.000', 'currency' => 'Rp', 'currency_place' => 'before',
		'cta_label' => 'Lihat tanggal', 'cta_link' => $link( '/widget/departure-dates/' ),
	),
	array(
		'_id' => 't4', 'image' => $img( 'temple' ), 'title' => 'Danau dan pura di Bedugul', 'location' => 'Tabanan, Bali', 'duration' => '1 hari',
		'description' => 'Pura di tepi danau, kebun raya, dan pasar buah di jalan pulang.',
		'price_prefix' => 'Mulai', 'price' => '750.000', 'currency' => 'Rp', 'currency_place' => 'before',
		'cta_label' => 'Lihat tanggal', 'cta_link' => $link( '/widget/departure-dates/' ),
	),
);
$card = function ( $tour, $extra = array() ) {
	return array_merge( array_diff_key( $tour, array( '_id' => 1 ) ), $extra );
};
$days = array(
	array( '_id' => 'd1', 'day_label' => 'Hari 1', 'day_title' => 'Tiba di Ubud', 'location' => 'Ubud', 'summary' => 'Jemput di bandara pukul 10.00, check-in pukul 14.00', 'description' => '<p>Sore hari jalan kaki di jalur Campuhan, makan malam di dekat pasar seni.</p>', 'image' => $img( 'rice' ) ),
	array( '_id' => 'd2', 'day_label' => 'Hari 2', 'day_title' => 'Sawah dan pura air', 'location' => 'Tegallalang, Tampaksiring', 'summary' => 'Berangkat 06.30, kembali sekitar 15.00', 'description' => '<p>Pagi di sawah Tegallalang sebelum ramai, lalu ke pura Tirta Empul. Sarung disediakan.</p>' ),
	array( '_id' => 'd3', 'day_label' => 'Hari 3', 'day_title' => 'Danau Bratan dan pulang', 'location' => 'Bedugul', 'summary' => 'Check-out 08.00, tiba di bandara sekitar 16.00', 'description' => '<p>Mampir di pura Ulun Danu Beratan, lalu diantar ke bandara.</p>', 'image' => $img( 'temple' ) ),
);

$demos = array(
	'tour-card'           => array(
		$inner( 'kls-split kls-split--top', array(
			$inner( 'kls-plain', array( $text( '<p class="kls-demo-label">Foto di atas</p>' ), $w( 'kla-tour-card', $card( $tours[0] ) ) ) ),
			$inner( 'kls-plain', array( $text( '<p class="kls-demo-label">Dengan harga coret dan label</p>' ), $w( 'kla-tour-card', $card( $tours[1], array( 'label' => 'Hemat 15%' ) ) ) ) ),
		) ),
		$text( '<p class="kls-demo-label">Foto di samping</p>' ),
		$w( 'kla-tour-card', $card( $tours[2], array( 'layout' => 'side' ) ) ),
	),
	'tour-grid'           => array( $w( 'kla-tour-grid', array( 'tours' => $tours, 'lead' => 'yes', 'equal_height' => 'yes', 'columns' => '3', 'columns_tablet' => '2', 'columns_mobile' => '1' ) ) ),
	'tour-itinerary'      => array(
		$text( '<p class="kls-demo-label">Linimasa</p>' ),
		$w( 'kla-tour-itinerary', array( 'presentation' => 'timeline', 'days' => $days ) ),
		$text( '<p class="kls-demo-label">Akordeon</p>' ),
		$w( 'kla-tour-itinerary', array( 'presentation' => 'accordion', 'open_first' => 'yes', 'days' => $days ) ),
	),
	'destination-gallery' => array( $w( 'kla-destination-gallery', array( 'images' => array_values( array_filter( array( $img( 'rice' ), $img( 'temple' ), $img( 'cliff' ), $img( 'volcano' ), $img( 'waterfall' ), $img( 'boat' ) ), static fn( $i ) => '' !== $i['id'] ) ), 'layout' => 'lead', 'link_to' => 'lightbox', 'show_captions' => 'yes' ) ) ),
	'trip-facts'          => array( $w( 'kla-trip-facts', array( 'heading' => 'Fakta perjalanan', 'facts' => array(
		array( '_id' => 'a1', 'label' => 'Durasi', 'value' => '3 hari 2 malam' ),
		array( '_id' => 'a2', 'label' => 'Ukuran grup', 'value' => 'Paling banyak 8 orang' ),
		array( '_id' => 'a3', 'label' => 'Tingkat kesulitan', 'value' => 'Ringan, jalan kaki 2 sampai 3 jam per hari' ),
		array( '_id' => 'a4', 'label' => 'Titik jemput', 'value' => 'Bandara Ngurah Rai atau hotel di Ubud' ),
		array( '_id' => 'a5', 'label' => 'Bahasa pemandu', 'value' => 'Indonesia, Inggris' ),
		array( '_id' => 'a6', 'label' => 'Usia minimum', 'value' => '' ),
	) ) ) ),
	'inclusions'          => array( $w( 'kla-inclusions', array(
		'included_heading' => 'Termasuk', 'included_items' => "Hotel 2 malam\nSarapan\nMobil ber-AC dan sopir\nPemandu lokal\nTiket masuk di itinerary",
		'excluded_heading' => 'Tidak termasuk', 'excluded_items' => "Tiket pesawat\nMakan siang dan makan malam\nTip pemandu dan sopir",
	) ) ),
	'best-time'           => array( $w( 'kla-best-time', array_merge(
		array( 'heading' => 'Waktu terbaik ke Bali', 'label_best' => 'Terbaik', 'label_good' => 'Baik', 'label_poor' => 'Tidak disarankan', 'note_1' => 'Puncak musim hujan', 'note_7' => 'Musim kemarau, tempat wisata ramai', 'note_12' => 'Hujan dan libur akhir tahun' ),
		array_combine( array_map( static fn( $m ) => 'month_' . $m, range( 1, 12 ) ), array( 'poor', 'poor', 'good', 'good', 'best', 'best', 'best', 'best', 'best', 'good', 'good', 'poor' ) )
	) ) ),
	'route-stops'         => array(
		$text( '<p class="kls-demo-label">Atas ke bawah</p>' ),
		$w( 'kla-route-stops', array( 'direction' => 'vertical', 'stops' => array(
			array( '_id' => 's1', 'name' => 'Bandara Ngurah Rai', 'note' => 'Penjemputan', 'leg' => '1 jam 15 menit dengan mobil' ),
			array( '_id' => 's2', 'name' => 'Ubud', 'note' => 'Menginap 2 malam', 'leg' => '30 menit, 12 km' ),
			array( '_id' => 's3', 'name' => 'Tegallalang', 'leg' => '1 jam 30 menit, 55 km' ),
			array( '_id' => 's4', 'name' => 'Danau Bratan', 'note' => 'Pura Ulun Danu Beratan' ),
		) ) ),
		$text( '<p class="kls-demo-label">Kiri ke kanan</p>' ),
		$w( 'kla-route-stops', array( 'direction' => 'horizontal', 'stops' => array(
			array( '_id' => 's5', 'name' => 'Sanur', 'leg' => '45 menit dengan kapal cepat' ),
			array( '_id' => 's6', 'name' => 'Pelabuhan Banjar Nyuh', 'leg' => '1 jam dengan mobil' ),
			array( '_id' => 's7', 'name' => 'Kelingking' ),
		) ) ),
	),
	'departure-dates'     => array( $w( 'kla-departure-dates', array(
		'heading' => 'Keberangkatan Sawah dan pura di Ubud', 'col_date' => 'Tanggal', 'col_price' => 'Harga', 'col_status' => 'Status', 'cta_label' => 'Tanya jadwal', 'hide_past' => 'yes',
		'departures' => array(
			array( '_id' => 'p0', 'start' => gmdate( 'Y-m-d', strtotime( '-10 days' ) ), 'end' => gmdate( 'Y-m-d', strtotime( '-8 days' ) ), 'price' => 'Rp 2.450.000', 'status' => 'Sudah lewat, tidak tampil' ),
			array( '_id' => 'p1', 'start' => gmdate( 'Y-m-d', strtotime( '+30 days' ) ), 'end' => gmdate( 'Y-m-d', strtotime( '+32 days' ) ), 'price' => 'Rp 2.450.000', 'status' => 'Tersedia', 'link' => $link( '/widget/whatsapp-cta/' ) ),
			array( '_id' => 'p2', 'start' => gmdate( 'Y-m-d', strtotime( '+44 days' ) ), 'end' => gmdate( 'Y-m-d', strtotime( '+46 days' ) ), 'price' => 'Rp 2.450.000', 'status' => 'Penuh', 'closed' => 'yes', 'link' => $link( '/widget/whatsapp-cta/' ) ),
			array( '_id' => 'p3', 'start' => gmdate( 'Y-m-d', strtotime( '+72 days' ) ), 'end' => gmdate( 'Y-m-d', strtotime( '+74 days' ) ), 'price' => 'Rp 2.650.000', 'status' => 'Tersedia, musim libur', 'link' => $link( '/widget/whatsapp-cta/' ) ),
		),
	) ) ),
	'packing-checklist'   => array( $w( 'kla-packing-checklist', array( 'heading' => 'Barang bawaan', 'reset_label' => 'Hapus semua centang', 'groups' => array(
		array( '_id' => 'g1', 'group' => 'Pakaian', 'items' => "Jaket hujan tipis\nSepatu untuk jalan kaki\nTopi\nSarung untuk masuk pura" ),
		array( '_id' => 'g2', 'group' => 'Lain-lain', 'items' => "Tabir surya\nBotol minum\nObat pribadi\nUang tunai pecahan kecil" ),
	) ) ) ),
	'pricing-table'       => array( $inner( 'kls-split kls-split--top', array(
		$w( 'kla-pricing-table', array( 'plan_name' => 'Gabung grup', 'description' => 'Berangkat bersama tamu lain di tanggal yang sudah ada.', 'price' => '2.450.000', 'currency' => 'Rp', 'period' => 'per orang', 'cta_label' => 'Lihat tanggal', 'cta_link' => $link( '/widget/departure-dates/' ),
			'features' => array( array( '_id' => 'f1', 'text' => 'Hotel dan sarapan', 'included' => 'yes' ), array( '_id' => 'f2', 'text' => 'Pemandu lokal', 'included' => 'yes' ), array( '_id' => 'f3', 'text' => 'Atur jadwal sendiri', 'included' => '' ) ) ) ),
		$w( 'kla-pricing-table', array( 'plan_name' => 'Privat', 'description' => 'Hanya rombonganmu, tanggal dan jam bebas.', 'price' => '3.900.000', 'currency' => 'Rp', 'period' => 'per orang, minimal 2', 'highlight' => 'yes', 'highlight_label' => 'Bisa atur jadwal', 'cta_label' => 'Tanya lewat WhatsApp', 'cta_link' => $link( '/widget/whatsapp-cta/' ), 'note' => 'Harga untuk 2 orang. Rombongan lebih besar, harga per orang turun.',
			'features' => array( array( '_id' => 'f4', 'text' => 'Hotel dan sarapan', 'included' => 'yes' ), array( '_id' => 'f5', 'text' => 'Pemandu lokal', 'included' => 'yes' ), array( '_id' => 'f6', 'text' => 'Atur jadwal sendiri', 'included' => 'yes' ) ) ) ),
	) ) ),
	'whatsapp-cta'        => array(
		$w( 'kla-whatsapp-cta', array( 'phone' => '62 899 9999 6698', 'message' => 'Halo Karyalokart, saya mau tanya soal Karyalokart Addons.', 'label' => 'Tanya Karyalokart lewat WhatsApp' ) ),
		$text( '<p class="kls-demo-caption">Tombol ini sungguhan: membuka chat WhatsApp ke Karyalokart.</p>' ),
	),
	'image-comparison'    => array( $w( 'kla-image-comparison', array( 'first_image' => $img( 'compare_bw' ), 'second_image' => $img( 'compare' ), 'first_label' => 'Hitam putih', 'second_label' => 'Warna', 'start' => array( 'unit' => '%', 'size' => 50 ) ) ) ),
	'faq-accordion'       => array( $w( 'kla-faq-accordion', array( 'open_first' => 'yes', 'exclusive' => 'yes', 'schema' => 'yes', 'items' => array(
		array( '_id' => 'q1', 'question' => 'Apakah butuh Elementor Pro?', 'answer' => '<p>Tidak. Keempat belas widget berjalan dengan Elementor versi gratis.</p>' ),
		array( '_id' => 'q2', 'question' => 'Tombol WhatsApp tidak muncul di halaman. Kenapa?', 'answer' => '<p>Tombol baru tampil setelah nomornya valid. Awali dengan kode negara dan buang angka 0 di depan nomor, misalnya 62 812 untuk nomor ponsel Indonesia. Di editor Elementor, widget menampilkan pesan tentang apa yang perlu diperbaiki.</p>' ),
		array( '_id' => 'q3', 'question' => 'Dari mana teks alternatif dan keterangan foto galeri?', 'answer' => '<p>Dari tiap foto di Media Library. Ubah fotonya di sana, galeri ikut berubah di semua halaman yang memakainya.</p>' ),
		array( '_id' => 'q4', 'question' => 'Bisakah Tour Grid mengambil tur dari post?', 'answer' => '<p>Belum di versi ini. Tur diketik langsung di widget.</p>' ),
	) ) ) ),
);

// ---------------------------------------------------------------- pages
// Attachment ids of the imported photos that a page's data uses, for the credits list.
$photos_in = function ( $data ) use ( $photos ) {
	$found = array();
	array_walk_recursive(
		$data,
		static function ( $value, $key ) use ( &$found, $photos ) {
			if ( 'id' === $key && is_int( $value ) && in_array( $value, $photos, true ) ) {
				$found[] = $value;
			}
		}
	);
	return array_values( array_unique( $found ) );
};

$save = function ( $slug, $title, $excerpt, $data, $parent = 0, $order = 0 ) use ( $photos_in ) {
	$existing = get_page_by_path( $parent ? get_post_field( 'post_name', $parent ) . '/' . $slug : $slug );
	$args     = array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => $title,
		'post_name'    => $slug,
		'post_excerpt' => $excerpt,
		'post_parent'  => $parent,
		'menu_order'   => $order,
		'post_content' => '',
	);
	if ( $existing ) {
		$args['ID'] = $existing->ID;
	}
	$page_id = wp_insert_post( $args );
	update_post_meta( $page_id, '_wp_page_template', 'elementor_header_footer' );
	update_post_meta( $page_id, '_elementor_edit_mode', 'builder' );
	update_post_meta( $page_id, '_elementor_template_type', 'wp-page' );
	update_post_meta( $page_id, '_elementor_version', ELEMENTOR_VERSION );
	update_post_meta( $page_id, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
	update_post_meta( $page_id, '_kls_photo_ids', $photos_in( $data ) );
	delete_post_meta( $page_id, '_elementor_css' );
	WP_CLI::log( "$slug: $page_id" );
	return $page_id;
};

$compare_hero = $w( 'kla-image-comparison', array( 'first_image' => $img( 'compare_dark' ), 'second_image' => $img( 'compare' ), 'first_label' => 'Gelap', 'second_label' => 'Cerah', 'start' => array( 'unit' => '%', 'size' => 50 ) ) );
$example = function ( $slug, $widgets, $size = '' ) use ( $inner, $sc ) {
	return $inner( 'kls-card' . ( $size ? ' kls-card--' . $size : '' ), array_merge( array( $sc( '[kls_card slug="' . $slug . '"]' ) ), $widgets ) );
};

$home = $save(
	'beranda',
	'Karyalokart Addons for Elementor',
	'14 widget Elementor gratis dan open source untuk situs travel dan usaha kecil: kartu tur, itinerary, tanggal keberangkatan, tabel harga, FAQ dan lainnya.',
	array(
		$box( 'kls-section kls-section--first', array( $sc( '[kls_hero]' ) ) ),
		$box( 'kls-section kls-highlight', array(
			$inner( 'kls-frame', array(
				$compare_hero,
				$text( '<p class="kls-frame-caption"><span><strong>Image Comparison</strong>, salah satu dari 14 widget. Geser garisnya dari gelap ke cerah.</span><span>Bisa pakai mouse, sentuhan, atau tombol panah.</span></p>' ),
			) ),
		) ),
		$box( 'kls-section kls-examples', array(
			$inner( 'kls-plain kls-section-head-wrap', array( $sc( '[kls_section_head id="contoh" title="Coba langsung di sini" lead="Kartu di bawah ini berisi widget aslinya, bukan gambar. Centang, buka tutup, klik tombolnya."]' ) ) ),
			$example( 'tour-card', array( $w( 'kla-tour-card', $card( $tours[0] ) ) ), 'tall' ),
			$example( 'best-time', array( $demos['best-time'][0] ), 'wide' ),
			$example( 'faq-accordion', array( $demos['faq-accordion'][0] ), 'wide' ),
			$example( 'packing-checklist', array( $w( 'kla-packing-checklist', array( 'heading' => '', 'reset_label' => 'Hapus semua centang', 'columns' => '1', 'groups' => array( array( '_id' => 'g9', 'group' => 'Pakaian', 'items' => "Jaket hujan tipis\nSepatu untuk jalan kaki\nSarung untuk masuk pura" ) ) ) ) ) ),
			$example( 'pricing-table', array( $w( 'kla-pricing-table', array( 'plan_name' => 'Privat', 'description' => 'Hanya rombonganmu, tanggal dan jam bebas.', 'price' => '3.900.000', 'currency' => 'Rp', 'period' => 'per orang', 'cta_label' => 'Lihat demo lengkap', 'cta_link' => $link( '/widget/pricing-table/' ),
				'features' => array( array( '_id' => 'f7', 'text' => 'Hotel dan sarapan', 'included' => 'yes' ), array( '_id' => 'f8', 'text' => 'Pemandu lokal', 'included' => 'yes' ), array( '_id' => 'f9', 'text' => 'Tiket pesawat', 'included' => '' ) ) ) ) ) ),
			$example( 'trip-facts', array( $w( 'kla-trip-facts', array( 'columns' => '2', 'facts' => array(
				array( '_id' => 'b1', 'label' => 'Durasi', 'value' => '3 hari 2 malam' ),
				array( '_id' => 'b2', 'label' => 'Ukuran grup', 'value' => 'Paling banyak 8 orang' ),
				array( '_id' => 'b3', 'label' => 'Tingkat kesulitan', 'value' => 'Ringan' ),
				array( '_id' => 'b4', 'label' => 'Bahasa pemandu', 'value' => 'Indonesia, Inggris' ),
			) ) ) ) ),
			$example( 'route-stops', array( $demos['route-stops'][3] ), 'wide' ),
			$example( 'whatsapp-cta', array( $demos['whatsapp-cta'][0], $demos['whatsapp-cta'][1] ) ),
		) ),
		$box( 'kls-section', array(
			$sc( '[kls_section_head id="widget" title="Semua widget" lead="Sepuluh untuk travel, empat untuk usaha apa pun. Tiap widget punya halaman sendiri berisi widget aslinya."]' ),
			$sc( '[kls_catalog]' ),
		) ),
		$box( 'kls-section kls-split', array(
			$sc( '[kls_scope]' ),
			$inner( 'kls-card kls-card--pad', array( $w( 'kla-inclusions', array(
				'included_heading' => 'Yang dikerjakan', 'included_items' => "Menambah kategori Karyalokart berisi 14 widget di panel Elementor\nMemberi tiap widget ikon sendiri di panel\nMengikuti font dan warna tema\nMematikan widget yang tidak dipakai beserta CSS dan JavaScript-nya\nBerjalan dengan Elementor versi gratis",
				'excluded_heading' => 'Yang tidak dikerjakan', 'excluded_items' => "Menerima pemesanan atau pembayaran\nMenyimpan data pengunjung\nMemanggil layanan luar atau menambah tracking\nMemuat font web atau memaksakan warna brand\nMengisi contoh tur, harga, rating atau ulasan sendiri",
			) ) ) ),
		) ),
		$box( 'kls-section', array(
			$sc( '[kls_section_head id="cara-pasang" title="Cara pasang" lead="Empat langkah, sekitar dua menit."]' ),
			$sc( '[kls_install]' ),
		) ),
		$box( 'kls-section kls-section--last', array(
			$sc( '[kls_section_head id="changelog" title="Changelog"]' ),
			$sc( '[kls_changelog]' ),
		) ),
	)
);

$index = $save( 'widget', 'Semua widget', 'Daftar 14 widget Karyalokart Addons, masing-masing dengan halaman demo berisi widget aslinya.', array( $box( 'kls-section kls-section--first kls-section--last', array( $sc( '[kls_widget_index]' ) ) ) ) );

$order = 0;
foreach ( kls_widgets() as $slug => $info ) {
	$order++;
	$save(
		$slug,
		$info['name'],
		$info['lead'],
		array(
			$box( 'kls-section kls-section--first kls-section--last kls-docs', array(
				$sc( '[kls_sidebar]' ),
				$inner( 'kls-plain kls-docs-main', array(
					$sc( '[kls_demo_head]' ),
					$inner( 'kls-preview', $demos[ $slug ] ),
					$sc( '[kls_demo_info]' ),
				) ),
			) ),
		),
		$index,
		$order
	);
}

update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $home );
update_option( 'elementor_disable_color_schemes', 'yes' );
update_option( 'elementor_disable_typography_schemes', 'yes' );
\Elementor\Plugin::$instance->files_manager->clear_cache();
WP_CLI::success( 'Site built.' );
