<?php
if ( ! defined( 'ABSPATH' ) ) exit;
if ( class_exists( 'DDL_FAQ_Renderer' ) ) return;

/**
 * FAQ markup and CSS, shared by the DDL FAQ widget and by the automatic restyle of the
 * existing theme accordion FAQs (class-ddl-faq-compat.php), so both always look the same.
 *
 * Accordion layouts use native <details>/<summary>, so they work without JavaScript, the
 * answers stay in the page for search engines, and only one question is open at a time in
 * current browsers (details with the same name attribute). The card grid shows every answer.
 */
final class DDL_FAQ_Renderer {

	const LAYOUTS = [
		'mint-cards'     => 'Sky cards',
		'clean-dividers' => 'Clean dividers',
		'numbered-list'  => 'Numbered list on warm cream',
		'split-contact'  => 'Split with contact panel',
		'card-grid'      => 'Open card grid',
	];

	const DEFAULT_LAYOUT = 'mint-cards';

	/**
	 * Section background each layout was designed on (brand colours only).
	 * Not painted by the widget: with no background chosen the FAQ is transparent and takes the colour of the
	 * section it sits in, so it never shows as a box. Kept as the suggested colour for the section around it.
	 */
	const LAYOUT_BG = [
		'mint-cards'     => '#F7FBFD',
		'clean-dividers' => '#FFFFFF',
		'numbered-list'  => '#FFF8E8',
		'split-contact'  => '#EAF6FB',
		'card-grid'      => '#FFFFFF',
	];

	private static $css_printed = false;

	/**
	 * @param array $a {
	 *   layout, id, badge, heading, heading_tag, intro, items [ [question, answer_html], ... ],
	 *   open_first (bool), embedded (bool: no own background or padding),
	 *   colours: bg, heading, question, answer, accent (hex or ''),
	 *   contact: [ lead (text), phone (display), phone_tel, hours, btn_text, btn_url, btn_class,
	 *              btn_icon_html, btn_icon_after (bool), btn_new_tab (bool) ],
	 *   card_icon_html (trusted markup for the question tile, card grid only)
	 * }
	 */
	public static function render( array $a ) {
		$layout = isset( self::LAYOUTS[ $a['layout'] ?? '' ] ) ? $a['layout'] : self::DEFAULT_LAYOUT;
		$items  = array_values( array_filter( (array) ( $a['items'] ?? [] ), function ( $i ) {
			return ! empty( $i[0] );
		} ) );
		if ( ! $items ) {
			return '';
		}
		$id    = preg_replace( '/[^A-Za-z0-9_-]/', '', (string) ( $a['id'] ?? wp_unique_id( 'f' ) ) );
		$col   = (array) ( $a['colours'] ?? [] );
		$style = '';
		foreach ( [ 'bg' => '--ddfaq-bg', 'heading' => '--ddfaq-h', 'question' => '--ddfaq-q', 'answer' => '--ddfaq-a', 'accent' => '--ddfaq-accent' ] as $k => $var ) {
			if ( ! empty( $col[ $k ] ) && preg_match( '/^#[0-9a-fA-F]{3,8}$|^rgba?\([\d\s.,%]+\)$/', $col[ $k ] ) ) {
				$style .= $var . ':' . $col[ $k ] . ';';
			}
		}
		$classes = 'ddfaq ddfaq--' . $layout . ( ! empty( $a['embedded'] ) ? ' is-embedded' : '' );

		$out  = self::css();
		$out .= '<section class="' . esc_attr( $classes ) . '" id="ddfaq-' . esc_attr( $id ) . '" style="' . esc_attr( $style ) . '"><div class="ddfaq__inner">';
		$out .= self::body( $layout, $a, $items, $id );
		$out .= '</div></section>';
		return $out;
	}

	/* ------------------------------------------------------------ pieces */

	private static function heading( array $a, $badge_class ) {
		$tag = in_array( $a['heading_tag'] ?? 'h2', [ 'h1', 'h2', 'h3', 'h4' ], true ) ? $a['heading_tag'] : 'h2';
		$o   = '';
		if ( ! empty( $a['badge'] ) ) {
			$o .= '<span class="' . $badge_class . '">' . esc_html( $a['badge'] ) . '</span>';
		}
		if ( ! empty( $a['heading'] ) ) {
			$o .= '<' . $tag . ' class="ddfaq__h">' . wp_kses_post( $a['heading'] ) . '</' . $tag . '>';
		}
		return $o;
	}

