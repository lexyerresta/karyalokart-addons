<?php
/**
 * Site header.
 *
 * @package Karyalokart\AddonsSite
 */

defined( 'ABSPATH' ) || exit;

$kls_release    = kls_release();
$kls_on_widgets = is_page( array( 'widget', 'widgets' ) ) || '' !== kls_current_widget();
$kls_links      = array(
	array( kls_t( 'Widget', 'Widgets' ), kls_url( '/widget/' ), $kls_on_widgets ),
	array( 'Template', kls_url( '/template/' ), is_page( array( 'template', 'templates' ) ) || in_array( get_post_field( 'post_name', wp_get_post_parent_id( get_the_ID() ) ), array( 'template', 'templates' ), true ) ),
	array( kls_t( 'Ikon', 'Icons' ), kls_url( '/ikon/' ), is_page( array( 'ikon', 'icons' ) ) ),
	array( kls_t( 'Cara pasang', 'Install' ), kls_url( '/panduan-pasang/' ), is_page( array( 'panduan-pasang', 'install-guide' ) ) ),
	array( 'Changelog', kls_url( '/' ) . '#changelog', false ),
);
$kls_lang       = kls_lang();
?>
<header class="kls-header">
	<div class="kls-header__inner">
		<a class="kls-brand" href="<?php echo esc_url( kls_url( '/' ) ); ?>" rel="home">
			<?php echo kls_logo(); // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts. ?>
			<span class="kls-brand__sep" aria-hidden="true">/</span>
			<span class="kls-brand__product">Addons</span>
		</a>
		<div class="kls-header__tools">
			<nav class="kls-lang" aria-label="<?php echo esc_attr( kls_t( 'Bahasa', 'Language' ) ); ?>">
				<?php if ( 'id' === $kls_lang ) : ?>
					<span aria-current="true" lang="id">ID</span><a href="<?php echo esc_url( kls_alt_url() ); ?>" lang="en" hreflang="en" title="English">EN</a>
				<?php else : ?>
					<a href="<?php echo esc_url( kls_alt_url() ); ?>" lang="id" hreflang="id" title="Bahasa Indonesia">ID</a><span aria-current="true" lang="en">EN</span>
				<?php endif; ?>
			</nav>
			<button class="kls-button kls-button--outline kls-menu-toggle" type="button" aria-expanded="false" aria-controls="kls-nav">Menu</button>
		</div>
		<nav class="kls-nav" id="kls-nav" aria-label="<?php echo esc_attr( kls_t( 'Menu utama', 'Main menu' ) ); ?>">
			<ul role="list">
				<?php foreach ( $kls_links as $link ) : ?>
					<li><a href="<?php echo esc_url( $link[1] ); ?>"<?php echo $link[2] ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $link[0] ); ?></a></li>
				<?php endforeach; ?>
				<li class="kls-nav__gh"><a class="kls-button kls-button--outline kls-button--sm" href="<?php echo esc_url( $kls_release['repo'] ); ?>"><svg aria-hidden="true" focusable="false" width="16" height="16" viewBox="0 0 16 16" fill="currentColor"><path d="M8 0C3.58 0 0 3.58 0 8c0 3.54 2.29 6.53 5.47 7.59.4.07.55-.17.55-.38 0-.19-.01-.82-.01-1.49-2.01.37-2.53-.49-2.69-.94-.09-.23-.48-.94-.82-1.13-.28-.15-.68-.52-.01-.53.63-.01 1.08.58 1.23.82.72 1.21 1.87.87 2.33.66.07-.52.28-.87.51-1.07-1.78-.2-3.64-.89-3.64-3.95 0-.87.31-1.59.82-2.15-.08-.2-.36-1.02.08-2.12 0 0 .67-.21 2.2.82.64-.18 1.32-.27 2-.27.68 0 1.36.09 2 .27 1.53-1.04 2.2-.82 2.2-.82.44 1.1.16 1.92.08 2.12.51.56.82 1.27.82 2.15 0 3.07-1.87 3.75-3.65 3.95.29.25.54.73.54 1.48 0 1.07-.01 1.93-.01 2.2 0 .21.15.46.55.38A8.013 8.013 0 0 0 16 8c0-4.42-3.58-8-8-8Z"/></svg>GitHub</a></li>
				<li class="kls-nav__cta"><a class="kls-button kls-button--brand kls-button--sm" href="<?php echo esc_url( $kls_release['zip'] ); ?>" download><?php echo esc_html( kls_t( 'Unduh', 'Download' ) ); ?> <?php echo esc_html( $kls_release['version'] ); ?></a></li>
			</ul>
		</nav>
	</div>
</header>
