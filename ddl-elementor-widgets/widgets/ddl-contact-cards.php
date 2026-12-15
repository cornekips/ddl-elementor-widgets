<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * DDL Contact Cards
 *
 * "How to Reach Us" style card row — icon square, title, a free-form rich
 * details block (phone numbers, email, hours — admin pastes inline-styled
 * <p>/<strong>/<span> markup per card), and an optional button.
 *
 * Deliberately reuses the .ddp-svc-card-grid / .ddp-svc-card / .ddp-svc-card-ic
 * classes from DDL Service Card Grid (same card shell, icon square, hover
 * accent) rather than a new grid system — that widget's shell already matches
 * this design, it just doesn't support a details block or a button. Buttons
 * use the bare .ddp-btn-* classes (not .ddp-brw-btn) because this card's
 * compact size (8px radius, 13px text) needs a shape override that
 * .ddp-brw-btn's own `border-radius:80px !important` can't be overridden
 * for — see memory_bare-vs-brw-button-classes.md.
 *
 * Pair with a DDL Section Header widget above this one for the
 * badge/heading/intro band (e.g. "How to Reach Us" / "Contact Options") —
 * this widget only renders the card row itself, matching how
 * ddl-funding-cards / ddl-service-card-grid are already used on other pages.
 */
class DDL_Widget_Contact_Cards extends DDL_Widget_Base {

	public function get_name()  { return 'ddl-contact-cards'; }
	public function get_title() { return __( 'DDL Contact Cards', 'ddl-widgets' ); }
	public function get_icon()  { return 'eicon-mail'; }

	private function btn_styles() {
		return [
			'ddp-btn-p'  => 'Primary teal',
			'ddp-btn-g'  => 'Ghost (white outline)',
			'ddp-btn-dk' => 'Navy',
			'ddp-btn-ol' => 'Outline (light)',
			'ddp-btn-lt' => 'Soft sky',
		];
	}

	protected function register_controls() {
		$CM = \Elementor\Controls_Manager::class;

		$this->start_controls_section( 'sec_items', [ 'label' => 'Cards' ] );

			$rep = new \Elementor\Repeater();
			$rep->add_control( 'icon',  [ 'label' => 'Icon', 'type' => $CM::ICONS, 'default' => [ 'value' => 'fas fa-phone', 'library' => 'fa-solid' ] ] );
			$rep->add_control( 'title', [ 'label' => 'Title', 'type' => $CM::TEXT, 'default' => 'Contact Diversity Dreams' ] );
			$rep->add_control( 'details', [
				'label'       => 'Details',
				'type'        => $CM::TEXTAREA,
				'rows'        => 5,
				'description' => 'Inline HTML allowed — <p>, <strong>, <span> with inline colour/size styles, e.g. to bold a phone number or mute a hours line.',
				'default'     => '',
			] );
			$rep->add_control( 'show_button', [ 'label' => 'Show Button', 'type' => $CM::SWITCHER, 'default' => 'yes' ] );
			$rep->add_control( 'btn_text',  [ 'label' => 'Button Text',  'type' => $CM::TEXT, 'default' => 'Contact Us', 'condition' => [ 'show_button' => 'yes' ] ] );
			$rep->add_control( 'btn_url',   [ 'label' => 'Button URL',   'type' => $CM::URL,  'default' => [ 'url' => '/contact-us/' ], 'condition' => [ 'show_button' => 'yes' ] ] );
			$rep->add_control( 'btn_style', [ 'label' => 'Button Style', 'type' => $CM::SELECT, 'default' => 'ddp-btn-p', 'options' => $this->btn_styles(), 'condition' => [ 'show_button' => 'yes' ] ] );

			$this->add_control( 'items', [
				'label'       => 'Cards',
				'type'        => $CM::REPEATER,
				'fields'      => $rep->get_controls(),
				'default'     => [],
				'title_field' => '{{{ title }}}',
			] );

			$this->add_control( 'columns',     [ 'label' => 'Columns',                  'type' => $CM::SELECT, 'default' => '3', 'options' => [ '1' => '1', '2' => '2', '3' => '3', '4' => '4' ] ] );
			$this->add_control( 'cols_tablet', [ 'label' => 'Columns (tablet ≤1024px)', 'type' => $CM::SELECT, 'default' => '2', 'options' => [ '1' => '1', '2' => '2', '3' => '3' ] ] );
			$this->add_control( 'cols_mobile', [ 'label' => 'Columns (mobile ≤640px)',  'type' => $CM::SELECT, 'default' => '1', 'options' => [ '1' => '1', '2' => '2' ] ] );

		$this->end_controls_section();

		$this->start_controls_section( 'style_cards', [ 'label' => 'Card Style', 'tab' => \Elementor\Controls_Manager::TAB_STYLE ] );
			$this->add_control( 'card_bg',       [ 'label' => 'Card Background', 'type' => $CM::COLOR ] );
			$this->add_control( 'card_border',   [ 'label' => 'Card Border',     'type' => $CM::COLOR ] );
			$this->add_control( 'accent_color',  [ 'label' => 'Top Accent Border', 'type' => $CM::COLOR ] );
			$this->add_control( 'icon_bg',       [ 'label' => 'Icon Background', 'type' => $CM::COLOR ] );
			$this->add_control( 'icon_color',    [ 'label' => 'Icon Colour',     'type' => $CM::COLOR ] );
			$this->add_control( 'heading_color', [ 'label' => 'Title Colour',    'type' => $CM::COLOR ] );
		$this->end_controls_section();
	}

