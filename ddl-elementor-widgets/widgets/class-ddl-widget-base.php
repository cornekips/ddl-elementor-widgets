<?php
if ( ! defined( 'ABSPATH' ) ) exit;
if ( class_exists( 'DDL_Widget_Base' ) ) return;

/**
 * Abstract base for all DDL widgets.
 * Loaded inside elementor/widgets/register so \Elementor\Widget_Base is guaranteed present.
 */
abstract class DDL_Widget_Base extends \Elementor\Widget_Base {

	public function get_categories() {
		return [ 'ddl' ];
	}

	/**
	 * Emit a <style> block scoped to this widget's Elementor element wrapper.
	 * Only emits rules where at least one CSS property has a non-empty value.
	 *
	 * @param array $rules  [ 'sub-selector' => [ 'property' => 'value', ... ], ... ]
	 */
	/**
	 * Resolve Elementor global colours (the globe picker) to their hex values, so DDL widgets
	 * show global colours in the editor preview and on the live site. Added 13 Nov 2026.
	 */
	private static $ddl_global_colours = null;

	protected function ddl_global_colour( $id ) {
		if ( null === self::$ddl_global_colours ) {
			self::$ddl_global_colours = [];
			$kit = \Elementor\Plugin::$instance->kits_manager->get_active_kit_for_frontend();
			if ( $kit ) {
				$colours = array_merge( (array) $kit->get_settings_for_display( 'system_colors' ), (array) $kit->get_settings_for_display( 'custom_colors' ) );
				foreach ( $colours as $col ) {
					if ( ! empty( $col['_id'] ) && ! empty( $col['color'] ) ) {
						self::$ddl_global_colours[ $col['_id'] ] = $col['color'];
					}
				}
			}
		}
		return self::$ddl_global_colours[ $id ] ?? '';
	}

	public function get_settings_for_display( $setting_key = null ) {
		$settings = parent::get_settings_for_display();
		$globals  = $this->get_settings( '__globals__' );
		if ( is_array( $settings ) && is_array( $globals ) ) {
			foreach ( $globals as $key => $ref ) {
				if ( is_string( $ref ) && preg_match( '#globals/colors\?id=([\w-]+)#', $ref, $m ) ) {
					$hex = $this->ddl_global_colour( $m[1] );
					if ( '' !== $hex ) {
						$settings[ $key ] = $hex;
					}
				}
			}
		}
		if ( $setting_key ) {
			return $settings[ $setting_key ] ?? null;
		}
		return $settings;
	}

