<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * DDL Funding Cards
 * Funding-source card grid. Every optional piece (badge, description,
 * checklist, note, either button) has its own on/off switch so a card can be
 * trimmed down without deleting the underlying text. Header colour is a
 * per-card colour picker rendered as an inline style, so it never depends on
 * CSS specificity — falls back to the widget-level "Card Header BG" colour,
 * then to a hardcoded brand green so a card header is never left blank.
 */
class DDL_Widget_Funding_Cards extends DDL_Widget_Base {

	public function get_name()  { return 'ddl-funding-cards'; }
	public function get_title() { return __( 'DDL Funding Cards', 'ddl-widgets' ); }
	public function get_icon()  { return 'eicon-price-table'; }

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

		$this->start_controls_section( 'sec_items', [ 'label' => 'Funding Cards' ] );

		$rep = new \Elementor\Repeater();
		$rep->add_control( 'title', [ 'label' => 'Card Title', 'type' => $CM::TEXT, 'default' => 'Grant or Program Name' ] );

		$rep->add_control( 'header_bg', [ 'label' => 'Header Colour', 'type' => $CM::COLOR, 'default' => '' ] );

		$rep->add_control( 'show_badge', [ 'label' => 'Show Badge', 'type' => $CM::SWITCHER, 'default' => 'yes' ] );
		$rep->add_control( 'badge_text', [ 'label' => 'Badge Text', 'type' => $CM::TEXT, 'default' => 'Open', 'condition' => [ 'show_badge' => 'yes' ] ] );
		$rep->add_control( 'badge_style', [ 'label' => 'Badge Style', 'type' => $CM::SELECT, 'default' => 'ddp-fund-badge soft', 'condition' => [ 'show_badge' => 'yes' ], 'options' => [
			'ddp-fund-badge soft' => 'Soft (for dark headers)',
			'ddp-fund-badge'      => 'Solid (for dark headers)',
		] ] );

		$rep->add_control( 'show_description', [ 'label' => 'Show Description', 'type' => $CM::SWITCHER, 'default' => 'yes' ] );
		$rep->add_control( 'description', [ 'label' => 'Description', 'type' => $CM::TEXTAREA, 'condition' => [ 'show_description' => 'yes' ] ] );

		$rep->add_control( 'show_checklist', [ 'label' => 'Show Checklist', 'type' => $CM::SWITCHER, 'default' => 'yes' ] );
		$rep->add_control( 'checklist', [ 'label' => 'Included Items (one per line)', 'type' => $CM::TEXTAREA, 'condition' => [ 'show_checklist' => 'yes' ] ] );

		$rep->add_control( 'show_note', [ 'label' => 'Show Note', 'type' => $CM::SWITCHER, 'default' => 'yes' ] );
		$rep->add_control( 'note', [ 'label' => 'Note / Fine Print', 'type' => $CM::TEXTAREA, 'condition' => [ 'show_note' => 'yes' ] ] );

		$rep->add_control( 'show_btn1', [ 'label' => 'Show Primary Button', 'type' => $CM::SWITCHER, 'default' => 'yes' ] );
		$rep->add_control( 'btn1_text', [ 'label' => 'Primary Button Text', 'type' => $CM::TEXT, 'default' => 'Check Eligibility', 'condition' => [ 'show_btn1' => 'yes' ] ] );
		$rep->add_control( 'btn1_url', [ 'label' => 'Primary Button URL', 'type' => $CM::URL, 'default' => [ 'url' => '/funding-and-tenders/' ], 'condition' => [ 'show_btn1' => 'yes' ] ] );
		$rep->add_control( 'btn1_style', [ 'label' => 'Primary Button Style', 'type' => $CM::SELECT, 'default' => 'ddp-btn-p', 'condition' => [ 'show_btn1' => 'yes' ], 'options' => $this->btn_styles() ] );

		$rep->add_control( 'show_btn2', [ 'label' => 'Show Secondary Button', 'type' => $CM::SWITCHER, 'default' => 'yes' ] );
		$rep->add_control( 'btn2_text', [ 'label' => 'Secondary Button Text', 'type' => $CM::TEXT, 'condition' => [ 'show_btn2' => 'yes' ] ] );
		$rep->add_control( 'btn2_url', [ 'label' => 'Secondary Button URL', 'type' => $CM::URL, 'condition' => [ 'show_btn2' => 'yes' ] ] );
		$rep->add_control( 'btn2_style', [ 'label' => 'Secondary Button Style', 'type' => $CM::SELECT, 'default' => 'ddp-btn-ol', 'condition' => [ 'show_btn2' => 'yes' ], 'options' => $this->btn_styles() ] );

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

