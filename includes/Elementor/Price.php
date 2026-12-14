<?php
namespace Karyalokart\Addons\Elementor;

use Karyalokart\Addons\Elementor\Widgets\Base;

defined( 'ABSPATH' ) || exit;

/**
 * Price markup shared by the tour and pricing widgets. Amounts are shown exactly as typed.
 */
final class Price {

	/**
	 * @param array{prefix?:string, amount:string, currency?:string, place?:string, period?:string, original?:string} $p
	 */
	public static function render( array $p ): void {
		$prefix   = Base::text( $p['prefix'] ?? '' );
		$amount   = Base::text( $p['amount'] ?? '' );
		$currency = Base::text( $p['currency'] ?? '' );
		$period   = Base::text( $p['period'] ?? '' );
		$original = Base::text( $p['original'] ?? '' );
		$after    = 'after' === ( $p['place'] ?? 'before' );

		if ( '' === $amount ) {
			return;
		}
		?>
		<p class="kla-price">
			<?php if ( '' !== $prefix ) : ?>
				<span class="kla-price__prefix"><?php echo esc_html( $prefix ); ?></span>
			<?php endif; ?>
			<span class="kla-price__amount"><?php echo self::with_currency( $amount, $currency, $after ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in with_currency(). ?></span>
			<?php if ( '' !== $period ) : ?>
				<span class="kla-price__period"><?php echo esc_html( $period ); ?></span>
			<?php endif; ?>
			<?php if ( '' !== $original ) : ?>
				<s class="kla-price__original"><span class="kla-sr-only"><?php esc_html_e( 'Original price:', 'karyalokart-addons' ); ?> </span><?php echo self::with_currency( $original, $currency, $after, false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in with_currency(). ?></s>
			<?php endif; ?>
		</p>
		<?php
	}

	private static function with_currency( string $amount, string $currency, bool $after, bool $styled = true ): string {
		$amount = esc_html( $amount );
		if ( '' === $currency ) {
			return $amount;
		}
		$currency = $styled
			? '<span class="kla-price__currency">' . esc_html( $currency ) . '</span>'
			: esc_html( $currency );
		return $after ? $amount . ' ' . $currency : $currency . ' ' . $amount;
	}
}
