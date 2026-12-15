<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Button Row — ddp-brw / ddp-brw-btn
 * Mobile-first: full-width stacked buttons → inline row on desktop (≥641px).
 * Uses display:grid for reliable vertical centering (no inline-flex/block conflicts).
 */
class DDL_Widget_Button_Row extends DDL_Widget_Base {

	public function get_name()  { return 'ddl-button-row'; }
	public function get_title() { return __( 'DDL Button Row', 'ddl-widgets' ); }
	public function get_icon()  { return 'eicon-button'; }

	protected function register_controls() {
		$CM = \Elementor\Controls_Manager::class;

		$this->start_controls_section( 'sec_buttons', [ 'label' => 'Buttons' ] );
			$rep = new \Elementor\Repeater();
			$rep->add_control( 'text',  [ 'label' => 'Button Text',  'type' => $CM::TEXT,   'default' => 'Get Started' ] );
			$rep->add_control( 'url',   [ 'label' => 'URL',          'type' => $CM::URL,    'default' => [ 'url' => '/contact-us/' ] ] );
			$rep->add_control( 'style', [ 'label' => 'Style', 'type' => $CM::SELECT, 'default' => 'ddp-btn-p', 'options' => [
				'ddp-btn-p'  => 'Primary teal',
				'ddp-btn-g'  => 'Ghost (white outline)',
				'ddp-btn-dk' => 'Navy',
				'ddp-btn-ol' => 'Outline (light)',
				'ddp-btn-lt' => 'Soft sky',
			] ] );
			$rep->add_control( 'size',  [ 'label' => 'Size', 'type' => $CM::SELECT, 'default' => 'ddp-btn-sm', 'options' => [
				''           => 'Default',
				'ddp-btn-sm' => 'Small',
				'ddp-btn-lg' => 'Large',
			] ] );
			$rep->add_control( 'pill',  [ 'label' => 'Pill Shape', 'type' => $CM::SWITCHER, 'default' => '' ] );
			$rep->add_control( 'icon',  [ 'label' => 'Icon (optional)', 'type' => $CM::ICONS ] );
			$this->add_control( 'buttons', [
				'label'       => 'Buttons',
				'type'        => $CM::REPEATER,
				'fields'      => $rep->get_controls(),
				'default'     => [],
				'title_field' => '{{{ text }}}',
			] );
			$this->add_control( 'align', [ 'label' => 'Alignment', 'type' => $CM::SELECT, 'default' => 'flex-start', 'options' => [
				'flex-start' => 'Left',
				'center'     => 'Centre',
				'flex-end'   => 'Right',
			] ] );
			$this->add_control( 'gap', [ 'label' => 'Gap (px)', 'type' => $CM::NUMBER, 'default' => 12, 'min' => 4, 'max' => 48 ] );
		$this->end_controls_section();
	}

	protected function render() {
		$s     = $this->get_settings_for_display();
		$align = esc_attr( $s['align'] ?: 'flex-start' );
		$gap   = (int) ( $s['gap'] ?: 12 );
		?>
		<div class="ddp-brw" style="justify-content:<?php echo $align; ?>;gap:<?php echo $gap; ?>px;">
			<?php foreach ( $s['buttons'] as $btn ) :
				$classes  = 'ddp-brw-btn ' . $btn['style'];
				if ( $btn['size'] )          $classes .= ' ' . $btn['size'];
				if ( 'yes' === $btn['pill'] ) $classes .= ' ddp-btn-pill';
				$href     = ! empty( $btn['url']['url'] ) ? esc_url( $btn['url']['url'] ) : '#';
				$target   = ! empty( $btn['url']['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
				$nofollow = ! empty( $btn['url']['nofollow'] ) ? ' rel="nofollow"' : '';
			?>
				<a href="<?php echo $href; ?>" class="<?php echo esc_attr( $classes ); ?>"<?php echo $target . $nofollow; ?>>
					<?php if ( ! empty( $btn['icon']['value'] ) ) : ?>
						<?php echo $this->ddl_icon( $btn['icon'] ); ?>
					<?php endif; ?>
					<?php echo esc_html( $btn['text'] ); ?>
				</a>
			<?php endforeach; ?>
		</div>
		<?php
	}
}

