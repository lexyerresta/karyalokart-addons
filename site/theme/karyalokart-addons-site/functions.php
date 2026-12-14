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
		printf( '<link rel="icon" href="%s" sizes="32x32">' . "\n", esc_url( $icons . 'icon-32.png' ) );
		printf( '<link rel="icon" href="%s" sizes="512x512">' . "\n", esc_url( $icons . 'icon-512.png' ) );
		printf( '<link rel="apple-touch-icon" href="%s">' . "\n", esc_url( $icons . 'icon-180.png' ) );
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
				<h1 class="kls-hero__title"><?php echo esc_html( kls_t( '14 widget Elementor, siap pakai untuk situs travel dan usaha kecil.', '14 Elementor widgets, ready for travel and small-business sites.' ) ); ?></h1>
				<p class="kls-lead"><?php echo esc_html( kls_t( 'Kartu tur, itinerary per hari, tanggal keberangkatan, tabel harga, FAQ dan lainnya. Gratis, open source, dan cukup dengan Elementor versi gratis.', 'Tour cards, day-by-day itineraries, departure dates, pricing tables, FAQs and more. Free, open source, and the free version of Elementor is all you need.' ) ); ?></p>
				<div class="kls-actions">
					<a class="kls-button kls-button--brand" href="<?php echo esc_url( $r['zip'] ); ?>" download><?php echo esc_html( kls_t( 'Unduh plugin', 'Download plugin' ) ); ?> <?php echo esc_html( $r['version'] ); ?></a>
					<a class="kls-button kls-button--outline" href="#<?php echo esc_attr( kls_t( 'contoh', 'examples' ) ); ?>"><?php echo esc_html( kls_t( 'Coba widgetnya', 'Try the widgets' ) ); ?></a>
				</div>
				<ul class="kls-icon-strip" role="list" aria-label="<?php echo esc_attr( kls_t( '14 widget', '14 widgets' ) ); ?>">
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
 * [kls_panel] The 14 widget icons as they sit in the Elementor panel: icon above, name below.
 */
add_shortcode(
	'kls_panel',
	static fn() => kls_buffer(
		static function () {
			?>
			<div class="kls-panel">
				<div class="kls-panel__bar">
					<span class="kls-panel__search" aria-hidden="true"><?php echo esc_html( kls_t( 'Cari widget...', 'Search widget...' ) ); ?></span>
					<span class="kls-panel__cat">Karyalokart <span class="kls-mono">14</span></span>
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
					<p class="kls-note"><?php echo esc_html( kls_t( 'Belum ada di direktori WordPress.org. Versi direktori, dengan update otomatis dari dashboard, menyusul setelah lolos review. Widget yang tidak dipakai bisa dimatikan di Dashboard > Karyalokart Addons.', 'Not in the WordPress.org directory yet. The directory version, with automatic updates from the dashboard, follows once it passes review. Widgets you do not use can be turned off under Dashboard > Karyalokart Addons.' ) ); ?></p>
				</div>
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
	static fn() => '<div class="kls-index-head"><h1>' . esc_html( kls_t( 'Semua widget', 'All widgets' ) ) . '</h1><p class="kls-lead">' . esc_html( kls_t( 'Empat belas widget dalam dua kelompok. Tiap widget punya halaman sendiri berisi widget aslinya.', 'Fourteen widgets in two groups. Each widget has its own page with the real widget on it.' ) ) . '</p></div>'
		. do_shortcode( '[kls_catalog]' )
);
