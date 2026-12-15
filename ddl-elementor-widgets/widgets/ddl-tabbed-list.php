<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Tabbed help/support list.
 * Supports up to 4 tabs. Define tab labels in the "Tabs" repeater, then fill
 * items for each tab in the corresponding "Tab 1 Items" … "Tab 4 Items" sections.
 * Tab index is 1-based and matches the order in the Tabs repeater.
 */
class DDL_Widget_Tabbed_List extends DDL_Widget_Base {

	public function get_name()  { return 'ddl-tabbed-list'; }
	public function get_title() { return __( 'DDL Tabbed List', 'ddl-widgets' ); }
	public function get_icon()  { return 'eicon-tabs'; }

	protected function register_controls() {
		$CM = \Elementor\Controls_Manager::class;

		// --- Content: heading + tab definitions ---
		$this->start_controls_section( 'sec_content', [ 'label' => 'Content' ] );
		$this->add_control( 'heading', [
			'label'   => 'Heading',
			'type'    => $CM::TEXT,
			'default' => '', 'placeholder' => 'Browse support services and resources',
		] );

		$tab_rep = new \Elementor\Repeater();
		$tab_rep->add_control( 'tab_title', [ 'label' => 'Tab Label', 'type' => $CM::TEXT, 'default' => 'Tab Name' ] );

		$this->add_control( 'tabs', [
			'label'       => 'Tabs (max 4)',
			'type'        => $CM::REPEATER,
			'fields'      => $tab_rep->get_controls(),
			'default'     => [],
			'title_field' => '{{{ tab_title }}}',
		] );
		$this->end_controls_section();

		// --- One items section per tab (up to 4) ---
		for ( $t = 1; $t <= 4; $t++ ) {
			$this->start_controls_section( "tab{$t}_sec", [ 'label' => "Tab {$t} Items" ] );

			$item_rep = new \Elementor\Repeater();
			$item_rep->add_control( 'icon',  [ 'label' => 'Icon',  'type' => $CM::ICONS, 'default' => [ 'value' => 'far fa-file-alt', 'library' => 'fa-regular' ] ] );
			$item_rep->add_control( 'title', [ 'label' => 'Title', 'type' => $CM::TEXT,  'default' => 'Help article title' ] );
			$item_rep->add_control( 'link',  [ 'label' => 'Link',  'type' => $CM::URL ] );

			$defaults = [];

			$this->add_control( "tab{$t}_items", [
				'label'       => "Tab {$t} Items",
				'type'        => $CM::REPEATER,
				'fields'      => $item_rep->get_controls(),
				'default'     => $defaults,
				'title_field' => '{{{ title }}}',
			] );

			$this->end_controls_section();
		}

		// --- Style ---
		$this->start_controls_section( 'style_sec', [ 'label' => 'Style', 'tab' => $CM::TAB_STYLE ] );
		$this->add_control( 'section_bg',       [ 'label' => 'Section Background',    'type' => $CM::COLOR, 'default' => '#FFF8E8' ] );
		$this->add_control( 'heading_color',    [ 'label' => 'Heading Colour',         'type' => $CM::COLOR ] );
		$this->add_control( 'tab_border',       [ 'label' => 'Tab Border Colour',      'type' => $CM::COLOR, 'default' => '#CFE8F5' ] );
		$this->add_control( 'tab_text',         [ 'label' => 'Tab Text Colour',        'type' => $CM::COLOR, 'default' => '#333333' ] );
		$this->add_control( 'tab_active_bg',    [ 'label' => 'Active Tab Background',  'type' => $CM::COLOR, 'default' => '#042F46' ] );
		$this->add_control( 'tab_active_text',  [ 'label' => 'Active Tab Text Colour', 'type' => $CM::COLOR, 'default' => '#ffffff' ] );
		$this->add_control( 'panel_bg',         [ 'label' => 'Panel Background',       'type' => $CM::COLOR, 'default' => '#ffffff' ] );
		$this->add_control( 'row_border',       [ 'label' => 'Row Border Colour',      'type' => $CM::COLOR, 'default' => '#EAF6FB' ] );
		$this->add_control( 'icon_color',       [ 'label' => 'Icon Colour',            'type' => $CM::COLOR ] );
		$this->add_control( 'row_title_color',  [ 'label' => 'Row Title Colour',       'type' => $CM::COLOR ] );
		$this->end_controls_section();
	}

