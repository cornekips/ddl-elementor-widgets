<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * DDL Price List: rows of a name on the left and a price on the right, with optional
 * period tabs (for example Weekday, Weeknight, Saturday, Sunday, Public holiday) that
 * switch every price in the list. Rows can also be small group headings.
 *
 * Each period becomes its own panel in the markup, so every price stays in the page for
 * search engines and works before JavaScript loads (the first panel shows by default).
 * Added November 2026 for the home care pricing pages.
 */
class DDL_Widget_Price_List extends DDL_Widget_Base {

	const MAX_PERIODS = 6;

	public function get_name()  { return 'ddl-price-list'; }
	public function get_title() { return __( 'DDL Price List', 'ddl-widgets' ); }
	public function get_icon()  { return 'eicon-price-list'; }

	private static $assets_printed = false;

	protected function register_controls() {
		$CM = \Elementor\Controls_Manager::class;

		// CONTENT
		$this->start_controls_section( 'sec_content', [ 'label' => 'Content' ] );
			$this->ddl_text_control( 'badge', 'Badge', 'For example: Contribution 17.5% to 80%' );
			$this->ddl_text_control( 'heading', 'Heading', 'For example: Everyday Living' );
			$this->add_control( 'heading_tag', [
				'label'   => 'Heading Tag',
				'type'    => $CM::SELECT,
				'default' => 'h2',
				'options' => [ 'h2' => 'H2', 'h3' => 'H3' ],
			] );
			$this->ddl_text_control( 'intro', 'Intro', 'One or two sentences', true );
		$this->end_controls_section();

		$this->start_controls_section( 'sec_periods', [ 'label' => 'Periods (tabs)' ] );
			$prep = new \Elementor\Repeater();
			$prep->add_control( 'tab_label', [ 'label' => 'Tab Label', 'type' => $CM::TEXT, 'default' => '', 'placeholder' => 'Weekday' ] );
			$prep->add_control( 'period_heading', [ 'label' => 'Heading Above Rows', 'type' => $CM::TEXT, 'default' => '', 'placeholder' => 'Weekday hourly rate' ] );
			$prep->add_control( 'period_hint', [ 'label' => 'Hint Under Heading', 'type' => $CM::TEXT, 'default' => '', 'placeholder' => '6am to 6pm, Monday to Friday' ] );
			$this->add_control( 'periods', [
				'label'       => 'Periods (max 6). Price 1 belongs to period 1, and so on. With one period no tabs show.',
				'type'        => $CM::REPEATER,
				'fields'      => $prep->get_controls(),
				'default'     => [],
				'title_field' => '{{{ tab_label }}}',
			] );
			$this->ddl_text_control( 'empty_text', 'Text When A Price Is Blank', 'For example: Weekdays only' );
		$this->end_controls_section();

		$this->start_controls_section( 'sec_rows', [ 'label' => 'Rows' ] );
			$rep = new \Elementor\Repeater();
			$rep->add_control( 'row_type', [
				'label'   => 'Row Type',
				'type'    => $CM::SELECT,
				'default' => 'price',
				'options' => [ 'price' => 'Price row', 'group' => 'Group heading' ],
			] );
			$rep->add_control( 'label', [ 'label' => 'Name', 'type' => $CM::TEXT, 'default' => '' ] );
			$rep->add_control( 'sub', [ 'label' => 'Small Text Under Name', 'type' => $CM::TEXT, 'default' => '', 'condition' => [ 'row_type' => 'price' ] ] );
			for ( $p = 1; $p <= self::MAX_PERIODS; $p++ ) {
				$rep->add_control( "price_{$p}", [
					'label'       => "Price {$p}",
					'type'        => $CM::TEXT,
					'default'     => '',
					'placeholder' => 1 === $p ? '$95.00' : '',
					'condition'   => [ 'row_type' => 'price' ],
				] );
			}
			$rep->add_control( 'unit', [ 'label' => 'Unit', 'type' => $CM::TEXT, 'default' => '', 'placeholder' => 'per hour', 'condition' => [ 'row_type' => 'price' ] ] );
			$rep->add_control( 'extra', [ 'label' => 'Extra Line (teal)', 'type' => $CM::TEXT, 'default' => '', 'placeholder' => 'plus $1.50 per km', 'condition' => [ 'row_type' => 'price' ] ] );
			$this->add_control( 'rows', [
				'label'       => 'Rows',
				'type'        => $CM::REPEATER,
				'fields'      => $rep->get_controls(),
				'default'     => [],
				'title_field' => '{{{ label }}}',
			] );
			$this->add_control( 'highlight', [
				'label'   => 'Shaded Rows',
				'type'    => $CM::SELECT,
				'default' => 'alternate',
				'options' => [ 'alternate' => 'Every second row', 'first' => 'First row only', 'none' => 'None' ],
			] );
			$this->ddl_text_control( 'notes', 'Notes Under The List (one per line)', '', true );
		$this->end_controls_section();

		// STYLE: brand colours by role.
		$this->start_controls_section( 'style_sec', [ 'label' => 'Style', 'tab' => $CM::TAB_STYLE ] );
			$this->add_control( 'padding', [
				'label'   => 'Section Padding',
				'type'    => $CM::SELECT,
				'default' => 'standard',
				'options' => [ 'standard' => 'Standard', 'compact' => 'Compact (top only)', 'none' => 'None' ],
			] );
			$this->ddl_colour_control( 'section_bg',    'Section Background',  'pure_white' );
			$this->ddl_colour_control( 'heading_color', 'Heading Colour',      'secondary' );
			$this->ddl_colour_control( 'text_color',    'Text Colour',         'secondary' );
			$this->ddl_colour_control( 'shade_bg',      'Shaded Row Colour',   'mint' );
			$this->ddl_colour_control( 'extra_color',   'Extra Line Colour',   'primary' );
			$this->ddl_colour_control( 'badge_bg',      'Badge Background',    'pale_green' );
			$this->ddl_colour_control( 'badge_text',    'Badge Text',          'secondary' );
			$this->ddl_colour_control( 'tab_active_bg', 'Active Tab',          'secondary' );
			$this->ddl_colour_control( 'tab_border',    'Tab Border',          'pale_green' );
		$this->end_controls_section();
	}

