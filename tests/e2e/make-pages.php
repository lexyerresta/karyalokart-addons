<?php
// Test fixture pages. Content is clearly labelled test data, never shipped.
$img = function ( $id ) { return array( 'id' => $id, 'url' => wp_get_attachment_url( $id ) ); };
$n = 0;
$w = function ( $type, $settings ) use ( &$n ) {
	$n++;
	return array( 'id' => 'w' . $n . substr( md5( $type . $n ), 0, 4 ), 'elType' => 'widget', 'widgetType' => $type, 'settings' => $settings, 'elements' => array() );
};
$box = function ( $children, $settings = array() ) use ( &$n ) {
	$n++;
	return array( 'id' => 'c' . $n . 'abc', 'elType' => 'container', 'settings' => $settings, 'elements' => $children );
};
$tour = function ( $i, $extra = array() ) use ( $img ) {
	return array_merge( array(
		'_id' => 'tour' . $i, 'image' => $img( 4 + $i ), 'title' => "Test tour $i with a longer title to wrap", 'location' => "Test place $i",
		'duration' => "$i days", 'description' => 'Test description text for layout checks.', 'price_prefix' => 'From',
		'price' => '1.250.000', 'currency' => 'IDR', 'currency_place' => 'before', 'original_price' => $i === 2 ? '1.500.000' : '',
		'label' => $i === 1 ? 'Test label' : '', 'cta_label' => 'View tour', 'cta_link' => array( 'url' => '/sample-page/', 'is_external' => $i === 3 ? 'on' : '', 'nofollow' => '' ),
	), $extra );
};
$pages = array(
	'kla-tour-card' => array( $box( array(
		$w( 'kla-tour-card', array_diff_key( $tour( 1 ), array( '_id' => 1 ) ) ),
		$w( 'kla-tour-card', array() ),
		$w( 'kla-tour-card', array_merge( array_diff_key( $tour( 2 ), array( '_id' => 1 ) ), array( 'layout' => 'side', 'cta_link' => array( 'url' => 'javascript:alert(1)' ) ) ) ),
	) ) ),
	'kla-tour-grid' => array( $box( array( $w( 'kla-tour-grid', array( 'tours' => array( $tour( 1 ), $tour( 2 ), $tour( 3 ), $tour( 4 ), array( '_id' => 'empty' ) ), 'lead' => 'yes', 'equal_height' => 'yes' ) ) ) ) ),
	'kla-itinerary' => array( $box( array_map( function ( $mode ) use ( $w, $img ) {
		return $w( 'kla-tour-itinerary', array( 'presentation' => $mode, 'open_first' => 'yes', 'days' => array(
			array( '_id' => 'd1', 'day_title' => "Test arrival ($mode)", 'location' => 'Test town', 'summary' => 'Afternoon check-in', 'description' => '<p>Test day description.</p>', 'image' => $img( 7 ) ),
			array( '_id' => 'd2', 'day_title' => 'Test second day', 'description' => '<p>Second day text.</p><script>alert(1)</script>' ),
			array( '_id' => 'd3', 'day_label' => 'Final day', 'day_title' => 'Test departure', 'location' => 'Test airport' ),
			array( '_id' => 'd4' ),
		) ) );
	}, array( 'timeline', 'stacked', 'accordion' ) ), array( 'flex_direction' => 'column' ) ) ),
	'kla-gallery' => array( $box( array( $w( 'kla-destination-gallery', array( 'images' => array_map( $img, array( 5, 6, 7, 8, 9, 10 ) ), 'layout' => 'lead', 'link_to' => 'lightbox' ) ) ) ) ),
	'kla-pricing' => array( $box( array(
		$w( 'kla-pricing-table', array( 'plan_name' => 'Test basic', 'price' => '500.000', 'currency' => 'IDR', 'period' => 'per person', 'description' => 'Test plan description.', 'cta_label' => 'Choose this package', 'cta_link' => array( 'url' => '/sample-page/' ),
			'features' => array( array( '_id' => 'f1', 'text' => 'Test item one', 'included' => 'yes' ), array( '_id' => 'f2', 'text' => 'Test item two', 'included' => '' ) ) ) ),
		$w( 'kla-pricing-table', array( 'plan_name' => 'Test plus', 'price' => '900.000', 'currency' => 'IDR', 'period' => 'per person', 'highlight' => 'yes', 'highlight_label' => 'Test highlight label', 'cta_label' => 'Choose this package', 'cta_link' => array( 'url' => '/sample-page/' ), 'note' => 'Test note.',
			'features' => array( array( '_id' => 'f3', 'text' => 'Test item one', 'included' => 'yes' ), array( '_id' => 'f4', 'text' => 'Test item two', 'included' => 'yes' ) ) ) ),
		$w( 'kla-pricing-table', array() ),
	), array( 'flex_direction' => 'row', 'flex_direction_mobile' => 'column', 'align_items' => 'stretch' ) ) ),
	'kla-whatsapp' => array( $box( array(
		$w( 'kla-whatsapp-cta', array( 'phone' => '+62 (812) 0000-0000', 'message' => 'Halo, saya mau tanya paket & harga? 100%' ) ),
		$w( 'kla-whatsapp-cta', array( 'phone' => '0812 0000 0000' ) ),
		$w( 'kla-whatsapp-cta', array( 'phone' => '6281200000000', 'label' => '', 'new_tab' => '', 'align' => 'stretch' ) ),
	), array( 'flex_direction' => 'column' ) ) ),
	'kla-trip-facts' => array( $box( array(
		$w( 'kla-trip-facts', array( 'heading' => 'Test trip facts', 'facts' => array(
			array( '_id' => 'a1', 'label' => 'Duration', 'value' => '3 days, 2 nights' ),
			array( '_id' => 'a2', 'label' => 'Group size', 'value' => '' ),
			array( '_id' => 'a3', 'label' => 'Difficulty', 'value' => 'Moderate' ),
			array( '_id' => 'a4', 'label' => 'Pickup', 'value' => 'Test hotel lobby in a long place name for wrapping checks' ),
			array( '_id' => 'a5', 'label' => 'Guide languages', 'value' => '<b>English</b>, Bahasa Indonesia' ),
		) ) ),
		$w( 'kla-trip-facts', array() ),
	), array( 'flex_direction' => 'column' ) ) ),
	'kla-inclusions' => array( $box( array(
		$w( 'kla-inclusions', array( 'included_items' => "Test hotel two nights\nTest breakfast\n\n  Test guide  ", 'excluded_items' => "Test flights\nTest tips" ) ),
		$w( 'kla-inclusions', array( 'included_items' => "Only included item", 'excluded_heading' => 'Not included' ) ),
		$w( 'kla-inclusions', array() ),
	), array( 'flex_direction' => 'column' ) ) ),
	'kla-best-time' => array( $box( array(
		$w( 'kla-best-time', array( 'heading' => 'Test best time', 'month_1' => 'poor', 'month_2' => 'poor', 'month_4' => 'good', 'month_5' => 'best', 'month_6' => 'best', 'month_7' => 'best', 'month_8' => 'best', 'month_9' => 'good', 'month_12' => 'evil',
			'note_7' => 'Test note: dry season, busy trails', 'note_1' => 'Test note: heavy rain' ) ),
		$w( 'kla-best-time', array() ),
	), array( 'flex_direction' => 'column' ) ) ),
	'kla-route' => array( $box( array_map( function ( $dir ) use ( $w ) {
		return $w( 'kla-route-stops', array( 'direction' => $dir, 'stops' => array(
			array( '_id' => 's1', 'name' => "Test airport ($dir)", 'note' => 'Test pickup note', 'leg' => '1 h by car' ),
			array( '_id' => 's2', 'name' => 'Test town', 'leg' => '2 h 30 min by car, 85 km' ),
			array( '_id' => 's3', 'leg' => '' ),
			array( '_id' => 's4', 'name' => 'Test final stop with a long name for wrapping', 'leg' => 'should not show' ),
		) ) );
	}, array( 'vertical', 'horizontal' ) ), array( 'flex_direction' => 'column' ) ) ),
	'kla-departures' => array( $box( array(
		$w( 'kla-departure-dates', array( 'heading' => 'Test departures', 'cta_label' => 'Book', 'departures' => array(
			array( '_id' => 'p1', 'start' => gmdate( 'Y-m-d', strtotime( '+60 days' ) ), 'price' => 'IDR 4.500.000', 'status' => 'Test open', 'link' => array( 'url' => '/sample-page/' ) ),
			array( '_id' => 'p2', 'start' => gmdate( 'Y-m-d', strtotime( '+20 days' ) ), 'end' => gmdate( 'Y-m-d', strtotime( '+23 days' ) ), 'price' => 'IDR 4.200.000', 'status' => 'Test full', 'closed' => 'yes', 'link' => array( 'url' => '/sample-page/' ) ),
			array( '_id' => 'p3', 'start' => gmdate( 'Y-m-d', strtotime( '-20 days' ) ), 'price' => 'PAST ROW', 'status' => 'past' ),
			array( '_id' => 'p4', 'start' => 'not a date', 'price' => 'BAD ROW' ),
			array( '_id' => 'p5', 'start' => gmdate( 'Y-m-d', strtotime( '+90 days' ) ), 'end' => gmdate( 'Y-m-d', strtotime( '+80 days' ) ), 'link' => array( 'url' => 'javascript:alert(1)' ) ),
		) ) ),
		$w( 'kla-departure-dates', array( 'departures' => array( array( '_id' => 'q1', 'start' => gmdate( 'Y-m-d', strtotime( '-5 days' ) ) ) ) ) ),
	), array( 'flex_direction' => 'column' ) ) ),
	'kla-packing' => array( $box( array(
		$w( 'kla-packing-checklist', array( 'heading' => 'Test packing list', 'groups' => array(
			array( '_id' => 'g1', 'group' => 'Test clothing', 'items' => "Rain jacket\nWalking shoes\nHat" ),
			array( '_id' => 'g2', 'group' => '', 'items' => "Sunscreen\nTest item with a long name that should wrap on narrow phones" ),
			array( '_id' => 'g3', 'group' => 'Empty group', 'items' => '' ),
		) ) ),
		$w( 'kla-packing-checklist', array() ),
	), array( 'flex_direction' => 'column' ) ) ),
	'kla-compare' => array( $box( array(
		$w( 'kla-image-comparison', array( 'first_image' => $img( 7 ), 'second_image' => $img( 8 ), 'first_label' => 'Test before', 'second_label' => 'Test after', 'start' => array( 'unit' => '%', 'size' => 40 ) ) ),
		$w( 'kla-image-comparison', array( 'first_image' => $img( 7 ) ) ),
	), array( 'flex_direction' => 'column' ) ) ),
	'kla-faq' => array( $box( array(
		$w( 'kla-faq-accordion', array( 'open_first' => 'yes', 'exclusive' => 'yes', 'schema' => 'yes', 'items' => array(
			array( '_id' => 'q1', 'question' => 'Test question one?', 'answer' => '<p>Test answer one with <a href="/sample-page/">a link</a>.</p>' ),
			array( '_id' => 'q2', 'question' => 'Test question two with a long text that wraps on phones?', 'answer' => 'Plain answer two.<script>alert(1)</script>' ),
			array( '_id' => 'q3', 'question' => 'Question without answer', 'answer' => '' ),
			array( '_id' => 'q4', 'question' => 'Test question </script><b>three</b>?', 'answer' => '<p>Answer three.</p>' ),
		) ) ),
		$w( 'kla-faq-accordion', array() ),
	), array( 'flex_direction' => 'column' ) ) ),
);
foreach ( $pages as $slug => $data ) {
	$existing = get_page_by_path( $slug );
	if ( $existing ) { wp_delete_post( $existing->ID, true ); }
	$id = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $slug, 'post_name' => $slug ) );
	update_post_meta( $id, '_elementor_edit_mode', 'builder' );
	update_post_meta( $id, '_elementor_template_type', 'wp-page' );
	update_post_meta( $id, '_elementor_version', ELEMENTOR_VERSION );
	update_post_meta( $id, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
	echo "$slug $id\n";
}
\Elementor\Plugin::$instance->files_manager->clear_cache();
