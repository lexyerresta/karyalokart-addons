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
			<?php if ( 'en' === kls_lang() ) : ?>
				<p>Karyalokart Addons is made and maintained by <a href="https://karyalokart.com/">Karyalokart</a>, a website studio. The source code is open on <a href="<?php echo esc_url( $kls_release['repo'] ); ?>">GitHub</a> under GPLv2 or later.</p>
				<p class="kls-footer__fine">Elementor and WhatsApp are trademarks of their respective owners. Karyalokart is not affiliated with Elementor or WhatsApp. Demo photos are from Unsplash; each demo page names the photographer.</p>
			<?php else : ?>
				<p>Karyalokart Addons dibuat dan dirawat oleh <a href="https://karyalokart.com/">Karyalokart</a>, jasa pembuatan website. Kode sumbernya terbuka di <a href="<?php echo esc_url( $kls_release['repo'] ); ?>">GitHub</a> dengan lisensi GPLv2 atau lebih baru.</p>
				<p class="kls-footer__fine">Elementor dan WhatsApp adalah merek dagang milik pemiliknya masing-masing. Karyalokart tidak berafiliasi dengan Elementor maupun WhatsApp. Foto demo dari Unsplash, nama fotografer tercantum di tiap halaman demo.</p>
			<?php endif; ?>
			<p class="kls-footer__fine">&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Karyalokart · Powered by Karyalokart</p>
		</div>
	</div>
</footer>
