<?php
/**
 * Site footer.
 *
 * @package Karyalokart\AddonsSite
 */

defined( 'ABSPATH' ) || exit;

$kls_release = kls_release();
?>
<footer class="kls-footer">
	<div class="kls-footer__inner">
		<a class="kls-footer__brand" href="https://karyalokart.com/">
			<?php echo kls_logo(); // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts. ?>
		</a>
		<div class="kls-footer__text">
			<p>Karyalokart Addons dibuat dan dirawat oleh <a href="https://karyalokart.com/">Karyalokart</a>, jasa pembuatan website. Kode sumbernya terbuka di <a href="<?php echo esc_url( $kls_release['repo'] ); ?>">GitHub</a> dengan lisensi GPLv2 atau lebih baru.</p>
			<p class="kls-footer__fine">Elementor dan WhatsApp adalah merek dagang milik pemiliknya masing-masing. Karyalokart tidak berafiliasi dengan Elementor maupun WhatsApp. Foto demo dari Unsplash, nama fotografer tercantum di tiap halaman demo.</p>
			<p class="kls-footer__fine">&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Karyalokart · Powered by Karyalokart</p>
		</div>
	</div>
</footer>
