<?php
namespace Karyalokart\Addons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

/**
 * Customer quotes with name, a detail line, an optional photo and an optional star rating.
 * No review structured data: Google ignores reviews a business publishes about itself.
 */
class Testimonials extends Base {

	public function get_name(): string {
		return 'kla-testimonials';
	}

	public function get_title(): string {
		return esc_html__( 'Testimonials', 'karyalokart-addons' );
	}

	public function get_icon(): string {
		return 'kla-icon kla-icon-testimonials';
	}

	public function get_keywords(): array {
		return array( 'testimonial', 'review', 'quote', 'rating', 'customer', 'karyalokart' );
	}

	public function get_style_depends(): array {
		return array( 'kla-testimonials' );
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'section_items',
			array(
				'label' => esc_html__( 'Testimonials', 'karyalokart-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new Repeater();
		$repeater->add_control(
			'quote',
			array(
				'label'   => esc_html__( 'Quote', 'karyalokart-addons' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 4,
				'dynamic' => array( 'active' => true ),
			)
		);
		$repeater->add_control(
			'name',
			array(
				'label'   => esc_html__( 'Name', 'karyalokart-addons' ),
				'type'    => Controls_Manager::TEXT,
				'dynamic' => array( 'active' => true ),
			)
		);
		$repeater->add_control(
			'detail',
			array(
				'label'       => esc_html__( 'Detail', 'karyalokart-addons' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'Bromo sunrise trip, May 2026', 'karyalokart-addons' ),
				'dynamic'     => array( 'active' => true ),
			)
		);
		$repeater->add_control(
			'rating',
			array(
				'label'   => esc_html__( 'Rating', 'karyalokart-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '',
				'options' => array(
					''  => esc_html__( 'No rating', 'karyalokart-addons' ),
					'5' => '5',
					'4' => '4',
					'3' => '3',
					'2' => '2',
					'1' => '1',
				),
			)
		);
		$repeater->add_control(
			'photo',
			array(
				'label'   => esc_html__( 'Photo', 'karyalokart-addons' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => array( 'url' => '' ),
			)
		);

		$this->add_control(
			'items',
			array(
				'label'       => esc_html__( 'Testimonials', 'karyalokart-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => array( array() ),
				'title_field' => '{{{ name || "' . esc_js( __( 'New testimonial', 'karyalokart-addons' ) ) . '" }}}',
				'description' => esc_html__( 'A testimonial is shown only when it has both a quote and a name. Use real customer words, with their permission.', 'karyalokart-addons' ),
			)
		);

		$this->add_columns_control( '{{WRAPPER}} .kla-testimonials' );

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_card',
			array(
				'label' => esc_html__( 'Card', 'karyalokart-addons' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);
		$this->add_control(
			'card_bg',
			array(
				'label'     => esc_html__( 'Background', 'karyalokart-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .kla-testimonials' => '--kla-card-bg: {{VALUE}};' ),
			)
		);
		$this->add_rule_color_control( '{{WRAPPER}} .kla-testimonials', esc_html__( 'Border color', 'karyalokart-addons' ) );
		$this->add_control(
			'star_color',
			array(
				'label'     => esc_html__( 'Star color', 'karyalokart-addons' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .kla-testimonial__stars' => 'color: {{VALUE}};' ),
			)
		);
		$this->end_controls_section();

		$this->register_text_styles(
			'section_style_text',
			array(
				'quote'  => array( esc_html__( 'Quote', 'karyalokart-addons' ), '.kla-testimonial__quote' ),
				'name'   => array( esc_html__( 'Name', 'karyalokart-addons' ), '.kla-testimonial__name' ),
				'detail' => array( esc_html__( 'Detail', 'karyalokart-addons' ), '.kla-testimonial__detail' ),
			)
		);
	}

	protected function render(): void {
		$s     = $this->get_settings_for_display();
		$items = array_filter(
			is_array( $s['items'] ?? null ) ? $s['items'] : array(),
			static function ( $row ) {
				return is_array( $row ) && '' !== self::text( $row['quote'] ?? '' ) && '' !== self::text( $row['name'] ?? '' );
			}
		);

		if ( ! $items ) {
			self::editor_hint( __( 'Testimonials: add a quote and a name in the Content tab. Nothing is shown on the live page until you do.', 'karyalokart-addons' ) );
			return;
		}
		?>
		<ul class="kla-testimonials">
			<?php foreach ( $items as $row ) : ?>
				<?php
				$rating = (int) ( $row['rating'] ?? 0 );
				$photo  = self::image_html( $row['photo'] ?? null, '', 'thumbnail', array( 'class' => 'kla-testimonial__photo', 'loading' => 'lazy' ) );
				$detail = self::text( $row['detail'] ?? '' );
				?>
				<li class="kla-testimonials__item">
					<figure class="kla-testimonial">
						<?php if ( $rating >= 1 && $rating <= 5 ) : ?>
							<p class="kla-testimonial__stars">
								<span class="kla-sr-only">
									<?php
									/* translators: %d: rating from 1 to 5 */
									echo esc_html( sprintf( __( 'Rated %d out of 5', 'karyalokart-addons' ), $rating ) );
									?>
								</span>
								<?php
								for ( $i = 1; $i <= 5; $i++ ) {
									echo self::star( $i <= $rating ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed markup.
								}
								?>
							</p>
						<?php endif; ?>
						<blockquote class="kla-testimonial__quote"><?php echo wp_kses_post( wpautop( esc_html( self::text( $row['quote'] ) ) ) ); ?></blockquote>
						<figcaption class="kla-testimonial__author">
							<?php echo $photo; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built by image_html(). ?>
							<span class="kla-testimonial__who">
								<span class="kla-testimonial__name"><?php echo esc_html( self::text( $row['name'] ) ); ?></span>
								<?php if ( '' !== $detail ) : ?>
									<span class="kla-testimonial__detail"><?php echo esc_html( $detail ); ?></span>
								<?php endif; ?>
							</span>
						</figcaption>
					</figure>
				</li>
			<?php endforeach; ?>
		</ul>
		<?php
	}

	/**
	 * Filled star for a given point, outline for a missing one: the shape shows the rating without color.
	 */
	private static function star( bool $filled ): string {
		return sprintf(
			'<svg class="kla-testimonial__star" viewBox="0 0 24 24" width="1em" height="1em" aria-hidden="true" focusable="false"><path d="M12 3.5l2.6 5.5 6 .7-4.4 4.1 1.2 5.9L12 16.8l-5.4 2.9 1.2-5.9L3.4 9.7l6-.7z" fill="%s" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg>',
			$filled ? 'currentColor' : 'none'
		);
	}
}
