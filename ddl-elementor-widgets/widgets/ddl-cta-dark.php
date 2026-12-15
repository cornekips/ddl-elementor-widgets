<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * CTA Dark — ddp-cta-dark
 * Dark gradient centred CTA banner with heading, description, and 2 buttons.
 */
class DDL_Widget_CTA_Dark extends DDL_Widget_Base {

	public function get_name()  { return 'ddl-cta-dark'; }
	public function get_title() { return __( 'DDL CTA (Dark)', 'ddl-widgets' ); }
	public function get_icon()  { return 'eicon-call-to-action'; }

	protected function register_controls() {
		$CM = \Elementor\Controls_Manager::class;

		$this->start_controls_section( 'sec_content', [ 'label' => 'Content' ] );
			$this->add_control( 'badge',    [ 'label' => 'Badge Text (optional)', 'type' => $CM::TEXT ] );
			$this->add_control( 'heading',  [ 'label' => 'Heading',  'type' => $CM::TEXTAREA, 'default' => '', 'placeholder' => 'Support starts with connection' ] );
			$this->add_control( 'desc',     [ 'label' => 'Description', 'type' => $CM::TEXTAREA, 'default' => '' ] );
			$this->add_control( 'btn1_text',  [ 'label' => 'Button 1 Text',  'type' => $CM::TEXT,   'default' => 'Find Support' ] );
			$this->add_control( 'btn1_url',   [ 'label' => 'Button 1 URL',   'type' => $CM::URL,    'default' => [ 'url' => '/find-support/' ] ] );
			$this->add_control( 'btn1_style', [ 'label' => 'Button 1 Style', 'type' => $CM::SELECT, 'default' => 'ddp-btn-p', 'options' => $this->btn_options() ] );
			$this->add_control( 'btn2_text',  [ 'label' => 'Button 2 Text',  'type' => $CM::TEXT,   'default' => 'Contact Us' ] );
			$this->add_control( 'btn2_url',   [ 'label' => 'Button 2 URL',   'type' => $CM::URL,    'default' => [ 'url' => '/contact-us/' ] ] );
			$this->add_control( 'btn2_style', [ 'label' => 'Button 2 Style', 'type' => $CM::SELECT, 'default' => 'ddp-btn-g', 'options' => $this->btn_options() ] );
		$this->end_controls_section();

		$this->start_controls_section( 'style_cta', [ 'label' => 'Style', 'tab' => \Elementor\Controls_Manager::TAB_STYLE ] );
			$this->add_control( 'bg_color',      [ 'label' => 'Override Background', 'type' => $CM::COLOR, 'description' => 'Leave empty for the default dark gradient.' ] );
			$this->add_control( 'heading_color', [ 'label' => 'Heading Colour',      'type' => $CM::COLOR ] );
			$this->add_control( 'desc_color',    [ 'label' => 'Description Colour',  'type' => $CM::COLOR ] );
		$this->end_controls_section();
	}

	private function btn_options() {
		return [
			'ddp-btn-p'  => 'Primary (teal)',
			'ddp-btn-g'  => 'Ghost (white outline)',
			'ddp-btn-dk' => 'Dark',
			'ddp-btn-ol' => 'Outline',
			'ddp-btn-lt' => 'Soft sky',
		];
	}

	protected function render() {
		$s = $this->get_settings_for_display();

		$this->ddl_style( [
			// Always 16px corners; an edge to edge banner gets a 16px gap each side so they show (see DDL_Tokens::BANNER_GUTTER).
			// 16px under the banner so stacked banners never touch (DDL_Tokens::BANNER_SPACE).
			'.ddp-cta-dark'   => [ 'background' => $s['bg_color'] ?: '', 'border-radius' => DDL_Tokens::BANNER_RADIUS, 'margin-left' => DDL_Tokens::BANNER_GUTTER, 'margin-right' => DDL_Tokens::BANNER_GUTTER, 'margin-bottom' => DDL_Tokens::BANNER_SPACE ],
			'.ddp-cta-dark h2'=> [ 'color' => $s['heading_color'] ?: '' ],
			'.ddp-cta-dark p' => [ 'color' => $s['desc_color'] ?: '' ],
		] );
		?>
		<div class="ddp-cta-dark">
			<div class="ddp-cta-dark-in">
				<?php if ( $s['badge'] ) : ?>
					<span class="ddp-badge ddp-badge-green" style="margin-bottom:16px;display:inline-block;"><?php echo esc_html( $s['badge'] ); ?></span>
				<?php endif; ?>
				<?php if ( $s['heading'] ) : ?>
					<h2><?php echo wp_kses_post( $s['heading'] ); ?></h2>
				<?php endif; ?>
				<?php if ( $s['desc'] ) : ?>
					<p><?php echo wp_kses_post( $s['desc'] ); ?></p>
				<?php endif; ?>
				<?php if ( $s['btn1_text'] || $s['btn2_text'] ) : ?>
					<div class="ddp-cta-dark-btns">
						<?php
						echo $this->ddl_btn( $s['btn1_text'], $s['btn1_url'], $this->ddl_brw_class( $s['btn1_style'], 'ddp-btn-p' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
						echo $this->ddl_btn( $s['btn2_text'], $s['btn2_url'], $this->ddl_brw_class( $s['btn2_style'], 'ddp-btn-g' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
						?>
					</div>
				<?php endif; ?>
			</div>
		</div>
		<?php
	}
}
