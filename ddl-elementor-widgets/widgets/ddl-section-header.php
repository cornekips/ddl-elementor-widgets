<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class DDL_Widget_Section_Header extends DDL_Widget_Base {

	public function get_name()  { return 'ddl-section-header'; }
	public function get_title() { return __( 'DDL Section Header', 'ddl-widgets' ); }
	public function get_icon()  { return 'eicon-heading'; }

	protected function register_controls() {
		$CM = \Elementor\Controls_Manager::class;

		$this->start_controls_section( 'sec_content', [ 'label' => 'Content' ] );
			$this->add_control( 'badge_text',  [ 'label' => 'Badge Text',  'type' => $CM::TEXT, 'default' => '', 'placeholder' => 'WHAT WE ARE DEVELOPING' ] );
			$this->add_control( 'badge_style', [ 'label' => 'Badge Style', 'type' => $CM::SELECT, 'default' => 'ddp-badge ddp-badge-green', 'options' => [
				'ddp-badge ddp-badge-green' => 'Teal (light bg)',
				'ddp-badge ddp-badge-mid'   => 'Mid sky',
				'ddp-tag'                   => 'Tag (dark bg)',
				''                          => 'None',
			] ] );
			$this->add_control( 'heading',      [ 'label' => 'Heading',     'type' => $CM::TEXTAREA, 'default' => '', 'placeholder' => 'Practical ways to connect' ] );
			$this->add_control( 'heading_tag',  [ 'label' => 'Heading Tag', 'type' => $CM::SELECT,   'default' => 'h2', 'options' => [ 'h1'=>'H1','h2'=>'H2','h3'=>'H3','h4'=>'H4' ] ] );
			$this->add_control( 'intro',        [ 'label' => 'Intro Text',  'type' => $CM::TEXTAREA ] );
			$this->add_control( 'align',        [ 'label' => 'Alignment',   'type' => $CM::SELECT,   'default' => 'center', 'options' => [ 'center' => 'Centre', 'left' => 'Left' ] ] );
		$this->end_controls_section();

		$this->start_controls_section( 'style_sec', [ 'label' => 'Colours', 'tab' => \Elementor\Controls_Manager::TAB_STYLE ] );
			$this->add_control( 'badge_bg',      [ 'label' => 'Badge Background', 'type' => $CM::COLOR ] );
			$this->add_control( 'badge_color',   [ 'label' => 'Badge Text',       'type' => $CM::COLOR ] );
			$this->add_control( 'heading_color', [ 'label' => 'Heading Colour',   'type' => $CM::COLOR ] );
			$this->add_control( 'intro_color',   [ 'label' => 'Intro Text Colour','type' => $CM::COLOR ] );
		$this->end_controls_section();
	}

	protected function render() {
		$s   = $this->get_settings_for_display();
		$tag = esc_attr( $s['heading_tag'] ?: 'h2' );

		$this->ddl_style( [
			'.ddp-badge,.ddp-badge-green,.ddp-badge-mid,.ddp-tag' => [
				'background' => $s['badge_bg'] ?: '',
				'color'      => $s['badge_color'] ?: '',
			],
			// The theme leaves 44px under the header, on top of the section's own gap, which read as too much space.
			'.ddp-section-hd'         => [ 'margin-bottom' => '12px' ],
			'.ddp-section-hd ' . $tag => [ 'color' => $s['heading_color'] ?: '' ],
			'.ddp-section-hd p'       => [ 'color' => $s['intro_color'] ?: '' ],
		] );

		$align = $s['align'] === 'left' ? ' style="text-align:left;"' : '';
		?>
		<div class="ddp-section-hd"<?php echo $align; ?>>
			<?php if ( $s['badge_text'] && $s['badge_style'] ) : ?>
				<span class="<?php echo esc_attr( $s['badge_style'] ); ?>"><?php echo esc_html( $s['badge_text'] ); ?></span>
			<?php endif; ?>
			<?php if ( $s['heading'] ) : ?>
				<<?php echo $tag; ?>><?php echo wp_kses_post( $s['heading'] ); ?></<?php echo $tag; ?>>
			<?php endif; ?>
			<?php if ( $s['intro'] ) : ?>
				<p><?php echo wp_kses_post( $s['intro'] ); ?></p>
			<?php endif; ?>
		</div>
		<?php
	}
}