	protected function render() {
		$s  = $this->get_settings_for_display();
		$id = $this->get_id();

		$tab_active_bg   = esc_attr( $s['tab_active_bg']   ?: '#042F46' );
		$tab_active_text = esc_attr( $s['tab_active_text'] ?: '#ffffff' );
		$tab_border      = esc_attr( $s['tab_border']      ?: '#CFE8F5' );
		$tab_text        = esc_attr( $s['tab_text']        ?: '#333333' );

		$this->ddl_style( [
			'.ddp-tbl-wrap'         => [ 'background' => $s['section_bg'] ?: '' ],
			'.ddp-tbl-head h2'      => [ 'color' => $s['heading_color'] ?: '' ],
			'.ddp-tbl-tab'          => [ 'border-color' => $s['tab_border'] ?: '' ],
			'.ddp-tbl-panel'        => [ 'background' => $s['panel_bg'] ?: '' ],
			'.ddp-tbl-row'          => [ 'border-bottom-color' => $s['row_border'] ?: '' ],
			'.ddp-tbl-row-ic i'     => [ 'color' => $s['icon_color'] ?: '' ],
			'.ddp-tbl-row-ic svg'   => [ 'fill' => $s['icon_color'] ?: '', 'color' => $s['icon_color'] ?: '' ],
			'.ddp-tbl-row-title'    => [ 'color' => $s['row_title_color'] ?: '' ],
		] );

		$tabs = array_slice( $s['tabs'] ?: [], 0, 4 );
		?>
		<style>
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-tbl-wrap{padding:56px 24px;}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-tbl-inner{max-width:960px;margin:0 auto;}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-tbl-head{text-align:center;margin-bottom:28px;}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-tbl-head h2{font-size:clamp(1.4rem,2.5vw,1.9rem);margin:0;}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-tbl-tabs{display:flex;flex-wrap:wrap;gap:8px;justify-content:center;margin-bottom:20px;}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-tbl-tab{padding:10px 22px;border:1px solid <?php echo $tab_border; ?>;border-radius:6px;background:transparent;cursor:pointer;font-size:.9rem;font-weight:500;transition:background .15s,color .15s,border-color .15s;font-family:inherit;line-height:1.4;color:<?php echo $tab_text; ?>;}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-tbl-tab:hover:not(.ddp-tbl-tab--active){border-color:<?php echo $tab_active_bg; ?>;color:<?php echo $tab_active_bg; ?>;}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-tbl-tab--active{background:<?php echo $tab_active_bg; ?> !important;color:<?php echo $tab_active_text; ?> !important;border-color:<?php echo $tab_active_bg; ?> !important;}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-tbl-panel{background:#fff;border-radius:10px;padding:4px 20px;display:none;}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-tbl-panel--active{display:block;}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-tbl-rows{display:grid;grid-template-columns:1fr 1fr;}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-tbl-row{display:flex;align-items:center;gap:14px;padding:18px 8px;border-bottom:1px solid #ebebeb;text-decoration:none;}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-tbl-row:nth-last-child(1):nth-child(odd),.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-tbl-row:nth-last-child(1):nth-child(even),.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-tbl-row:nth-last-child(2):nth-child(odd){border-bottom:none;}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-tbl-row-ic{flex-shrink:0;width:32px;height:32px;display:flex;align-items:center;justify-content:center;}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-tbl-row-ic i,.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-tbl-row-ic svg{font-size:18px;width:18px;height:18px;}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-tbl-row-title{flex:1;font-size:.9rem;font-weight:500;line-height:1.4;}
		.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-tbl-row-arrow{flex-shrink:0;font-size:18px;opacity:.4;font-weight:300;line-height:1;}
		@media(max-width:640px){
			.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-tbl-wrap{padding:40px 16px;}
			.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-tbl-rows{grid-template-columns:1fr;}
			.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-tbl-row:last-child{border-bottom:none;}
			.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-tbl-row:nth-last-child(2):nth-child(odd){border-bottom:1px solid #ebebeb;}
			.elementor-element-<?php echo esc_attr( $id ); ?> .ddp-tbl-panel{padding:4px 12px;}
		}
		</style>
		<div class="ddp-tbl-wrap">
			<div class="ddp-tbl-inner">
				<?php if ( $s['heading'] ) : ?>
					<div class="ddp-tbl-head">
						<h2><?php echo wp_kses_post( $s['heading'] ); ?></h2>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $tabs ) ) : ?>
				<div class="ddp-tbl-tabs" role="tablist">
					<?php foreach ( $tabs as $i => $tab ) : ?>
					<button
						class="ddp-tbl-tab<?php echo 0 === $i ? ' ddp-tbl-tab--active' : ''; ?>"
						role="tab"
						data-tbl-idx="<?php echo esc_attr( $i ); ?>"
						aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>"
					><?php echo esc_html( $tab['tab_title'] ); ?></button>
					<?php endforeach; ?>
				</div>

				<?php foreach ( $tabs as $i => $tab ) :
					$t     = $i + 1;
					$items = $s[ "tab{$t}_items" ] ?? [];
				?>
				<div
					class="ddp-tbl-panel<?php echo 0 === $i ? ' ddp-tbl-panel--active' : ''; ?>"
					role="tabpanel"
					data-tbl-panel="<?php echo esc_attr( $i ); ?>"
				>
					<?php if ( ! empty( $items ) ) : ?>
					<div class="ddp-tbl-rows">
						<?php foreach ( $items as $item ) :
							$href      = ! empty( $item['link']['url'] ) ? esc_url( $item['link']['url'] ) : '';
							$target    = ( $href && ! empty( $item['link']['is_external'] ) ) ? ' target="_blank" rel="noopener noreferrer"' : '';
							$tag       = $href ? 'a' : 'div';
							$href_attr = $href ? ' href="' . $href . '"' . $target : '';
						?>
						<<?php echo $tag; ?> class="ddp-tbl-row"<?php echo $href_attr; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
							<div class="ddp-tbl-row-ic"><?php echo $this->ddl_icon( $item['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
							<span class="ddp-tbl-row-title"><?php echo esc_html( $item['title'] ); ?></span>
							<span class="ddp-tbl-row-arrow">&#x203A;</span>
						</<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
						<?php endforeach; ?>
					</div>
					<?php endif; ?>
				</div>
				<?php endforeach; ?>

				<script>
				(function () {
					var root = document.querySelector( '.elementor-element-<?php echo esc_js( $id ); ?>' );
					if ( ! root ) return;
					var tabs   = root.querySelectorAll( '.ddp-tbl-tab' );
					var panels = root.querySelectorAll( '.ddp-tbl-panel' );
					tabs.forEach( function ( tab ) {
						tab.addEventListener( 'click', function () {
							var idx = tab.getAttribute( 'data-tbl-idx' );
							tabs.forEach( function ( t ) {
								t.classList.remove( 'ddp-tbl-tab--active' );
								t.setAttribute( 'aria-selected', 'false' );
							} );
							panels.forEach( function ( p ) {
								p.classList.remove( 'ddp-tbl-panel--active' );
							} );
							tab.classList.add( 'ddp-tbl-tab--active' );
							tab.setAttribute( 'aria-selected', 'true' );
							var panel = root.querySelector( '[data-tbl-panel="' + idx + '"]' );
							if ( panel ) panel.classList.add( 'ddp-tbl-panel--active' );
						} );
					} );
				}() );
				</script>
				<?php endif; ?>
			</div>
		</div>
		<?php
	}
}
