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
				$sc( $head( $t( 'template', 'templates' ), $t( 'Template siap pakai', 'Ready-made templates' ), $t( 'Halaman utuh dari widget-widget di atas. Lihat demonya, unduh file template, lalu impor ke Elementor dan ganti isinya.', 'Whole pages made from the widgets above. See the demo, download the template file, then import it into Elementor and fill in your own content.' ) ) ),
				$sc( '[kls_templates]' ),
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
			$box( 'kls-section', array(
				$sc( $head( 'faq', $t( 'Pertanyaan umum', 'Common questions' ) ) ),
				$inner( 'kls-plain kls-faq', array( $w( 'kla-faq-accordion', array( 'exclusive' => 'yes', 'schema' => 'yes', 'items' => array_map( static fn( $q, $i ) => array( '_id' => 'pq' . $i, 'question' => $q[0], 'answer' => $q[1] ), kls_plugin_faq(), array_keys( kls_plugin_faq() ) ) ) ) ) ),
			) ),
			$box( 'kls-section', array(
				$sc( $head( $t( 'rencana', 'roadmap' ), $t( 'Rencana berikutnya', 'What comes next' ), $t( 'Yang baru selesai, yang sedang disiapkan, dan yang direncanakan.', 'What was just finished, what is being prepared, and what is planned.' ) ) ),
				$sc( '[kls_roadmap]' ),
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

	// ------------------------------------------------------------ page templates
	// Built from Elementor's free widgets and the Karyalokart widgets only, with colours set on the elements, so
	// the exported file looks the same on any site. Each template is built twice: for the demo page here, and for
	// the downloadable file, where the WhatsApp number is left empty for the user to fill in.
	$ink   = '#18181b';
	$muted = '#52525b';
	$soft  = '#f4f4f5';
	$line  = '#e4e4e7';
	$px    = static fn( $v ) => array( 'unit' => 'px', 'size' => $v, 'sizes' => array() );
	$sides = static fn( $top, $right, $bottom, $left ) => array( 'unit' => 'px', 'top' => (string) $top, 'right' => (string) $right, 'bottom' => (string) $bottom, 'left' => (string) $left, 'isLinked' => false );
	$gap   = static fn( $v ) => array( 'unit' => 'px', 'size' => $v, 'column' => (string) $v, 'row' => (string) $v, 'isLinked' => true );
	$pct   = static fn( $v ) => array( 'unit' => '%', 'size' => $v, 'sizes' => array() );
	$el    = function ( $children, $settings = array() ) use ( $id ) {
		return array( 'id' => $id(), 'elType' => 'container', 'settings' => array_merge( array( 'flex_direction' => 'column' ), $settings ), 'elements' => $children, 'isInner' => false );
	};
	$band  = function ( $children, $settings = array() ) use ( $el, $px, $sides, $gap ) {
		return $el( $children, array_merge( array(
			'content_width'  => 'boxed',
			'boxed_width'    => $px( 1140 ),
			'flex_gap'       => $gap( 32 ),
			'padding'        => $sides( 80, 20, 80, 20 ),
			'padding_mobile' => $sides( 56, 16, 56, 16 ),
		), $settings ) );
	};
	$row   = function ( $children, $settings = array() ) use ( $el, $gap, $sides ) {
		return $el( $children, array_merge( array( 'content_width' => 'full', 'flex_direction' => 'row', 'flex_direction_mobile' => 'column', 'flex_wrap' => 'nowrap', 'flex_gap' => $gap( 40 ), 'padding' => $sides( 0, 0, 0, 0 ) ), $settings ) );
	};
	$col   = function ( $children, $size, $settings = array() ) use ( $el, $gap, $sides, $pct ) {
		return $el( $children, array_merge( array( 'content_width' => 'full', 'width' => $pct( $size ), 'width_tablet' => $pct( 100 ), 'width_mobile' => $pct( 100 ), 'flex_gap' => $gap( 16 ), 'padding' => $sides( 0, 0, 0, 0 ) ), $settings ) );
	};
	$hd    = function ( $title, $tag = 'h2', $size = 36, $mobile = 28, $color = '' ) use ( $w, $px, $ink ) {
		return $w( 'heading', array( 'title' => $title, 'header_size' => $tag, 'title_color' => $color ? $color : $ink, 'typography_typography' => 'custom', 'typography_font_size' => $px( $size ), 'typography_font_size_mobile' => $px( $mobile ), 'typography_font_weight' => '700', 'typography_line_height' => array( 'unit' => 'em', 'size' => 1.2, 'sizes' => array() ) ) );
	};
	$tx    = function ( $html, $color = '', $size = 17 ) use ( $w, $px, $muted ) {
		return $w( 'text-editor', array( 'editor' => $html, 'text_color' => $color ? $color : $muted, 'typography_typography' => 'custom', 'typography_font_size' => $px( $size ), 'typography_line_height' => array( 'unit' => 'em', 'size' => 1.6, 'sizes' => array() ) ) );
	};
	$bt    = function ( $label, $url, $look = 'dark' ) use ( $w, $px, $sides, $ink, $line ) {
		$looks = array(
			'dark'    => array( '#ffffff', $ink, $ink, '#ffffff', '#3f3f46' ),
			'light'   => array( $ink, '#ffffff', $line, $ink, '#f4f4f5' ),
			'onphoto' => array( '#ffffff', 'rgba(0,0,0,0)', '#ffffff', $ink, '#ffffff' ),
		);
		list( $fg, $bg, $border, $hover_fg, $hover_bg ) = $looks[ $look ];
		return $w( 'button', array(
			'text'                               => $label,
			'link'                               => array( 'url' => $url, 'is_external' => '', 'nofollow' => '' ),
			'button_text_color'                  => $fg,
			'background_background'              => 'classic',
			'background_color'                   => $bg,
			'hover_color'                        => $hover_fg,
			'button_background_hover_background' => 'classic',
			'button_background_hover_color'      => $hover_bg,
			'border_border'                      => 'solid',
			'border_width'                       => $sides( 1, 1, 1, 1 ),
			'border_color'                       => $border,
			'border_radius'                      => $sides( 8, 8, 8, 8 ),
			'text_padding'                       => $sides( 14, 22, 14, 22 ),
			'typography_typography'              => 'custom',
			'typography_font_size'               => $px( 16 ),
			'typography_font_weight'             => '600',
		) );
	};
	$buttons  = function ( $children ) use ( $el, $gap, $sides ) {
		return $el( $children, array( 'content_width' => 'full', 'flex_direction' => 'row', 'flex_wrap' => 'wrap', 'flex_gap' => $gap( 12 ), 'padding' => $sides( 8, 0, 0, 0 ) ) );
	};
	$head2    = function ( $title, $lead = '' ) use ( $el, $hd, $tx, $gap, $sides, $pct ) {
		return $el( array_values( array_filter( array( $hd( $title ), $lead ? $tx( '<p>' . $lead . '</p>' ) : null ) ) ), array( 'content_width' => 'full', 'flex_gap' => $gap( 8 ), 'padding' => $sides( 0, 0, 0, 0 ), 'width' => $pct( 70 ), 'width_tablet' => $pct( 100 ), 'width_mobile' => $pct( 100 ) ) );
	};
	$card_box = function ( $children ) use ( $el, $gap, $sides, $line ) {
		return $el( $children, array( 'content_width' => 'full', 'flex_gap' => $gap( 16 ), 'padding' => $sides( 28, 28, 28, 28 ), 'padding_mobile' => $sides( 20, 20, 20, 20 ), 'background_background' => 'classic', 'background_color' => '#ffffff', 'border_border' => 'solid', 'border_width' => $sides( 1, 1, 1, 1 ), 'border_color' => $line, 'border_radius' => $sides( 16, 16, 16, 16 ) ) );
	};
	$closing  = function ( $title, $lead, $wa ) use ( $t, $band, $el, $hd, $tx, $w, $gap, $sides, $pct, $ink ) {
		return $band(
			array( $el( array( $hd( $title, 'h2', 36, 28, '#ffffff' ), $tx( '<p>' . $lead . '</p>', '#d4d4d8' ), $w( 'kla-whatsapp-cta', $wa ) ), array( 'content_width' => 'full', 'flex_gap' => $gap( 16 ), 'padding' => $sides( 0, 0, 0, 0 ), 'width' => $pct( 70 ), 'width_tablet' => $pct( 100 ), 'width_mobile' => $pct( 100 ) ) ) ),
			array( 'background_background' => 'classic', 'background_color' => $ink, '_element_id' => $t( 'pesan', 'book' ) )
		);
	};
	$wa_number = '62 899 9999 6698';
	$fresh     = static fn( $widget ) => $widget['settings'];
	$anchor    = static fn( $hash ) => array( 'url' => $hash, 'is_external' => '', 'nofollow' => '' );

	$tpl_pages = array();

	// Tour detail.
	$tpl_pages['tour-detail'] = function ( $mode ) use ( $t, $w, $img, $tours, $days, $demos, $band, $row, $col, $hd, $tx, $bt, $buttons, $head2, $closing, $fresh, $anchor, $wa_number, $soft, $gap, $sides, $px ) {
		$book  = '#' . $t( 'pesan', 'book' );
		$dates = '#' . $t( 'tanggal', 'dates' );
		$deps  = $fresh( $demos['departure-dates'][0] );
		$deps['heading']    = '';
		$deps['departures'] = array_values( array_filter( $deps['departures'], static fn( $d ) => 'p0' !== $d['_id'] ) );
		foreach ( $deps['departures'] as &$dep ) {
			if ( isset( $dep['link'] ) ) {
				$dep['link'] = $anchor( $book );
			}
		}
		unset( $dep );
		$group               = $fresh( $demos['pricing-table'][0]['elements'][0] );
		$private             = $fresh( $demos['pricing-table'][0]['elements'][1] );
		$group['cta_link']   = $anchor( $book );
		$group['cta_label']  = $t( 'Pesan tempat', 'Book a place' );
		$group['plan_background']   = '#ffffff';
		$private['plan_background'] = '#ffffff';
		$private['cta_link'] = $anchor( $book );
		$facts                      = $fresh( $demos['trip-facts'][0] );
		$facts['heading']           = '';
		$facts['columns']           = '2';
		$facts['facts'][5]['value'] = $t( '6 tahun', '6 years' );
		$reviews                   = $fresh( $demos['testimonials'][0] );
		$reviews['columns_tablet'] = '1';
		return array(
			$band( array(
				$tx( '<p>' . $t( '3 hari 2 malam · Ubud, Bali · Grup kecil sampai 8 orang', '3 days, 2 nights · Ubud, Bali · Small groups of up to 8' ) . '</p>', '#f4f4f5', 16 ),
				$hd( $tours[0]['title'], 'h1', 56, 36, '#ffffff' ),
				$tx( '<p>' . $tours[0]['description'] . '</p>', '#f4f4f5', 19 ),
				$tx( '<p><strong>' . $t( 'Mulai Rp ', 'From Rp ' ) . $tours[0]['price'] . '</strong> ' . $t( 'per orang', 'per person' ) . '</p>', '#ffffff', 19 ),
				$buttons( array( $bt( $t( 'Lihat tanggal', 'See dates' ), $dates, 'light' ), $bt( $t( 'Tanya lewat WhatsApp', 'Ask on WhatsApp' ), $book, 'onphoto' ) ) ),
			), array(
				'min_height'                        => $px( 620 ),
				'min_height_mobile'                 => $px( 520 ),
				'flex_justify_content'              => 'flex-end',
				'flex_gap'                          => $gap( 12 ),
				'background_background'             => 'classic',
				'background_image'                  => $img( 'rice' ),
				'background_position'               => 'center center',
				'background_size'                   => 'cover',
				'background_overlay_background'     => 'gradient',
				'background_overlay_color'          => 'rgba(9,9,11,0.2)',
				'background_overlay_color_b'        => 'rgba(9,9,11,0.82)',
				'background_overlay_gradient_angle' => array( 'unit' => 'deg', 'size' => 180, 'sizes' => array() ),
			) ),
			$band( array( $row( array(
				$col( array(
					$hd( $t( 'Tentang tur ini', 'About this tour' ) ),
					$tx( $t( '<p>Tiga hari pelan-pelan di sekitar Ubud: jalan pagi di sawah, mandi di pura air, dan sore di pasar seni. Jalannya tidak berat, jadi cocok untuk keluarga dan tamu yang baru pertama ke Bali.</p><p>Kami menjemput di bandara, mengurus hotel dan tiket masuk, lalu mengantar kembali ke bandara di hari ketiga.</p>', '<p>Three slow days around Ubud: a morning walk in the rice fields, a dip at a water temple and an afternoon at the art market. The walking is easy, so it suits families and first-time visitors to Bali.</p><p>We pick you up at the airport, sort out the hotel and entry tickets, and take you back to the airport on day three.</p>' ) ),
				), 50 ),
				$col( array( $w( 'kla-trip-facts', $facts ) ), 50 ),
			), array( 'flex_direction_tablet' => 'column' ) ) ) ),
			$band( array( $head2( $t( 'Galeri', 'Gallery' ) ), $w( 'kla-destination-gallery', $fresh( $demos['destination-gallery'][0] ) ) ), array( 'padding' => $sides( 0, 20, 80, 20 ), 'padding_mobile' => $sides( 0, 16, 56, 16 ) ) ),
			$band( array( $row( array(
				$col( array( $hd( 'Itinerary' ), $w( 'kla-tour-itinerary', array( 'presentation' => 'timeline', 'days' => $days ) ) ), 62 ),
				$col( array( $hd( $t( 'Rute', 'Route' ), 'h2', 28, 24 ), $w( 'kla-route-stops', $fresh( $demos['route-stops'][1] ) ) ), 38 ),
			), array( 'flex_direction_tablet' => 'column' ) ) ), array( 'background_background' => 'classic', 'background_color' => $soft ) ),
			$band( array( $row( array(
				$col( array( $hd( $t( 'Yang termasuk', 'What is included' ) ), $w( 'kla-inclusions', $fresh( $demos['inclusions'][0] ) ) ), 50 ),
				$col( array( $hd( $t( 'Kapan sebaiknya berangkat', 'When to go' ) ), $w( 'kla-best-time', array_merge( $fresh( $demos['best-time'][0] ), array( 'heading' => '' ) ) ) ), 50 ),
			), array( 'flex_direction_tablet' => 'column' ) ) ) ),
			$band( array(
				$head2( $t( 'Tanggal dan harga', 'Dates and prices' ), $t( 'Ikut grup di tanggal yang sudah ada, atau pesan tur privat di tanggal yang kamu mau.', 'Join a group on a set date, or book a private tour on the date you want.' ) ),
				$w( 'kla-departure-dates', $deps ),
				$row( array( $col( array( $w( 'kla-pricing-table', $group ) ), 50 ), $col( array( $w( 'kla-pricing-table', $private ) ), 50 ) ), array( 'flex_gap' => $gap( 24 ) ) ),
			), array( 'background_background' => 'classic', 'background_color' => $soft, '_element_id' => $t( 'tanggal', 'dates' ) ) ),
			$band( array( $row( array(
				$col( array( $hd( $t( 'Yang perlu dibawa', 'What to pack' ) ), $w( 'kla-packing-checklist', array_merge( $fresh( $demos['packing-checklist'][0] ), array( 'heading' => '' ) ) ) ), 40 ),
				$col( array( $hd( $t( 'Pertanyaan', 'Questions' ) ), $w( 'kla-faq-accordion', array( 'open_first' => 'yes', 'exclusive' => 'yes', 'schema' => 'yes', 'items' => array(
					array( '_id' => 'tq1', 'question' => $t( 'Apakah harga sudah termasuk tiket pesawat?', 'Does the price include flights?' ), 'answer' => $t( '<p>Belum. Harga sudah termasuk hotel, sarapan, mobil, pemandu dan tiket masuk. Tiket pesawat, makan siang dan makan malam dibayar sendiri.</p>', '<p>No. The price covers the hotel, breakfast, car, guide and entry tickets. Flights, lunch and dinner are paid separately.</p>' ) ),
					array( '_id' => 'tq2', 'question' => $t( 'Bisa dijemput di hotel, bukan di bandara?', 'Can you pick me up at my hotel instead of the airport?' ), 'answer' => $t( '<p>Bisa, untuk hotel di sekitar Ubud dan Denpasar. Tulis nama hotelnya saat memesan.</p>', '<p>Yes, for hotels around Ubud and Denpasar. Give us the hotel name when you book.</p>' ) ),
					array( '_id' => 'tq3', 'question' => $t( 'Bagaimana kalau hujan?', 'What if it rains?' ), 'answer' => $t( '<p>Tur tetap jalan. Urutan tempat bisa ditukar supaya jalan di sawah dilakukan saat cuaca cerah.</p>', '<p>The tour goes ahead. We may swap the order of stops so the rice field walk happens in dry weather.</p>' ) ),
					array( '_id' => 'tq4', 'question' => $t( 'Bagaimana cara bayar dan membatalkan?', 'How do I pay, and can I cancel?' ), 'answer' => $t( '<p>Bayar uang muka 30% untuk mengunci tanggal, sisanya di hari pertama. Pembatalan sampai 7 hari sebelum berangkat, uang muka kembali penuh.</p>', '<p>Pay a 30% deposit to hold the date and the rest on day one. Cancel up to 7 days before departure for a full refund of the deposit.</p>' ) ),
				) ) ) ), 60 ),
			), array( 'flex_direction_tablet' => 'column' ) ) ) ),
			$band( array( $head2( $t( 'Kata tamu', 'What guests say' ), $t( 'Contoh ulasan. Ganti dengan ulasan asli dari tamumu, dengan izin mereka.', 'Sample reviews. Replace them with real reviews from your guests, with their permission.' ) ), $w( 'kla-testimonials', $reviews ) ), array( 'background_background' => 'classic', 'background_color' => $soft ) ),
			$closing(
				$t( 'Siap berangkat?', 'Ready to go?' ),
				$t( 'Tanyakan tanggal yang masih kosong, jumlah orang, atau permintaan khusus. Kami membalas setiap hari antara pukul 08.00 dan 20.00.', 'Ask about open dates, group size or special requests. We reply every day between 08:00 and 20:00.' ),
				'demo' === $mode
					? array( 'phone' => $wa_number, 'message' => $t( 'Halo Karyalokart, saya lihat template Detail tur dan mau tanya.', 'Hi Karyalokart, I saw the Tour detail template and have a question.' ), 'label' => $t( 'Tanya Karyalokart soal template ini', 'Ask Karyalokart about this template' ) )
					: array( 'phone' => '', 'message' => $t( 'Halo, saya mau tanya tur ', 'Hi, I would like to ask about the tour ' ) . $tours[0]['title'] . '.', 'label' => $t( 'Tanya lewat WhatsApp', 'Ask on WhatsApp' ) )
			),
		);
	};

	// Small-business landing page: a laundry with pickup and delivery.
	$tpl_pages['small-business'] = function ( $mode ) use ( $t, $w, $kli, $price, $band, $row, $col, $hd, $tx, $bt, $buttons, $head2, $card_box, $closing, $anchor, $wa_number, $soft, $ink, $gap, $px ) {
		$book = '#' . $t( 'pesan', 'book' );
		$plan = function ( $key, $name, $desc, $amount, $period, $features, $extra = array() ) use ( $t, $price, $anchor, $book ) {
			$items = array();
			foreach ( $features as $i => $f ) {
				$items[] = array( '_id' => $key . $i, 'text' => $f[0], 'included' => $f[1] ? 'yes' : '' );
			}
			return array_merge( array( 'plan_name' => $name, 'description' => $desc, 'price' => $price( $amount ), 'currency' => 'Rp', 'period' => $period, 'features' => $items, 'cta_label' => $t( 'Pesan jemput', 'Book a pickup' ), 'cta_link' => $anchor( $book ), 'plan_background' => '#ffffff' ), $extra );
		};
		return array(
			$band( array( $row( array(
				$col( array(
					$tx( '<p>' . $t( 'Laundry kiloan · Jemput antar dalam radius 5 km', 'Laundry by the kilo · Pickup and delivery within 5 km' ) . '</p>', '', 16 ),
					$hd( $t( 'Cucian bersih, wangi dan terlipat rapi dalam 2 hari', 'Clean, fresh and neatly folded laundry in 2 days' ), 'h1', 52, 34 ),
					$tx( '<p>' . $t( 'Kami jemput cucianmu, menimbangnya di depanmu, lalu mengantarnya kembali dalam keadaan terlipat. Bayar setelah cucian sampai.', 'We collect your laundry, weigh it in front of you and bring it back folded. You pay when it arrives.' ) . '</p>', '', 19 ),
					$buttons( array( $bt( $t( 'Pesan jemput', 'Book a pickup' ), $book, 'dark' ), $bt( $t( 'Lihat harga', 'See prices' ), '#' . $t( 'harga', 'prices' ), 'light' ) ) ),
					$w( 'icon-list', array( 'icon_color' => $ink, 'text_color' => $ink, 'icon_size' => $px( 20 ), 'space_between' => $px( 10 ), 'icon_list' => array(
						array( '_id' => 'h1', 'text' => $t( 'Jemput antar gratis mulai 5 kg', 'Free pickup and delivery from 5 kg' ), 'selected_icon' => $kli( 'home-delivery' ) ),
						array( '_id' => 'h2', 'text' => $t( 'Satu mesin untuk satu pelanggan', 'One machine per customer' ), 'selected_icon' => $kli( 'washing-machine' ) ),
						array( '_id' => 'h3', 'text' => $t( 'Bayar tunai, transfer atau QRIS', 'Pay in cash, by transfer or by QR code' ), 'selected_icon' => $kli( 'qr-payment' ) ),
					) ) ),
				), 58 ),
				$col( array( $card_box( array(
					$hd( $t( 'Jam buka', 'Opening hours' ), 'h2', 22, 20 ),
					$w( 'kla-opening-hours', array( 'day_1_open' => '07:00', 'day_1_close' => '20:00', 'day_2_open' => '07:00', 'day_2_close' => '20:00', 'day_3_open' => '07:00', 'day_3_close' => '20:00', 'day_4_open' => '07:00', 'day_4_close' => '20:00', 'day_5_open' => '07:00', 'day_5_close' => '20:00', 'day_6_open' => '07:00', 'day_6_close' => '20:00', 'day_0_open' => '08:00', 'day_0_close' => '14:00', 'open_text' => $t( 'Buka sekarang', 'Open now' ), 'closed_now_text' => $t( 'Sedang tutup', 'Closed now' ), 'closed_text' => $t( 'Tutup', 'Closed' ), 'note' => $t( 'Pesanan masuk sebelum pukul 12.00 dijemput hari itu juga.', 'Orders before 12:00 are picked up the same day.' ) ) ),
				) ) ), 42 ),
			), array( 'flex_align_items' => 'center', 'flex_direction_tablet' => 'column', 'flex_gap' => $gap( 48 ) ) ) ), array( 'background_background' => 'classic', 'background_color' => $soft ) ),
			$band( array(
				$head2( $t( 'Layanan', 'Services' ), $t( 'Semua dicuci terpisah per pelanggan dengan deterjen yang lembut di kain.', 'Everything is washed per customer with a detergent that is gentle on fabric.' ) ),
				$w( 'kla-feature-grid', array( 'icon_bg' => $soft, 'icon_color' => $ink, 'items' => array(
					array( '_id' => 'v1', 'icon' => $kli( 'washing-machine' ), 'title' => $t( 'Cuci kering lipat', 'Wash, dry and fold' ), 'text' => $t( 'Pakaian harian dicuci, dikeringkan dan dilipat per jenis.', 'Everyday clothes washed, dried and folded by type.' ) ),
					array( '_id' => 'v2', 'icon' => $kli( 'iron' ), 'title' => $t( 'Cuci setrika', 'Wash and iron' ), 'text' => $t( 'Kemeja dan celana kerja disetrika, bisa digantung atau dilipat.', 'Work shirts and trousers ironed, on hangers or folded.' ) ),
					array( '_id' => 'v3', 'icon' => $kli( 'dry-cleaning' ), 'title' => $t( 'Dry clean', 'Dry cleaning' ), 'text' => $t( 'Untuk jas, kebaya dan bahan yang tidak boleh dicuci air.', 'For suits, kebaya and fabrics that must not be washed in water.' ) ),
					array( '_id' => 'v4', 'icon' => $kli( 'blanket' ), 'title' => $t( 'Bed cover dan selimut', 'Bed covers and blankets' ), 'text' => $t( 'Dicuci satuan di mesin besar, dikeringkan sampai benar-benar kering.', 'Washed one by one in a large machine and dried all the way through.' ) ),
					array( '_id' => 'v5', 'icon' => $kli( 'running-shoe' ), 'title' => $t( 'Cuci sepatu', 'Shoe cleaning' ), 'text' => $t( 'Sepatu kain dan kulit dibersihkan tangan, selesai dalam 3 hari.', 'Canvas and leather shoes cleaned by hand, ready in 3 days.' ) ),
					array( '_id' => 'v6', 'icon' => $kli( 'curtain' ), 'title' => $t( 'Gorden dan karpet', 'Curtains and rugs' ), 'text' => $t( 'Kami bantu lepas dan pasang lagi gorden di area jemput.', 'We take curtains down and hang them back up within the pickup area.' ) ),
				) ) ),
			) ),
			$band( array(
				$head2( $t( 'Daftar harga', 'Prices' ), $t( 'Harga kiloan dihitung dari berat saat dijemput, minimal 3 kg.', 'Prices by the kilo are based on the weight at pickup, 3 kg minimum.' ) ),
				$row( array(
					$col( array( $w( 'kla-pricing-table', $plan( 'pa', $t( 'Reguler', 'Regular' ), $t( 'Selesai dalam 2 hari.', 'Ready in 2 days.' ), '7.000', 'per kg', array( array( $t( 'Cuci, kering dan lipat', 'Wash, dry and fold' ), true ), array( $t( 'Pewangi pilihan', 'Choice of fragrance' ), true ), array( $t( 'Setrika', 'Ironing' ), false ) ) ) ) ), 33 ),
					$col( array( $w( 'kla-pricing-table', $plan( 'pb', $t( 'Kilat', 'Express' ), $t( 'Dijemput pagi, diantar besok pagi.', 'Picked up in the morning, back the next morning.' ), '12.000', 'per kg', array( array( $t( 'Cuci, kering dan lipat', 'Wash, dry and fold' ), true ), array( $t( 'Pewangi pilihan', 'Choice of fragrance' ), true ), array( $t( 'Setrika', 'Ironing' ), true ) ), array( 'highlight' => 'yes', 'highlight_label' => $t( 'Selesai besok', 'Ready tomorrow' ) ) ) ) ), 34 ),
					$col( array( $w( 'kla-pricing-table', $plan( 'pc', $t( 'Satuan', 'Per item' ), $t( 'Bed cover, selimut, jas dan sepatu.', 'Bed covers, blankets, suits and shoes.' ), '25.000', $t( 'per bed cover', 'per bed cover' ), array( array( $t( 'Selimut mulai Rp 20.000', 'Blankets from Rp 20,000' ), true ), array( $t( 'Jas mulai Rp 35.000', 'Suits from Rp 35,000' ), true ), array( $t( 'Sepatu mulai Rp 30.000', 'Shoes from Rp 30,000' ), true ) ) ) ) ), 33 ),
				), array( 'flex_direction_tablet' => 'column', 'flex_gap' => $gap( 24 ) ) ),
			), array( 'background_background' => 'classic', 'background_color' => $soft, '_element_id' => $t( 'harga', 'prices' ) ) ),
			$band( array(
				$head2( $t( 'Cara pesan', 'How to order' ) ),
				$w( 'kla-process-steps', array( 'marker_bg' => $soft, 'marker_color' => $ink, 'items' => array(
					array( '_id' => 'c1', 'title' => $t( 'Kirim chat', 'Send a message' ), 'text' => $t( 'Tulis alamat dan perkiraan berat cucian di WhatsApp.', 'Send your address and a rough weight on WhatsApp.' ), 'icon' => $kli( 'message' ) ),
					array( '_id' => 'c2', 'title' => $t( 'Kami jemput', 'We pick up' ), 'text' => $t( 'Kurir datang di jam yang kamu pilih dan menimbang cucian.', 'A courier comes at the time you choose and weighs the laundry.' ), 'icon' => $kli( 'scooter' ) ),
					array( '_id' => 'c3', 'title' => $t( 'Dicuci', 'We wash' ), 'text' => $t( 'Dicuci di mesin terpisah, dikeringkan dan dilipat.', 'Washed in its own machine, dried and folded.' ), 'icon' => $kli( 'washing-machine' ) ),
					array( '_id' => 'c4', 'title' => $t( 'Diantar kembali', 'We deliver' ), 'text' => $t( 'Cucian sampai dalam kantong tertutup. Bayar di tempat.', 'Your laundry arrives in a sealed bag. Pay on delivery.' ), 'icon' => $kli( 'home-delivery' ) ),
				) ) ),
			) ),
			$band( array(
				$head2( $t( 'Kata pelanggan', 'What customers say' ), $t( 'Contoh ulasan. Ganti dengan ulasan asli dari pelangganmu, dengan izin mereka.', 'Sample reviews. Replace them with real reviews from your customers, with their permission.' ) ),
				$w( 'kla-testimonials', array( 'columns' => '3', 'columns_tablet' => '1', 'items' => array(
					array( '_id' => 'u1', 'quote' => $t( 'Dijemput jam 7 pagi sebelum saya berangkat kerja, besoknya sudah sampai lagi.', 'Picked up at 7 before I left for work and back the next day.' ), 'name' => 'Dewi', 'detail' => $t( 'Contoh ulasan, paket Kilat', 'Sample review, Express' ), 'rating' => '5' ),
					array( '_id' => 'u2', 'quote' => $t( 'Kemeja kerja disetrika rapi dan digantung, tinggal pakai.', 'Work shirts come back ironed and on hangers, ready to wear.' ), 'name' => 'Andi', 'detail' => $t( 'Contoh ulasan, cuci setrika', 'Sample review, wash and iron' ), 'rating' => '5' ),
					array( '_id' => 'u3', 'quote' => $t( 'Beratnya ditimbang di depan pintu, jadi jelas berapa yang dibayar.', 'They weigh it at the door, so the bill is clear.' ), 'name' => 'Sinta', 'detail' => $t( 'Contoh ulasan tanpa rating', 'Sample review without a rating' ) ),
				) ) ),
			), array( 'background_background' => 'classic', 'background_color' => $soft ) ),
			$band( array( $row( array(
				$col( array( $hd( $t( 'Pertanyaan', 'Questions' ) ), $tx( '<p>' . $t( 'Belum ketemu jawabannya? Kirim pertanyaanmu lewat WhatsApp.', 'No answer here? Send your question on WhatsApp.' ) . '</p>' ) ), 35 ),
				$col( array( $w( 'kla-faq-accordion', array( 'open_first' => 'yes', 'exclusive' => 'yes', 'schema' => 'yes', 'items' => array(
					array( '_id' => 'lq1', 'question' => $t( 'Berapa minimal berat cucian?', 'Is there a minimum weight?' ), 'answer' => $t( '<p>Minimal 3 kg untuk kiloan. Jemput antar gratis mulai 5 kg; di bawah itu ongkosnya Rp 5.000.</p>', '<p>3 kg for laundry by the kilo. Pickup and delivery are free from 5 kg; below that they cost Rp 5,000.</p>' ) ),
					array( '_id' => 'lq2', 'question' => $t( 'Bagaimana dengan noda yang membandel?', 'What about stubborn stains?' ), 'answer' => $t( '<p>Tandai bagian yang bernoda saat dijemput. Kami coba bersihkan tanpa biaya tambahan, tapi tidak semua noda bisa hilang.</p>', '<p>Point out the stains at pickup. We try to remove them at no extra cost, but not every stain comes out.</p>' ) ),
					array( '_id' => 'lq3', 'question' => $t( 'Kalau ada pakaian yang hilang atau rusak?', 'What if something is lost or damaged?' ), 'answer' => $t( '<p>Setiap cucian dicatat per potong saat dijemput. Kalau ada yang hilang atau rusak karena kami, kami ganti sesuai harga wajar barangnya.</p>', '<p>Every pickup is listed item by item. If something is lost or damaged by us, we pay a fair price for it.</p>' ) ),
					array( '_id' => 'lq4', 'question' => $t( 'Bisa langganan?', 'Can I subscribe?' ), 'answer' => $t( '<p>Bisa. Jemput rutin seminggu sekali di hari dan jam yang sama, harganya ikut paket Reguler.</p>', '<p>Yes. A weekly pickup on the same day and time, at the Regular price.</p>' ) ),
				) ) ) ), 65 ),
			), array( 'flex_direction_tablet' => 'column' ) ) ) ),
			$closing(
				$t( 'Mau dijemput hari ini?', 'Want a pickup today?' ),
				$t( 'Kirim alamat dan perkiraan berat cucianmu. Pesanan sebelum pukul 12.00 dijemput hari itu juga.', 'Send your address and a rough weight. Orders before 12:00 are picked up the same day.' ),
				'demo' === $mode
					? array( 'phone' => $wa_number, 'message' => $t( 'Halo Karyalokart, saya lihat template Landing page UMKM dan mau tanya.', 'Hi Karyalokart, I saw the Small-business landing page template and have a question.' ), 'label' => $t( 'Tanya Karyalokart soal template ini', 'Ask Karyalokart about this template' ) )
					: array( 'phone' => '', 'message' => $t( 'Halo, saya mau pesan jemput cucian.', 'Hi, I would like to book a laundry pickup.' ), 'label' => $t( 'Pesan lewat WhatsApp', 'Book on WhatsApp' ) )
			),
		);
	};

	// A café or food stall menu. Elementor's Price List widget is in Pro, so each dish is a small container: the
	// name and price on one line, the description under it.
	$dish = function ( $name, $amount, $desc = '' ) use ( $el, $w, $px, $gap, $sides, $ink, $muted, $line, $price ) {
		$name_w  = $w( 'heading', array( 'title' => $name, 'header_size' => 'h4', 'title_color' => $ink, 'typography_typography' => 'custom', 'typography_font_size' => $px( 17 ), 'typography_font_weight' => '600' ) );
		$price_w = $w( 'heading', array( 'title' => $price( $amount ), 'header_size' => 'p', 'title_color' => $ink, 'typography_typography' => 'custom', 'typography_font_size' => $px( 17 ), 'typography_font_weight' => '600' ) );
		$top     = $el( array( $name_w, $price_w ), array( 'content_width' => 'full', 'flex_direction' => 'row', 'flex_direction_mobile' => 'row', 'flex_justify_content' => 'space-between', 'flex_align_items' => 'baseline', 'flex_wrap' => 'nowrap', 'flex_gap' => $gap( 16 ), 'padding' => $sides( 0, 0, 0, 0 ) ) );
		$kids    = array( $top );
		if ( $desc ) {
			$kids[] = $w( 'text-editor', array( 'editor' => '<p>' . $desc . '</p>', 'text_color' => $muted, 'typography_typography' => 'custom', 'typography_font_size' => $px( 15 ), 'typography_line_height' => array( 'unit' => 'em', 'size' => 1.5, 'sizes' => array() ) ) );
		}
		return $el( $kids, array( 'content_width' => 'full', 'flex_gap' => $gap( 2 ), 'padding' => $sides( 14, 0, 14, 0 ), 'border_border' => 'solid', 'border_width' => $sides( 0, 0, 1, 0 ), 'border_color' => $line ) );
	};
	$menu_group = function ( $icon, $title, $dishes ) use ( $el, $w, $kli, $hd, $px, $gap, $sides, $ink ) {
		$head = $el(
			array( $w( 'icon', array( 'selected_icon' => $kli( $icon ), 'primary_color' => $ink, 'size' => $px( 26 ) ) ), $hd( $title, 'h3', 24, 22 ) ),
			array( 'content_width' => 'full', 'flex_direction' => 'row', 'flex_direction_mobile' => 'row', 'flex_align_items' => 'center', 'flex_gap' => $gap( 12 ), 'padding' => $sides( 0, 0, 4, 0 ) )
		);
		return $el( array_merge( array( $head ), $dishes ), array( 'content_width' => 'full', 'flex_gap' => $gap( 0 ), 'padding' => $sides( 0, 0, 0, 0 ) ) );
	};
	$tpl_pages['cafe-menu'] = function ( $mode ) use ( $t, $w, $kli, $band, $row, $col, $hd, $tx, $bt, $buttons, $head2, $card_box, $closing, $dish, $menu_group, $wa_number, $soft, $ink, $gap, $px ) {
		$book = '#' . $t( 'pesan', 'book' );
		return array(
			$band( array( $row( array(
				$col( array(
					$tx( '<p>' . $t( 'Warung kopi dan makan siang · Makan di tempat, bungkus, atau diantar', 'Coffee and lunch · Eat in, take away or delivered' ) . '</p>', '', 16 ),
					$hd( $t( 'Kopi susu gula aren, nasi campur dan gorengan hangat', 'Palm sugar iced coffee, mixed rice and warm fritters' ), 'h1', 52, 34 ),
					$tx( '<p>' . $t( 'Kopi diseduh dari biji yang disangrai tiap minggu. Lauk nasi campur dimasak pagi hari dan diganti tiap hari.', 'Coffee brewed from beans roasted every week. The mixed rice dishes are cooked in the morning and change every day.' ) . '</p>', '', 19 ),
					$buttons( array( $bt( $t( 'Lihat menu', 'See the menu' ), '#menu', 'dark' ), $bt( $t( 'Pesan lewat WhatsApp', 'Order on WhatsApp' ), $book, 'light' ) ) ),
				), 58 ),
				$col( array( $card_box( array(
					$hd( $t( 'Jam buka', 'Opening hours' ), 'h2', 22, 20 ),
					$w( 'kla-opening-hours', array( 'day_1_open' => '07:00', 'day_1_close' => '21:00', 'day_2_open' => '07:00', 'day_2_close' => '21:00', 'day_3_open' => '07:00', 'day_3_close' => '21:00', 'day_4_open' => '07:00', 'day_4_close' => '21:00', 'day_5_open' => '07:00', 'day_5_close' => '22:00', 'day_6_open' => '08:00', 'day_6_close' => '22:00', 'day_0_closed' => 'yes', 'open_text' => $t( 'Buka sekarang', 'Open now' ), 'closed_now_text' => $t( 'Sedang tutup', 'Closed now' ), 'closed_text' => $t( 'Tutup', 'Closed' ), 'note' => $t( 'Nasi campur biasanya habis sekitar pukul 14.00.', 'The mixed rice usually runs out around 14:00.' ) ) ),
				) ) ), 42 ),
			), array( 'flex_align_items' => 'center', 'flex_direction_tablet' => 'column', 'flex_gap' => $gap( 48 ) ) ) ), array( 'background_background' => 'classic', 'background_color' => $soft ) ),
			$band( array(
				$head2( 'Menu', $t( 'Harga dalam rupiah, sudah termasuk pajak.', 'Prices in rupiah, tax included.' ) ),
				$row( array(
					$col( array(
						$menu_group( 'coffee', $t( 'Kopi', 'Coffee' ), array(
							$dish( $t( 'Kopi susu gula aren', 'Palm sugar iced coffee' ), '18.000', $t( 'Espresso, susu segar dan gula aren cair. Dingin.', 'Espresso, fresh milk and liquid palm sugar. Iced.' ) ),
							$dish( $t( 'Kopi tubruk', 'Kopi tubruk' ), '10.000', $t( 'Kopi bubuk diseduh langsung di gelas, ampasnya mengendap.', 'Ground coffee brewed straight in the glass; the grounds settle at the bottom.' ) ),
							$dish( 'Americano', '15.000', $t( 'Panas atau dingin.', 'Hot or iced.' ) ),
							$dish( $t( 'Kopi saring', 'Pour-over' ), '22.000', $t( 'Biji pilihan minggu ini, tanya di kasir.', 'This week\'s beans; ask at the counter.' ) ),
						) ),
						$menu_group( 'iced-tea', $t( 'Bukan kopi', 'Not coffee' ), array(
							$dish( $t( 'Es teh manis', 'Sweet iced tea' ), '6.000' ),
							$dish( $t( 'Teh tarik', 'Pulled milk tea' ), '14.000', $t( 'Teh hitam dan susu kental manis, panas atau dingin.', 'Black tea and condensed milk, hot or iced.' ) ),
							$dish( $t( 'Jus alpukat', 'Avocado juice' ), '17.000', $t( 'Dengan cokelat kental di pinggir gelas.', 'With thick chocolate around the glass.' ) ),
						) ),
					), 50, array( 'flex_gap' => $gap( 40 ) ) ),
					$col( array(
						$menu_group( 'rice-bowl', $t( 'Makan siang', 'Lunch' ), array(
							$dish( $t( 'Nasi campur', 'Mixed rice' ), '25.000', $t( 'Nasi, tiga lauk hari ini, sayur dan sambal. Ada pilihan tanpa daging.', 'Rice, three of today\'s dishes, vegetables and chilli sauce. A meat-free plate is available.' ) ),
							$dish( $t( 'Nasi goreng kampung', 'Village fried rice' ), '22.000', $t( 'Dengan telur ceplok dan kerupuk.', 'With a fried egg and crackers.' ) ),
							$dish( $t( 'Mi goreng jawa', 'Javanese fried noodles' ), '22.000', $t( 'Mi telur, sayur, ayam suwir.', 'Egg noodles, vegetables and shredded chicken.' ) ),
						) ),
						$menu_group( 'sandwich', $t( 'Camilan', 'Snacks' ), array(
							$dish( $t( 'Gorengan isi 4', 'Fritters, 4 pieces' ), '10.000', $t( 'Tempe, tahu isi, bakwan dan pisang goreng.', 'Tempeh, stuffed tofu, vegetable fritter and fried banana.' ) ),
							$dish( $t( 'Roti bakar', 'Toast' ), '15.000', $t( 'Cokelat keju atau selai srikaya.', 'Chocolate and cheese, or kaya jam.' ) ),
							$dish( $t( 'Kentang goreng', 'Fries' ), '16.000' ),
						) ),
					), 50, array( 'flex_gap' => $gap( 40 ) ) ),
				), array( 'flex_direction_tablet' => 'column', 'flex_gap' => $gap( 56 ) ) ),
			), array( '_element_id' => 'menu' ) ),
			$band( array(
				$head2( $t( 'Di warung', 'At the café' ) ),
				$w( 'kla-feature-grid', array( 'icon_bg' => '#ffffff', 'icon_color' => $ink, 'columns' => '4', 'columns_tablet' => '2', 'columns_mobile' => '1', 'items' => array(
					array( '_id' => 'k1', 'icon' => $kli( 'wifi' ), 'title' => $t( 'Wi-Fi gratis', 'Free Wi-Fi' ), 'text' => $t( 'Kata sandinya ada di struk.', 'The password is on your receipt.' ) ),
					array( '_id' => 'k2', 'icon' => $kli( 'plug' ), 'title' => $t( 'Colokan di tiap meja', 'A socket at every table' ), 'text' => $t( 'Boleh kerja di sini sampai tutup.', 'Feel free to work here until closing.' ) ),
					array( '_id' => 'k3', 'icon' => $kli( 'parking' ), 'title' => $t( 'Parkir motor', 'Motorbike parking' ), 'text' => $t( 'Gratis, di depan warung.', 'Free, in front of the café.' ) ),
					array( '_id' => 'k4', 'icon' => $kli( 'qr-payment' ), 'title' => $t( 'Bayar QRIS', 'Pay by QR code' ), 'text' => $t( 'Tunai juga bisa.', 'Cash is fine too.' ) ),
				) ) ),
			), array( 'background_background' => 'classic', 'background_color' => $soft ) ),
			$band( array( $row( array(
				$col( array( $hd( $t( 'Pertanyaan', 'Questions' ) ) ), 35 ),
				$col( array( $w( 'kla-faq-accordion', array( 'open_first' => 'yes', 'exclusive' => 'yes', 'schema' => 'yes', 'items' => array(
					array( '_id' => 'mq1', 'question' => $t( 'Bisa pesan antar?', 'Do you deliver?' ), 'answer' => $t( '<p>Bisa, dalam radius 3 km. Kirim pesanan dan alamat lewat WhatsApp; ongkos antar Rp 5.000.</p>', '<p>Yes, within 3 km. Send your order and address on WhatsApp; delivery costs Rp 5,000.</p>' ) ),
					array( '_id' => 'mq2', 'question' => $t( 'Bisa pesan untuk acara?', 'Can I order for an event?' ), 'answer' => $t( '<p>Bisa, nasi kotak dan kopi literan untuk 20 orang ke atas. Pesan paling lambat sehari sebelumnya.</p>', '<p>Yes, boxed rice and coffee by the litre for 20 people or more. Order at least a day before.</p>' ) ),
					array( '_id' => 'mq3', 'question' => $t( 'Ada menu tanpa daging?', 'Is there anything without meat?' ), 'answer' => $t( '<p>Ada. Nasi campur bisa dibuat tanpa daging, dan semua camilan tanpa daging.</p>', '<p>Yes. The mixed rice can be made without meat, and all the snacks are meat-free.</p>' ) ),
				) ) ) ), 65 ),
			), array( 'flex_direction_tablet' => 'column' ) ) ) ),
			$closing(
				$t( 'Lapar sekarang?', 'Hungry now?' ),
				$t( 'Kirim pesananmu lewat WhatsApp. Ambil sendiri tanpa antre, atau kami antar.', 'Send your order on WhatsApp. Pick it up without queueing, or we bring it to you.' ),
				'demo' === $mode
					? array( 'phone' => $wa_number, 'message' => $t( 'Halo Karyalokart, saya lihat template Menu kafe dan mau tanya.', 'Hi Karyalokart, I saw the Café menu template and have a question.' ), 'label' => $t( 'Tanya Karyalokart soal template ini', 'Ask Karyalokart about this template' ) )
					: array( 'phone' => '', 'message' => $t( 'Halo, saya mau pesan:', 'Hi, I would like to order:' ), 'label' => $t( 'Pesan lewat WhatsApp', 'Order on WhatsApp' ) )
			),
		);
	};

	// Contact and opening hours.
	$tpl_pages['contact'] = function ( $mode ) use ( $t, $w, $kli, $band, $row, $col, $hd, $tx, $bt, $buttons, $head2, $card_box, $closing, $anchor, $wa_number, $soft, $ink, $gap ) {
		$book = '#' . $t( 'pesan', 'book' );
		$map  = 'demo' === $mode ? 'https://www.google.com/maps/search/?api=1&query=Ubud%2C+Bali' : '#';
		return array(
			$band( array(
				$hd( $t( 'Hubungi kami', 'Contact us' ), 'h1', 52, 36 ),
				$tx( '<p>' . $t( 'Cara paling cepat adalah WhatsApp: kami membalas dalam satu jam selama jam buka. Untuk penawaran dan dokumen, kirim email.', 'WhatsApp is the fastest: we reply within an hour during opening hours. For quotes and documents, send an email.' ) . '</p>', '', 19 ),
			), array( 'padding' => array( 'unit' => 'px', 'top' => '80', 'right' => '20', 'bottom' => '32', 'left' => '20', 'isLinked' => false ), 'flex_gap' => $gap( 12 ) ) ),
			$band( array( $row( array(
				$col( array( $w( 'kla-feature-grid', array( 'icon_bg' => $soft, 'icon_color' => $ink, 'columns' => '2', 'columns_tablet' => '2', 'columns_mobile' => '1', 'items' => array(
					array( '_id' => 'ct1', 'icon' => $kli( 'message' ), 'title' => 'WhatsApp', 'text' => $t( 'Balasan dalam satu jam selama jam buka.', 'A reply within an hour during opening hours.' ), 'link' => $anchor( $book ) ),
					array( '_id' => 'ct2', 'icon' => $kli( 'phone' ), 'title' => $t( 'Telepon', 'Phone' ), 'text' => $t( 'Ganti dengan nomor kantormu.', 'Replace with your office number.' ) ),
					array( '_id' => 'ct3', 'icon' => $kli( 'mail' ), 'title' => 'Email', 'text' => $t( 'Ganti dengan alamat emailmu. Dibalas di hari kerja.', 'Replace with your email address. Answered on working days.' ) ),
					array( '_id' => 'ct4', 'icon' => $kli( 'map-pin' ), 'title' => $t( 'Alamat', 'Address' ), 'text' => $t( 'Ganti dengan alamat lengkap tokomu atau kantormu.', 'Replace with the full address of your shop or office.' ) ),
				) ) ) ), 58 ),
				$col( array( $card_box( array(
					$hd( $t( 'Jam buka', 'Opening hours' ), 'h2', 22, 20 ),
					$w( 'kla-opening-hours', array( 'day_1_open' => '09:00', 'day_1_close' => '17:00', 'day_2_open' => '09:00', 'day_2_close' => '17:00', 'day_3_open' => '09:00', 'day_3_close' => '17:00', 'day_4_open' => '09:00', 'day_4_close' => '17:00', 'day_5_open' => '09:00', 'day_5_close' => '16:00', 'day_6_open' => '09:00', 'day_6_close' => '13:00', 'day_0_closed' => 'yes', 'open_text' => $t( 'Buka sekarang', 'Open now' ), 'closed_now_text' => $t( 'Sedang tutup', 'Closed now' ), 'closed_text' => $t( 'Tutup', 'Closed' ), 'note' => $t( 'Tutup di hari libur nasional.', 'Closed on public holidays.' ) ) ),
				) ) ), 42 ),
			), array( 'flex_direction_tablet' => 'column', 'flex_gap' => $gap( 48 ) ) ) ), array( 'padding' => array( 'unit' => 'px', 'top' => '24', 'right' => '20', 'bottom' => '80', 'left' => '20', 'isLinked' => false ) ) ),
			$band( array( $row( array(
				$col( array(
					$hd( $t( 'Cara ke sini', 'Getting here' ) ),
					$tx( $t( '<p>Tulis petunjuk yang benar-benar membantu: patokan yang mudah dilihat, sisi jalan, warna pagar, dan tempat parkir. Misalnya: "Di sebelah kiri jalan dari arah pasar, pagar hijau, parkir motor di depan."</p>', '<p>Write directions that really help: an easy landmark, which side of the road, the colour of the gate and where to park. For example: "On the left coming from the market, green gate, motorbike parking in front."</p>' ) ),
					$buttons( array( $bt( $t( 'Buka di Google Maps', 'Open in Google Maps' ), $map, 'dark' ) ) ),
				), 50 ),
				$col( array( $w( 'kla-faq-accordion', array( 'open_first' => 'yes', 'exclusive' => 'yes', 'schema' => 'yes', 'items' => array(
					array( '_id' => 'cq1', 'question' => $t( 'Perlu janji dulu sebelum datang?', 'Do I need an appointment?' ), 'answer' => $t( '<p>Tidak harus, tapi kabari lewat WhatsApp supaya ada yang menunggu.</p>', '<p>No, but let us know on WhatsApp so someone is there to meet you.</p>' ) ),
					array( '_id' => 'cq2', 'question' => $t( 'Ada parkir mobil?', 'Is there car parking?' ), 'answer' => $t( '<p>Parkir mobil ada di pinggir jalan, sekitar 50 meter dari pintu.</p>', '<p>There is street parking about 50 metres from the door.</p>' ) ),
					array( '_id' => 'cq3', 'question' => $t( 'Bisa dihubungi di luar jam buka?', 'Can I reach you outside opening hours?' ), 'answer' => $t( '<p>Pesan tetap masuk dan dibalas pagi berikutnya.</p>', '<p>Messages still come in and are answered the next morning.</p>' ) ),
				) ) ) ), 50 ),
			), array( 'flex_direction_tablet' => 'column', 'flex_gap' => $gap( 48 ) ) ) ), array( 'background_background' => 'classic', 'background_color' => $soft ) ),
			$closing(
				$t( 'Ada pertanyaan?', 'Have a question?' ),
				$t( 'Kirim pesan sekarang. Kalau di luar jam buka, kami balas pagi berikutnya.', 'Send a message now. Outside opening hours, we reply the next morning.' ),
				'demo' === $mode
					? array( 'phone' => $wa_number, 'message' => $t( 'Halo Karyalokart, saya lihat template Kontak dan jam buka dan mau tanya.', 'Hi Karyalokart, I saw the Contact and opening hours template and have a question.' ), 'label' => $t( 'Tanya Karyalokart soal template ini', 'Ask Karyalokart about this template' ) )
					: array( 'phone' => '', 'message' => $t( 'Halo, saya mau tanya.', 'Hi, I have a question.' ), 'label' => $t( 'Kirim pesan WhatsApp', 'Send a WhatsApp message' ) )
			),
		);
	};

	// Tour package list.
	$tpl_pages['tour-list'] = function ( $mode ) use ( $t, $w, $kli, $img, $tours, $link, $band, $row, $col, $hd, $tx, $bt, $buttons, $head2, $closing, $anchor, $wa_number, $soft, $ink, $gap, $px ) {
		$book = '#' . $t( 'pesan', 'book' );
		$list = array();
		foreach ( $tours as $i => $tour ) {
			$tour['cta_label'] = $t( 'Lihat detail', 'See details' );
			$tour['cta_link']  = ( 'demo' === $mode && 0 === $i ) ? $link( '/template/tour-detail/' ) : $anchor( $book );
			$list[]            = $tour;
		}
		return array(
			$band( array(
				$tx( '<p>' . $t( 'Tur grup kecil dan privat · Bali dan Jawa Timur', 'Small-group and private tours · Bali and East Java' ) . '</p>', '#f4f4f5', 16 ),
				$hd( $t( 'Paket tur untuk liburan yang tidak terburu-buru', 'Tour packages for a holiday without the rush' ), 'h1', 56, 36, '#ffffff' ),
				$tx( '<p>' . $t( 'Pilih paketnya, kami urus jemputan, hotel, tiket masuk dan pemandu.', 'Pick a package and we take care of pickup, hotel, entry tickets and guide.' ) . '</p>', '#f4f4f5', 19 ),
				$buttons( array( $bt( $t( 'Lihat paket', 'See packages' ), '#' . $t( 'paket', 'packages' ), 'light' ), $bt( $t( 'Tanya lewat WhatsApp', 'Ask on WhatsApp' ), $book, 'onphoto' ) ) ),
			), array(
				'min_height'                        => $px( 520 ),
				'min_height_mobile'                 => $px( 460 ),
				'flex_justify_content'              => 'flex-end',
				'flex_gap'                          => $gap( 12 ),
				'background_background'             => 'classic',
				'background_image'                  => $img( 'volcano' ),
				'background_position'               => 'center center',
				'background_size'                   => 'cover',
				'background_overlay_background'     => 'gradient',
				'background_overlay_color'          => 'rgba(9,9,11,0.2)',
				'background_overlay_color_b'        => 'rgba(9,9,11,0.82)',
				'background_overlay_gradient_angle' => array( 'unit' => 'deg', 'size' => 180, 'sizes' => array() ),
			) ),
			$band( array(
				$head2( $t( 'Semua paket', 'All packages' ), $t( 'Harga per orang. Grup kecil sampai 8 orang, atau privat untuk rombonganmu sendiri.', 'Prices per person. Small groups of up to 8, or private for your own party.' ) ),
				$w( 'kla-tour-grid', array( 'tours' => $list, 'lead' => 'yes', 'equal_height' => 'yes', 'columns' => '3', 'columns_tablet' => '2', 'columns_mobile' => '1' ) ),
			), array( '_element_id' => $t( 'paket', 'packages' ) ) ),
			$band( array(
				$head2( $t( 'Yang selalu termasuk', 'Always included' ) ),
				$w( 'kla-feature-grid', array( 'icon_bg' => '#ffffff', 'icon_color' => $ink, 'columns' => '4', 'columns_tablet' => '2', 'columns_mobile' => '1', 'items' => array(
					array( '_id' => 'a1', 'icon' => $kli( 'users' ), 'title' => $t( 'Grup kecil', 'Small groups' ), 'text' => $t( 'Paling banyak 8 orang per mobil.', 'At most 8 people per car.' ) ),
					array( '_id' => 'a2', 'icon' => $kli( 'compass' ), 'title' => $t( 'Pemandu lokal', 'Local guides' ), 'text' => $t( 'Tinggal di daerah yang dikunjungi.', 'They live where you are visiting.' ) ),
					array( '_id' => 'a3', 'icon' => $kli( 'wallet' ), 'title' => $t( 'Harga jelas', 'Clear prices' ), 'text' => $t( 'Yang termasuk dan tidak ditulis di tiap paket.', 'What is and is not included is listed for every package.' ) ),
					array( '_id' => 'a4', 'icon' => $kli( 'calendar' ), 'title' => $t( 'Ganti tanggal', 'Change of date' ), 'text' => $t( 'Gratis sekali, sampai 7 hari sebelum berangkat.', 'Free once, up to 7 days before departure.' ) ),
				) ) ),
			), array( 'background_background' => 'classic', 'background_color' => $soft ) ),
			$band( array(
				$head2( $t( 'Cara pesan', 'How to book' ) ),
				$w( 'kla-process-steps', array( 'marker_bg' => $soft, 'marker_color' => $ink, 'items' => array(
					array( '_id' => 's1', 'title' => $t( 'Pilih paket', 'Pick a package' ), 'text' => $t( 'Kirim nama paket, tanggal dan jumlah orang lewat WhatsApp.', 'Send the package, date and number of people on WhatsApp.' ), 'icon' => $kli( 'message' ) ),
					array( '_id' => 's2', 'title' => $t( 'Bayar uang muka', 'Pay a deposit' ), 'text' => $t( '30% untuk mengunci tanggal. Sisanya di hari pertama.', '30% to hold the date. The rest on day one.' ), 'icon' => $kli( 'wallet' ) ),
					array( '_id' => 's3', 'title' => $t( 'Terima itinerary', 'Get the itinerary' ), 'text' => $t( 'Jam jemput, hotel dan nomor pemandu dikirim H-3.', 'Pickup time, hotel and guide number arrive 3 days before.' ), 'icon' => $kli( 'calendar' ) ),
					array( '_id' => 's4', 'title' => $t( 'Berangkat', 'Go' ), 'text' => $t( 'Pemandu menunggu di titik jemput dengan papan nama.', 'Your guide waits at the pickup point with a name sign.' ), 'icon' => $kli( 'car' ) ),
				) ) ),
			) ),
			$band( array( $head2( $t( 'Kata tamu', 'What guests say' ), $t( 'Contoh ulasan. Ganti dengan ulasan asli dari tamumu, dengan izin mereka.', 'Sample reviews. Replace them with real reviews from your guests, with their permission.' ) ), $w( 'kla-testimonials', array( 'columns' => '3', 'columns_tablet' => '1', 'items' => array(
				array( '_id' => 'r1', 'quote' => $t( 'Pemandunya tahu jam yang pas supaya kami tidak kena ramai.', 'Our guide knew the right times to avoid the crowds.' ), 'name' => 'Rina', 'detail' => $t( 'Contoh ulasan, tur Ubud', 'Sample review, Ubud tour' ), 'rating' => '5' ),
				array( '_id' => 'r2', 'quote' => $t( 'Jemputan jam 1 pagi untuk Bromo datang tepat waktu.', 'The 1 a.m. pickup for Bromo was right on time.' ), 'name' => 'Budi', 'detail' => $t( 'Contoh ulasan, sunrise Bromo', 'Sample review, Bromo sunrise' ), 'rating' => '5' ),
				array( '_id' => 'r3', 'quote' => $t( 'Ganti tanggal karena anak sakit, diurus tanpa biaya.', 'We changed the date when our child was ill, at no cost.' ), 'name' => 'Sari', 'detail' => $t( 'Contoh ulasan tanpa rating', 'Sample review without a rating' ) ),
			) ) ) ), array( 'background_background' => 'classic', 'background_color' => $soft ) ),
			$closing(
				$t( 'Belum yakin pilih yang mana?', 'Not sure which one to pick?' ),
				$t( 'Ceritakan berapa hari kamu punya dan siapa yang ikut. Kami sarankan paket yang cocok.', 'Tell us how many days you have and who is coming. We will suggest a package that fits.' ),
				'demo' === $mode
					? array( 'phone' => $wa_number, 'message' => $t( 'Halo Karyalokart, saya lihat template Daftar paket tur dan mau tanya.', 'Hi Karyalokart, I saw the Tour package list template and have a question.' ), 'label' => $t( 'Tanya Karyalokart soal template ini', 'Ask Karyalokart about this template' ) )
					: array( 'phone' => '', 'message' => $t( 'Halo, saya mau tanya paket tur.', 'Hi, I would like to ask about your tour packages.' ), 'label' => $t( 'Tanya lewat WhatsApp', 'Ask on WhatsApp' ) )
			),
		);
	};

	$tpl_index = $save(
		$t( 'template', 'templates' ),
		'Template',
		$t( 'Template halaman Elementor gratis untuk situs travel dan usaha kecil: detail tur, daftar paket tur, landing page UMKM, menu kafe dan halaman kontak. Lihat demonya, lalu unduh dan impor ke Elementor.', 'Free Elementor page templates for travel and small-business sites: a tour detail page, a tour list, a small-business landing page, a café menu and a contact page. See the demo, then download and import it into Elementor.' ),
		array( $box( 'kls-section kls-section--first kls-section--last', array(
			$text( '<div class="kls-index-head"><h1>' . $t( 'Template siap pakai', 'Ready-made templates' ) . '</h1><p class="kls-lead">' . $t( 'Halaman utuh yang tinggal diimpor ke Elementor lalu diganti isinya. Dibuat dari widget Elementor gratis dan widget Karyalokart, jadi tidak perlu Elementor Pro.', 'Whole pages you import into Elementor and fill with your own content. Built from free Elementor widgets and the Karyalokart widgets, so Elementor Pro is not needed.' ) . '</p></div>' ),
			$sc( '[kls_templates steps="yes" level="2"]' ),
		) ) ),
		'en' === $lang ? $home : 0
	);
	$tpl_dir = ABSPATH . 'unduh/templates/';
	wp_mkdir_p( $tpl_dir );
	foreach ( kls_templates() as $slug => $tpl ) {
		$save(
			$slug,
			sprintf( $t( 'Template %s', '%s template' ), $tpl['name'] ),
			$tpl['summary'],
			array_merge(
				array( $box( 'kls-section kls-section--first kls-tpl-top', array( $sc( '[kls_template_head slug="' . $slug . '"]' ) ) ) ),
				$tpl_pages[ $slug ]( 'demo' )
			),
			$tpl_index
		);
		$export = array(
			'version'       => '0.4',
			'title'         => 'Karyalokart: ' . $tpl['name'],
			'type'          => 'page',
			'page_settings' => array(),
			'content'       => $tpl_pages[ $slug ]( 'export' ),
		);
		if ( false === file_put_contents( $tpl_dir . kls_template_file( $slug, $lang ), wp_json_encode( $export, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) ) ) {
			WP_CLI::warning( 'Could not write ' . $tpl_dir . kls_template_file( $slug, $lang ) );
		}
	}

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
