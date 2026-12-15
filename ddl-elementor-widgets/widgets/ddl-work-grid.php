<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class DDL_Widget_Work_Grid extends DDL_Widget_Base {

	public function get_name()  { return 'ddl-work-grid'; }
	public function get_title() { return __( 'DDL How We Work Grid', 'ddl-widgets' ); }
	public function get_icon()  { return 'eicon-flow'; }

	protected function register_controls() {
		$CM = \Elementor\Controls_Manager::class;

		$this->start_controls_section( 'sec_items', [ 'label' => 'Steps' ] );
			$rep = new \Elementor\Repeater();
			$rep->add_control( 'icon',  [ 'label' => 'Icon',        'type' => $CM::ICONS, 'default' => [ 'value' => 'fas fa-search', 'library' => 'fa-solid' ] ] );
			$rep->add_control( 'title', [ 'label' => 'Title',       'type' => $CM::TEXT,  'default' => 'Step Title' ] );
			$rep->add_control( 'desc',  [ 'label' => 'Description', 'type' => $CM::TEXTAREA ] );
			$this->add_control( 'items', [
				'label'       => 'Steps',
				'type'        => $CM::REPEATER,
				'fields'      => $rep->get_controls(),
				'default'     => [],
				'title_field' => '{{{ title }}}',
			] );
			$this->add_control( 'columns',     [ 'label' => 'Columns',              'type' => $CM::SELECT, 'default' => '4', 'options' => [ '1'=>'1','2'=>'2','3'=>'3','4'=>'4' ] ] );
			$this->add_control( 'cols_tablet', [ 'label' => 'Columns (tablet ≤1024px)', 'type' => $CM::SELECT, 'default' => '2', 'options' => [ '1'=>'1','2'=>'2','3'=>'3' ] ] );
			$this->add_control( 'cols_mobile', [ 'label' => 'Columns (mobile ≤640px)',  'type' => $CM::SELECT, 'default' => '1', 'options' => [ '1'=>'1','2'=>'2' ] ] );
		$this->end_controls_section();

		$this->start_controls_section( 'style_work', [ 'label' => 'Style', 'tab' => \Elementor\Controls_Manager::TAB_STYLE ] );
			$this->add_control( 'icon_bg',    [ 'label' => 'Icon Background', 'type' => $CM::COLOR ] );
			$this->add_control( 'icon_color', [ 'label' => 'Icon Colour',     'type' => $CM::COLOR ] );
			$this->add_control( 'title_color',[ 'label' => 'Title Colour',    'type' => $CM::COLOR ] );
			$this->add_control( 'desc_color', [ 'label' => 'Description',     'type' => $CM::COLOR ] );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();

		$this->ddl_style( [
			'.ddp-w-ic'                  => [ 'background' => $s['icon_bg'] ?: '' ],
			'.ddp-w-ic i,.ddp-w-ic svg'  => [ 'color' => $s['icon_color'] ?: '' ],
			'.ddp-work-card h3'          => [ 'color' => $s['title_color'] ?: '' ],
			'.ddp-work-card p'           => [ 'color' => $s['desc_color'] ?: '' ],
		] );

		$this->ddl_grid_style( '.ddp-work-grid', $s['columns'] ?: 4, $s['cols_tablet'] ?: 2, $s['cols_mobile'] ?: 1 );
		?>
		<div class="ddp-work-grid">
			<?php foreach ( $s['items'] as $item ) : ?>
				<div class="ddp-work-card">
					<div class="ddp-w-ic"><?php echo $this->ddl_icon( $item['icon'] ); ?></div>
					<h3><?php echo esc_html( $item['title'] ); ?></h3>
					<p><?php echo esc_html( $item['desc'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
		<?php
	}
}