	/** Shared CSS and the tab script, printed once per page. Colours come from per widget CSS variables. */
	private static function assets() {
		if ( self::$assets_printed ) {
			return '';
		}
		self::$assets_printed = true;
		$hf = DDL_Tokens::HEADING_FONT;
		$css = '.ghpl{background:var(--ddpl-bg);color:var(--ddpl-text);padding:56px 24px}'
			. '.ddpl--compact{padding:32px 24px 0}.ddpl--none{padding:0}'
			. '.ddpl__inner{max-width:900px;margin:0 auto;display:flex;flex-direction:column;gap:20px}'
			. '.ddpl__head{display:flex;flex-direction:column;align-items:flex-start;gap:12px}'
			. '.ddpl__badge{display:inline-block;padding:6px 14px;border-radius:999px;background:var(--ddpl-badge-bg);border:1px solid var(--ddpl-badge-bg);color:var(--ddpl-badge-text);font-size:11px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;line-height:1.4}'
			. '.ddpl__title{margin:0;font-family:' . $hf . ';font-size:' . DDL_Tokens::HEADING_SIZE . ';font-weight:' . DDL_Tokens::HEADING_WEIGHT . ';line-height:1.25;color:var(--ddpl-h)}'
			. '.ddpl__intro{margin:0;font-size:16px;line-height:1.7;color:var(--ddpl-text);max-width:680px}'
			. '.ddpl__tabs{display:flex;flex-wrap:wrap;gap:10px}'
			// The theme styles every button:not(.btn) with !important (white text, primary background from a variable
			// that is often undefined, 0 28px padding, 46px line height), so the tab rules repeat the widget class and use !important.
			// Size and type match the site's small button (.ddp-btn.ddp-btn-sm: 9px 20px, 13px, 700, ITC Avant Garde, 80px radius).
			. '.ghpl .ddpl__tabs .ddpl__tab{display:inline-flex;align-items:center;justify-content:center;margin:0;padding:9px 20px!important;border-radius:80px!important;border:1.5px solid var(--ddpl-tab-border)!important;background:transparent!important;background-color:transparent!important;box-shadow:none!important;color:var(--ddpl-text)!important;font-family:' . $hf . '!important;font-size:13px!important;font-weight:700!important;line-height:1.4!important;text-transform:none;letter-spacing:.2px;white-space:nowrap;height:auto;width:auto;overflow:visible;cursor:pointer;transition:background-color .15s,color .15s,border-color .15s}'
			. '.ghpl .ddpl__tabs .ddpl__tab:before,.ghpl .ddpl__tabs .ddpl__tab:after{display:none!important}'
			. '.ghpl .ddpl__tabs .ddpl__tab:hover,.ghpl .ddpl__tabs .ddpl__tab:focus{background-color:transparent!important;color:var(--ddpl-text)!important;border-color:var(--ddpl-tab-active)!important}'
			. '.ghpl .ddpl__tabs .ddpl__tab:focus-visible{outline:2px solid var(--ddpl-tab-active);outline-offset:2px}'
			. '.ghpl .ddpl__tabs .ddpl__tab.is-active,.ghpl .ddpl__tabs .ddpl__tab.is-active:hover,.ghpl .ddpl__tabs .ddpl__tab.is-active:focus{background:var(--ddpl-tab-active)!important;background-color:var(--ddpl-tab-active)!important;border-color:var(--ddpl-tab-active)!important;color:#FFFFFF!important}'
			. '.ddpl__panel[hidden]{display:none}'
			. '.ddpl__ph{margin:8px 0 0;font-family:' . $hf . ';font-size:1.25rem;font-weight:700;line-height:1.3;color:var(--ddpl-h)}'
			. '.ddpl__hint{margin:2px 0 0;font-size:14px;color:var(--ddpl-text)}'
			. '.ddpl__rows{margin:12px 0 0;padding:0;list-style:none}'
			. '.ddpl__row{display:flex;align-items:center;justify-content:space-between;gap:16px;padding:18px 20px;min-height:64px;box-sizing:border-box}'
			. '.ddpl__row.is-shaded{background:var(--ddpl-shade)}'
			. '.ddpl__name{flex:1 1 auto;min-width:0;display:flex;flex-direction:column;gap:2px}'
			. '.ddpl__label{font-size:16px;line-height:1.5;color:var(--ddpl-text)}'
			. '.ddpl__sub{font-size:13px;line-height:1.5;color:var(--ddpl-text)}'
			. '.ddpl__val{flex:0 0 auto;max-width:50%;display:flex;flex-direction:column;align-items:flex-end;gap:2px;text-align:right}'
			. '.ddpl__price{font-size:18px;font-weight:700;line-height:1.3;color:var(--ddpl-text);white-space:nowrap}'
			. '.ddpl__price.is-empty{font-size:14px;font-weight:600;opacity:.8}'
			. '.ddpl__unit{font-size:13px;color:var(--ddpl-text);white-space:nowrap}'
			. '.ddpl__extra{font-size:13px;font-weight:600;color:var(--ddpl-extra);white-space:nowrap}'
			. '.ddpl__group{margin:20px 0 8px;font-family:' . $hf . ';font-size:1.25rem;font-weight:700;line-height:1.3;color:var(--ddpl-h)}'
			. '.ddpl__rows>.ddpl__group:first-child{margin-top:0}'
			. '.ddpl__notes{margin:4px 0 0;padding-left:20px;font-size:14px;line-height:1.7;color:var(--ddpl-text)}'
			. '@media(max-width:640px){.ghpl{padding:40px 16px}.ddpl--compact{padding:24px 16px 0}.ddpl--none{padding:0}'
			. '.ddpl__row{padding:14px;gap:12px}.ddpl__price{font-size:16px}.ddpl__unit,.ddpl__extra{white-space:normal}}';
		$js = "(function(){if(window.ghplTabs)return;window.ghplTabs=1;document.addEventListener('click',function(e){var t=e.target.closest?e.target.closest('.ddpl__tab'):null;if(!t)return;var r=t.closest('.ghpl');if(!r)return;var i=t.getAttribute('data-ddpl-i');r.querySelectorAll('.ddpl__tab').forEach(function(b){var on=b===t;b.classList.toggle('is-active',on);b.setAttribute('aria-selected',on?'true':'false');b.tabIndex=on?0:-1;});r.querySelectorAll('.ddpl__panel').forEach(function(p){p.hidden=p.getAttribute('data-ddpl-p')!==i;});});document.addEventListener('keydown',function(e){var t=e.target;if(!t.classList||!t.classList.contains('ddpl__tab'))return;if(e.key!=='ArrowRight'&&e.key!=='ArrowLeft')return;var tabs=Array.prototype.slice.call(t.parentNode.querySelectorAll('.ddpl__tab'));var n=tabs.indexOf(t)+(e.key==='ArrowRight'?1:-1);n=(n+tabs.length)%tabs.length;tabs[n].focus();tabs[n].click();e.preventDefault();});})();";
		return '<style>' . $css . '</style><script>' . $js . '</script>';
	}

