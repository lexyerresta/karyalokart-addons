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
 * [kls_icon_library] The plugin's icon library, grouped. The SVG comes from the active plugin, so the page always
 * shows the icons that ship in the installed version.
 */
add_shortcode(
	'kls_icon_library',
	static fn() => kls_buffer(
		static function () {
			if ( ! class_exists( '\Karyalokart\Addons\Elementor\IconLibrary' ) ) {
				return;
			}
			$svgs   = \Karyalokart\Addons\Elementor\IconLibrary::svgs();
			$labels = array(
				'travel'    => 'Travel',
				'business'  => kls_t( 'Bisnis', 'Business' ),
				'food'      => kls_t( 'Kuliner', 'Food' ),
				'nature'    => kls_t( 'Alam dan cuaca', 'Nature and weather' ),
				'property'  => kls_t( 'Properti', 'Property' ),
				'health'    => kls_t( 'Kesehatan', 'Health' ),
				'education' => kls_t( 'Pendidikan', 'Education' ),
				'media'     => kls_t( 'Media dan file', 'Media and files' ),
				'interface' => kls_t( 'Antarmuka', 'Interface' ),
			);
			$groups = array();
			foreach ( \Karyalokart\Addons\Elementor\IconLibrary::groups() as $key => $names ) {
				$groups[ $key ] = array( $labels[ $key ] ?? ucfirst( (string) $key ), (array) $names );
			}
			?>
			<div class="kls-iconlib">
				<?php
				$i    = 0;
				$rest = count( $svgs ) - count( array_merge( ...array_map( static fn( $g ) => $g[1], array_slice( array_values( $groups ), 0, 2 ) ) ) );
				foreach ( $groups as $key => $group ) :
					if ( 2 === $i++ && $rest > 0 ) :
						?>
						<details class="kls-iconlib__more">
							<summary class="kls-button kls-button--outline">
								<span class="kls-iconlib__show"><?php echo esc_html( sprintf( kls_t( 'Lihat %d ikon lainnya', 'Show %d more icons' ), $rest ) ); ?></span>
								<span class="kls-iconlib__hide"><?php echo esc_html( kls_t( 'Sembunyikan', 'Hide' ) ); ?></span>
							</summary>
						<?php
					endif;
					?>
					<section class="kls-iconlib__group kls-iconlib__group--<?php echo esc_attr( $key ); ?>" aria-label="<?php echo esc_attr( $group[0] ); ?>">
						<h3 class="kls-iconlib__title"><?php echo esc_html( $group[0] ); ?> <span class="kls-mono"><?php echo esc_html( (string) count( array_intersect( $group[1], array_keys( $svgs ) ) ) ); ?></span></h3>
						<ul class="kls-iconlib__grid" role="list">
							<?php
							foreach ( $group[1] as $name ) :
								if ( ! isset( $svgs[ $name ] ) ) {
									continue;
								}
								?>
								<li class="kls-iconlib__item">
									<svg viewBox="0 0 24 24" width="28" height="28" aria-hidden="true" focusable="false"><?php echo $svgs[ $name ]; // phpcs:ignore WordPress.Security.EscapeOutput -- plugin's generated icon file. ?></svg>
									<span class="kls-iconlib__name"><?php echo esc_html( $name ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
					</section>
				<?php endforeach; ?>
				<?php if ( $i > 2 && $rest > 0 ) : ?>
					</details>
				<?php endif; ?>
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
			$dir = get_theme_file_path( 'assets/guide/' );
			$url = get_theme_file_uri( 'assets/guide/' );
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
								<h2><?php echo esc_html( $step[1] ); ?></h2>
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