	private static function intro( array $a ) {
		return ! empty( $a['intro'] ) ? '<p class="ddfaq__intro">' . wp_kses_post( $a['intro'] ) . '</p>' : '';
	}

	private static function answer( $html ) {
		return '<div class="ddfaq__a">' . wpautop( wp_kses_post( $html ) ) . '</div>';
	}

	private static function svg( $name ) {
		$s = '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">';
		$paths = [
			'chev'  => '<path d="M4 6l4 4 4-4"/>',
			'plus'  => '<path d="M3 8h10M8 3v10"/>',
			'minus' => '<path d="M3 8h10"/>',
		];
		return $s . $paths[ $name ] . '</svg>';
	}

	/** Contact button using the site's normal button classes. */
	private static function button( array $c ) {
		if ( empty( $c['btn_text'] ) ) {
			return '';
		}
		$class = ! empty( $c['btn_class'] ) ? $c['btn_class'] : 'ddp-brw-btn ddp-btn-p ddp-btn-sm';
		$icon  = ! empty( $c['btn_icon_html'] ) ? '<span class="ddfaq__bi" aria-hidden="true">' . $c['btn_icon_html'] . '</span>' : '';
		$text  = '<span>' . esc_html( $c['btn_text'] ) . '</span>';
		$inner = ! empty( $c['btn_icon_after'] ) ? $text . $icon : $icon . $text;
		$href  = ! empty( $c['btn_url'] ) ? esc_url( $c['btn_url'] ) : '';
		if ( '' === $href ) {
			return '';
		}
		$target = ! empty( $c['btn_new_tab'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
		return '<a class="' . esc_attr( $class ) . '" href="' . $href . '"' . $target . '>' . $inner . '</a>';
	}

	private static function item( $layout, $i, $q, $ans, $open, $id ) {
		$ic = '<span class="ddfaq__ic">';
		if ( 'clean-dividers' === $layout || 'split-contact' === $layout ) {
			$ic .= '<span class="ddfaq__plus">' . self::svg( 'plus' ) . '</span><span class="ddfaq__minus">' . self::svg( 'minus' ) . '</span>';
		} else {
			$ic .= self::svg( 'chev' );
		}
		$ic .= '</span>';
		$num = 'numbered-list' === $layout ? '<span class="ddfaq__num">' . sprintf( '%02d', $i + 1 ) . '</span>' : '';
		return '<details class="ddfaq__item" name="ddfaq-' . esc_attr( $id ) . '"' . ( $open ? ' open' : '' ) . '><summary>' . $num . '<span class="ddfaq__q">' . esc_html( $q ) . '</span>' . $ic . '</summary>' . self::answer( $ans ) . '</details>';
	}

	private static function list_html( $layout, array $items, $a, $id ) {
		$o = '';
		foreach ( $items as $i => $it ) {
			$o .= self::item( $layout, $i, $it[0], $it[1] ?? '', ! empty( $a['open_first'] ) && 0 === $i, $id );
		}
		return '<div class="ddfaq__list">' . $o . '</div>';
	}

	private static function body( $layout, array $a, array $items, $id ) {
		$c = (array) ( $a['contact'] ?? [] );

		if ( 'split-contact' === $layout ) {
			$side  = self::heading( $a, 'ddfaq__pill' ) . self::intro( $a );
			$card  = '';
			if ( ! empty( $c['phone'] ) ) {
				$tel   = ! empty( $c['phone_tel'] ) ? esc_url( $c['phone_tel'], [ 'tel' ] ) : '';
				$num   = $tel ? '<a class="ddfaq__phone" href="' . $tel . '">' . esc_html( $c['phone'] ) . '</a>' : '<span class="ddfaq__phone">' . esc_html( $c['phone'] ) . '</span>';
				$card .= ( ! empty( $c['lead'] ) ? '<span class="ddfaq__small">' . esc_html( $c['lead'] ) . '</span>' : '' ) . $num;
				$card .= ! empty( $c['hours'] ) ? '<span class="ddfaq__tiny">' . esc_html( $c['hours'] ) . '</span>' : '';
			}
			$card .= self::button( $c );
			$side .= $card ? '<div class="ddfaq__card">' . $card . '</div>' : '';
			return '<div class="ddfaq__side">' . $side . '</div>' . self::list_html( $layout, $items, $a, $id );
		}

		if ( 'numbered-list' === $layout ) {
			$top = '<div class="ddfaq__hd">' . self::heading( $a, 'ddfaq__eyebrow' ) . self::intro( $a ) . '</div>' . self::button( $c );
			return '<div class="ddfaq__top">' . $top . '</div>' . self::list_html( $layout, $items, $a, $id );
		}

		if ( 'card-grid' === $layout ) {
			$tile = ! empty( $a['card_icon_html'] ) ? '<span class="ddfaq__tile" aria-hidden="true">' . $a['card_icon_html'] . '</span>' : '';
			$g    = '';
			foreach ( $items as $it ) {
				$g .= '<article class="ddfaq__card">' . $tile . '<div class="ddfaq__cb"><h3 class="ddfaq__q">' . esc_html( $it[0] ) . '</h3>' . self::answer( $it[1] ?? '' ) . '</div></article>';
			}
			$bar = '';
			if ( ! empty( $c['lead'] ) || ! empty( $c['btn_text'] ) ) {
				$bar = '<div class="ddfaq__bar"><span class="ddfaq__q">' . esc_html( $c['lead'] ?? '' ) . '</span>' . self::button( $c ) . '</div>';
			}
			return '<div class="ddfaq__hd ddfaq__hd--c">' . self::heading( $a, 'ddfaq__eyebrow' ) . self::intro( $a ) . '</div><div class="ddfaq__grid">' . $g . '</div>' . $bar;
		}

		// mint-cards and clean-dividers: centred header then the accordion.
		$badge = 'mint-cards' === $layout ? 'ddfaq__pill' : 'ddfaq__eyebrow';
		return '<div class="ddfaq__hd ddfaq__hd--c">' . self::heading( $a, $badge ) . self::intro( $a ) . '</div>' . self::list_html( $layout, $items, $a, $id );
	}

	/* --------------------------------------------------------------- CSS */

	/** Printed once per page, before the first FAQ. */
	public static function css() {
		if ( self::$css_printed ) {
			return '';
		}
		self::$css_printed = true;
		$hf = DDL_Tokens::HEADING_FONT;
		$bf = DDL_Tokens::BODY_FONT;
		return '<style id="ddfaq-css">' . str_replace( [ '%HF%', '%BF%', '%HS%', '%HW%' ], [ $hf, $bf, DDL_Tokens::HEADING_SIZE, DDL_Tokens::HEADING_WEIGHT ], self::CSS ) . '</style>';
	}

	const CSS = <<<'CSS'
.ddfaq{--ddfaq-h:#042F46;--ddfaq-q:#042F46;--ddfaq-a:#333333;--ddfaq-accent:#1C768C;background:var(--ddfaq-bg,transparent);font-family:%BF%;color:var(--ddfaq-a);padding:72px 24px;box-sizing:border-box}
.ddfaq *,.ddfaq *:before,.ddfaq *:after{box-sizing:border-box}
.ddfaq.is-embedded{background:none;padding:0}
.ddfaq__inner{max-width:900px;margin:0 auto;display:flex;flex-direction:column;gap:36px}
.ddfaq__hd{display:flex;flex-direction:column;gap:12px}
.ddfaq__hd--c{align-items:center;text-align:center}
.ddfaq__pill{align-self:inherit;padding:6px 18px;border-radius:999px;background:#CFE8F5;color:#042F46;font-size:13px;font-weight:600;letter-spacing:2px;text-transform:uppercase}
.ddfaq__eyebrow{font-size:13px;font-weight:600;letter-spacing:3px;color:var(--ddfaq-accent);text-transform:uppercase}
.ddfaq__h{margin:0;font-family:%HF%;font-size:%HS%;font-weight:%HW%;line-height:1.25;color:var(--ddfaq-h)}
.ddfaq__intro{margin:0;font-size:16px;line-height:1.75;color:var(--ddfaq-a)}
.ddfaq summary{list-style:none;cursor:pointer;display:flex;justify-content:space-between;align-items:center;gap:24px}
.ddfaq summary::-webkit-details-marker{display:none}
.ddfaq summary:focus-visible{outline:2px solid var(--ddfaq-accent);outline-offset:3px}
.ddfaq__q{font-family:%HF%;font-size:20px;line-height:1.35;font-weight:normal;color:var(--ddfaq-q)}
.ddfaq__a{font-size:16px;line-height:1.75;color:var(--ddfaq-a)}
.ddfaq__a p{margin:0 0 .75em}.ddfaq__a p:last-child{margin-bottom:0}
.ddfaq__a a{color:var(--ddfaq-accent)}
.ddfaq__ic{display:flex;align-items:center;justify-content:center;flex:none}
.ddfaq__plus{display:flex}.ddfaq__minus{display:none}
.ddfaq details[open] .ddfaq__plus{display:none}.ddfaq details[open] .ddfaq__minus{display:flex}
.ddfaq .ddp-brw-btn{align-self:flex-start}
.ddfaq__bi{display:inline-flex;font-size:1em;line-height:1}
.ddfaq__bi svg,.ddfaq__bi img{width:1em;height:1em;fill:currentColor}
/* 1 clean dividers */
.ddfaq--clean-dividers .ddfaq__list{width:100%;border-top:1px solid #CFE8F5}
.ddfaq--clean-dividers .ddfaq__item{border-bottom:1px solid #CFE8F5}
.ddfaq--clean-dividers summary{padding:24px 4px}
.ddfaq--clean-dividers .ddfaq__ic{width:36px;height:36px;border-radius:50%;border:1.5px solid var(--ddfaq-accent);color:var(--ddfaq-accent)}
.ddfaq--clean-dividers .ddfaq__a{padding:0 64px 26px 4px}
/* 2 mint cards */
.ddfaq--mint-cards .ddfaq__list{width:100%;display:flex;flex-direction:column;gap:14px}
.ddfaq--mint-cards .ddfaq__item{border-radius:18px;background:#EAF6FB;border:1.5px solid #EAF6FB}
.ddfaq--mint-cards .ddfaq__item[open]{background:#fff;border-color:var(--ddfaq-accent);box-shadow:0 10px 30px rgba(4,47,70,.10)}
.ddfaq--mint-cards summary{padding:22px 28px}
.ddfaq--mint-cards .ddfaq__q{font-size:19px}
.ddfaq--mint-cards .ddfaq__ic{width:34px;height:34px;border-radius:50%;background:var(--ddfaq-accent);color:#fff;transition:transform .2s}
.ddfaq--mint-cards .ddfaq__item[open] .ddfaq__ic{transform:rotate(180deg)}
.ddfaq--mint-cards .ddfaq__a{padding:0 86px 24px 28px}
/* 3 numbered list */
.ddfaq--numbered-list .ddfaq__inner{max-width:940px}
.ddfaq--numbered-list .ddfaq__top{display:flex;justify-content:space-between;align-items:flex-end;gap:40px}
.ddfaq--numbered-list .ddfaq__top .ddp-brw-btn{align-self:auto;flex:none}
.ddfaq--numbered-list .ddfaq__list{border-bottom:1px solid #CFE8F5}
.ddfaq--numbered-list .ddfaq__item{border-top:1px solid #CFE8F5}
.ddfaq--numbered-list summary{display:grid;grid-template-columns:72px minmax(0,1fr) 32px;gap:16px;padding:24px 0}
.ddfaq--numbered-list .ddfaq__num{font-family:%HF%;font-size:32px;line-height:1;color:var(--ddfaq-q)}
.ddfaq--numbered-list details[open] .ddfaq__num{color:var(--ddfaq-accent)}
.ddfaq--numbered-list .ddfaq__ic{justify-self:end;color:var(--ddfaq-q);transition:transform .2s}
.ddfaq--numbered-list details[open] .ddfaq__ic{transform:rotate(180deg)}
.ddfaq--numbered-list .ddfaq__a{padding:0 64px 28px 88px}
/* 4 split with contact panel */
.ddfaq--split-contact .ddfaq__inner{max-width:1040px;flex-direction:row;align-items:flex-start;gap:56px}
.ddfaq--split-contact .ddfaq__side{flex:0 0 340px;display:flex;flex-direction:column;gap:18px}
.ddfaq--split-contact .ddfaq__pill{align-self:flex-start}
.ddfaq--split-contact .ddfaq__h{line-height:1.3}
.ddfaq--split-contact .ddfaq__card{margin-top:8px;padding:24px;border-radius:18px;background:#fff;display:flex;flex-direction:column;gap:12px}
.ddfaq--split-contact .ddfaq__small{font-size:14px}
.ddfaq--split-contact .ddfaq__tiny{font-size:13px}
.ddfaq--split-contact .ddfaq__phone{font-family:%HF%;font-size:24px;color:var(--ddfaq-q);text-decoration:none}
.ddfaq--split-contact .ddfaq__list{flex:1;min-width:0;display:flex;flex-direction:column;gap:12px}
.ddfaq--split-contact .ddfaq__item{border-radius:16px;background:#fff}
.ddfaq--split-contact .ddfaq__item[open]{background:#CFE8F5}
.ddfaq--split-contact summary{padding:22px 26px;gap:20px}
.ddfaq--split-contact .ddfaq__q{font-size:19px}
.ddfaq--split-contact .ddfaq__ic{width:32px;height:32px;border-radius:50%;background:#EAF6FB;color:#042F46}
.ddfaq--split-contact .ddfaq__item[open] .ddfaq__ic{background:#042F46;color:#fff}
.ddfaq--split-contact .ddfaq__a{padding:0 78px 24px 26px}
/* 5 open card grid */
.ddfaq--card-grid .ddfaq__inner{max-width:1000px}
.ddfaq--card-grid .ddfaq__grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:20px}
.ddfaq--card-grid .ddfaq__card{display:flex;align-items:flex-start;gap:18px;padding:28px;border-radius:20px;background:#FFF8E8}
.ddfaq--card-grid .ddfaq__tile{flex:none;width:40px;height:40px;border-radius:12px;background:var(--ddfaq-accent);color:#fff;display:flex;align-items:center;justify-content:center;font-size:20px;line-height:1}
.ddfaq--card-grid .ddfaq__tile svg,.ddfaq--card-grid .ddfaq__tile img{width:1em;height:1em;fill:currentColor}
.ddfaq--card-grid .ddfaq__cb{display:flex;flex-direction:column;gap:10px}
.ddfaq--card-grid .ddfaq__q{margin:0;font-size:19px}
.ddfaq--card-grid .ddfaq__a{font-size:15px;line-height:1.7}
.ddfaq--card-grid .ddfaq__bar{display:flex;justify-content:space-between;align-items:center;gap:24px;padding:20px 28px;border-radius:18px;background:#EAF6FB}
.ddfaq--card-grid .ddfaq__bar .ddp-brw-btn{align-self:auto;flex:none}
@media(max-width:1024px){.ddfaq--split-contact .ddfaq__inner{gap:36px}.ddfaq--split-contact .ddfaq__side{flex-basis:300px}}
@media(max-width:767px){
.ddfaq{padding:48px 16px}.ddfaq.is-embedded{padding:0}
.ddfaq__inner{gap:28px}
.ddfaq summary{gap:14px}
.ddfaq__q{font-size:17px}
.ddfaq--clean-dividers .ddfaq__a{padding:0 4px 22px}
.ddfaq--mint-cards summary{padding:18px 18px}.ddfaq--mint-cards .ddfaq__a{padding:0 18px 20px}
.ddfaq--numbered-list .ddfaq__top{flex-direction:column;align-items:flex-start;gap:20px}
.ddfaq--numbered-list summary{grid-template-columns:44px minmax(0,1fr) 24px;gap:10px}
.ddfaq--numbered-list .ddfaq__num{font-size:24px}.ddfaq--numbered-list .ddfaq__a{padding:0 0 22px 54px}
.ddfaq--split-contact .ddfaq__inner{flex-direction:column;gap:28px}.ddfaq--split-contact .ddfaq__side{flex:none;width:100%}
.ddfaq--split-contact summary{padding:18px}.ddfaq--split-contact .ddfaq__a{padding:0 18px 20px}
.ddfaq--card-grid .ddfaq__grid{grid-template-columns:1fr}.ddfaq--card-grid .ddfaq__card{padding:22px}
.ddfaq--card-grid .ddfaq__bar{flex-direction:column;align-items:flex-start}
.ddfaq .ddp-brw-btn{width:auto}
}
CSS;
}