	private function colour( $s, $key ) {
		$v = isset( $s[ $key ] ) ? (string) $s[ $key ] : '';
		return preg_match( '/^#[0-9a-fA-F]{3,8}$|^rgba?\([\d\s.,%]+\)$/', $v ) ? $v : '';
	}

	protected function render() {
		$s  = $this->get_settings_for_display();
		$id = $this->get_id();

		$periods = array_slice( array_values( (array) ( $s['periods'] ?: [] ) ), 0, self::MAX_PERIODS );
		$count   = max( 1, count( $periods ) );
		$rows    = (array) ( $s['rows'] ?: [] );
		$notes   = array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) ( $s['notes'] ?? '' ) ) ) );

		$vars = '';
		foreach ( [
			'section_bg' => '--ddpl-bg', 'heading_color' => '--ddpl-h', 'text_color' => '--ddpl-text',
			'shade_bg' => '--ddpl-shade', 'extra_color' => '--ddpl-extra', 'badge_bg' => '--ddpl-badge-bg',
			'badge_text' => '--ddpl-badge-text', 'tab_active_bg' => '--ddpl-tab-active', 'tab_border' => '--ddpl-tab-border',
		] as $key => $var ) {
			$c = $this->colour( $s, $key );
			if ( $c ) $vars .= $var . ':' . $c . ';';
		}
		// Brand fallbacks for any colour left blank.
		$fallback = '--ddpl-bg:' . DDL_Tokens::colour( 'pure_white' ) . ';--ddpl-h:' . DDL_Tokens::HEADING_ON_LIGHT . ';--ddpl-text:' . DDL_Tokens::colour( 'secondary' )
			. ';--ddpl-shade:' . DDL_Tokens::colour( 'mint' ) . ';--ddpl-extra:' . DDL_Tokens::colour( 'primary' ) . ';--ddpl-badge-bg:' . DDL_Tokens::colour( 'pale_green' )
			. ';--ddpl-badge-text:' . DDL_Tokens::colour( 'secondary' ) . ';--ddpl-tab-active:' . DDL_Tokens::colour( 'secondary' ) . ';--ddpl-tab-border:' . DDL_Tokens::colour( 'pale_green' ) . ';';

		$pad     = in_array( $s['padding'] ?? '', [ 'compact', 'none' ], true ) ? ' ddpl--' . $s['padding'] : '';
		$tag     = in_array( $s['heading_tag'] ?? 'h2', [ 'h2', 'h3' ], true ) ? $s['heading_tag'] : 'h2';
		$mode    = $s['highlight'] ?? 'alternate';
		$empty   = (string) ( $s['empty_text'] ?? '' );
		$has_tabs = count( $periods ) > 1;

		echo self::assets(); // phpcs:ignore WordPress.Security.EscapeOutput
		?>
		<section class="ghpl<?php echo esc_attr( $pad ); ?>" style="<?php echo esc_attr( $fallback . $vars ); ?>">
			<div class="ddpl__inner">
				<?php if ( $s['badge'] || $s['heading'] || $s['intro'] ) : ?>
				<div class="ddpl__head">
					<?php if ( $s['badge'] ) : ?><span class="ddpl__badge"><?php echo esc_html( $s['badge'] ); ?></span><?php endif; ?>
					<?php if ( $s['heading'] ) : ?><<?php echo $tag; ?> class="ddpl__title"><?php echo wp_kses_post( $s['heading'] ); ?></<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput ?>><?php endif; ?>
					<?php if ( $s['intro'] ) : ?><p class="ddpl__intro"><?php echo wp_kses_post( $s['intro'] ); ?></p><?php endif; ?>
				</div>
				<?php endif; ?>

				<?php if ( $has_tabs ) : ?>
				<div class="ddpl__tabs" role="tablist" aria-label="<?php echo esc_attr( wp_strip_all_tags( $s['heading'] ?: 'Rate period' ) ); ?>">
					<?php foreach ( $periods as $i => $p ) : ?>
					<button type="button" class="ddpl__tab<?php echo 0 === $i ? ' is-active' : ''; ?>" role="tab" id="ddpl-<?php echo esc_attr( $id . '-t' . $i ); ?>" aria-controls="ddpl-<?php echo esc_attr( $id . '-p' . $i ); ?>" aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>" tabindex="<?php echo 0 === $i ? '0' : '-1'; ?>" data-ddpl-i="<?php echo esc_attr( $i ); ?>"><?php echo esc_html( $p['tab_label'] ?? '' ); ?></button>
					<?php endforeach; ?>
				</div>
				<?php endif; ?>

				<?php for ( $i = 0; $i < $count; $i++ ) :
					$p = $periods[ $i ] ?? [];
					$n = $i + 1;
				?>
				<div class="ddpl__panel" data-ddpl-p="<?php echo esc_attr( $i ); ?>" id="ddpl-<?php echo esc_attr( $id . '-p' . $i ); ?>"<?php echo $has_tabs ? ' role="tabpanel" aria-labelledby="ddpl-' . esc_attr( $id . '-t' . $i ) . '"' : ''; ?><?php echo $i > 0 ? ' hidden' : ''; ?>>
					<?php if ( ! empty( $p['period_heading'] ) ) : ?><h3 class="ddpl__ph"><?php echo esc_html( $p['period_heading'] ); ?></h3><?php endif; ?>
					<?php if ( ! empty( $p['period_hint'] ) ) : ?><p class="ddpl__hint"><?php echo esc_html( $p['period_hint'] ); ?></p><?php endif; ?>
					<?php if ( $rows ) : ?>
					<ul class="ddpl__rows">
						<?php
						$k = 0;
						foreach ( $rows as $row ) :
							if ( 'group' === ( $row['row_type'] ?? 'price' ) ) {
								$k = 0;
								if ( ! empty( $row['label'] ) ) {
									echo '<li class="ddpl__group">' . esc_html( $row['label'] ) . '</li>';
								}
								continue;
							}
							$price   = trim( (string) ( $row[ "price_{$n}" ] ?? '' ) );
							$blank   = '' === $price;
							$shade   = ( 'alternate' === $mode && 0 === $k % 2 ) || ( 'first' === $mode && 0 === $k );
							$k++;
						?>
						<li class="ddpl__row<?php echo $shade ? ' is-shaded' : ''; ?>">
							<span class="ddpl__name">
								<span class="ddpl__label"><?php echo esc_html( $row['label'] ?? '' ); ?></span>
								<?php if ( ! empty( $row['sub'] ) ) : ?><span class="ddpl__sub"><?php echo esc_html( $row['sub'] ); ?></span><?php endif; ?>
							</span>
							<span class="ddpl__val">
								<?php if ( $blank ) : ?>
									<?php if ( '' !== $empty ) : ?><span class="ddpl__price is-empty"><?php echo esc_html( $empty ); ?></span><?php endif; ?>
								<?php else : ?>
									<span class="ddpl__price"><?php echo esc_html( $price ); ?></span>
									<?php if ( ! empty( $row['unit'] ) ) : ?><span class="ddpl__unit"><?php echo esc_html( $row['unit'] ); ?></span><?php endif; ?>
									<?php if ( ! empty( $row['extra'] ) ) : ?><span class="ddpl__extra"><?php echo esc_html( $row['extra'] ); ?></span><?php endif; ?>
								<?php endif; ?>
							</span>
						</li>
						<?php endforeach; ?>
					</ul>
					<?php endif; ?>
				</div>
				<?php endfor; ?>

				<?php if ( $notes ) : ?>
				<ul class="ddpl__notes">
					<?php foreach ( $notes as $note ) : ?><li><?php echo esc_html( $note ); ?></li><?php endforeach; ?>
				</ul>
				<?php endif; ?>
			</div>
		</section>
		<?php
	}
}
