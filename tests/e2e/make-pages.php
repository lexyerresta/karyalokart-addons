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