	protected function ddl_style( array $rules ) {
		$sel = '.elementor-element-' . $this->get_id();
		$css = '';
		foreach ( $rules as $sub => $props ) {
			$block = '';
			foreach ( $props as $prop => $val ) {
				if ( $val !== '' && $val !== null ) {
					$block .= $prop . ':' . $val . ';';
				}
			}
			if ( $block ) {
				$css .= $sel . ' ' . $sub . '{' . $block . '}';
			}
		}
		if ( $css ) {
			echo '<style>' . $css . '</style>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
	}

	/** Build an inline style="" string from a property=>value map (skips empty values). */
	protected function ddl_inline( array $props ) {
		$parts = [];
		foreach ( $props as $prop => $val ) {
			if ( $val !== '' && $val !== null ) {
				$parts[] = esc_attr( $prop ) . ':' . esc_attr( $val );
			}
		}
		return $parts ? ' style="' . implode( ';', $parts ) . '"' : '';
	}

	/** Render an Elementor icon; returns empty string if no icon selected. */
	protected function ddl_icon( array $icon, array $attrs = [] ) {
		if ( empty( $icon['value'] ) ) {
			return '';
		}
		ob_start();
		\Elementor\Icons_Manager::render_icon( $icon, array_merge( [ 'aria-hidden' => 'true' ], $attrs ) );
		return ob_get_clean();
	}

	/**
	 * Emit a responsive <style> block for a CSS grid element.
	 * Outputs desktop / tablet (≤1024px) / mobile (≤640px) column overrides
	 * scoped to this widget's Elementor element wrapper.
	 */
	protected function ddl_grid_style( $grid_class, $cols_d, $cols_t, $cols_m ) {
		$sel = '.elementor-element-' . $this->get_id() . ' ' . $grid_class;
		echo '<style>' // phpcs:ignore WordPress.Security.EscapeOutput
			. $sel . '{grid-template-columns:repeat(' . (int) $cols_d . ',1fr)}'
			. '@media(max-width:1024px){' . $sel . '{grid-template-columns:repeat(' . (int) $cols_t . ',1fr)}}'
			. '@media(max-width:640px){' . $sel . '{grid-template-columns:repeat(' . (int) $cols_m . ',1fr)}}'
			. '</style>';
	}

	/**
	 * Normalise a stored button-style value into the universal .ddp-brw-btn class.
	 * Accepts either the legacy two-token form ("ddp-btn ddp-btn-p", still present in
	 * old saved page data) or a bare modifier ("ddp-btn-p") — either way, strips any
	 * leftover "ddp-btn" token and returns "ddp-brw-btn <modifier(s)> <size>".
	 * Defaults to ddp-btn-sm — the compact size every other DDL button (button-row,
	 * hero-slider, funding-cards) already uses; pass $size = '' to opt out.
	 */
	protected function ddl_brw_class( $raw, $fallback = 'ddp-btn-p', $size = 'ddp-btn-sm' ) {
		$tokens = array_filter( explode( ' ', trim( (string) $raw ) ), function( $t ) {
			return '' !== $t && 'ddp-btn' !== $t;
		} );
		$suffix = $tokens ? implode( ' ', $tokens ) : $fallback;
		$class  = 'ddp-brw-btn ' . $suffix;
		return $size ? $class . ' ' . $size : $class;
	}

	/* ------------------------------------------------------------------
	 * Helpers for NEW widgets. Existing widgets do not call these, so adding
	 * them changes nothing on live pages. Defaults are brand values or empty,
	 * never placeholder copy. See docs/CONTRIBUTING-new-widget.md.
	 * ------------------------------------------------------------------ */

	/**
	 * Add a colour control whose default is a brand colour.
	 *
	 * @param string $id    Control id.
	 * @param string $label Panel label.
	 * @param string $role  A key of DDL_Tokens::COLOUR (for example 'secondary'), or '' for no default.
	 */
	protected function ddl_colour_control( $id, $label, $role = '' ) {
		$args = [ 'label' => $label, 'type' => \Elementor\Controls_Manager::COLOR ];
		if ( $role ) {
			$args['default'] = DDL_Tokens::colour( $role );
		}
		$this->add_control( $id, $args );
	}

	/** Add the standard columns controls (desktop, tablet, mobile) under the ids existing widgets use. */
	protected function ddl_columns_controls( $desktop = '3', $tablet = '2', $mobile = '1' ) {
		$CM = \Elementor\Controls_Manager::class;
		$this->add_control( 'columns',     [ 'label' => 'Columns (Desktop)', 'type' => $CM::SELECT, 'default' => (string) $desktop, 'options' => [ '1' => '1', '2' => '2', '3' => '3', '4' => '4' ] ] );
		$this->add_control( 'cols_tablet', [ 'label' => 'Columns (Tablet)',  'type' => $CM::SELECT, 'default' => (string) $tablet,  'options' => [ '1' => '1', '2' => '2', '3' => '3' ] ] );
		$this->add_control( 'cols_mobile', [ 'label' => 'Columns (Mobile)',  'type' => $CM::SELECT, 'default' => (string) $mobile,  'options' => [ '1' => '1', '2' => '2' ] ] );
	}

	/**
	 * Add a text control with no default. The example text shows greyed out in the editor
	 * but is never saved or shown on the page.
	 */
	protected function ddl_text_control( $id, $label, $placeholder = '', $textarea = false ) {
		$CM = \Elementor\Controls_Manager::class;
		$this->add_control( $id, [
			'label'       => $label,
			'type'        => $textarea ? $CM::TEXTAREA : $CM::TEXT,
			'default'     => '',
			'placeholder' => $placeholder,
		] );
	}

	/**
	 * Add the optional floating badge controls. Off by default, and no stat text, because a
	 * statistic must be true and evidenced before it is shown (AHPRA).
	 */
	protected function ddl_badge_controls() {
		$CM = \Elementor\Controls_Manager::class;
		$this->add_control( 'badge_show', [ 'label' => 'Show Badge', 'type' => $CM::SWITCHER, 'default' => '' ] );
		$this->add_control( 'badge_num',  [ 'label' => 'Badge Stat',  'type' => $CM::TEXT, 'default' => '', 'condition' => [ 'badge_show' => 'yes' ] ] );
		$this->add_control( 'badge_txt',  [ 'label' => 'Badge Label', 'type' => $CM::TEXT, 'default' => '', 'condition' => [ 'badge_show' => 'yes' ] ] );
	}

	/**
	 * Emit heading CSS for a selector using the brand heading size and font.
	 * Use for new widgets so every heading matches the kit's global Headings style.
	 *
	 * @param string $selector Sub selector inside the widget (for example '.ddp-xyz h2').
	 * @param string $colour   DDL_Tokens::HEADING_ON_LIGHT or HEADING_ON_DARK to match the background, or '' to inherit.
	 */
	protected function ddl_heading_style( $selector, $colour = '' ) {
		$this->ddl_style( [
			$selector => [
				'font-family' => DDL_Tokens::HEADING_FONT,
				'font-size'   => DDL_Tokens::HEADING_SIZE,
				'font-weight' => DDL_Tokens::HEADING_WEIGHT,
				'line-height' => '1.25',
				'color'       => $colour,
			],
		] );
	}

	/** Render a button <a> tag from settings values. */
	protected function ddl_btn( $text, $url_setting, $class = 'ddp-btn ddp-btn-p', $extra_attrs = '' ) {
		if ( empty( $text ) ) {
			return '';
		}
		$href     = ! empty( $url_setting['url'] ) ? esc_url( $url_setting['url'] ) : '#';
		$target   = ! empty( $url_setting['is_external'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
		$nofollow = ! empty( $url_setting['nofollow'] ) ? ' rel="nofollow"' : '';
		return '<a href="' . $href . '" class="' . esc_attr( $class ) . '"' . $target . $nofollow . $extra_attrs . '>' . esc_html( $text ) . '</a>';
	}
}
