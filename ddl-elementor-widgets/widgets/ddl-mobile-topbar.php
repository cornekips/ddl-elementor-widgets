<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Mobile Top Bar — three-link utility strip for the mobile header (post 23, section 92836c1).
 * Design language matches the desktop top bar (section b8ee985): #042F46 bg, rgba separators,
 * flaticon icons, rgba(255,255,255,0.78) link text, #FCB615 hover.
 */
class DDL_Widget_Mobile_Topbar extends DDL_Widget_Base {

	public function get_name()  { return 'ddl-mobile-topbar'; }
	public function get_title() { return __( 'DDL Mobile Top Bar', 'ddl-widgets' ); }
	public function get_icon()  { return 'eicon-mobile'; }

	protected function register_controls() {
		$CM = \Elementor\Controls_Manager::class;

		// ── Left link ─────────────────────────────────────────────────────────
		$this->start_controls_section( 'sec_left', [ 'label' => 'Left Link' ] );
			$this->add_control( 'left_text', [
				'label'   => 'Label',
				'type'    => $CM::TEXT,
				'default' => 'Find Support',
			] );
			$this->add_control( 'left_icon', [
				'label'       => 'Icon class (flaticon / icon-*)',
				'description' => 'e.g. flaticon-telephone-call  or  icon-briefcase1',
				'type'        => $CM::TEXT,
				'default'     => 'icon-heart',
			] );
			$this->add_control( 'left_url', [
				'label'   => 'URL',
				'type'    => $CM::URL,
				'default' => [ 'url' => '/find-support/' ],
			] );
		$this->end_controls_section();

		// ── Centre link ───────────────────────────────────────────────────────
		$this->start_controls_section( 'sec_center', [ 'label' => 'Centre Link' ] );
			$this->add_control( 'center_text', [
				'label'   => 'Label',
				'type'    => $CM::TEXT,
				'default' => 'Donate',
			] );
			$this->add_control( 'center_icon', [
				'label'   => 'Icon class (flaticon / icon-*)',
				'type'    => $CM::TEXT,
				'default' => 'flaticon-telephone-call',
			] );
			$this->add_control( 'center_url', [
				'label'   => 'URL',
				'type'    => $CM::URL,
				'default' => [ 'url' => '/donate/' ],
			] );
		$this->end_controls_section();

		// ── Right link ────────────────────────────────────────────────────────
		$this->start_controls_section( 'sec_right', [ 'label' => 'Right Link' ] );
			$this->add_control( 'right_text', [
				'label'   => 'Label',
				'type'    => $CM::TEXT,
				'default' => 'Get Involved',
			] );
			$this->add_control( 'right_icon', [
				'label'   => 'Icon class (flaticon / icon-*)',
				'type'    => $CM::TEXT,
				'default' => 'icon-briefcase1',
			] );
			$this->add_control( 'right_url', [
				'label'   => 'URL',
				'type'    => $CM::URL,
				'default' => [ 'url' => '/get-involved/' ],
			] );
		$this->end_controls_section();

		// ── Style ─────────────────────────────────────────────────────────────
		$this->start_controls_section( 'sec_style', [
			'label' => 'Style',
			'tab'   => $CM::TAB_STYLE,
		] );
			$this->add_control( 'bg_color', [
				'label'   => 'Background',
				'type'    => $CM::COLOR,
				'default' => '#042F46',
			] );
			$this->add_control( 'text_color', [
				'label'   => 'Link colour',
				'type'    => $CM::COLOR,
				'default' => 'rgba(255,255,255,0.78)',
			] );
			$this->add_control( 'hover_color', [
				'label'   => 'Link hover colour',
				'type'    => $CM::COLOR,
				'default' => '#FCB615',
			] );
			$this->add_control( 'sep_color', [
				'label'   => 'Separator colour',
				'type'    => $CM::COLOR,
				'default' => 'rgba(255,255,255,0.15)',
			] );
			$this->add_control( 'font_size', [
				'label'   => 'Font size (px)',
				'type'    => $CM::NUMBER,
				'default' => 11,
				'min'     => 9,
				'max'     => 16,
			] );
			$this->add_control( 'letter_spacing', [
				'label'   => 'Letter spacing (px)',
				'type'    => $CM::NUMBER,
				'default' => 0,
				'min'     => 0,
				'max'     => 4,
				'step'    => 0.1,
			] );
			$this->add_control( 'padding_y', [
				'label'   => 'Vertical padding (px)',
				'type'    => $CM::NUMBER,
				'default' => 7,
				'min'     => 2,
				'max'     => 20,
			] );
			$this->add_control( 'padding_x', [
				'label'   => 'Horizontal padding (px)',
				'type'    => $CM::NUMBER,
				'default' => 16,
				'min'     => 0,
				'max'     => 40,
			] );
		$this->end_controls_section();
	}

