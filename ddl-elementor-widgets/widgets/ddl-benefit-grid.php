<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class DDL_Widget_Benefit_Grid extends DDL_Widget_Base {

	public function get_name()  { return 'ddl-benefit-grid'; }
	public function get_title() { return __( 'DDL Benefit Grid', 'ddl-widgets' ); }
	public function get_icon()  { return 'eicon-featured-image'; }

	protected function register_controls() {
		$CM = \Elementor\Controls_Manager::class;

		$this->start_controls_section( 'sec_content', [ 'label' => 'Content' ] );

		$rep = new \Elementor\Repeater();
		$rep->add_control( 'icon', [
			'label'   => 'Icon',
			'type'    => $CM::ICONS,
			'default' => [ 'value' => 'fas fa-star', 'library' => 'fa-solid' ],
		] );
		$rep->add_control( 'title', [
			'label'   => 'Title',
			'type'    => $CM::TEXT,
			'default' => 'Benefit Title',
		] );
		$rep->add_control( 'desc', [
			'label' => 'Description',
			'type'  => $CM::TEXTAREA,
		] );

		$this->add_control( 'items', [
			'label'       => 'Items',
			'type'        => $CM::REPEATER,
			'fields'      => $rep->get_controls(),
			'default'     => [],
			'title_field' => '{{{ title }}}',
		] );

		$this->add_control( 'columns',     [ 'label' => 'Columns (Desktop)', 'type' => $CM::SELECT, 'default' => '3', 'options' => [ '2' => '2', '3' => '3', '4' => '4' ] ] );
		$this->add_control( 'cols_tablet', [ 'label' => 'Columns (Tablet)',  'type' => $CM::SELECT, 'default' => '2', 'options' => [ '1' => '1', '2' => '2', '3' => '3' ] ] );
		$this->add_control( 'cols_mobile', [ 'label' => 'Columns (Mobile)',  'type' => $CM::SELECT, 'default' => '1', 'options' => [ '1' => '1', '2' => '2' ] ] );
		$this->end_controls_section();

		$this->start_controls_section( 'style_sec', [ 'label' => 'Style', 'tab' => $CM::TAB_STYLE ] );
		$this->add_control( 'icon_color',  [ 'label' => 'Icon Colour',   'type' => $CM::COLOR ] );
		$this->add_control( 'icon_size',   [ 'label' => 'Icon Size (px)', 'type' => $CM::NUMBER, 'default' => 48, 'min' => 24, 'max' => 96 ] );
		$this->add_control( 'title_color', [ 'label' => 'Title Colour',  'type' => $CM::COLOR ] );
		$this->add_control( 'desc_color',  [ 'label' => 'Desc Colour',   'type' => $CM::COLOR ] );
		$this->add_control( 'row_gap',     [ 'label' => 'Row Gap (px)',   'type' => $CM::NUMBER, 'default' => 48, 'min' => 16, 'max' => 96 ] );
		$this->end_controls_section();
	}

	protected function render() {
		$s    = $this->get_settings_for_display();
		$id   = $this->get_id();
		$size = absint( $s['icon_size'] ?: 48 ) . 'px';
		$rgap = absint( $s['row_gap'] ?: 48 ) . 'px';

		$this->ddl_style( [
			'.ddp-bft-ic i'    => [ 'color' => $s['icon_color'] ?: '', 'font-size' => $size ],
			'.ddp-bft-ic svg'  => [ 'fill' => $s['icon_color'] ?: '', 'color' => $s['icon_color'] ?: '', 'width' => $size, 'height' => $size ],
			'.ddp-bft-item h3' => [ 'color' => $s['title_color'] ?: '' ],
			'.ddp-bft-item p'  => [ 'color' => $s['desc_color'] ?: '' ],
		] );

		$this->ddl_grid_style( '.ddp-bft-grid', $s['columns'] ?: 3, $s['cols_tablet'] ?: 2, $s['cols_mobile'] ?: 1 );
		?>
		<style>
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-bft-grid{display:grid;gap:<?php echo esc_attr( $rgap ); ?> 24px;}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-bft-item{text-align:center;}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-bft-ic{margin:0 auto 16px;display:flex;align-items:center;justify-content:center;width:64px;height:64px;}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-bft-ic i,.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-bft-ic svg{font-size:<?php echo esc_attr( $size ); ?>;}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-bft-item h3{font-size:1rem;font-weight:700;margin:0 0 10px;}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-bft-item p{font-size:.9rem;line-height:1.6;margin:0;}
		@media(max-width:640px){
			.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-bft-grid{gap:32px 16px;}
		}
		</style>
		<div class="ddp-bft-grid">
			<?php foreach ( $s['items'] as $item ) : ?>
			<div class="ddp-bft-item">
				<div class="ddp-bft-ic"><?php echo $this->ddl_icon( $item['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
				<?php if ( $item['title'] ) : ?><h3><?php echo esc_html( $item['title'] ); ?></h3><?php endif; ?>
				<?php if ( $item['desc'] )  : ?><p><?php echo wp_kses_post( $item['desc'] ); ?></p><?php endif; ?>
			</div>
			<?php endforeach; ?>
		</div>
		<?php
	}
}
