<?php
/**
 * Builds addons.karyalokart.com in Indonesian (/, /widget/<slug>/) and English (/en/, /en/widgets/<slug>/):
 * home, widget index and one demo page per widget.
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
// Paths are written in their Indonesian form; kls_url() maps them to /en/widgets/... while English pages are built.
$link = function ( $path ) {
	return array( 'url' => kls_url( $path ), 'is_external' => '', 'nofollow' => '' );
};

// ---------------------------------------------------------------- saving pages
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
	$existing = get_page_by_path( $parent ? get_page_uri( $parent ) . '/' . $slug : $slug );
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
	WP_CLI::log( get_page_uri( $page_id ) . ": $page_id" );
	return $page_id;
};

$home_ids = array();
foreach ( array( 'id', 'en' ) as $lang ) {
	$GLOBALS['kls_lang'] = $lang;
	$t     = static fn( $id, $en ) => 'en' === $lang ? $en : $id;
	// Counts come from kls_widgets(), so a new widget updates every number on the pages.
	$all   = kls_count();
	$kli   = static fn( $name ) => array( 'value' => 'kli kli-' . $name, 'library' => 'karyalokart' );
	$icons = class_exists( '\Karyalokart\Addons\Elementor\IconLibrary' ) ? count( \Karyalokart\Addons\Elementor\IconLibrary::svgs() ) : 0;
	$price = static fn( $idr ) => 'en' === $lang ? str_replace( '.', ',', $idr ) : $idr;

	// ------------------------------------------------------------ shared demo content
	$tours = array(
		array(
			'_id' => 't1', 'image' => $img( 'rice' ), 'title' => $t( 'Sawah dan pura di Ubud', 'Rice fields and temples in Ubud' ), 'location' => 'Ubud, Bali', 'duration' => $t( '3 hari 2 malam', '3 days, 2 nights' ),
			'description' => $t( 'Jalan pagi di sawah Tegallalang, mandi di pura air Tirta Empul, malam di pasar seni Ubud.', 'A morning walk in the Tegallalang rice fields, a dip at the Tirta Empul water temple, an evening at the Ubud art market.' ),
			'price_prefix' => $t( 'Mulai', 'From' ), 'price' => $price( '2.450.000' ), 'currency' => 'Rp', 'currency_place' => 'before', 'label' => $t( 'Grup kecil', 'Small group' ),
			'cta_label' => $t( 'Lihat itinerary', 'See itinerary' ), 'cta_link' => $link( '/widget/tour-itinerary/' ),
		),
		array(
			'_id' => 't2', 'image' => $img( 'cliff' ), 'title' => $t( 'Satu hari di Nusa Penida', 'A day on Nusa Penida' ), 'location' => 'Nusa Penida, Bali', 'duration' => $t( '1 hari', '1 day' ),
			'description' => $t( 'Menyeberang pagi dari Sanur, melihat tebing Kelingking, lalu snorkeling sebelum kapal sore.', 'An early crossing from Sanur, the Kelingking cliffs, then snorkelling before the afternoon boat.' ),
			'price_prefix' => $t( 'Mulai', 'From' ), 'price' => $price( '1.150.000' ), 'original_price' => $price( '1.350.000' ), 'currency' => 'Rp', 'currency_place' => 'before',
			'cta_label' => $t( 'Lihat tanggal', 'See dates' ), 'cta_link' => $link( '/widget/departure-dates/' ),
		),
		array(
			'_id' => 't3', 'image' => $img( 'volcano' ), 'title' => $t( 'Matahari terbit di Bromo', 'Sunrise at Bromo' ), 'location' => $t( 'Probolinggo, Jawa Timur', 'Probolinggo, East Java' ), 'duration' => $t( '2 hari 1 malam', '2 days, 1 night' ),
			'description' => $t( 'Jip ke titik pandang sebelum subuh, lalu berjalan kaki ke bibir kawah.', 'A jeep to the viewpoint before dawn, then a walk to the crater rim.' ),
			'price_prefix' => $t( 'Mulai', 'From' ), 'price' => $price( '1.800.000' ), 'currency' => 'Rp', 'currency_place' => 'before',
			'cta_label' => $t( 'Lihat tanggal', 'See dates' ), 'cta_link' => $link( '/widget/departure-dates/' ),
		),
		array(
			'_id' => 't4', 'image' => $img( 'temple' ), 'title' => $t( 'Danau dan pura di Bedugul', 'Lake and temple in Bedugul' ), 'location' => 'Tabanan, Bali', 'duration' => $t( '1 hari', '1 day' ),
			'description' => $t( 'Pura di tepi danau, kebun raya, dan pasar buah di jalan pulang.', 'A lakeside temple, the botanic garden, and a fruit market on the way back.' ),
			'price_prefix' => $t( 'Mulai', 'From' ), 'price' => $price( '750.000' ), 'currency' => 'Rp', 'currency_place' => 'before',
			'cta_label' => $t( 'Lihat tanggal', 'See dates' ), 'cta_link' => $link( '/widget/departure-dates/' ),
		),
	);
	$card = function ( $tour, $extra = array() ) {
		return array_merge( array_diff_key( $tour, array( '_id' => 1 ) ), $extra );
	};
	$days = array(
		array( '_id' => 'd1', 'day_label' => $t( 'Hari 1', 'Day 1' ), 'day_title' => $t( 'Tiba di Ubud', 'Arrive in Ubud' ), 'location' => 'Ubud', 'summary' => $t( 'Jemput di bandara pukul 10.00, check-in pukul 14.00', 'Airport pickup at 10:00, check-in at 14:00' ), 'description' => $t( '<p>Sore hari jalan kaki di jalur Campuhan, makan malam di dekat pasar seni.</p>', '<p>An afternoon walk on the Campuhan ridge, dinner near the art market.</p>' ), 'image' => $img( 'rice' ) ),
		array( '_id' => 'd2', 'day_label' => $t( 'Hari 2', 'Day 2' ), 'day_title' => $t( 'Sawah dan pura air', 'Rice fields and a water temple' ), 'location' => 'Tegallalang, Tampaksiring', 'summary' => $t( 'Berangkat 06.30, kembali sekitar 15.00', 'Leave at 06:30, back around 15:00' ), 'description' => $t( '<p>Pagi di sawah Tegallalang sebelum ramai, lalu ke pura Tirta Empul. Sarung disediakan.</p>', '<p>Tegallalang before the crowds, then the Tirta Empul temple. Sarongs provided.</p>' ) ),
		array( '_id' => 'd3', 'day_label' => $t( 'Hari 3', 'Day 3' ), 'day_title' => $t( 'Danau Bratan dan pulang', 'Lake Bratan and home' ), 'location' => 'Bedugul', 'summary' => $t( 'Check-out 08.00, tiba di bandara sekitar 16.00', 'Check-out at 08:00, at the airport around 16:00' ), 'description' => $t( '<p>Mampir di pura Ulun Danu Beratan, lalu diantar ke bandara.</p>', '<p>A stop at Ulun Danu Beratan temple, then a drive to the airport.</p>' ), 'image' => $img( 'temple' ) ),
	);
	$demo_label = static fn( $id_text, $en_text ) => $text( '<p class="kls-demo-label">' . $t( $id_text, $en_text ) . '</p>' );

	$demos = array(
		'tour-card'           => array(
			$inner( 'kls-split kls-split--top', array(
				$inner( 'kls-plain', array( $demo_label( 'Foto di atas', 'Photo on top' ), $w( 'kla-tour-card', $card( $tours[0] ) ) ) ),
				$inner( 'kls-plain', array( $demo_label( 'Dengan harga coret dan label', 'With a struck-through price and a label' ), $w( 'kla-tour-card', $card( $tours[1], array( 'label' => $t( 'Hemat 15%', 'Save 15%' ) ) ) ) ) ),
			) ),
			$demo_label( 'Foto di samping', 'Photo at the side' ),
			$w( 'kla-tour-card', $card( $tours[2], array( 'layout' => 'side' ) ) ),
		),
		'tour-grid'           => array( $w( 'kla-tour-grid', array( 'tours' => $tours, 'lead' => 'yes', 'equal_height' => 'yes', 'columns' => '3', 'columns_tablet' => '2', 'columns_mobile' => '1' ) ) ),
		'tour-itinerary'      => array(
			$demo_label( 'Linimasa', 'Timeline' ),
			$w( 'kla-tour-itinerary', array( 'presentation' => 'timeline', 'days' => $days ) ),
			$demo_label( 'Akordeon', 'Accordion' ),
			$w( 'kla-tour-itinerary', array( 'presentation' => 'accordion', 'open_first' => 'yes', 'days' => $days ) ),
		),
		'destination-gallery' => array( $w( 'kla-destination-gallery', array( 'images' => array_values( array_filter( array( $img( 'rice' ), $img( 'temple' ), $img( 'cliff' ), $img( 'volcano' ), $img( 'waterfall' ), $img( 'boat' ) ), static fn( $i ) => '' !== $i['id'] ) ), 'layout' => 'lead', 'link_to' => 'lightbox', 'show_captions' => 'yes' ) ) ),
		'trip-facts'          => array( $w( 'kla-trip-facts', array( 'heading' => $t( 'Fakta perjalanan', 'Trip facts' ), 'facts' => array(
			array( '_id' => 'a1', 'label' => $t( 'Durasi', 'Duration' ), 'value' => $t( '3 hari 2 malam', '3 days, 2 nights' ) ),
			array( '_id' => 'a2', 'label' => $t( 'Ukuran grup', 'Group size' ), 'value' => $t( 'Paling banyak 8 orang', 'Up to 8 people' ) ),
			array( '_id' => 'a3', 'label' => $t( 'Tingkat kesulitan', 'Difficulty' ), 'value' => $t( 'Ringan, jalan kaki 2 sampai 3 jam per hari', 'Easy, 2 to 3 hours of walking a day' ) ),
			array( '_id' => 'a4', 'label' => $t( 'Titik jemput', 'Pickup' ), 'value' => $t( 'Bandara Ngurah Rai atau hotel di Ubud', 'Ngurah Rai airport or a hotel in Ubud' ) ),
			array( '_id' => 'a5', 'label' => $t( 'Bahasa pemandu', 'Guide language' ), 'value' => $t( 'Indonesia, Inggris', 'Indonesian, English' ) ),
			array( '_id' => 'a6', 'label' => $t( 'Usia minimum', 'Minimum age' ), 'value' => '' ),
		) ) ) ),
		'inclusions'          => array( $w( 'kla-inclusions', array(
			'included_heading' => $t( 'Termasuk', 'Included' ),
			'included_items'   => $t( "Hotel 2 malam\nSarapan\nMobil ber-AC dan sopir\nPemandu lokal\nTiket masuk di itinerary", "2 hotel nights\nBreakfast\nAir-conditioned car and driver\nLocal guide\nEntry tickets on the itinerary" ),
			'excluded_heading' => $t( 'Tidak termasuk', 'Not included' ),
			'excluded_items'   => $t( "Tiket pesawat\nMakan siang dan makan malam\nTip pemandu dan sopir", "Flights\nLunch and dinner\nTips for the guide and driver" ),
		) ) ),
		'best-time'           => array( $w( 'kla-best-time', array_merge(
			array( 'heading' => $t( 'Waktu terbaik ke Bali', 'Best time to visit Bali' ), 'label_best' => $t( 'Terbaik', 'Best' ), 'label_good' => $t( 'Baik', 'Good' ), 'label_poor' => $t( 'Tidak disarankan', 'Not recommended' ), 'note_1' => $t( 'Puncak musim hujan', 'Peak of the rainy season' ), 'note_7' => $t( 'Musim kemarau, tempat wisata ramai', 'Dry season, busy sights' ), 'note_12' => $t( 'Hujan dan libur akhir tahun', 'Rain and year-end holidays' ) ),
			array_combine( array_map( static fn( $m ) => 'month_' . $m, range( 1, 12 ) ), array( 'poor', 'poor', 'good', 'good', 'best', 'best', 'best', 'best', 'best', 'good', 'good', 'poor' ) )
		) ) ),
		'route-stops'         => array(
			$demo_label( 'Atas ke bawah', 'Top to bottom' ),
			$w( 'kla-route-stops', array( 'direction' => 'vertical', 'stops' => array(
				array( '_id' => 's1', 'name' => $t( 'Bandara Ngurah Rai', 'Ngurah Rai airport' ), 'note' => $t( 'Penjemputan', 'Pickup' ), 'leg' => $t( '1 jam 15 menit dengan mobil', '1 hr 15 min by car' ) ),
				array( '_id' => 's2', 'name' => 'Ubud', 'note' => $t( 'Menginap 2 malam', '2 nights' ), 'leg' => $t( '30 menit, 12 km', '30 min, 12 km' ) ),
				array( '_id' => 's3', 'name' => 'Tegallalang', 'leg' => $t( '1 jam 30 menit, 55 km', '1 hr 30 min, 55 km' ) ),
				array( '_id' => 's4', 'name' => $t( 'Danau Bratan', 'Lake Bratan' ), 'note' => $t( 'Pura Ulun Danu Beratan', 'Ulun Danu Beratan temple' ) ),
			) ) ),
			$demo_label( 'Kiri ke kanan', 'Left to right' ),
			$w( 'kla-route-stops', array( 'direction' => 'horizontal', 'stops' => array(
				array( '_id' => 's5', 'name' => 'Sanur', 'leg' => $t( '45 menit dengan kapal cepat', '45 min by fast boat' ) ),
				array( '_id' => 's6', 'name' => $t( 'Pelabuhan Banjar Nyuh', 'Banjar Nyuh harbour' ), 'leg' => $t( '1 jam dengan mobil', '1 hr by car' ) ),
				array( '_id' => 's7', 'name' => 'Kelingking' ),
			) ) ),
		),
		'departure-dates'     => array( $w( 'kla-departure-dates', array(
			'heading' => $t( 'Keberangkatan Sawah dan pura di Ubud', 'Departures: Rice fields and temples in Ubud' ), 'col_date' => $t( 'Tanggal', 'Dates' ), 'col_price' => $t( 'Harga', 'Price' ), 'col_status' => 'Status', 'cta_label' => $t( 'Tanya jadwal', 'Ask about this date' ), 'hide_past' => 'yes',
			'departures' => array(
				array( '_id' => 'p0', 'start' => gmdate( 'Y-m-d', strtotime( '-10 days' ) ), 'end' => gmdate( 'Y-m-d', strtotime( '-8 days' ) ), 'price' => 'Rp ' . $price( '2.450.000' ), 'status' => $t( 'Sudah lewat, tidak tampil', 'Past, not shown' ) ),
				array( '_id' => 'p1', 'start' => gmdate( 'Y-m-d', strtotime( '+30 days' ) ), 'end' => gmdate( 'Y-m-d', strtotime( '+32 days' ) ), 'price' => 'Rp ' . $price( '2.450.000' ), 'status' => $t( 'Tersedia', 'Available' ), 'link' => $link( '/widget/whatsapp-cta/' ) ),
				array( '_id' => 'p2', 'start' => gmdate( 'Y-m-d', strtotime( '+44 days' ) ), 'end' => gmdate( 'Y-m-d', strtotime( '+46 days' ) ), 'price' => 'Rp ' . $price( '2.450.000' ), 'status' => $t( 'Penuh', 'Full' ), 'closed' => 'yes', 'link' => $link( '/widget/whatsapp-cta/' ) ),
				array( '_id' => 'p3', 'start' => gmdate( 'Y-m-d', strtotime( '+72 days' ) ), 'end' => gmdate( 'Y-m-d', strtotime( '+74 days' ) ), 'price' => 'Rp ' . $price( '2.650.000' ), 'status' => $t( 'Tersedia, musim libur', 'Available, holiday season' ), 'link' => $link( '/widget/whatsapp-cta/' ) ),
			),
		) ) ),
		'packing-checklist'   => array( $w( 'kla-packing-checklist', array( 'heading' => $t( 'Barang bawaan', 'What to pack' ), 'reset_label' => $t( 'Hapus semua centang', 'Clear all ticks' ), 'groups' => array(
			array( '_id' => 'g1', 'group' => $t( 'Pakaian', 'Clothing' ), 'items' => $t( "Jaket hujan tipis\nSepatu untuk jalan kaki\nTopi\nSarung untuk masuk pura", "Light rain jacket\nWalking shoes\nHat\nSarong for temple visits" ) ),
			array( '_id' => 'g2', 'group' => $t( 'Lain-lain', 'Other' ), 'items' => $t( "Tabir surya\nBotol minum\nObat pribadi\nUang tunai pecahan kecil", "Sunscreen\nWater bottle\nPersonal medicine\nSmall cash notes" ) ),
		) ) ) ),
		'pricing-table'       => array( $inner( 'kls-split kls-split--top', array(
			$w( 'kla-pricing-table', array( 'plan_name' => $t( 'Gabung grup', 'Join a group' ), 'description' => $t( 'Berangkat bersama tamu lain di tanggal yang sudah ada.', 'Travel with other guests on a set date.' ), 'price' => $price( '2.450.000' ), 'currency' => 'Rp', 'period' => $t( 'per orang', 'per person' ), 'cta_label' => $t( 'Lihat tanggal', 'See dates' ), 'cta_link' => $link( '/widget/departure-dates/' ),
				'features' => array( array( '_id' => 'f1', 'text' => $t( 'Hotel dan sarapan', 'Hotel and breakfast' ), 'included' => 'yes' ), array( '_id' => 'f2', 'text' => $t( 'Pemandu lokal', 'Local guide' ), 'included' => 'yes' ), array( '_id' => 'f3', 'text' => $t( 'Atur jadwal sendiri', 'Choose your own schedule' ), 'included' => '' ) ) ) ),
			$w( 'kla-pricing-table', array( 'plan_name' => $t( 'Privat', 'Private' ), 'description' => $t( 'Hanya rombonganmu, tanggal dan jam bebas.', 'Just your group, any date and time.' ), 'price' => $price( '3.900.000' ), 'currency' => 'Rp', 'period' => $t( 'per orang, minimal 2', 'per person, minimum 2' ), 'highlight' => 'yes', 'highlight_label' => $t( 'Bisa atur jadwal', 'Flexible dates' ), 'cta_label' => $t( 'Tanya lewat WhatsApp', 'Ask on WhatsApp' ), 'cta_link' => $link( '/widget/whatsapp-cta/' ), 'note' => $t( 'Harga untuk 2 orang. Rombongan lebih besar, harga per orang turun.', 'Price for 2 people. Larger groups pay less per person.' ),
				'features' => array( array( '_id' => 'f4', 'text' => $t( 'Hotel dan sarapan', 'Hotel and breakfast' ), 'included' => 'yes' ), array( '_id' => 'f5', 'text' => $t( 'Pemandu lokal', 'Local guide' ), 'included' => 'yes' ), array( '_id' => 'f6', 'text' => $t( 'Atur jadwal sendiri', 'Choose your own schedule' ), 'included' => 'yes' ) ) ) ),
		) ) ),
		'whatsapp-cta'        => array(
			$w( 'kla-whatsapp-cta', array( 'phone' => '62 899 9999 6698', 'message' => $t( 'Halo Karyalokart, saya mau tanya soal Karyalokart Addons.', 'Hi Karyalokart, I have a question about Karyalokart Addons.' ), 'label' => $t( 'Tanya Karyalokart lewat WhatsApp', 'Ask Karyalokart on WhatsApp' ) ) ),
			$text( '<p class="kls-demo-caption">' . $t( 'Tombol ini sungguhan: membuka chat WhatsApp ke Karyalokart.', 'This button is real: it opens a WhatsApp chat with Karyalokart.' ) . '</p>' ),
		),
		'image-comparison'    => array( $w( 'kla-image-comparison', array( 'first_image' => $img( 'compare_bw' ), 'second_image' => $img( 'compare' ), 'first_label' => $t( 'Hitam putih', 'Black and white' ), 'second_label' => $t( 'Warna', 'Colour' ), 'start' => array( 'unit' => '%', 'size' => 50 ) ) ) ),
		'faq-accordion'       => array( $w( 'kla-faq-accordion', array( 'open_first' => 'yes', 'exclusive' => 'yes', 'schema' => 'yes', 'items' => array(
			array( '_id' => 'q1', 'question' => $t( 'Apakah butuh Elementor Pro?', 'Do I need Elementor Pro?' ), 'answer' => $t( '<p>Tidak. Semua widget berjalan dengan Elementor versi gratis.</p>', '<p>No. Every widget runs on the free version of Elementor.</p>' ) ),
			array( '_id' => 'q2', 'question' => $t( 'Tombol WhatsApp tidak muncul di halaman. Kenapa?', 'The WhatsApp button does not show on the page. Why?' ), 'answer' => $t( '<p>Tombol baru tampil setelah nomornya valid. Awali dengan kode negara dan buang angka 0 di depan nomor, misalnya 62 812 untuk nomor ponsel Indonesia. Di editor Elementor, widget menampilkan pesan tentang apa yang perlu diperbaiki.</p>', '<p>The button only shows once the number is valid. Start with the country code and drop the leading 0, for example 62 812 for an Indonesian mobile number. In the Elementor editor, the widget shows a message about what to fix.</p>' ) ),
			array( '_id' => 'q3', 'question' => $t( 'Dari mana teks alternatif dan keterangan foto galeri?', 'Where do the gallery alt text and captions come from?' ), 'answer' => $t( '<p>Dari tiap foto di Media Library. Ubah fotonya di sana, galeri ikut berubah di semua halaman yang memakainya.</p>', '<p>From each photo in the Media Library. Change them there and the gallery updates on every page that uses it.</p>' ) ),
			array( '_id' => 'q4', 'question' => $t( 'Bisakah Tour Grid mengambil tur dari post?', 'Can Tour Grid pull tours from posts?' ), 'answer' => $t( '<p>Belum di versi ini. Tur diketik langsung di widget.</p>', '<p>Not in this version. Tours are typed straight into the widget.</p>' ) ),
		) ) ) ),
		'testimonials'        => array(
			$w( 'kla-testimonials', array( 'columns' => '3', 'columns_tablet' => '1', 'items' => array(
				array( '_id' => 'r1', 'quote' => $t( 'Jemputannya tepat waktu dan pemandunya sabar menjawab pertanyaan anak-anak.', 'Pickup was on time and the guide patiently answered every question from the kids.' ), 'name' => 'Rina', 'detail' => $t( 'Contoh ulasan, trip Bromo', 'Sample review, Bromo trip' ), 'rating' => '5' ),
				array( '_id' => 'r2', 'quote' => $t( 'Itinerary-nya jelas dari awal, jadi kami tahu harus bawa apa saja.', 'The itinerary was clear from the start, so we knew what to pack.' ), 'name' => 'Budi', 'detail' => $t( 'Contoh ulasan, tur Ubud', 'Sample review, Ubud tour' ), 'rating' => '4' ),
				array( '_id' => 'r3', 'quote' => $t( 'Harga di halaman sama dengan yang ditagih. Tidak ada biaya tambahan.', 'The price on the page was the price we paid. No extra fees.' ), 'name' => 'Sari', 'detail' => $t( 'Contoh ulasan tanpa rating', 'Sample review without a rating' ) ),
			) ) ),
			$text( '<p class="kls-demo-caption">' . $t( 'Isi di atas hanya contoh. Di situsmu, pakai ulasan asli dari pelanggan dengan izin mereka.', 'The content above is sample text. On your site, use real customer reviews with their permission.' ) . '</p>' ),
		),
		'countdown'           => array(
			$w( 'kla-countdown', array( 'end' => '2027-01-01 00:00', 'label' => $t( 'Menuju tahun baru 2027', 'Until New Year 2027' ), 'end_message' => $t( 'Selamat tahun baru 2027!', 'Happy New Year 2027!' ), 'date_label' => $t( 'Berakhir', 'Ends' ), 'unit_d' => $t( 'Hari', 'Days' ), 'unit_h' => $t( 'Jam', 'Hours' ), 'unit_m' => $t( 'Menit', 'Minutes' ), 'unit_s' => $t( 'Detik', 'Seconds' ) ) ),
		),
		'team-cards'          => array(
			$w( 'kla-team-cards', array( 'photo_shape' => 'circle', 'columns' => '3', 'columns_tablet' => '2', 'items' => array(
				array( '_id' => 'm1', 'photo' => $img( 'volcano' ), 'name' => 'Wayan', 'role' => $t( 'Pemandu gunung (contoh)', 'Mountain guide (sample)' ), 'bio' => $t( 'Memandu pendakian sunrise sejak 2015. Bahasa Indonesia dan Inggris.', 'Has led sunrise hikes since 2015. Indonesian and English.' ) ),
				array( '_id' => 'm2', 'photo' => $img( 'boat' ), 'name' => 'Sari', 'role' => $t( 'Pemandu snorkeling (contoh)', 'Snorkelling guide (sample)' ), 'bio' => $t( 'Hafal titik karang yang aman untuk pemula.', 'Knows the reef spots that are safe for beginners.' ) ),
				array( '_id' => 'm3', 'photo' => $img( 'rice' ), 'name' => 'Budi', 'role' => $t( 'Sopir dan penjemput (contoh)', 'Driver and pickup (sample)' ), 'bio' => $t( 'Menjemput dari bandara dan hotel di sekitar Ubud.', 'Picks up from the airport and hotels around Ubud.' ) ),
			) ) ),
			$text( '<p class="kls-demo-caption">' . $t( 'Nama dan peran di atas hanya contoh; fotonya pemandangan, ganti dengan foto timmu.', 'The names and roles above are samples; the photos are landscapes, swap in your own team photos.' ) . '</p>' ),
		),
		'process-steps'       => array(
			$w( 'kla-process-steps', array( 'marker_bg' => '#fff7bf', 'items' => array(
				array( '_id' => 'p1', 'title' => $t( 'Unduh ZIP-nya', 'Download the ZIP' ), 'text' => $t( 'Gratis, tanpa akun dan tanpa license key.', 'Free, no account and no licence key.' ), 'icon' => $kli( 'gift' ) ),
				array( '_id' => 'p2', 'title' => $t( 'Unggah di WordPress', 'Upload it to WordPress' ), 'text' => $t( 'Plugin > Tambahkan Plugin > Unggah Plugin, lalu aktifkan.', 'Plugins > Add Plugin > Upload Plugin, then activate.' ), 'icon' => $kli( 'check-circle' ) ),
				array( '_id' => 'p3', 'title' => $t( 'Seret widgetnya', 'Drag a widget in' ), 'text' => $t( 'Cari Karyalokart di panel Elementor.', 'Search for Karyalokart in the Elementor panel.' ), 'icon' => $kli( 'sparkle' ) ),
			) ) ),
		),
		'opening-hours'       => array(
			$w( 'kla-opening-hours', array_merge(
				array( 'day_1_open' => '08:00', 'day_1_close' => '17:00', 'day_2_open' => '08:00', 'day_2_close' => '17:00', 'day_3_open' => '08:00', 'day_3_close' => '17:00', 'day_4_open' => '08:00', 'day_4_close' => '17:00', 'day_5_open' => '08:00', 'day_5_close' => '16:00', 'day_6_open' => '09:00', 'day_6_close' => '14:00', 'day_0_closed' => 'yes' ),
				array( 'open_text' => $t( 'Buka sekarang', 'Open now' ), 'closed_now_text' => $t( 'Sedang tutup', 'Closed now' ), 'closed_text' => $t( 'Tutup', 'Closed' ), 'note' => $t( 'Hari libur nasional bisa berbeda.', 'Public holidays may differ.' ) )
			) ),
			$text( '<p class="kls-demo-caption">' . $t( 'Contoh jam buka, bukan jam operasional Karyalokart. Status buka dihitung di zona waktu situs ini.', 'Sample hours, not Karyalokart\'s own. The open status uses this site\'s time zone.' ) . '</p>' ),
		),
		'feature-grid'        => array(
			$w( 'kla-feature-grid', array( 'icon_bg' => '#fff7bf', 'items' => array(
				array( '_id' => 'g1', 'icon' => $kli( 'bolt' ), 'title' => $t( 'Cukup Elementor gratis', 'Free Elementor is enough' ), 'text' => $t( 'Semua widget dan ikon jalan tanpa Elementor Pro.', 'Every widget and icon works without Elementor Pro.' ) ),
				array( '_id' => 'g2', 'icon' => $kli( 'leaf' ), 'title' => $t( 'Dimuat seperlunya', 'Loads only what is used' ), 'text' => $t( 'CSS dan JavaScript tiap widget hanya dimuat di halaman yang memakainya.', 'Each widget\'s CSS and JavaScript load only on pages that use it.' ) ),
				array( '_id' => 'g3', 'icon' => $kli( 'shield-check' ), 'title' => $t( 'Tanpa layanan luar', 'No outside services' ), 'text' => $t( 'Tidak memanggil server lain dan tidak menambah tracking.', 'Calls no other servers and adds no tracking.' ) ),
				array( '_id' => 'g4', 'icon' => $kli( 'sparkle' ), 'title' => $t( 'Ikut gaya temamu', 'Follows your theme' ), 'text' => $t( 'Font dan warna diambil dari tema dan Global Elementor.', 'Fonts and colours come from your theme and Elementor Globals.' ) ),
				array( '_id' => 'g5', 'icon' => $kli( 'heart' ), 'title' => $t( 'Gratis dan open source', 'Free and open source' ), 'text' => $t( 'Lisensi GPL-2.0-or-later, kodenya ada di GitHub.', 'GPL-2.0-or-later, with the code on GitHub.' ) ),
				array( '_id' => 'g6', 'icon' => $kli( 'image' ), 'title' => sprintf( $t( '%d ikon siap pakai', '%d ready-made icons' ), $icons ), 'text' => $t( 'Travel, bisnis, kuliner, properti, kesehatan dan lainnya, langsung di pemilih ikon Elementor.', 'Travel, business, food, property, health and more, right in the Elementor icon picker.' ) ),
			) ) ),
		),
	);

	// ------------------------------------------------------------ home
	$compare_hero = $w( 'kla-image-comparison', array( 'first_image' => $img( 'compare_dark' ), 'second_image' => $img( 'compare' ), 'first_label' => $t( 'Gelap', 'Dark' ), 'second_label' => $t( 'Cerah', 'Bright' ), 'start' => array( 'unit' => '%', 'size' => 50 ) ) );
	$example      = function ( $slug, $widgets, $size = '' ) use ( $inner, $sc ) {
		return $inner( 'kls-card' . ( $size ? ' kls-card--' . $size : '' ), array_merge( array( $sc( '[kls_card slug="' . $slug . '"]' ) ), $widgets ) );
	};
	$head         = static fn( $anchor, $title, $lead = '' ) => '[kls_section_head id="' . $anchor . '" title="' . esc_attr( $title ) . '"' . ( $lead ? ' lead="' . esc_attr( $lead ) . '"' : '' ) . ']';

	$home = $save(
		$t( 'beranda', 'en' ),
		'Karyalokart Addons for Elementor',
		sprintf( $t( '%d widget Elementor gratis dan open source untuk situs travel dan usaha kecil: kartu tur, itinerary, tanggal keberangkatan, tabel harga, FAQ dan lainnya.', '%d free, open-source Elementor widgets for travel and small-business sites: tour cards, itineraries, departure dates, pricing tables, FAQs and more.' ), $all ),
		array(
			$box( 'kls-section kls-section--first', array( $sc( '[kls_hero]' ) ) ),
			$box( 'kls-section kls-highlight', array(
				$inner( 'kls-frame', array(
					$compare_hero,
					$text( '<p class="kls-frame-caption"><span>' . sprintf( $t( '<strong>Image Comparison</strong>, salah satu dari %d widget. Geser garisnya dari gelap ke cerah.', '<strong>Image Comparison</strong>, one of the %d widgets. Drag the line from dark to bright.' ), $all ) . '</span><span>' . $t( 'Bisa pakai mouse, sentuhan, atau tombol panah.', 'Works with a mouse, touch, or the arrow keys.' ) . '</span></p>' ),
				) ),
			) ),
			$box( 'kls-section', array(
				$sc( $head( $t( 'ikon', 'icons' ), sprintf( $t( '%s ikon gratis untuk Elementor', '%s free icons for Elementor' ), kls_num( $icons ) ), $t( 'Digambar sendiri dengan garis 2px yang rapi. Setelah plugin aktif, semuanya ada di tab Karyalokart pada pemilih ikon, siap dipakai di widget Icon, Icon Box, Icon List, Button dan widget lain yang punya pilihan ikon.', 'Drawn for this plugin with a clean 2px stroke. Once the plugin is active they are all in the Karyalokart tab of the icon picker, ready for Icon, Icon Box, Icon List, Button and any widget with an icon setting.' ) ) ),
				$sc( '[kls_icon_kinds]' ),
			) ),
			$box( 'kls-section kls-examples', array(
				$inner( 'kls-plain kls-section-head-wrap', array( $sc( $head( $t( 'contoh', 'examples' ), $t( 'Coba langsung di sini', 'Try them right here' ), $t( 'Kartu di bawah ini berisi widget aslinya, bukan gambar. Centang, buka tutup, klik tombolnya.', 'These cards hold the real widgets, not pictures. Tick the boxes, open the answers, press the buttons.' ) ) ) ) ),
				$example( 'tour-card', array( $w( 'kla-tour-card', $card( $tours[0] ) ) ), 'tall' ),
				$example( 'best-time', array( $demos['best-time'][0] ), 'wide' ),
				$example( 'faq-accordion', array( $demos['faq-accordion'][0] ), 'wide' ),
				$example( 'packing-checklist', array( $w( 'kla-packing-checklist', array( 'heading' => '', 'reset_label' => $t( 'Hapus semua centang', 'Clear all ticks' ), 'columns' => '1', 'groups' => array( array( '_id' => 'g9', 'group' => $t( 'Pakaian', 'Clothing' ), 'items' => $t( "Jaket hujan tipis\nSepatu untuk jalan kaki\nSarung untuk masuk pura", "Light rain jacket\nWalking shoes\nSarong for temple visits" ) ) ) ) ) ) ),
				$example( 'pricing-table', array( $w( 'kla-pricing-table', array( 'plan_name' => $t( 'Privat', 'Private' ), 'description' => $t( 'Hanya rombonganmu, tanggal dan jam bebas.', 'Just your group, any date and time.' ), 'price' => $price( '3.900.000' ), 'currency' => 'Rp', 'period' => $t( 'per orang', 'per person' ), 'cta_label' => $t( 'Lihat demo lengkap', 'See the full demo' ), 'cta_link' => $link( '/widget/pricing-table/' ),
					'features' => array( array( '_id' => 'f7', 'text' => $t( 'Hotel dan sarapan', 'Hotel and breakfast' ), 'included' => 'yes' ), array( '_id' => 'f8', 'text' => $t( 'Pemandu lokal', 'Local guide' ), 'included' => 'yes' ), array( '_id' => 'f9', 'text' => $t( 'Tiket pesawat', 'Flights' ), 'included' => '' ) ) ) ) ) ),
				$example( 'trip-facts', array( $w( 'kla-trip-facts', array( 'columns' => '2', 'facts' => array(
					array( '_id' => 'b1', 'label' => $t( 'Durasi', 'Duration' ), 'value' => $t( '3 hari 2 malam', '3 days, 2 nights' ) ),
					array( '_id' => 'b2', 'label' => $t( 'Ukuran grup', 'Group size' ), 'value' => $t( 'Paling banyak 8 orang', 'Up to 8 people' ) ),
					array( '_id' => 'b3', 'label' => $t( 'Tingkat kesulitan', 'Difficulty' ), 'value' => $t( 'Ringan', 'Easy' ) ),
					array( '_id' => 'b4', 'label' => $t( 'Bahasa pemandu', 'Guide language' ), 'value' => $t( 'Indonesia, Inggris', 'Indonesian, English' ) ),
				) ) ) ) ),
				$example( 'feature-grid', array( $demos['feature-grid'][0] ), 'wide' ),
				$example( 'countdown', array( $demos['countdown'][0] ) ),
				$example( 'route-stops', array( $demos['route-stops'][3] ), 'wide' ),
				$example( 'whatsapp-cta', array( $demos['whatsapp-cta'][0], $demos['whatsapp-cta'][1] ) ),
			) ),
			$box( 'kls-section', array(
				$sc( $head( $t( 'widget', 'widgets' ), $t( 'Semua widget', 'All widgets' ), sprintf( $t( '%1$d untuk travel, %2$d untuk usaha apa pun. Tiap widget punya halaman sendiri berisi widget aslinya.', '%1$d for travel, %2$d for any business. Each widget has its own page with the real widget on it.' ), kls_count( 'travel' ), kls_count( 'business' ) ) ) ),
				$sc( '[kls_catalog]' ),
			) ),
			$box( 'kls-section kls-split', array(
				$sc( '[kls_scope]' ),
				$inner( 'kls-card kls-card--pad', array( $w( 'kla-inclusions', array(
					'included_heading' => $t( 'Yang dikerjakan', 'What it does' ),
					'included_items'   => $t( "Menambah kategori Karyalokart berisi " . $all . " widget di panel Elementor\nMemberi tiap widget ikon sendiri di panel\nMengikuti font dan warna tema\nMematikan widget yang tidak dipakai beserta CSS dan JavaScript-nya\nBerjalan dengan Elementor versi gratis", "Adds a Karyalokart category with " . $all . " widgets to the Elementor panel\nGives every widget its own icon in the panel\nFollows your theme's fonts and colours\nTurns off unused widgets along with their CSS and JavaScript\nRuns on the free version of Elementor" ),
					'excluded_heading' => $t( 'Yang tidak dikerjakan', 'What it does not do' ),
					'excluded_items'   => $t( "Menerima pemesanan atau pembayaran\nMenyimpan data pengunjung\nMemanggil layanan luar atau menambah tracking\nMemuat font web atau memaksakan warna brand\nMengisi contoh tur, harga, rating atau ulasan sendiri", "Take bookings or payments\nStore visitor data\nCall outside services or add tracking\nLoad web fonts or force brand colours\nInvent sample tours, prices, ratings or reviews" ),
				) ) ) ),
			) ),
			$box( 'kls-section', array(
				$sc( $head( $t( 'cara-pasang', 'install' ), $t( 'Cara pasang', 'How to install' ), $t( 'Empat langkah, sekitar dua menit.', 'Four steps, about two minutes.' ) ) ),
				$sc( '[kls_install]' ),
			) ),
			$box( 'kls-section kls-section--last', array(
				$sc( $head( 'changelog', 'Changelog' ) ),
				$sc( '[kls_changelog]' ),
			) ),
		)
	);
	$home_ids[ $lang ] = $home;

	// ------------------------------------------------------------ install guide
	$save(
		$t( 'panduan-pasang', 'install-guide' ),
		$t( 'Cara pasang', 'How to install' ),
		$t( 'Cara memasang Karyalokart Addons di WordPress, langkah demi langkah dengan gambar dari dashboard.', 'How to install Karyalokart Addons in WordPress, step by step with pictures from the dashboard.' ),
		array( $box( 'kls-section kls-section--first kls-section--last', array( $sc( '[kls_guide]' ) ) ) ),
		'en' === $lang ? $home : 0
	);

	// ------------------------------------------------------------ icon catalogue
	$save(
		$t( 'ikon', 'icons' ),
		$t( 'Ikon', 'Icons' ),
		sprintf( $t( '%s ikon garis gratis untuk Elementor: travel, bisnis, kuliner, properti, kesehatan, panah, antarmuka dan lainnya. Cari, salin atau unduh SVG.', '%s free line icons for Elementor: travel, business, food, property, health, arrows, interface and more. Search, copy or download the SVG.' ), kls_num( $icons ) ),
		array( $box( 'kls-section kls-section--first kls-section--last', array( $sc( '[kls_icon_catalog]' ) ) ) ),
		'en' === $lang ? $home : 0
	);

	// ------------------------------------------------------------ widget index and demo pages
	$index = $save(
		$t( 'widget', 'widgets' ),
		$t( 'Semua widget', 'All widgets' ),
		sprintf( $t( 'Daftar %d widget Karyalokart Addons, masing-masing dengan halaman demo berisi widget aslinya.', 'The %d Karyalokart Addons widgets, each with a demo page that holds the real widget.' ), $all ),
		array( $box( 'kls-section kls-section--first kls-section--last', array( $sc( '[kls_widget_index]' ) ) ) ),
		'en' === $lang ? $home : 0
	);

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
}
unset( $GLOBALS['kls_lang'] );

update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $home_ids['id'] );
update_option( 'elementor_disable_color_schemes', 'yes' );
update_option( 'elementor_disable_typography_schemes', 'yes' );
\Elementor\Plugin::$instance->files_manager->clear_cache();
WP_CLI::success( 'Site built.' );
