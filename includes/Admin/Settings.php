<?php
namespace Karyalokart\Addons\Admin;

use Karyalokart\Addons\Core\Compatibility;
use Karyalokart\Addons\Elementor\WidgetManager;

defined( 'ABSPATH' ) || exit;

/**
 * Dashboard > Karyalokart Addons. Stores the list of disabled widget slugs; an empty list (the
 * default) means every widget is enabled, and widgets added in later versions start enabled.
 */
final class Settings {

	const OPTION     = 'karyalokart_addons_disabled_widgets';
	const GROUP      = 'karyalokart_addons';
	const PAGE       = 'karyalokart-addons';
	const CAPABILITY = 'manage_options';
	const SCREEN_ID  = 'toplevel_page_karyalokart-addons';

	public static function init(): void {
		add_action( 'admin_init', array( __CLASS__, 'register_setting' ) );
		add_action( 'admin_menu', array( __CLASS__, 'add_page' ) );
		add_filter( 'option_page_capability_' . self::GROUP, array( __CLASS__, 'capability' ) );
	}

	/**
	 * @return string[]
	 */
	public static function disabled(): array {
		$value = get_option( self::OPTION, array() );
		return is_array( $value ) ? array_values( array_filter( $value, 'is_string' ) ) : array();
	}

	public static function capability(): string {
		return self::CAPABILITY;
	}

	public static function register_setting(): void {
		register_setting(
			self::GROUP,
			self::OPTION,
			array(
				'type'              => 'array',
				'default'           => array(),
				'sanitize_callback' => array( __CLASS__, 'sanitize' ),
				'show_in_rest'      => false,
			)
		);
	}

	/**
	 * Accepts either the submitted form (checked = enabled) or an already-stored list of disabled slugs.
	 *
	 * @param mixed $input
	 * @return string[]
	 */
	public static function sanitize( $input ): array {
		$known = array_keys( WidgetManager::all() );

		if ( ! is_array( $input ) ) {
			return array();
		}

		if ( isset( $input['submitted'] ) ) {
			$enabled = isset( $input['enabled'] ) && is_array( $input['enabled'] )
				? array_map( 'sanitize_key', $input['enabled'] )
				: array();
			return array_values( array_diff( $known, $enabled ) );
		}

		return array_values( array_intersect( $known, array_map( 'sanitize_key', $input ) ) );
	}

	public static function add_page(): void {
		add_menu_page(
			__( 'Karyalokart Addons', 'karyalokart-addons' ),
			__( 'Karyalokart Addons', 'karyalokart-addons' ),
			self::CAPABILITY,
			self::PAGE,
			array( __CLASS__, 'render_page' ),
			'dashicons-layout',
			59
		);
	}

	public static function render_page(): void {
		if ( ! current_user_can( self::CAPABILITY ) ) {
			return;
		}

		$elementor_problem = Compatibility::elementor_problem();
		$widgets           = WidgetManager::all();
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Karyalokart Addons', 'karyalokart-addons' ); ?></h1>
			<?php settings_errors(); ?>

			<?php if ( null !== $elementor_problem ) : ?>
				<div class="notice notice-warning inline">
					<p><?php echo esc_html( $elementor_problem ); ?></p>
					<p><?php esc_html_e( 'You can still choose widgets here. Your choices apply once Elementor is active.', 'karyalokart-addons' ); ?></p>
				</div>
			<?php endif; ?>

			<p><?php esc_html_e( 'Turn off widgets you do not use. A turned-off widget is removed from the Elementor panel and its CSS and JavaScript are never loaded. Every widget is on by default.', 'karyalokart-addons' ); ?></p>
			<p><?php esc_html_e( 'Turning a widget off does not delete content, but pages that already use it will stop showing it until you turn it back on.', 'karyalokart-addons' ); ?></p>

			<form method="post" action="options.php">
				<?php settings_fields( self::GROUP ); ?>
				<input type="hidden" name="<?php echo esc_attr( self::OPTION ); ?>[submitted]" value="1">

				<?php foreach ( WidgetManager::groups() as $group_key => $group_label ) : ?>
					<h2><?php echo esc_html( $group_label ); ?></h2>
					<table class="form-table" role="presentation">
						<tbody>
						<?php
						foreach ( $widgets as $slug => $widget ) :
							if ( $widget['group'] !== $group_key ) {
								continue;
							}
							$field_id = 'kla-widget-' . $slug;
							?>
							<tr>
								<th scope="row">
									<label for="<?php echo esc_attr( $field_id ); ?>"><?php echo esc_html( $widget['title'] ); ?></label>
								</th>
								<td>
									<input
										type="checkbox"
										id="<?php echo esc_attr( $field_id ); ?>"
										name="<?php echo esc_attr( self::OPTION ); ?>[enabled][]"
										value="<?php echo esc_attr( $slug ); ?>"
										aria-describedby="<?php echo esc_attr( $field_id . '-purpose' ); ?>"
										<?php checked( WidgetManager::is_enabled( $slug ) ); ?>
									>
									<label for="<?php echo esc_attr( $field_id ); ?>"><?php esc_html_e( 'Enabled', 'karyalokart-addons' ); ?></label>
									<p class="description" id="<?php echo esc_attr( $field_id . '-purpose' ); ?>"><?php echo esc_html( $widget['purpose'] ); ?></p>
								</td>
							</tr>
						<?php endforeach; ?>
						</tbody>
					</table>
				<?php endforeach; ?>

				<?php submit_button( __( 'Save widget settings', 'karyalokart-addons' ) ); ?>
			</form>
		</div>
		<?php
	}
}