	protected function render() {
		$s  = $this->get_settings_for_display();
		$id = $this->get_id();

		// ── Resolved values ───────────────────────────────────────────────────
		$bg      = $s['bg_color']      ?: '#042F46';
		$color   = $s['text_color']    ?: 'rgba(255,255,255,0.78)';
		$hover   = $s['hover_color']   ?: '#FCB615';
		$sep     = $s['sep_color']     ?: 'rgba(255,255,255,0.15)';
		$fs      = absint( $s['font_size']      ?: 11 );
		$ls      = (float) ( $s['letter_spacing'] ?? 0 );
		$py      = absint( $s['padding_y']      ?: 7 );
		$px      = absint( $s['padding_x']      ?: 16 );

		$w = '.elementor-element-' . esc_attr( $id );
		?>
		<style>
		.e-con:has(>.elementor-element-<?php echo esc_attr( $id ); ?>),
		.elementor-column:has(.elementor-element-<?php echo esc_attr( $id ); ?>),
		.elementor-column:has(.elementor-element-<?php echo esc_attr( $id ); ?>) > .elementor-widget-wrap{
			padding:0!important;
		}
		<?php echo $w; ?>,
		<?php echo $w; ?> .elementor-widget-container{
			padding:0!important;
			margin:0!important;
			line-height:normal;
			position:relative;
			z-index:2;
		}
		/* Prevent the section background overlay from blocking topbar clicks */
		.elementor-section:has(.elementor-element-<?php echo esc_attr( $id ); ?>) .elementor-background-overlay,
		.e-con:has(.elementor-element-<?php echo esc_attr( $id ); ?>) .elementor-background-overlay{
			pointer-events:none!important;
		}
		<?php echo $w; ?> .dmtb-strip{
			display:flex;
			align-items:center;
			justify-content:space-between;
			padding:<?php echo $py; ?>px <?php echo $px; ?>px;
			background:<?php echo esc_attr( $bg ); ?>;
			margin:0;
			list-style:none;
			width:100%;
			box-sizing:border-box;
			line-height:1;
		}
		<?php echo $w; ?> .dmtb-item{
			display:flex;
			align-items:center;
			flex:1 1 0%;
		}
		<?php echo $w; ?> .dmtb-item:nth-child(3){justify-content:center;}
		<?php echo $w; ?> .dmtb-item:last-child{justify-content:flex-end;}
		<?php echo $w; ?> .dmtb-item a{
			display:inline-flex;
			align-items:center;
			gap:5px;
			color:<?php echo esc_attr( $color ); ?>;
			font-size:<?php echo $fs; ?>px;
			font-weight:600;
			letter-spacing:<?php echo esc_attr( $ls ); ?>px;
			font-family:'Poppins',sans-serif;
			text-decoration:none;
			line-height:1;
			transition:color .2s;
			white-space:nowrap;
		}
		<?php echo $w; ?> .dmtb-item a:hover{color:<?php echo esc_attr( $hover ); ?>;}
		<?php echo $w; ?> .dmtb-item a i{
			font-size:<?php echo max( 10, $fs - 1 ); ?>px;
			line-height:1;
		}
		<?php echo $w; ?> .dmtb-sep{
			width:1px;
			height:12px;
			background:<?php echo esc_attr( $sep ); ?>;
			flex-shrink:0;
		}
		</style>
		<?php

		// ── Link builder ──────────────────────────────────────────────────────
		$render_link = function( $url_setting, $text, $icon_class ) {
			if ( empty( $text ) ) return '';
			$href     = ! empty( $url_setting['url'] ) ? esc_url( $url_setting['url'] ) : '#';
			$target   = ! empty( $url_setting['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
			$icon_out = '';
			if ( ! empty( $icon_class ) ) {
				$icon_out = '<i class="' . esc_attr( trim( $icon_class ) ) . '" aria-hidden="true"></i>';
			}
			return '<a href="' . $href . '"' . $target . '>'
				. $icon_out
				. '<span>' . esc_html( $text ) . '</span>'
				. '</a>';
		};

		// ── Markup ────────────────────────────────────────────────────────────
		?>
		<ul class="dmtb-strip" role="list">
			<li class="dmtb-item">
				<?php echo $render_link( $s['left_url'],   $s['left_text']   ?? '', $s['left_icon']   ?? '' ); // phpcs:ignore ?>
			</li>
			<li class="dmtb-sep" role="separator" aria-hidden="true"></li>
			<li class="dmtb-item">
				<?php echo $render_link( $s['center_url'], $s['center_text'] ?? '', $s['center_icon'] ?? '' ); // phpcs:ignore ?>
			</li>
			<li class="dmtb-sep" role="separator" aria-hidden="true"></li>
			<li class="dmtb-item">
				<?php echo $render_link( $s['right_url'],  $s['right_text']  ?? '', $s['right_icon']  ?? '' ); // phpcs:ignore ?>
			</li>
		</ul>
		<?php
	}
}
