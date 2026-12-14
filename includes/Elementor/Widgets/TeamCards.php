<?php
namespace Karyalokart\Addons\Elementor\Widgets;

use Elementor\Controls_Manager;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

/**
 * Guides, drivers or staff: photo, name, role, a short bio and one optional link (a WhatsApp chat, a profile).
 */
class TeamCards extends Base {

	public function get_name(): string {
		return 'kla-team-cards';
	}

	public function get_title(): string {
		return esc_html__( 'Team Cards', 'karyalokart-addons' );
	}

	public function get_icon(): string {
		return 'kla-icon kla-icon-team-cards';
	}

	public function get_keywords(): array {
		return array( 'team', 'guide', 'staff', 'people', 'profile', 'karyalokart' );
	}

	public function get_style_depends(): array {
		return array( 'kla-team-cards' );
	}

	protected function register_controls(): void {
		$this->start_controls_section(
			'section_items',
			array(
				'label' => esc_html__( 'People', 'karyalokart-addons' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new Repeater();
		$repeater->add_control(
			'photo',
			array(
				'label'   => esc_html__( 'Photo', 'karyalokart-addons' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => array( 'url' => '' ),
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
			'role',
			array(
				'label'       => esc_html__( 'Role', 'karyalokart-addons' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'Mountain guide', 'karyalokart-addons' ),
				'dynamic'     => array( 'active' => true ),
			)
		);
		$repeater->add_control(
			'bio',
			array(
				'label'   => esc_html__( 'Short bio', 'karyalokart-addons' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 3,
				'dynamic' => array( 'active' => true ),
			)
		);
		$repeater->add_control(
			'link',
			array(
				'label'   => esc_html__( 'Link', 'karyalokart-addons' ),
				'type'    => Controls_Manager::URL,
				'dynamic' => array( 'active' => true ),
			)
		);
		$repeater->add_control(
			'link_text',
			array(
				'label'       => esc_html__( 'Link text', 'karyalokart-addons' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'Contact', 'karyalokart-addons' ),
			)
		);

		$this->add_control(
			'items',
			array(
				'label'       => esc_html__( 'People', 'karyalokart-addons' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => array( array() ),
				'title_field' => '{{{ name || "' . esc_js( __( 'New person', 'karyalokart-addons' ) ) . '" }}}',
				'description' => esc_html__( 'A card is shown only when the name is filled in.', 'karyalokart-addons' ),
			)
		);

		$this->add_columns_control( '{{WRAPPER}} .kla-team' );

		$this->add_control(
			'photo_shape',
			array(
				'label'   => esc_html__( 'Photo shape', 'karyalokart-addons' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'portrait',
				'options' => array(
					'portrait' => esc_html__( 'Portrait (4:5)', 'karyalokart-addons' ),
					'square'   => esc_html__( 'Square', 'karyalokart-addons' ),
					'circle'   => esc_html__( 'Circle', 'karyalokart-addons' ),
				),
			)
		);
		$this->add_title_tag_control( esc_html__( 'Name HTML tag', 'karyalokart-addons' ) );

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
				'selectors' => array( '{{WRAPPER}} .kla-team' => '--kla-card-bg: {{VALUE}};' ),
			)
		);
		$this->add_rule_color_control( '{{WRAPPER}} .kla-team', esc_html__( 'Border color', 'karyalokart-addons' ) );
		$this->end_controls_section();

		$this->register_text_styles(
			'section_style_text',
			array(
				'name' => array( esc_html__( 'Name', 'karyalokart-addons' ), '.kla-team__name' ),
				'role' => array( esc_html__( 'Role', 'karyalokart-addons' ), '.kla-team__role' ),
				'bio'  => array( esc_html__( 'Bio', 'karyalokart-addons' ), '.kla-team__bio' ),
				'link' => array( esc_html__( 'Link', 'karyalokart-addons' ), '.kla-team__link' ),
			)
		);
	}

	protected function render(): void {
		$s     = $this->get_settings_for_display();
		$items = array_filter(
			is_array( $s['items'] ?? null ) ? $s['items'] : array(),
			static function ( $row ) {
				return is_array( $row ) && '' !== self::text( $row['name'] ?? '' );
			}
		);

		if ( ! $items ) {
			self::editor_hint( __( 'Team Cards: add a person with a name in the Content tab. Nothing is shown on the live page until you do.', 'karyalokart-addons' ) );
			return;
		}

		$tag   = self::title_tag( $s['title_tag'] ?? '' );
		$shape = in_array( $s['photo_shape'] ?? '', array( 'portrait', 'square', 'circle' ), true ) ? $s['photo_shape'] : 'portrait';
		?>
		<ul class="kla-team kla-team--<?php echo esc_attr( $shape ); ?>">
			<?php foreach ( $items as $row ) : ?>
				<?php
				$photo = self::image_html( $row['photo'] ?? null, '', 'medium_large', array( 'class' => 'kla-team__photo', 'loading' => 'lazy' ) );
				$role  = self::text( $row['role'] ?? '' );
				$bio   = self::text( $row['bio'] ?? '' );
				$link  = self::link( $row['link'] ?? null );
				$text  = self::text( $row['link_text'] ?? '' );
				?>
				<li class="kla-team__item">
					<?php if ( '' !== $photo ) : ?>
						<div class="kla-team__media"><?php echo $photo; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built by image_html(). ?></div>
					<?php endif; ?>
					<div class="kla-team__body">
						<<?php echo esc_html( $tag ); ?> class="kla-team__name"><?php echo esc_html( self::text( $row['name'] ) ); ?></<?php echo esc_html( $tag ); ?>>
						<?php if ( '' !== $role ) : ?>
							<p class="kla-team__role"><?php echo esc_html( $role ); ?></p>
						<?php endif; ?>
						<?php if ( '' !== $bio ) : ?>
							<p class="kla-team__bio"><?php echo esc_html( $bio ); ?></p>
						<?php endif; ?>
						<?php if ( $link ) : ?>
							<a class="kla-team__link"<?php echo $link['attrs']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in link(). ?>><?php echo esc_html( '' !== $text ? $text : __( 'Contact', 'karyalokart-addons' ) ); ?><span class="kla-sr-only">: <?php echo esc_html( self::text( $row['name'] ) ); ?></span><?php echo $link['new_tab'] ? self::new_tab_note() : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
						<?php endif; ?>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
		<?php
	}
}