	protected function render() {
		$s   = $this->get_settings_for_display();
		$id  = $this->get_id();
		$uid = 'ddp-contact-c-' . $id;

		$this->ddl_style( [
			'.ddp-svc-card'      => [
				'background'    => $s['card_bg'] ?: '',
				'border-color'  => $s['card_border'] ?: '',
				// Flat look: no green top border and no shadow.
				'border-top-width' => '0',
				'box-shadow'       => 'none',
			],
			'.ddp-svc-card-ic'   => [ 'background' => $s['icon_bg'] ?: '' ],
			'.ddp-svc-card-ic i,.ddp-svc-card-ic svg' => [ 'color' => $s['icon_color'] ?: '' ],
			'.ddp-svc-card h4'   => [ 'color' => $s['heading_color'] ?: '' ],
		] );

		$this->ddl_grid_style( '.ddp-svc-card-grid', $s['columns'] ?: 3, $s['cols_tablet'] ?: 2, $s['cols_mobile'] ?: 1 );
		?>
		<style>
		/* Column layout so the button sits below the details block, not pinned bottom-of-card */
		#<?php echo esc_attr( $uid ); ?> .ddp-svc-card{display:flex;flex-direction:column;}
		/* Compact card-action button — deliberately not the pill hero shape */
		#<?php echo esc_attr( $uid ); ?> .ddp-contact-card-btn{
			display:inline-block;margin-top:16px;align-self:flex-start;
			padding:10px 20px;border-radius:8px;font-size:13px;
		}
		</style>
		<div id="<?php echo esc_attr( $uid ); ?>">
			<div class="ddp-svc-card-grid">
				<?php foreach ( $s['items'] as $item ) :
					$show_btn = 'yes' === ( $item['show_button'] ?? 'yes' ) && ! empty( $item['btn_text'] );
				?>
					<div class="ddp-svc-card">
						<div class="ddp-svc-card-ic">
							<?php echo $this->ddl_icon( $item['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						</div>
						<h4><?php echo esc_html( $item['title'] ); ?></h4>
						<?php echo wp_kses_post( $item['details'] ); ?>
						<?php if ( $show_btn ) : ?>
							<?php echo $this->ddl_btn( $item['btn_text'], $item['btn_url'] ?? [], ( $item['btn_style'] ?: 'ddp-btn-p' ) . ' ddp-contact-card-btn' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
	}
}
