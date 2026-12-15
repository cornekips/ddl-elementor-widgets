<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class DDL_Widget_Icon_Cards extends DDL_Widget_Base {

	public function get_name()  { return 'ddl-icon-cards'; }
	public function get_title() { return __( 'DDL Icon Cards', 'ddl-widgets' ); }
	public function get_icon()  { return 'eicon-image-box'; }

	protected function register_controls() {
		$CM = \Elementor\Controls_Manager::class;

		$this->start_controls_section( 'sec_items', [ 'label' => 'Cards' ] );
			$rep = new \Elementor\Repeater();
			$rep->add_control( 'num_label', [ 'label' => 'Number / Label', 'type' => $CM::TEXT,    'default' => '01' ] );
			$rep->add_control( 'title',     [ 'label' => 'Title',          'type' => $CM::TEXT,    'default' => 'Card Title' ] );
			$rep->add_control( 'desc',      [ 'label' => 'Description',    'type' => $CM::TEXTAREA ] );
			$rep->add_control( 'tag',       [ 'label' => 'Bottom Tag',     'type' => $CM::TEXT ] );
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

		$this->start_controls_section( 'style_icon_cards', [ 'label' => 'Style', 'tab' => \Elementor\Controls_Manager::TAB_STYLE ] );
			$this->add_control( 'card_bg',    [ 'label' => 'Card Background',   'type' => $CM::COLOR ] );
			$this->add_control( 'accent',     [ 'label' => 'Accent Border Top', 'type' => $CM::COLOR ] );
			$this->add_control( 'num_color',  [ 'label' => 'Number Colour',     'type' => $CM::COLOR ] );
			$this->add_control( 'title_color',[ 'label' => 'Title Colour',      'type' => $CM::COLOR ] );
			$this->add_control( 'desc_color', [ 'label' => 'Description',       'type' => $CM::COLOR ] );
			$this->add_control( 'tag_bg',     [ 'label' => 'Tag Background',    'type' => $CM::COLOR ] );
			$this->add_control( 'tag_color',  [ 'label' => 'Tag Text',          'type' => $CM::COLOR ] );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();

		$this->ddl_style( [
			'.ddp-icon-card'         => [ 'background' => $s['card_bg'] ?: '' ],
			'.ddp-icon-card::before' => [ 'background' => $s['accent'] ?: '' ],
			'.ddp-icon-card-num'     => [ 'color' => $s['num_color'] ?: '' ],
			'.ddp-icon-card h3'      => [ 'color' => $s['title_color'] ?: '' ],
			'.ddp-icon-card p'       => [ 'color' => $s['desc_color'] ?: '' ],
			// The tag is a small pill that fits its text (it was stretching the full card width), and has no dot.
			'.ddp-icon-card-tag'     => [
				'background' => $s['tag_bg'] ?: '',
				'color'      => $s['tag_color'] ?: '',
				'align-self' => 'flex-start',
				'width'      => 'fit-content',
			],
			'.ddp-icon-card-tag::before' => [ 'display' => 'none' ],
		] );

		$this->ddl_grid_style( '.ddp-icon-card-grid', $s['columns'] ?: 4, $s['cols_tablet'] ?: 2, $s['cols_mobile'] ?: 1 );
		?>
		<div class="ddp-icon-card-grid">
			<?php foreach ( $s['items'] as $item ) : ?>
				<div class="ddp-icon-card">
					<span class="ddp-icon-card-num"><?php echo esc_html( $item['num_label'] ); ?></span>
					<h3><?php echo esc_html( $item['title'] ); ?></h3>
					<p><?php echo esc_html( $item['desc'] ); ?></p>
					<?php if ( $item['tag'] ) : ?>
						<span class="ddp-icon-card-tag"><?php echo esc_html( $item['tag'] ); ?></span>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
		<?php
	}
}
