<?php
/**
 * Site header.
 *
 * @package Karyalokart\AddonsSite
 */

defined( 'ABSPATH' ) || exit;

$kls_release    = kls_release();
$kls_on_widgets = is_page( 'widget' ) || '' !== kls_current_widget();
$kls_links      = array(
	array( 'Widget', home_url( '/widget/' ), $kls_on_widgets ),
	array( 'Cara pasang', home_url( '/#cara-pasang' ), false ),
	array( 'Changelog', home_url( '/#changelog' ), false ),
	array( 'GitHub', $kls_release['repo'], false ),
);
?>
<header class="kls-header">
	<div class="kls-header__inner">
		<a class="kls-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<?php echo kls_logo(); // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts. ?>
			<span class="kls-brand__sep" aria-hidden="true">/</span>
			<span class="kls-brand__product">Addons</span>
		</a>
		<div class="kls-header__tools">
			<button class="kls-button kls-button--outline kls-menu-toggle" type="button" aria-expanded="false" aria-controls="kls-nav">Menu</button>
		</div>
		<nav class="kls-nav" id="kls-nav" aria-label="Menu utama">
			<ul role="list">
				<?php foreach ( $kls_links as $link ) : ?>
					<li><a href="<?php echo esc_url( $link[1] ); ?>"<?php echo $link[2] ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $link[0] ); ?></a></li>
				<?php endforeach; ?>
				<li class="kls-nav__cta"><a class="kls-button kls-button--brand kls-button--sm" href="<?php echo esc_url( $kls_release['zip'] ); ?>" download>Unduh <?php echo esc_html( $kls_release['version'] ); ?></a></li>
			</ul>
		</nav>
	</div>
</header>
