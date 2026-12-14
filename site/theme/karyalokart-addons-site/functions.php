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
	if ( ! $parent || 'widget' !== $parent->post_name ) {
		return '';
	}
	return isset( kls_widgets()[ $post->post_name ] ) ? $post->post_name : '';
}

function kls_widget_url( string $slug ): string {
	return home_url( '/widget/' . $slug . '/' );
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
				<p class="kls-byline">Add-on Elementor dari <a href="https://karyalokart.com/"><?php echo kls_logo( 'kls-logo--inline' ); // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts. ?></a></p>
				<h1 class="kls-hero__title">14 widget Elementor, siap pakai untuk situs travel dan usaha kecil.</h1>
				<p class="kls-lead">Kartu tur, itinerary per hari, tanggal keberangkatan, tabel harga, FAQ dan lainnya. Gratis, open source, dan cukup dengan Elementor versi gratis.</p>
				<div class="kls-actions">
					<a class="kls-button kls-button--brand" href="<?php echo esc_url( $r['zip'] ); ?>" download>Unduh plugin <?php echo esc_html( $r['version'] ); ?></a>
					<a class="kls-button kls-button--outline" href="#contoh">Coba widgetnya</a>
				</div>
				<p class="kls-meta"><span>v<?php echo esc_html( $r['version'] ); ?></span><span>GPLv2</span><span>WordPress <?php echo esc_html( $r['wp'] ); ?>+</span><span>Elementor <?php echo esc_html( $r['el'] ); ?>+ gratis</span><a href="<?php echo esc_url( $r['repo'] ); ?>">GitHub</a></p>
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
			'<div class="kls-card__head">%1$s<span class="kls-card__name">%2$s</span><a class="kls-card__link" href="%3$s">Detail<span class="screen-reader-text"> %2$s</span></a></div>',
			kls_icon( $slug ),
			esc_html( $all[ $slug ]['name'] ),
			esc_url( kls_widget_url( $slug ) )
		);
	}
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
						<p><?php echo esc_html( count( $items ) . ' widget. ' . $info['intro'] ); ?></p>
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
	static fn() => '<div class="kls-scope"><h2>Yang dikerjakan plugin ini, dan yang tidak</h2>'
		. '<p class="kls-lead">Widget mengambil font dan warna dari tema serta Global Fonts dan Global Colors di Elementor. Semua warna, font, jarak dan garis bisa diubah di tab Style tiap widget.</p>'
		. '<p class="kls-note">Daftar di samping ini dibuat dengan widget Inclusions / Exclusions dari plugin ini.</p></div>'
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
					<li><span class="kls-steps__title">Pasang Elementor versi gratis</span>Plugins &gt; Add New Plugin, cari <code>Elementor</code>, lalu Install dan Activate.</li>
					<li><span class="kls-steps__title">Unggah file ZIP</span>Plugins &gt; Add New Plugin &gt; Upload Plugin, pilih <code>karyalokart-addons-<?php echo esc_html( $r['version'] ); ?>.zip</code>, lalu Install Now.</li>
					<li><span class="kls-steps__title">Aktifkan</span>Klik Activate Plugin. Tidak ada license key, tidak perlu daftar akun.</li>
					<li><span class="kls-steps__title">Pakai widgetnya</span>Buka halaman dengan Elementor, lalu cari <code>Karyalokart</code> di panel widget.</li>
				</ol>
				<div class="kls-install__foot">
					<a class="kls-button kls-button--brand" href="<?php echo esc_url( $r['zip'] ); ?>" download>Unduh plugin <?php echo esc_html( $r['version'] ); ?></a>
					<p class="kls-note">Belum ada di direktori WordPress.org. Versi direktori, dengan update otomatis dari dashboard, menyusul setelah lolos review. Widget yang tidak dipakai bisa dimatikan di Dashboard &gt; Karyalokart Addons.</p>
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
				<p class="kls-note">Diuji dengan <?php echo esc_html( $r['tested'] ); ?>. Versi yang lebih lama belum diuji. Kode sumber dan laporan bug ada di <a href="<?php echo esc_url( $r['repo'] ); ?>">GitHub</a>.</p>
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
				<summary>Semua widget</summary>
				<nav aria-label="Daftar widget">
					<?php foreach ( kls_groups() as $group => $info ) : ?>
						<p class="kls-sidebar__group"><?php echo esc_html( $info['name'] ); ?></p>
						<ul role="list">
							<?php foreach ( $widgets as $slug => $w ) : ?>
								<?php
								if ( $w['group'] !== $group ) {
									continue;
								}
								?>
								<li><a href="<?php echo esc_url( kls_widget_url( $slug ) ); ?>"<?php echo $slug === $current ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $w['name'] ); ?></a></li>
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
				<nav class="kls-crumbs" aria-label="Lokasi halaman">
					<a href="<?php echo esc_url( home_url( '/widget/' ) ); ?>">Widget</a>
					<span aria-hidden="true">/</span>
					<span><?php echo esc_html( kls_groups()[ $w['group'] ]['name'] ); ?></span>
				</nav>
				<h1><?php echo esc_html( $w['name'] ); ?></h1>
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
				<p class="kls-note">Isi demo di atas hanya contoh: tur, harga dan tanggalnya tidak nyata.</p>
				<section>
					<h2>Pengaturan utama</h2>
					<ul>
						<?php foreach ( $w['settings'] as $line ) : ?>
							<li><?php echo esc_html( $line ); ?></li>
						<?php endforeach; ?>
						<li>Warna, font, jarak dan sudut bisa diubah di tab Style</li>
					</ul>
				</section>
				<?php if ( $w['limits'] ) : ?>
					<section>
						<h2>Perlu diketahui</h2>
						<ul>
							<?php foreach ( $w['limits'] as $line ) : ?>
								<li><?php echo esc_html( $line ); ?></li>
							<?php endforeach; ?>
						</ul>
					</section>
				<?php endif; ?>
				<?php if ( $ids ) : ?>
					<section>
						<h2>Foto</h2>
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
								<li><a href="<?php echo esc_url( (string) get_post_meta( $id, '_kls_credit_url', true ) ); ?>" rel="noopener"><?php echo esc_html( $author ); ?></a> di Unsplash</li>
							<?php endforeach; ?>
						</ul>
					</section>
				<?php endif; ?>
				<nav class="kls-pager" aria-label="Widget lain">
					<?php if ( $prev ) : ?>
						<a class="kls-pager__prev" href="<?php echo esc_url( kls_widget_url( $prev ) ); ?>"><span class="kls-pager__dir">Sebelumnya</span><?php echo esc_html( $all[ $prev ]['name'] ); ?></a>
					<?php endif; ?>
					<?php if ( $next ) : ?>
						<a class="kls-pager__next" href="<?php echo esc_url( kls_widget_url( $next ) ); ?>"><span class="kls-pager__dir">Berikutnya</span><?php echo esc_html( $all[ $next ]['name'] ); ?></a>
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
	static fn() => '<div class="kls-index-head"><h1>Semua widget</h1><p class="kls-lead">Empat belas widget dalam dua kelompok. Tiap widget punya halaman sendiri berisi widget aslinya.</p></div>'
		. do_shortcode( '[kls_catalog]' )
);
