<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class DDL_Widget_Service_Link_Grid extends DDL_Widget_Base {

	public function get_name()  { return 'ddl-service-link-grid'; }
	public function get_title() { return __( 'DDL Service Link Grid', 'ddl-widgets' ); }
	public function get_icon()  { return 'eicon-posts-grid'; }

	protected function register_controls() {
		$CM = \Elementor\Controls_Manager::class;

		$this->start_controls_section( 'sec_items', [ 'label' => 'Cards' ] );
			$rep = new \Elementor\Repeater();
			$rep->add_control( 'icon',       [ 'label' => 'Icon',       'type' => $CM::ICONS, 'default' => [ 'value' => 'fas fa-star', 'library' => 'fa-solid' ] ] );
			$rep->add_control( 'title',      [ 'label' => 'Title',      'type' => $CM::TEXT, 'default' => 'Service Name' ] );
			$rep->add_control( 'desc',       [ 'label' => 'Description','type' => $CM::TEXTAREA ] );
			$rep->add_control( 'link',       [ 'label' => 'Card URL',   'type' => $CM::URL ] );
			$rep->add_control( 'link_label', [ 'label' => 'Link Label', 'type' => $CM::TEXT, 'default' => 'Learn more →' ] );
			$this->add_control( 'items', [
				'label'       => 'Cards',
				'type'        => $CM::REPEATER,
				'fields'      => $rep->get_controls(),
				'default'     => [],
				'title_field' => '{{{ title }}}',
			] );
			$this->add_control( 'columns',     [ 'label' => 'Columns',              'type' => $CM::SELECT, 'default' => '4', 'options' => [ '1'=>'1','2'=>'2','3'=>'3','4'=>'4' ] ] );
			$this->add_control( 'cols_tablet', [ 'label' => 'Columns (tablet ≤1024px)', 'type' => $CM::SELECT, 'default' => '2', 'options' => [ '1'=>'1','2'=>'2','3'=>'3' ] ] );
			$this->add_control( 'cols_mobile', [ 'label' => 'Columns (mobile ≤640px)',  'type' => $CM::SELECT, 'default' => '1', 'options' => [ '1'=>'1','2'=>'2' ] ] );
		$this->end_controls_section();

		$this->start_controls_section( 'style_cards', [ 'label' => 'Style', 'tab' => \Elementor\Controls_Manager::TAB_STYLE ] );
			$this->add_control( 'card_bg',      [ 'label' => 'Card Background',    'type' => $CM::COLOR ] );
			$this->add_control( 'accent_color', [ 'label' => 'Hover Border/Accent','type' => $CM::COLOR ] );
			$this->add_control( 'icon_bg',      [ 'label' => 'Icon Background',    'type' => $CM::COLOR ] );
			$this->add_control( 'icon_color',   [ 'label' => 'Icon Colour',        'type' => $CM::COLOR ] );
			$this->add_control( 'title_color',  [ 'label' => 'Title Colour',       'type' => $CM::COLOR ] );
			$this->add_control( 'desc_color',   [ 'label' => 'Description Colour', 'type' => $CM::COLOR ] );
			$this->add_control( 'link_color',   [ 'label' => 'Link Label Colour',  'type' => $CM::COLOR ] );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();

		$this->ddl_style( [
			'.ddp-svc-link'          => [ 'background' => $s['card_bg'] ?: '' ],
			'.ddp-svc-link:hover'    => [ 'border-color' => $s['accent_color'] ?: '' ],
			'.ddp-svc-link-ic'       => [ 'background' => $s['icon_bg'] ?: '' ],
			'.ddp-svc-link-ic i,.ddp-svc-link-ic svg' => [ 'color' => $s['icon_color'] ?: '' ],
			'.ddp-svc-link h3'       => [ 'color' => $s['title_color'] ?: '' ],
			'.ddp-svc-link p'        => [ 'color' => $s['desc_color'] ?: '' ],
			'.ddp-svc-link-foot'     => [ 'color' => $s['link_color'] ?: '' ],
		] );

		$this->ddl_grid_style( '.ddp-svc-link-grid', $s['columns'] ?: 4, $s['cols_tablet'] ?: 2, $s['cols_mobile'] ?: 1 );
		?>
		<div class="ddp-svc-link-grid">
			<?php foreach ( $s['items'] as $item ) :
				$href   = ! empty( $item['link']['url'] ) ? esc_url( $item['link']['url'] ) : '#';
				$target = ! empty( $item['link']['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
			?>
				<a href="<?php echo $href; ?>"<?php echo $target; ?> class="ddp-svc-link">
					<div class="ddp-svc-link-top">
						<div class="ddp-svc-link-ic"><?php echo $this->ddl_icon( $item['icon'] ); ?></div>
						<h3><?php echo esc_html( $item['title'] ); ?></h3>
					</div>
					<?php if ( $item['desc'] ) : ?>
						<p><?php echo esc_html( $item['desc'] ); ?></p>
					<?php endif; ?>
					<?php if ( $item['link_label'] ) : ?>
						<div class="ddp-svc-link-foot"><?php echo esc_html( $item['link_label'] ); ?></div>
					<?php endif; ?>
				</a>
			<?php endforeach; ?>
		</div>
		<?php
	}
}
