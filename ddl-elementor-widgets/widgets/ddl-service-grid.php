<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class DDL_Widget_Service_Grid extends DDL_Widget_Base {

	public function get_name()  { return 'ddl-service-grid'; }
	public function get_title() { return __( 'DDL Service Grid', 'ddl-widgets' ); }
	public function get_icon()  { return 'eicon-gallery-grid'; }

	protected function register_controls() {
		$CM = \Elementor\Controls_Manager::class;

		$this->start_controls_section( 'sec_items', [ 'label' => 'Services' ] );
			$rep = new \Elementor\Repeater();
			$rep->add_control( 'icon',  [ 'label' => 'Icon',        'type' => $CM::ICONS, 'default' => [ 'value' => 'fas fa-star', 'library' => 'fa-solid' ] ] );
			$rep->add_control( 'title', [ 'label' => 'Title',       'type' => $CM::TEXT,  'default' => 'Service Name' ] );
			$rep->add_control( 'desc',  [ 'label' => 'Description', 'type' => $CM::TEXTAREA ] );
			$rep->add_control( 'link',  [ 'label' => 'Link',        'type' => $CM::URL ] );
			$this->add_control( 'items', [
				'label'       => 'Services',
				'type'        => $CM::REPEATER,
				'fields'      => $rep->get_controls(),
				'default'     => [],
				'title_field' => '{{{ title }}}',
			] );
			$this->add_control( 'columns',     [ 'label' => 'Columns',              'type' => $CM::SELECT, 'default' => '3', 'options' => [ '1'=>'1','2'=>'2','3'=>'3','4'=>'4' ] ] );
			$this->add_control( 'cols_tablet', [ 'label' => 'Columns (tablet ≤1024px)', 'type' => $CM::SELECT, 'default' => '2', 'options' => [ '1'=>'1','2'=>'2','3'=>'3' ] ] );
			$this->add_control( 'cols_mobile', [ 'label' => 'Columns (mobile ≤640px)',  'type' => $CM::SELECT, 'default' => '1', 'options' => [ '1'=>'1','2'=>'2' ] ] );
		$this->end_controls_section();

		$this->start_controls_section( 'style_grid', [ 'label' => 'Style', 'tab' => \Elementor\Controls_Manager::TAB_STYLE ] );
			$this->add_control( 'card_bg',       [ 'label' => 'Card Background', 'type' => $CM::COLOR ] );
			$this->add_control( 'border_color',  [ 'label' => 'Card Border',     'type' => $CM::COLOR ] );
			$this->add_control( 'icon_bg',       [ 'label' => 'Icon Background', 'type' => $CM::COLOR ] );
			$this->add_control( 'icon_color',    [ 'label' => 'Icon Colour',     'type' => $CM::COLOR ] );
			$this->add_control( 'heading_color', [ 'label' => 'Title Colour',    'type' => $CM::COLOR ] );
			$this->add_control( 'desc_color',    [ 'label' => 'Description',     'type' => $CM::COLOR ] );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();

		$this->ddl_style( [
			'.ddp-svc'     => [
				'background'   => $s['card_bg'] ?: '',
				'border-color' => $s['border_color'] ?: '',
			],
			'.ddp-ic'      => [ 'background' => $s['icon_bg'] ?: '' ],
			'.ddp-ic i,.ddp-ic svg' => [ 'color' => $s['icon_color'] ?: '' ],
			'.ddp-svc h3'  => [ 'color' => $s['heading_color'] ?: '' ],
			'.ddp-svc p'   => [ 'color' => $s['desc_color'] ?: '' ],
		] );

		$this->ddl_grid_style( '.ddp-svc-grid', $s['columns'] ?: 3, $s['cols_tablet'] ?: 2, $s['cols_mobile'] ?: 1 );
		?>
		<div class="ddp-svc-grid">
			<?php foreach ( $s['items'] as $item ) :
				$has_link = ! empty( $item['link']['url'] );
				$tag      = $has_link ? 'a' : 'div';
				$href     = $has_link ? ' href="' . esc_url( $item['link']['url'] ) . '"' . ( $item['link']['is_external'] ? ' target="_blank" rel="noopener noreferrer"' : '' ) : '';
			?>
				<<?php echo $tag . $href; ?> class="ddp-svc">
					<div class="ddp-ic"><?php echo $this->ddl_icon( $item['icon'] ); ?></div>
					<h3><?php echo esc_html( $item['title'] ); ?></h3>
					<p><?php echo esc_html( $item['desc'] ); ?></p>
				</<?php echo $tag; ?>>
			<?php endforeach; ?>
		</div>
		<?php
	}
}