		$this->start_controls_section( 'style_fund', [ 'label' => 'Style', 'tab' => \Elementor\Controls_Manager::TAB_STYLE ] );
		$this->add_control( 'card_bg',         [ 'label' => 'Card Background',            'type' => $CM::COLOR ] );
		$this->add_control( 'header_bg',       [ 'label' => 'Card Header BG (fallback)',  'type' => $CM::COLOR ] );
		$this->add_control( 'title_color',     [ 'label' => 'Title Colour',               'type' => $CM::COLOR ] );
		$this->add_control( 'accent_color',    [ 'label' => 'Accent/Tick',                'type' => $CM::COLOR ] );
		$this->add_control( 'badge_soft_bg',   [ 'label' => 'Soft Badge Background',      'type' => $CM::COLOR ] );
		$this->add_control( 'badge_soft_color',[ 'label' => 'Soft Badge Text Colour',     'type' => $CM::COLOR ] );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();

		$this->ddl_style( [
			'.ddp-fund-card'             => [ 'background' => $s['card_bg'] ?: '' ],
			'.ddp-fund-hd h3'            => [ 'color' => $s['title_color'] ?: '' ],
			'.ddp-check-list li::before' => [ 'color' => $s['accent_color'] ?: '' ],
			'.ddp-fund-badge.soft'       => [ 'background' => $s['badge_soft_bg'] ?: '', 'color' => $s['badge_soft_color'] ?: '' ],
		] );

		// At most 3 cards per row on desktop: a fourth card wraps to the next row.
		$cols = min( 3, max( 1, (int) ( $s['columns'] ?: 3 ) ) );
		$this->ddl_grid_style( '.ddp-fund-grid', $cols, min( $cols, (int) ( $s['cols_tablet'] ?: 2 ) ), $s['cols_mobile'] ?: 1 );
		// The section container already pads the sides, so the grid adds none of its own and does not narrow itself to 1100px (the theme did both, which left these cards narrower than the cards above them).
		echo '<style>.elementor-element-' . esc_attr( $this->get_id() ) . ' .ddp-fund-grid{max-width:none;padding-left:0;padding-right:0}</style>'; // phpcs:ignore WordPress.Security.EscapeOutput
		?>
		<div class="ddp-fund-grid">
			<?php foreach ( $s['items'] as $item ) :
				$hd_bg      = $item['header_bg'] ?: ( $s['header_bg'] ?: '#1C768C' );
				$show_badge = 'yes' === ( $item['show_badge'] ?? 'yes' ) && ! empty( $item['badge_text'] );
				$rows       = 'yes' === ( $item['show_checklist'] ?? 'yes' ) ? array_filter( array_map( 'trim', explode( "\n", $item['checklist'] ?? '' ) ) ) : [];
				$show_desc  = 'yes' === ( $item['show_description'] ?? 'yes' ) && ! empty( $item['description'] );
				$show_note  = 'yes' === ( $item['show_note'] ?? 'yes' ) && ! empty( $item['note'] );
				$show_btn1  = 'yes' === ( $item['show_btn1'] ?? 'yes' ) && ! empty( $item['btn1_text'] );
				$show_btn2  = 'yes' === ( $item['show_btn2'] ?? 'yes' ) && ! empty( $item['btn2_text'] );
			?>
				<div class="ddp-fund-card">
					<div class="ddp-fund-hd" style="background:<?php echo esc_attr( $hd_bg ); ?>;">
						<?php if ( $show_badge ) : ?>
							<span class="<?php echo esc_attr( $item['badge_style'] ?: 'ddp-fund-badge soft' ); ?>"><?php echo esc_html( $item['badge_text'] ); ?></span>
						<?php endif; ?>
						<h3><?php echo esc_html( $item['title'] ); ?></h3>
					</div>
					<div class="ddp-fund-body">
						<?php if ( $show_desc ) : ?>
							<p><?php echo esc_html( $item['description'] ); ?></p>
						<?php endif; ?>
						<?php if ( $rows ) : ?>
							<ul class="ddp-check-list">
								<?php foreach ( $rows as $row ) : ?>
									<li><?php echo esc_html( $row ); ?></li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
						<?php if ( $show_note ) : ?>
							<p class="ddp-fund-note"><?php echo esc_html( $item['note'] ); ?></p>
						<?php endif; ?>
					</div>
					<?php if ( $show_btn1 || $show_btn2 ) : ?>
						<div class="ddp-fund-actions">
							<?php if ( $show_btn1 ) : ?>
								<?php echo $this->ddl_btn( $item['btn1_text'], $item['btn1_url'] ?? [], 'ddp-brw-btn ddp-btn-sm ' . ( $item['btn1_style'] ?: 'ddp-btn-p' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
							<?php endif; ?>
							<?php if ( $show_btn2 ) : ?>
								<?php echo $this->ddl_btn( $item['btn2_text'], $item['btn2_url'] ?? [], 'ddp-brw-btn ddp-btn-sm ' . ( $item['btn2_style'] ?: 'ddp-btn-ol' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
		<?php
	}
}
