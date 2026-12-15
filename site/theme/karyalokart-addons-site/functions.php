<?php
/**
 * Karyalokart Addons site: child theme of Hello Elementor for addons.karyalokart.com.
 *
 * Text sections are shortcodes so the widget list lives in one place (inc/data.php);
 * live demos are the plugin's own widgets placed with Elementor by site/build-site.php.
 *
 * @package Karyalokart\AddonsSite
 */

defined( 'ABSPATH' ) || exit;

define( 'KLS_VERSION', '1.1.0' );

require __DIR__ . '/inc/i18n.php';
require __DIR__ . '/inc/data.php';

add_action(
	'wp_enqueue_scripts',
	static function () {
		wp_dequeue_style( 'hello-elementor-header-footer' );
		wp_enqueue_style( 'kls', get_stylesheet_uri(), array( 'hello-elementor-theme-style' ), (string) filemtime( get_stylesheet_directory() . '/style.css' ) );
		if ( is_page( array( 'ikon', 'icons' ) ) ) {
			wp_enqueue_script( 'kls-icons', get_stylesheet_directory_uri() . '/assets/icons.js', array(), (string) filemtime( get_stylesheet_directory() . '/assets/icons.js' ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
		}
		wp_enqueue_script( 'kls-nav', get_stylesheet_directory_uri() . '/nav.js', array(), (string) filemtime( get_stylesheet_directory() . '/nav.js' ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
	},
	20
);

add_action(
	'wp_head',
	static function () {
		$dir = get_stylesheet_directory_uri() . '/fonts/';
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( $dir . 'geist.woff2' ) );
		$icons = get_stylesheet_directory_uri() . '/assets/';
		printf( '<link rel="icon" href="%s" sizes="32x32">' . "\n", esc_url( $icons . 'icon-32.png?v=' . filemtime( get_theme_file_path( 'assets/icon-32.png' ) ) ) );
		printf( '<link rel="icon" href="%s" sizes="512x512">' . "\n", esc_url( $icons . 'icon-512.png?v=' . filemtime( get_theme_file_path( 'assets/icon-512.png' ) ) ) );
		printf( '<link rel="apple-touch-icon" href="%s">' . "\n", esc_url( $icons . 'icon-180.png?v=' . filemtime( get_theme_file_path( 'assets/icon-180.png' ) ) ) );
		if ( is_singular() && has_excerpt() ) {
			printf( '<meta name="description" content="%s">' . "\n", esc_attr( wp_strip_all_tags( get_the_excerpt() ) ) );
		}
	},
	1
);

// Each page sets its own H1 in the content.
add_filter( 'hello_elementor_page_title', '__return_false' );
add_filter( 'hello_elementor_description_meta_tag', '__return_false' );

add_action(
	'init',
	static function () {
		add_post_type_support( 'page', 'excerpt' );
	}
);

/**
 * Current page slug when it is a widget demo page, else ''.
 */
function kls_current_widget(): string {
	if ( ! is_page() ) {
		return '';
	}
	$post   = get_post();
	$parent = $post && $post->post_parent ? get_post( $post->post_parent ) : null;
	if ( ! $parent || ! in_array( $parent->post_name, array( 'widget', 'widgets' ), true ) ) {
		return '';
	}
	return isset( kls_widgets()[ $post->post_name ] ) ? $post->post_name : '';
}

function kls_widget_url( string $slug ): string {
	return kls_url( '/widget/' . $slug . '/' );
}

function kls_logo( string $class = '' ): string {
	return sprintf(
		'<span class="kls-logo %1$s"><img src="%2$s" width="355" height="166" alt="Karyalokart"></span>',
		esc_attr( $class ),
		esc_url( get_stylesheet_directory_uri() . '/assets/logo-karyalokart.png' )
	);
}

function kls_buffer( callable $render ): string {
	ob_start();
	$render();
	return (string) ob_get_clean();
}

/**
 * [kls_hero] Home intro.
 */
add_shortcode(
	'kls_hero',
	static fn() => kls_buffer(
		static function () {
			$r = kls_release();
			?>
			<div class="kls-hero">
				<p class="kls-byline"><?php echo esc_html( kls_t( 'Add-on Elementor dari', 'Elementor add-on by' ) ); ?> <a href="https://karyalokart.com/"><?php echo kls_logo( 'kls-logo--inline' ); // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts. ?></a></p>
				<h1 class="kls-hero__title"><?php echo esc_html( sprintf( kls_t( '%d widget Elementor, siap pakai untuk situs travel dan usaha kecil.', '%d Elementor widgets, ready for travel and small-business sites.' ), kls_count() ) ); ?></h1>
				<p class="kls-lead"><?php echo esc_html( kls_t( 'Kartu tur, itinerary per hari, tanggal keberangkatan, tabel harga, FAQ dan lainnya. Gratis, open source, dan cukup dengan Elementor versi gratis.', 'Tour cards, day-by-day itineraries, departure dates, pricing tables, FAQs and more. Free, open source, and the free version of Elementor is all you need.' ) ); ?></p>
				<div class="kls-actions">
					<a class="kls-button kls-button--brand" href="<?php echo esc_url( $r['zip'] ); ?>" download><?php echo esc_html( kls_t( 'Unduh plugin', 'Download plugin' ) ); ?> <?php echo esc_html( $r['version'] ); ?></a>
					<a class="kls-button kls-button--outline" href="#<?php echo esc_attr( kls_t( 'contoh', 'examples' ) ); ?>"><?php echo esc_html( kls_t( 'Coba widgetnya', 'Try the widgets' ) ); ?></a>
				</div>
				<ul class="kls-icon-strip" role="list" aria-label="<?php echo esc_attr( kls_count() . ' ' . kls_t( 'widget', 'widgets' ) ); ?>">
					<?php foreach ( kls_widgets() as $slug => $w ) : ?>
						<li><a href="<?php echo esc_url( kls_widget_url( $slug ) ); ?>" title="<?php echo esc_attr( $w['name'] ); ?>"><?php echo kls_icon( $slug ); // phpcs:ignore WordPress.Security.EscapeOutput -- SVG from the theme folder. ?><span class="screen-reader-text"><?php echo esc_html( $w['name'] ); ?></span></a></li>
					<?php endforeach; ?>
				</ul>
				<p class="kls-meta"><span>v<?php echo esc_html( $r['version'] ); ?></span><span>GPLv2</span><span>WordPress <?php echo esc_html( $r['wp'] ); ?>+</span><span>Elementor <?php echo esc_html( $r['el'] ); ?>+ <?php echo esc_html( kls_t( 'gratis', 'free' ) ); ?></span><a href="<?php echo esc_url( $r['repo'] ); ?>">GitHub</a></p>
			</div>
			<?php
		}
	)
);

/**
 * [kls_section_head title="" lead="" id=""] Heading block used between home sections.
 */
add_shortcode(
	'kls_section_head',
	static function ( $atts ) {
		$a = shortcode_atts( array( 'title' => '', 'lead' => '', 'id' => '' ), $atts );
		return sprintf(
			'<div class="kls-section-head"%1$s><h2>%2$s</h2>%3$s</div>',
			$a['id'] ? ' id="' . esc_attr( $a['id'] ) . '"' : '',
			esc_html( $a['title'] ),
			$a['lead'] ? '<p class="kls-lead">' . esc_html( $a['lead'] ) . '</p>' : ''
		);
	}
);

/**
 * [kls_card slug=""] Header of an example card: icon, widget name, link to its demo page.
 */
add_shortcode(
	'kls_card',
	static function ( $atts ) {
		$slug = sanitize_key( $atts['slug'] ?? '' );
		$all  = kls_widgets();
		if ( ! isset( $all[ $slug ] ) ) {
			return '';
		}
		return sprintf(
			'<div class="kls-card__head">%1$s<span class="kls-card__name">%2$s</span><a class="kls-card__link" href="%3$s">%4$s<span class="screen-reader-text"> %2$s</span></a></div>',
			kls_icon( $slug ),
			esc_html( $all[ $slug ]['name'] ),
			esc_url( kls_widget_url( $slug ) ),
			esc_html( kls_t( 'Detail', 'Details' ) )
		);
	}
);

/**
 * [kls_panel] The widget icons as they sit in the Elementor panel: icon above, name below.
 */
add_shortcode(
	'kls_panel',
	static fn() => kls_buffer(
		static function () {
			?>
			<div class="kls-panel">
				<div class="kls-panel__bar">
					<span class="kls-panel__search" aria-hidden="true"><?php echo esc_html( kls_t( 'Cari widget...', 'Search widget...' ) ); ?></span>
					<span class="kls-panel__cat">Karyalokart <span class="kls-mono"><?php echo esc_html( (string) kls_count() ); ?></span></span>
				</div>
				<ul class="kls-panel__grid" role="list">
					<?php foreach ( kls_widgets() as $slug => $w ) : ?>
						<li>
							<a class="kls-panel__item" href="<?php echo esc_url( kls_widget_url( $slug ) ); ?>">
								<?php echo kls_icon( $slug ); // phpcs:ignore WordPress.Security.EscapeOutput -- SVG from the theme folder. ?>
								<span><?php echo esc_html( $w['name'] ); ?></span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
			<?php
		}
	)
);

/**
 * Icon groups from the active plugin, with names in the page language. Empty when the plugin is not active.
 *
 * @return array<string, array{0: string, 1: string[]}> Group key => [label, icon names].
 */
function kls_icon_groups(): array {
	if ( ! class_exists( '\Karyalokart\Addons\Elementor\IconLibrary' ) ) {
		return array();
	}
	$labels = array(
		'travel'        => array( 'Travel', 'Travel' ),
		'business'      => array( 'Bisnis', 'Business' ),
		'shopping'      => array( 'Belanja dan uang', 'Shopping and money' ),
		'food'          => array( 'Kuliner', 'Food' ),
		'nature'        => array( 'Alam', 'Nature' ),
		'weather'       => array( 'Cuaca', 'Weather' ),
		'animals'       => array( 'Hewan', 'Animals' ),
		'property'      => array( 'Properti dan rumah', 'Property and home' ),
		'health'        => array( 'Kesehatan', 'Health' ),
		'education'     => array( 'Pendidikan', 'Education' ),
		'people'        => array( 'Orang', 'People' ),
		'communication' => array( 'Komunikasi', 'Communication' ),
		'devices'       => array( 'Perangkat', 'Devices' ),
		'media'         => array( 'Media', 'Media' ),
		'files'         => array( 'File dan folder', 'Files and folders' ),
		'charts'        => array( 'Grafik', 'Charts' ),
		'text'          => array( 'Teks', 'Text' ),
		'layout'        => array( 'Tata letak', 'Layout' ),
		'arrows'        => array( 'Panah', 'Arrows' ),
		'shapes'        => array( 'Bentuk dan angka', 'Shapes and numbers' ),
		'interface'     => array( 'Antarmuka', 'Interface' ),
		'sports'        => array( 'Olahraga', 'Sports' ),
		'tools'         => array( 'Perkakas dan jasa', 'Tools and services' ),
		'code'          => array( 'Kode', 'Code' ),
	);
	$svgs   = \Karyalokart\Addons\Elementor\IconLibrary::svgs();
	$groups = array();
	foreach ( \Karyalokart\Addons\Elementor\IconLibrary::groups() as $key => $names ) {
		$names = array_values( array_filter( (array) $names, static fn( $n ) => isset( $svgs[ $n ] ) ) );
		if ( $names ) {
			$label          = $labels[ $key ] ?? array( ucfirst( (string) $key ), ucfirst( (string) $key ) );
			$groups[ $key ] = array( kls_t( $label[0], $label[1] ), $names );
		}
	}
	return $groups;
}

/**
 * One icon as inline SVG.
 */
function kls_icon_svg( string $name, int $size = 24 ): string {
	$svgs = class_exists( '\Karyalokart\Addons\Elementor\IconLibrary' ) ? \Karyalokart\Addons\Elementor\IconLibrary::svgs() : array();
	if ( ! isset( $svgs[ $name ] ) ) {
		return '';
	}
	return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="' . $size . '" height="' . $size . '" aria-hidden="true" focusable="false">' . $svgs[ $name ] . '</svg>';
}

/**
 * [kls_icon_kinds] Home page cards: one per icon group with a few sample icons, linking into the catalogue.
 */
add_shortcode(
	'kls_icon_kinds',
	static fn( $atts ) => kls_buffer(
		static function () use ( $atts ) {
			$atts   = shortcode_atts( array( 'groups' => '' ), $atts );
			$groups = kls_icon_groups();
			if ( ! $groups ) {
				return;
			}
			$total = array_sum( array_map( static fn( $g ) => count( $g[1] ), $groups ) );
			$base  = kls_url( '/ikon/' );
			?>
			<ul class="kls-kinds" role="list">
				<?php
				// Every group by default, so the card counts add up to the total; groups="a,b" shows a subset.
				$featured = '' === $atts['groups'] ? array_keys( $groups ) : array_map( 'trim', explode( ',', $atts['groups'] ) );
				foreach ( $featured as $key ) :
					if ( ! isset( $groups[ $key ] ) ) {
						continue;
					}
					// Sample from the drawn icons, not the badge variants, so each card shows six different things.
					$plain = array_values( array_filter( $groups[ $key ][1], static fn( $n ) => false === strpos( \Karyalokart\Addons\Elementor\IconLibrary::svgs()[ $n ], '<mask' ) ) );
					?>
					<li>
						<a class="kls-kind" href="<?php echo esc_url( $base . '#' . $key ); ?>">
							<span class="kls-kind__head">
								<span class="kls-kind__title"><?php echo esc_html( $groups[ $key ][0] ); ?></span>
								<span class="kls-kind__count"><?php echo esc_html( kls_num( count( $groups[ $key ][1] ) ) ); ?></span>
							</span>
							<span class="kls-kind__icons">
								<?php
								foreach ( array_slice( $plain, 0, 6 ) as $name ) {
									echo kls_icon_svg( $name ); // phpcs:ignore WordPress.Security.EscapeOutput -- plugin's generated icon file.
								}
								?>
							</span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
			<?php $rest = array_diff_key( $groups, array_flip( $featured ) ); ?>
			<?php if ( $rest ) : ?>
				<nav class="kls-kinds__rest" aria-label="<?php echo esc_attr( kls_t( 'Kategori ikon lainnya', 'More icon categories' ) ); ?>">
					<span><?php echo esc_html( kls_t( 'Kategori lain:', 'More categories:' ) ); ?></span>
					<ul role="list">
						<?php foreach ( $rest as $key => $group ) : ?>
							<li><a class="kls-chip" href="<?php echo esc_url( $base . '#' . $key ); ?>"><?php echo esc_html( $group[0] ); ?> <span><?php echo esc_html( (string) count( $group[1] ) ); ?></span></a></li>
						<?php endforeach; ?>
					</ul>
				</nav>
			<?php endif; ?>
			<p class="kls-kinds__more">
				<a class="kls-button kls-button--brand" href="<?php echo esc_url( $base ); ?>"><?php echo esc_html( sprintf( kls_t( 'Buka katalog %s ikon', 'Browse all %s icons' ), kls_num( $total ) ) ); ?></a>
				<span><?php echo esc_html( sprintf( kls_t( '%d kategori, cari dengan nama, salin atau unduh SVG.', '%d categories, search by name, copy or download the SVG.' ), count( $groups ) ) ); ?></span>
			</p>
			<?php
		}
	)
);

/**
 * [kls_icon_catalog] Every icon, grouped, with search, category filter and a detail dialog (assets/icons.js).
 * Without JavaScript the full grouped grid still shows.
 */
add_shortcode(
	'kls_icon_catalog',
	static fn() => kls_buffer(
		static function () {
			$groups = kls_icon_groups();
			if ( ! $groups ) {
				return;
			}
			$total = array_sum( array_map( static fn( $g ) => count( $g[1] ), $groups ) );
			?>
			<div class="kls-icons" data-total="<?php echo esc_attr( (string) $total ); ?>"
				data-text-count="<?php echo esc_attr( kls_t( '%d ikon', '%d icons' ) ); ?>"
				data-text-part="<?php echo esc_attr( kls_t( '%1$s dari %2$s ikon', '%1$s of %2$s icons' ) ); ?>"
				data-text-none="<?php echo esc_attr( kls_t( 'Tidak ada ikon untuk "%s". Coba kata lain dalam bahasa Inggris, misalnya plane atau user.', 'No icons for "%s". Try another word, for example plane or user.' ) ); ?>"
				data-text-copied="<?php echo esc_attr( kls_t( 'Tersalin', 'Copied' ) ); ?>">
				<header class="kls-index-head kls-icons__intro">
					<h1><?php echo esc_html( sprintf( kls_t( '%s ikon untuk Elementor', '%s icons for Elementor' ), kls_num( $total ) ) ); ?></h1>
					<p class="kls-lead"><?php echo esc_html( kls_t( 'Gratis, ikut di plugin Karyalokart Addons. Garis 2px di grid 24, jadi tetap tajam dari 16 sampai 64 piksel. Klik ikon untuk menyalin kata carinya, lalu tempel di pemilih ikon Elementor pada tab Karyalokart.', 'Free, included in the Karyalokart Addons plugin. A 2px stroke on a 24 grid, sharp from 16 to 64 pixels. Click an icon to copy its search term, then paste it into the Elementor icon picker on the Karyalokart tab.' ) ); ?></p>
				</header>
				<div class="kls-icons__bar">
					<div class="kls-icons__search">
						<label class="kls-sr" for="kls-icon-q"><?php echo esc_html( kls_t( 'Cari ikon', 'Search icons' ) ); ?></label>
						<?php echo kls_icon_svg( 'search', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput -- plugin's generated icon file. ?>
						<input id="kls-icon-q" type="search" autocomplete="off" spellcheck="false" placeholder="<?php echo esc_attr( kls_t( 'Cari ikon, misalnya calendar', 'Search icons, for example calendar' ) ); ?>">
						<span class="kls-icons__count" aria-live="polite"><?php echo esc_html( sprintf( kls_t( '%s ikon', '%s icons' ), kls_num( $total ) ) ); ?></span>
					</div>
					<div class="kls-icons__chips" role="group" aria-label="<?php echo esc_attr( kls_t( 'Kategori', 'Category' ) ); ?>">
						<button type="button" class="kls-chip" data-group="" aria-pressed="true"><?php echo esc_html( kls_t( 'Semua', 'All' ) ); ?></button>
						<?php foreach ( $groups as $key => $group ) : ?>
							<button type="button" class="kls-chip" data-group="<?php echo esc_attr( $key ); ?>" aria-pressed="false"><?php echo esc_html( $group[0] ); ?> <span><?php echo esc_html( (string) count( $group[1] ) ); ?></span></button>
						<?php endforeach; ?>
					</div>
				</div>
				<p class="kls-icons__none" hidden></p>
				<?php foreach ( $groups as $key => $group ) : ?>
					<section class="kls-icons__group" id="<?php echo esc_attr( $key ); ?>" data-group="<?php echo esc_attr( $key ); ?>" data-label="<?php echo esc_attr( strtolower( $group[0] ) ); ?>">
						<h2><?php echo esc_html( $group[0] ); ?> <span><?php echo esc_html( (string) count( $group[1] ) ); ?></span></h2>
						<ul class="kls-icons__grid" role="list">
							<?php foreach ( $group[1] as $name ) : ?>
								<li data-name="<?php echo esc_attr( $name ); ?>"><button type="button" class="kls-icons__item"><?php echo kls_icon_svg( $name ); // phpcs:ignore WordPress.Security.EscapeOutput -- plugin's generated icon file. ?><span><?php echo esc_html( $name ); ?></span></button></li>
							<?php endforeach; ?>
						</ul>
					</section>
				<?php endforeach; ?>
				<dialog class="kls-icon-dialog" aria-labelledby="kls-icon-dialog-name">
					<div class="kls-icon-dialog__preview">
						<span class="kls-icon-dialog__big"></span>
						<span class="kls-icon-dialog__sizes"><span data-size="16"></span><span data-size="24"></span><span data-size="32"></span></span>
					</div>
					<div class="kls-icon-dialog__body">
						<h2 id="kls-icon-dialog-name"></h2>
						<p><?php echo esc_html( kls_t( 'Di Elementor: buka pemilih ikon, pilih tab Karyalokart, lalu ketik', 'In Elementor: open the icon picker, choose the Karyalokart tab and type' ) ); ?> <code class="kls-icon-dialog__term"></code></p>
						<div class="kls-icon-dialog__actions">
							<button type="button" class="kls-button kls-button--brand" data-act="name"><?php echo esc_html( kls_t( 'Salin kata cari', 'Copy search term' ) ); ?></button>
							<button type="button" class="kls-button kls-button--outline" data-act="svg"><?php echo esc_html( kls_t( 'Salin SVG', 'Copy SVG' ) ); ?></button>
							<button type="button" class="kls-button kls-button--outline" data-act="download"><?php echo esc_html( kls_t( 'Unduh SVG', 'Download SVG' ) ); ?></button>
						</div>
						<p class="kls-icon-dialog__status" aria-live="polite"></p>
					</div>
					<button type="button" class="kls-icon-button kls-icon-dialog__close" data-act="close" aria-label="<?php echo esc_attr( kls_t( 'Tutup', 'Close' ) ); ?>"><?php echo kls_icon_svg( 'x', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput -- plugin's generated icon file. ?></button>
				</dialog>
			</div>
			<?php
		}
	)
);

/**
 * Preview image of a page template, from the theme's assets/templates folder. Empty when there is none yet.
 */
function kls_template_image( string $slug ): string {
	$file = '/assets/templates/' . $slug . '.jpg';
	return is_readable( get_stylesheet_directory() . $file ) ? get_stylesheet_directory_uri() . $file . '?v=' . filemtime( get_stylesheet_directory() . $file ) : '';
}

/**
 * Download URL of a page template's Elementor file in the current language.
 */
function kls_template_download( string $slug ): string {
	return home_url( '/unduh/templates/' . kls_template_file( $slug ) );
}

/**
 * The widgets a template uses, as links to their demo pages.
 */
function kls_template_widgets( array $slugs ): string {
	$all   = kls_widgets();
	$links = array();
	foreach ( $slugs as $slug ) {
		if ( isset( $all[ $slug ] ) ) {
			$links[] = '<li><a href="' . esc_url( kls_widget_url( $slug ) ) . '">' . esc_html( $all[ $slug ]['name'] ) . '</a></li>';
		}
	}
	return $links ? '<ul class="kls-tags" role="list">' . implode( '', $links ) . '</ul>' : '';
}

/**
 * [kls_templates steps="yes"] Template cards: preview, summary, widgets used, demo and download links.
 * With steps="yes" the import steps follow the cards.
 */
add_shortcode(
	'kls_templates',
	static fn( $atts ) => kls_buffer(
		static function () use ( $atts ) {
			$atts = shortcode_atts( array( 'steps' => 'no', 'level' => '3' ), $atts );
			$tag  = '2' === $atts['level'] ? 'h2' : 'h3';
			?>
			<ul class="kls-templates" role="list">
				<?php foreach ( kls_templates() as $slug => $tpl ) : ?>
					<?php $image = kls_template_image( $slug ); ?>
					<li class="kls-template">
						<a class="kls-template__shot" href="<?php echo esc_url( kls_url( '/template/' . $slug . '/' ) ); ?>" tabindex="-1" aria-hidden="true">
							<?php if ( $image ) : ?>
								<img src="<?php echo esc_url( $image ); ?>" alt="" width="960" height="720" loading="lazy" decoding="async">
							<?php endif; ?>
						</a>
						<div class="kls-template__body">
							<<?php echo esc_attr( $tag ); ?> class="kls-template__name"><a href="<?php echo esc_url( kls_url( '/template/' . $slug . '/' ) ); ?>"><?php echo esc_html( $tpl['name'] ); ?></a></<?php echo esc_attr( $tag ); ?>>
							<p><?php echo esc_html( $tpl['summary'] ); ?></p>
							<p class="kls-template__sample"><?php echo esc_html( $tpl['sample'] ); ?></p>
							<?php echo kls_template_widgets( $tpl['widgets'] ); // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts. ?>
							<div class="kls-actions">
								<a class="kls-button kls-button--brand" href="<?php echo esc_url( kls_url( '/template/' . $slug . '/' ) ); ?>"><?php echo esc_html( kls_t( 'Lihat demo', 'See the demo' ) ); ?><span class="kls-sr"> <?php echo esc_html( $tpl['name'] ); ?></span></a>
								<a class="kls-button kls-button--outline" href="<?php echo esc_url( kls_template_download( $slug ) ); ?>" download><?php echo esc_html( kls_t( 'Unduh template', 'Download template' ) ); ?><span class="kls-sr"> <?php echo esc_html( $tpl['name'] ); ?></span></a>
							</div>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
			<?php if ( 'yes' === $atts['steps'] ) : ?>
				<section class="kls-import" id="<?php echo esc_attr( kls_t( 'cara-impor', 'how-to-import' ) ); ?>" aria-labelledby="kls-import-title">
					<h2 id="kls-import-title"><?php echo esc_html( kls_t( 'Cara memakai template', 'How to use a template' ) ); ?></h2>
					<p class="kls-import__lead"><?php echo wp_kses_post( sprintf( kls_t( 'Pasang dan aktifkan plugin Karyalokart Addons dulu (<a href="%1$s">cara pasang</a>), karena template memakai widget-widgetnya. Lalu unduh file template di atas. Gambar di bawah diambil dari Elementor %2$s di WordPress berbahasa Indonesia.', 'Install and activate the Karyalokart Addons plugin first (<a href="%1$s">how to install</a>), because the templates use its widgets. Then download a template file above. The pictures below come from Elementor %2$s in WordPress set to English.' ), esc_url( kls_url( '/panduan-pasang/' ) ), '4.4' ) ); ?></p>
					<?php
					$en   = 'en' === kls_lang();
					$file = '<code>karyalokart-tour-list-' . ( $en ? 'en' : 'id' ) . '.json</code>';
					kls_guide_steps(
						$en ? array(
							array( 'tpl-1-saved', 'Open Saved Templates, then Import Templates', 'In the dashboard go to <b>Elementor &gt; Templates &gt; Saved Templates</b> and click <b>Import Templates</b>.', 'Saved Templates page with the Import Templates button marked' ),
							array( 'tpl-2-import', 'Choose the file and click Import Now', 'Click <b>Choose File</b>, pick the template you downloaded, for example ' . $file . ', and click <b>Import Now</b>. Do not open or unzip it first.', 'Import form with the JSON file chosen and Import Now marked' ),
							array( 'tpl-3-warning', 'Click Continue on the warning', 'Elementor warns about every JSON file, because a file from an unknown source can be harmful. Files from this site contain only the page layout. Click <b>Continue</b> only for a file you downloaded yourself from addons.karyalokart.com.', 'Warning that JSON files may be unsafe, with Continue marked' ),
							array( 'tpl-4-unfiltered', 'Choose Import Without Enabling', 'The Karyalokart templates contain no SVG or JSON files, so unfiltered uploads do not need to be turned on. This is the safer choice.', 'Enable Unfiltered File Uploads dialog with Import Without Enabling marked' ),
							array( 'tpl-5-list', 'The template is in the list', 'It shows in <b>Saved Templates</b> with a name starting with <b>Karyalokart:</b>. Its photos are copied into your Media Library.', 'Saved Templates list with the imported Karyalokart template marked' ),
							array( 'tpl-6-layout', 'Make a page and set it to Elementor Full Width', 'Add a new page under <b>Pages</b> and click <b>Edit with Elementor</b>. Open <b>Page Settings</b> (the page icon in the top bar) and set <b>Page Layout</b> to <b>Elementor Full Width</b>, so the template uses the full width.', 'Elementor page settings with Page Layout set to Elementor Full Width' ),
							array( 'tpl-7-insert', 'Insert the template', 'Click the folder icon in the empty area of the page, open the <b>Templates</b> tab and click <b>Insert</b> on the template.', 'Elementor library on the Templates tab with Insert marked' ),
							array( 'tpl-8-phone', 'Fill in your WhatsApp number and content', 'The WhatsApp button only shows once it has a number: click the WhatsApp CTA widget near the bottom and enter your number with the country code (62...). Replace the sample names, prices, photos and reviews too, then click <b>Publish</b>.', 'WhatsApp CTA settings with the number field marked' ),
						) : array(
							array( 'tpl-1-saved', 'Buka Templat Tersimpan, klik Impor Templat', 'Di dashboard buka <b>Elementor &gt; Template &gt; Templat Tersimpan</b>, lalu klik <b>Impor Templat</b>.', 'Halaman Templat Tersimpan dengan tombol Impor Templat ditandai' ),
							array( 'tpl-2-import', 'Pilih file, klik Impor Sekarang', 'Klik <b>Choose File</b>, pilih file template yang tadi diunduh, misalnya ' . $file . ', lalu klik <b>Impor Sekarang</b>. Jangan dibuka atau diekstrak dulu.', 'Form impor dengan file JSON terpilih dan tombol Impor Sekarang ditandai' ),
							array( 'tpl-3-warning', 'Klik Lanjutkan pada peringatan', 'Elementor memperingatkan setiap file JSON, karena file dari sumber yang tidak dikenal bisa berbahaya. File dari situs ini hanya berisi susunan halaman. Klik <b>Lanjutkan</b> hanya untuk file yang kamu unduh sendiri dari addons.karyalokart.com.', 'Peringatan bahwa file JSON mungkin berbahaya, dengan tombol Lanjutkan ditandai' ),
							array( 'tpl-4-unfiltered', 'Pilih Impor Tanpa Mengaktifkan', 'Template Karyalokart tidak berisi file SVG atau JSON, jadi unggahan tanpa filter tidak perlu dinyalakan. Pilihan ini lebih aman.', 'Dialog Aktifkan Upload File yang Tidak Tersaring dengan tombol Impor Tanpa Mengaktifkan ditandai' ),
							array( 'tpl-5-list', 'Template masuk ke daftar', 'Template muncul di <b>Templat Tersimpan</b> dengan nama yang diawali <b>Karyalokart:</b>. Foto-fotonya ikut masuk ke Media.', 'Daftar Templat Tersimpan dengan template Karyalokart yang baru diimpor ditandai' ),
							array( 'tpl-6-layout', 'Buat laman, pilih Elementor Full Width', 'Tambahkan laman baru di menu <b>Laman</b>, lalu klik <b>Edit dengan Elementor</b>. Buka <b>Pengaturan Halaman</b> (ikon halaman di bilah atas) dan setel <b>Tata Letak Halaman</b> ke <b>Elementor Full Width</b> supaya template memakai lebar penuh.', 'Pengaturan halaman Elementor dengan Tata Letak Halaman diatur ke Elementor Full Width' ),
							array( 'tpl-7-insert', 'Sisipkan template', 'Klik ikon folder di area kosong halaman, buka tab <b>Template</b>, lalu klik <b>Sisipkan</b> di baris template tadi.', 'Pustaka Elementor di tab Template dengan tombol Sisipkan ditandai' ),
							array( 'tpl-8-phone', 'Isi nomor WhatsApp dan ganti isinya', 'Tombol WhatsApp baru tampil setelah nomornya diisi: klik widget WhatsApp CTA di bagian bawah, lalu isi nomor dengan kode negara (62...). Ganti juga nama, harga, foto dan ulasan contoh, lalu klik <b>Terbitkan</b>.', 'Pengaturan WhatsApp CTA dengan kolom nomor ditandai' ),
						),
						$en ? 'en' : 'id',
						'h3'
					);
					?>
					<p class="kls-import__note"><?php echo esc_html( kls_t( 'Foto di template ikut terunduh ke Media Library saat impor. Foto itu dari Unsplash dan boleh dipakai, tapi sebaiknya diganti dengan foto usahamu sendiri.', 'The template photos are copied into your Media Library on import. They come from Unsplash and may be used, but your own photos will serve you better.' ) ); ?></p>
				</section>
			<?php endif; ?>
			<?php
		}
	)
);

/**
 * [kls_template_head slug=""] Top of a template demo page: what it is, that the content is a sample,
 * the download and the widgets it uses.
 */
add_shortcode(
	'kls_template_head',
	static fn( $atts ) => kls_buffer(
		static function () use ( $atts ) {
			$slug = sanitize_key( $atts['slug'] ?? '' );
			$all  = kls_templates();
			if ( ! isset( $all[ $slug ] ) ) {
				return;
			}
			$tpl = $all[ $slug ];
			?>
			<div class="kls-tpl-head">
				<nav class="kls-crumbs" aria-label="<?php echo esc_attr( kls_t( 'Lokasi', 'Breadcrumb' ) ); ?>"><a href="<?php echo esc_url( kls_url( '/template/' ) ); ?>">Template</a> <span aria-hidden="true">/</span> <span aria-current="page"><?php echo esc_html( $tpl['name'] ); ?></span></nav>
				<div class="kls-tpl-head__row">
					<div>
						<h1><?php echo esc_html( sprintf( kls_t( 'Template %s', '%s template' ), $tpl['name'] ) ); ?></h1>
						<p class="kls-lead"><?php echo esc_html( $tpl['summary'] ); ?></p>
					</div>
					<div class="kls-actions">
						<a class="kls-button kls-button--brand" href="<?php echo esc_url( kls_template_download( $slug ) ); ?>" download><?php echo esc_html( kls_t( 'Unduh template', 'Download template' ) ); ?></a>
						<a class="kls-button kls-button--outline" href="<?php echo esc_url( kls_url( '/template/' ) . '#' . kls_t( 'cara-impor', 'how-to-import' ) ); ?>"><?php echo esc_html( kls_t( 'Cara memakai', 'How to use it' ) ); ?></a>
					</div>
				</div>
				<p class="kls-tpl-head__note"><?php echo esc_html( $tpl['sample'] . ' ' . kls_t( 'Nama, harga, jadwal dan ulasan di bawah ini bukan data asli. Semua yang di bawah garis ini adalah isi template.', 'The names, prices, dates and reviews below are not real. Everything below this line is the template itself.' ) ); ?></p>
				<?php echo kls_template_widgets( $tpl['widgets'] ); // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts. ?>
			</div>
			<?php
		}
	)
);

/**
 * [kls_roadmap] What is done, next and planned, with a link to request a feature.
 */
add_shortcode(
	'kls_roadmap',
	static fn() => kls_buffer(
		static function () {
			$r = kls_release();
			?>
			<div class="kls-roadmap">
				<?php foreach ( kls_roadmap() as $key => $col ) : ?>
					<section class="kls-roadmap__col kls-roadmap__col--<?php echo esc_attr( $key ); ?>" aria-label="<?php echo esc_attr( $col['title'] ); ?>">
						<h3><?php echo esc_html( $col['title'] ); ?></h3>
						<ul role="list">
							<?php foreach ( $col['items'] as $item ) : ?>
								<li><?php echo esc_html( $item ); ?></li>
							<?php endforeach; ?>
						</ul>
					</section>
				<?php endforeach; ?>
			</div>
			<div class="kls-roadmap__ask">
				<p><?php echo esc_html( kls_t( 'Urutan bisa berubah dan belum ada tanggal. Ada widget, ikon atau template yang kamu butuhkan? Usulkan di GitHub, usulan yang paling banyak dibutuhkan dikerjakan lebih dulu.', 'The order can change and there are no dates yet. Need a widget, icon or template? Suggest it on GitHub; the most requested ideas go first.' ) ); ?></p>
				<div class="kls-actions">
					<a class="kls-button kls-button--brand" href="<?php echo esc_url( $r['repo'] . '/issues/new' ); ?>"><?php echo esc_html( kls_t( 'Minta fitur', 'Request a feature' ) ); ?></a>
					<a class="kls-button kls-button--outline" href="<?php echo esc_url( $r['repo'] . '/issues' ); ?>"><?php echo esc_html( kls_t( 'Lihat usulan lain', 'See other requests' ) ); ?></a>
				</div>
			</div>
			<?php
		}
	)
);

/**
 * [kls_catalog] All widgets as a grid of links.
 */
add_shortcode(
	'kls_catalog',
	static fn() => kls_buffer(
		static function () {
			$widgets = kls_widgets();
			foreach ( kls_groups() as $group => $info ) :
				$items = array_filter( $widgets, static fn( $w ) => $w['group'] === $group );
				?>
				<section class="kls-group" aria-labelledby="kls-group-<?php echo esc_attr( $group ); ?>">
					<div class="kls-group__head">
						<h3 id="kls-group-<?php echo esc_attr( $group ); ?>"><?php echo esc_html( $info['name'] ); ?></h3>
						<p><?php echo esc_html( count( $items ) . ' ' . kls_t( 'widget', 'widgets' ) . '. ' . $info['intro'] ); ?></p>
					</div>
					<ul class="kls-tiles" role="list">
						<?php foreach ( $items as $slug => $w ) : ?>
							<li>
								<a class="kls-tile" href="<?php echo esc_url( kls_widget_url( $slug ) ); ?>">
									<?php echo kls_icon( $slug ); // phpcs:ignore WordPress.Security.EscapeOutput -- SVG from the theme folder. ?>
									<span class="kls-tile__name"><?php echo esc_html( $w['name'] ); ?></span>
									<span class="kls-tile__short"><?php echo esc_html( $w['short'] ); ?></span>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				</section>
				<?php
			endforeach;
		}
	)
);

/**
 * [kls_scope] Text beside the Inclusions widget on the home page.
 */
add_shortcode(
	'kls_scope',
	static fn() => '<div class="kls-scope"><h2>' . esc_html( kls_t( 'Yang dikerjakan plugin ini, dan yang tidak', 'What this plugin does, and what it does not' ) ) . '</h2>'
		. '<p class="kls-lead">' . esc_html( kls_t( 'Widget mengambil font dan warna dari tema serta Global Fonts dan Global Colors di Elementor. Semua warna, font, jarak dan garis bisa diubah di tab Style tiap widget.', 'Widgets take their fonts and colours from your theme and from Global Fonts and Global Colors in Elementor. Every colour, font, spacing and border can be changed in each widget\'s Style tab.' ) ) . '</p>'
		. '<p class="kls-note">' . esc_html( kls_t( 'Daftar di samping ini dibuat dengan widget Inclusions / Exclusions dari plugin ini.', 'The lists next to this text are made with the plugin\'s Inclusions / Exclusions widget.' ) ) . '</p></div>'
);

/**
 * [kls_install] Installation steps.
 */
add_shortcode(
	'kls_install',
	static fn() => kls_buffer(
		static function () {
			$r = kls_release();
			?>
			<div class="kls-install">
				<ol class="kls-steps">
					<?php if ( 'en' === kls_lang() ) : ?>
						<li><span class="kls-steps__title">Install free Elementor</span>Plugins &gt; Add New Plugin, search for <code>Elementor</code>, then Install and Activate.</li>
						<li><span class="kls-steps__title">Upload the ZIP</span>Plugins &gt; Add New Plugin &gt; Upload Plugin, choose <code>karyalokart-addons-<?php echo esc_html( $r['version'] ); ?>.zip</code>, then Install Now.</li>
						<li><span class="kls-steps__title">Activate</span>Click Activate Plugin. No licence key, no account to sign up for.</li>
						<li><span class="kls-steps__title">Use the widgets</span>Open a page with Elementor and search for <code>Karyalokart</code> in the widget panel.</li>
					<?php else : ?>
						<li><span class="kls-steps__title">Pasang Elementor versi gratis</span>Plugins &gt; Add New Plugin, cari <code>Elementor</code>, lalu Install dan Activate.</li>
						<li><span class="kls-steps__title">Unggah file ZIP</span>Plugins &gt; Add New Plugin &gt; Upload Plugin, pilih <code>karyalokart-addons-<?php echo esc_html( $r['version'] ); ?>.zip</code>, lalu Install Now.</li>
						<li><span class="kls-steps__title">Aktifkan</span>Klik Activate Plugin. Tidak ada license key, tidak perlu daftar akun.</li>
						<li><span class="kls-steps__title">Pakai widgetnya</span>Buka halaman dengan Elementor, lalu cari <code>Karyalokart</code> di panel widget.</li>
					<?php endif; ?>
				</ol>
				<div class="kls-install__foot">
					<a class="kls-button kls-button--brand" href="<?php echo esc_url( $r['zip'] ); ?>" download><?php echo esc_html( kls_t( 'Unduh plugin', 'Download plugin' ) ); ?> <?php echo esc_html( $r['version'] ); ?></a>
					<a class="kls-button kls-button--outline" href="<?php echo esc_url( kls_url( '/panduan-pasang/' ) ); ?>"><?php echo esc_html( kls_t( 'Panduan bergambar', 'Guide with pictures' ) ); ?></a>
					<p class="kls-note"><?php echo esc_html( kls_t( 'Belum ada di direktori WordPress.org. Versi direktori, dengan update otomatis dari dashboard, menyusul setelah lolos review. Widget yang tidak dipakai bisa dimatikan di Dashboard > Karyalokart Addons.', 'Not in the WordPress.org directory yet. The directory version, with automatic updates from the dashboard, follows once it passes review. Widgets you do not use can be turned off under Dashboard > Karyalokart Addons.' ) ); ?></p>
				</div>
			</div>
			<?php
		}
	)
);

/**
 * Numbered guide steps with one screenshot each, shared by the install guide and the template guide.
 * Each step is [image name, title, body html, alt text]; images are assets/guide/<lang>-<name>.webp, with an
 * optional <lang>-<name>-m.webp crop around the marked control for phones.
 *
 * @param array<int, array{0: string, 1: string, 2: string, 3: string}> $steps Steps.
 * @param string                                                         $lang  id or en.
 * @param string                                                         $tag   Heading tag for the step titles.
 */
function kls_guide_steps( array $steps, string $lang, string $tag = 'h2' ): void {
	$tag = in_array( $tag, array( 'h2', 'h3' ), true ) ? $tag : 'h2';
	$dir = get_theme_file_path( 'assets/guide/' );
	$url = get_theme_file_uri( 'assets/guide/' );
	?>
	<ol class="kls-guide__steps">
		<?php
		foreach ( $steps as $i => $step ) :
			$file = $lang . '-' . $step[0] . '.webp';
			$size = file_exists( $dir . $file ) ? getimagesize( $dir . $file ) : array( 1280, 420 );
			$src  = $url . $file . '?v=' . ( file_exists( $dir . $file ) ? filemtime( $dir . $file ) : 0 );
			?>
			<li class="kls-guide__step">
				<div class="kls-guide__text">
					<span class="kls-guide__num" aria-hidden="true"><?php echo (int) ( $i + 1 ); ?></span>
					<<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput -- h2 or h3 from the list above. ?>><?php echo esc_html( $step[1] ); ?></<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
					<p><?php echo wp_kses( $step[2], array( 'b' => array(), 'code' => array() ) ); ?></p>
				</div>
				<a class="kls-guide__shot" href="<?php echo esc_url( $src ); ?>" aria-label="<?php echo esc_attr( kls_t( 'Buka gambar ukuran penuh: ', 'Open full-size image: ' ) . $step[3] ); ?>">
					<picture>
					<?php
					$crop = $lang . '-' . $step[0] . '-m.webp';
					if ( file_exists( $dir . $crop ) ) :
						?>
						<source media="(max-width: 40rem)" srcset="<?php echo esc_url( $url . $crop . '?v=' . filemtime( $dir . $crop ) ); ?>" width="800" height="600">
					<?php endif; ?>
					<img src="<?php echo esc_url( $src ); ?>" width="<?php echo (int) $size[0]; ?>" height="<?php echo (int) $size[1]; ?>" alt="<?php echo esc_attr( $step[3] ); ?>" loading="<?php echo $i < 1 ? 'eager' : 'lazy'; ?>" decoding="async">
					</picture>
				</a>
			</li>
		<?php endforeach; ?>
	</ol>
	<?php
}

/**
 * [kls_guide] Install guide with one screenshot per step. The images come from tools/install-shots.py, taken from
 * a real install in WordPress set to Indonesian or English, so each language shows its own dashboard labels.
 */
add_shortcode(
	'kls_guide',
	static fn() => kls_buffer(
		static function () {
			$r    = kls_release();
			$lang = 'en' === kls_lang() ? 'en' : 'id';
			$en   = 'en' === $lang;
			$zip  = '<code>karyalokart-addons-' . esc_html( $r['version'] ) . '.zip</code>';
			// Step text: [image, title, body html, alt text]. Dashboard labels match the screenshot language.
			$steps = $en ? array(
				array( '1-upload', 'Open Add Plugins, then Upload Plugin', 'In the dashboard menu go to <b>Plugins &gt; Add Plugin</b>. Click <b>Upload Plugin</b> at the top of the page.', 'Add Plugins page with the Upload Plugin button marked' ),
				array( '2-install', 'Choose the ZIP and click Install Now', 'Click <b>Choose File</b>, pick ' . $zip . ' from your downloads, then click <b>Install Now</b>.', 'Upload form with the ZIP chosen and the Install Now button marked' ),
				array( '3-activate', 'Click Activate Plugin', 'WordPress unpacks the ZIP and says the plugin was installed. Click <b>Activate Plugin</b>.', 'Install result page with the Activate Plugin button marked' ),
				array( '4-active', 'Check the plugin list', '<b>Karyalokart Addons for Elementor</b> now shows in <b>Installed Plugins</b> with a <b>Deactivate</b> link, which means it is on.', 'Plugin list row for Karyalokart Addons for Elementor, active' ),
				array( '5-panel', 'Find the widgets in Elementor', 'Open a page with <b>Edit with Elementor</b>. Type <b>Karyalokart</b> in the widget search, then drag a widget onto the page. Every Karyalokart widget has a small KL mark in the panel.', 'Elementor editor with Karyalokart typed in the widget search and the widgets listed' ),
				array( '6-manager', 'Optional: turn off widgets you do not use', 'The <b>Karyalokart Addons</b> menu lists every widget. Untick one to remove it from the panel; its CSS and JavaScript stop loading too.', 'Karyalokart Addons settings page with a checkbox per widget' ),
			) : array(
				array( '1-upload', 'Buka Tambahkan Plugin, lalu Unggah Plugin', 'Di menu dashboard buka <b>Plugin &gt; Tambahkan Plugin</b>. Klik tombol <b>Unggah Plugin</b> di bagian atas.', 'Halaman Tambahkan Plugin dengan tombol Unggah Plugin ditandai' ),
				array( '2-install', 'Pilih file ZIP, klik Instal Sekarang', 'Klik <b>Choose File</b>, pilih ' . $zip . ' dari folder unduhan, lalu klik <b>Instal Sekarang</b>.', 'Form unggah dengan file ZIP terpilih dan tombol Instal Sekarang ditandai' ),
				array( '3-activate', 'Klik Aktifkan Plugin', 'WordPress membongkar ZIP-nya dan menulis "Plugin berhasil dipasang". Klik <b>Aktifkan Plugin</b>.', 'Halaman hasil instal dengan tombol Aktifkan Plugin ditandai' ),
				array( '4-active', 'Cek daftar plugin', '<b>Karyalokart Addons for Elementor</b> muncul di <b>Plugin Terpasang</b> dengan tautan <b>Non-aktifkan</b>. Artinya plugin sudah aktif.', 'Baris Karyalokart Addons for Elementor di daftar plugin, sudah aktif' ),
				array( '5-panel', 'Cari widgetnya di Elementor', 'Buka halaman dengan <b>Edit dengan Elementor</b>. Ketik <b>Karyalokart</b> di kolom cari widget, lalu seret widget ke halaman. Tiap widget Karyalokart punya tanda kecil KL di panel.', 'Editor Elementor dengan kata Karyalokart di kolom cari dan daftar widgetnya' ),
				array( '6-manager', 'Opsional: matikan widget yang tidak dipakai', 'Menu <b>Karyalokart Addons</b> berisi semua widget. Hilangkan centang untuk menyembunyikannya dari panel; CSS dan JavaScript-nya juga berhenti dimuat.', 'Halaman pengaturan Karyalokart Addons dengan kotak centang per widget' ),
			);
			?>
			<div class="kls-index-head">
				<h1><?php echo esc_html( kls_t( 'Cara pasang', 'How to install' ) ); ?></h1>
				<p class="kls-lead"><?php echo esc_html( kls_t( 'Langkah demi langkah dengan gambar dari dashboard WordPress. Tidak perlu akses kode, cukup login sebagai Administrator.', 'Step by step, with pictures from the WordPress dashboard. No code access needed, only an Administrator login.' ) ); ?></p>
			</div>
			<div class="kls-guide">
				<section class="kls-guide__before" aria-labelledby="kls-guide-before">
					<h2 id="kls-guide-before"><?php echo esc_html( kls_t( 'Sebelum mulai', 'Before you start' ) ); ?></h2>
					<ul>
						<?php if ( $en ) : ?>
							<li>WordPress 6.5 or newer and PHP 7.4 or newer.</li>
							<li>The free <b>Elementor</b> plugin, installed and active. Elementor Pro is not needed. If you do not have it yet: <b>Plugins &gt; Add Plugin</b>, search for Elementor, Install Now, then Activate.</li>
							<li>The plugin ZIP. <b>Do not unzip it</b>; WordPress needs the ZIP file as it is.</li>
						<?php else : ?>
							<li>WordPress 6.5 ke atas dan PHP 7.4 ke atas.</li>
							<li>Plugin <b>Elementor</b> versi gratis sudah terpasang dan aktif. Elementor Pro tidak perlu. Kalau belum ada: <b>Plugin &gt; Tambahkan Plugin</b>, cari Elementor, Instal Sekarang, lalu Aktifkan.</li>
							<li>File ZIP plugin. <b>Jangan diekstrak</b>; WordPress butuh file ZIP-nya utuh.</li>
						<?php endif; ?>
					</ul>
					<a class="kls-button kls-button--brand" href="<?php echo esc_url( $r['zip'] ); ?>" download><?php echo esc_html( kls_t( 'Unduh plugin', 'Download plugin' ) . ' ' . $r['version'] ); ?></a>
				</section>
				<?php kls_guide_steps( $steps, $lang ); ?>
				<section class="kls-guide__help" aria-labelledby="kls-guide-help">
					<h2 id="kls-guide-help"><?php echo esc_html( kls_t( 'Kalau ada kendala', 'If something goes wrong' ) ); ?></h2>
					<dl>
						<?php if ( $en ) : ?>
							<dt>WordPress will not activate the plugin</dt>
							<dd>Elementor is not active yet. Activate Elementor first, then activate Karyalokart Addons again.</dd>
							<dt>A widget is missing from the panel</dt>
							<dd>It may be turned off. Open <b>Karyalokart Addons</b> in the dashboard menu and tick it again.</dd>
							<dt>A widget shows on the editor but not on the live page</dt>
							<dd>Widgets with empty content stay hidden on the live site. Fill in the fields in the Content tab.</dd>
						<?php else : ?>
							<dt>WordPress menolak mengaktifkan plugin</dt>
							<dd>Elementor belum aktif. Aktifkan Elementor dulu, lalu aktifkan Karyalokart Addons lagi.</dd>
							<dt>Ada widget yang tidak muncul di panel</dt>
							<dd>Mungkin widget itu dimatikan. Buka menu <b>Karyalokart Addons</b> di dashboard dan centang lagi.</dd>
							<dt>Widget tampil di editor tapi tidak di halaman publik</dt>
							<dd>Widget yang isinya masih kosong tidak tampil di situs. Isi kolom di tab Content.</dd>
						<?php endif; ?>
					</dl>
				</section>
			</div>
			<?php
		}
	)
);

/**
 * [kls_changelog]
 */
add_shortcode(
	'kls_changelog',
	static fn() => kls_buffer(
		static function () {
			$r = kls_release();
			?>
			<div class="kls-changelog">
				<?php foreach ( kls_changelog() as $version => $lines ) : ?>
					<section class="kls-release">
						<h3><span class="kls-mono">v<?php echo esc_html( $version ); ?></span></h3>
						<ul>
							<?php foreach ( $lines as $line ) : ?>
								<li><?php echo esc_html( $line ); ?></li>
							<?php endforeach; ?>
						</ul>
					</section>
				<?php endforeach; ?>
				<p class="kls-note"><?php echo esc_html( kls_t( 'Diuji dengan', 'Tested with' ) . ' ' . $r['tested'] . '. ' . kls_t( 'Versi yang lebih lama belum diuji. Kode sumber dan laporan bug ada di', 'Older versions are not tested. Source code and bug reports are on' ) ); ?> <a href="<?php echo esc_url( $r['repo'] ); ?>">GitHub</a>.</p>
			</div>
			<?php
		}
	)
);

/**
 * [kls_sidebar] Widget list beside every demo page.
 */
add_shortcode(
	'kls_sidebar',
	static fn() => kls_buffer(
		static function () {
			$current = kls_current_widget();
			$widgets = kls_widgets();
			?>
			<details class="kls-sidebar" open>
				<summary><?php echo esc_html( kls_t( 'Semua widget', 'All widgets' ) ); ?></summary>
				<nav aria-label="<?php echo esc_attr( kls_t( 'Daftar widget', 'Widget list' ) ); ?>">
					<?php foreach ( kls_groups() as $group => $info ) : ?>
						<p class="kls-sidebar__group"><?php echo esc_html( $info['name'] ); ?></p>
						<ul role="list">
							<?php foreach ( $widgets as $slug => $w ) : ?>
								<?php
								if ( $w['group'] !== $group ) {
									continue;
								}
								?>
								<li><a href="<?php echo esc_url( kls_widget_url( $slug ) ); ?>"<?php echo $slug === $current ? ' aria-current="page"' : ''; ?>><?php echo kls_icon( $slug ); // phpcs:ignore WordPress.Security.EscapeOutput -- SVG from the theme folder. ?><?php echo esc_html( $w['name'] ); ?></a></li>
							<?php endforeach; ?>
						</ul>
					<?php endforeach; ?>
				</nav>
			</details>
			<?php
		}
	)
);

/**
 * [kls_demo_head] Breadcrumb, H1 and lead for a widget demo page.
 */
add_shortcode(
	'kls_demo_head',
	static fn() => kls_buffer(
		static function () {
			$slug = kls_current_widget();
			if ( ! $slug ) {
				return;
			}
			$w = kls_widgets()[ $slug ];
			?>
			<div class="kls-demo-head">
				<nav class="kls-crumbs" aria-label="<?php echo esc_attr( kls_t( 'Lokasi halaman', 'Breadcrumb' ) ); ?>">
					<a href="<?php echo esc_url( kls_url( '/widget/' ) ); ?>"><?php echo esc_html( kls_t( 'Widget', 'Widgets' ) ); ?></a>
					<span aria-hidden="true">/</span>
					<span><?php echo esc_html( kls_groups()[ $w['group'] ]['name'] ); ?></span>
				</nav>
				<div class="kls-demo-title"><?php echo kls_icon( $slug ); // phpcs:ignore WordPress.Security.EscapeOutput -- SVG from the theme folder. ?><h1><?php echo esc_html( $w['name'] ); ?></h1></div>
				<p class="kls-lead"><?php echo esc_html( $w['lead'] ); ?></p>
				<p class="kls-preview-label"><span>Preview</span><span class="kls-mono">kla-<?php echo esc_html( $slug ); ?></span></p>
			</div>
			<?php
		}
	)
);

/**
 * [kls_demo_info] Settings, limitations, photo credits and neighbour links.
 */
add_shortcode(
	'kls_demo_info',
	static fn() => kls_buffer(
		static function () {
			$slug = kls_current_widget();
			if ( ! $slug ) {
				return;
			}
			$all  = kls_widgets();
			$w    = $all[ $slug ];
			$keys = array_keys( $all );
			$i    = (int) array_search( $slug, $keys, true );
			$prev = $i > 0 ? $keys[ $i - 1 ] : null;
			$next = $i < count( $keys ) - 1 ? $keys[ $i + 1 ] : null;
			$ids  = array_filter( array_map( 'intval', (array) get_post_meta( get_the_ID(), '_kls_photo_ids', true ) ) );
			?>
			<div class="kls-demo-info">
				<p class="kls-note"><?php echo esc_html( kls_t( 'Isi demo di atas hanya contoh: tur, harga dan tanggalnya tidak nyata.', 'The demo above is example content: the tours, prices and dates are not real.' ) ); ?></p>
				<section>
					<h2><?php echo esc_html( kls_t( 'Pengaturan utama', 'Main settings' ) ); ?></h2>
					<ul>
						<?php foreach ( $w['settings'] as $line ) : ?>
							<li><?php echo esc_html( $line ); ?></li>
						<?php endforeach; ?>
						<li><?php echo esc_html( kls_t( 'Warna, font, jarak dan sudut bisa diubah di tab Style', 'Colours, fonts, spacing and corners in the Style tab' ) ); ?></li>
					</ul>
				</section>
				<?php if ( $w['limits'] ) : ?>
					<section>
						<h2><?php echo esc_html( kls_t( 'Perlu diketahui', 'Good to know' ) ); ?></h2>
						<ul>
							<?php foreach ( $w['limits'] as $line ) : ?>
								<li><?php echo esc_html( $line ); ?></li>
							<?php endforeach; ?>
						</ul>
					</section>
				<?php endif; ?>
				<?php if ( $ids ) : ?>
					<section>
						<h2><?php echo esc_html( kls_t( 'Foto', 'Photos' ) ); ?></h2>
						<ul class="kls-credits">
							<?php
							$seen = array();
							foreach ( $ids as $id ) :
								$author = (string) get_post_meta( $id, '_kls_credit_name', true );
								if ( ! $author || isset( $seen[ $author ] ) ) {
									continue;
								}
								$seen[ $author ] = true;
								?>
								<li><a href="<?php echo esc_url( (string) get_post_meta( $id, '_kls_credit_url', true ) ); ?>" rel="noopener"><?php echo esc_html( $author ); ?></a> <?php echo esc_html( kls_t( 'di Unsplash', 'on Unsplash' ) ); ?></li>
							<?php endforeach; ?>
						</ul>
					</section>
				<?php endif; ?>
				<nav class="kls-pager" aria-label="<?php echo esc_attr( kls_t( 'Widget lain', 'More widgets' ) ); ?>">
					<?php if ( $prev ) : ?>
						<a class="kls-pager__prev" href="<?php echo esc_url( kls_widget_url( $prev ) ); ?>"><span class="kls-pager__dir"><?php echo esc_html( kls_t( 'Sebelumnya', 'Previous' ) ); ?></span><?php echo esc_html( $all[ $prev ]['name'] ); ?></a>
					<?php endif; ?>
					<?php if ( $next ) : ?>
						<a class="kls-pager__next" href="<?php echo esc_url( kls_widget_url( $next ) ); ?>"><span class="kls-pager__dir"><?php echo esc_html( kls_t( 'Berikutnya', 'Next' ) ); ?></span><?php echo esc_html( $all[ $next ]['name'] ); ?></a>
					<?php endif; ?>
				</nav>
			</div>
			<?php
		}
	)
);

/**
 * [kls_widget_index] H1 and catalogue for /widget/.
 */
add_shortcode(
	'kls_widget_index',
	static fn() => '<div class="kls-index-head"><h1>' . esc_html( kls_t( 'Semua widget', 'All widgets' ) ) . '</h1><p class="kls-lead">' . esc_html( sprintf( kls_t( '%d widget dalam dua kelompok. Tiap widget punya halaman sendiri berisi widget aslinya.', '%d widgets in two groups. Each widget has its own page with the real widget on it.' ), kls_count() ) ) . '</p></div>'
		. do_shortcode( '[kls_catalog]' )
);
