<?php
if ( ! defined( 'ABSPATH' ) ) exit;
if ( class_exists( 'DDL_Tokens' ) ) return;

/**
 * DDL (Diversity Dreams Limited) brand tokens: the single place widgets read brand values from.
 *
 * Logo colours come from the master logo file (DD Logo, Adobe Illustrator, CMYK swatches):
 *   Navy      C98 M75 Y47 K46  -> #042F46   wordmark
 *   Teal      C76 M20 Y20 K0   -> #269EBB   the "i" dots and inner dots
 *   Sunshine  C0  M31 Y100 K0  -> #FCB615   streaks
 *   Orange    C0  M58 Y100 K0  -> #F58520   dots and the star in the "D"
 *   Sky       C41 M6  Y4  K0   -> #8DCBE8   outer dots
 * The pastels and the deep teal are derived from those five for the web.
 *
 * Accessibility (WCAG 2.2 AA): white text on brand teal is 3.1:1 and on orange 2.5:1, both too low for text.
 * So buttons and link text use deep teal #1C768C (5.2:1 with white, at least 4.6:1 on every pastel band), and orange is decoration only.
 * Navy on sunshine is 7.9:1, so the sunshine button carries navy text.
 */
final class DDL_Tokens {

	/** Elementor kit global colours. Set the kit to these values (see README). */
	const COLOUR = [
		'primary'    => '#1C768C', // deep teal: buttons, links, icons, badge text (AA on white)
		'secondary'  => '#042F46', // navy: headings, dark buttons, hero gradient, the one dark block per page
		'text'       => '#333333', // body copy
		'accent'     => '#FCB615', // sunshine: highlights on dark, the donate button (navy text)
		'teal'       => '#269EBB', // brand teal: icons, borders, decorative fills (never white text on it)
		'orange'     => '#F58520', // brand orange: star and small decorative accents only, never text
		'sky'        => '#8DCBE8', // brand sky: decorative dots, tags on dark backgrounds
		'cream'      => '#FFF8E8', // warm cream band
		'white'      => '#F7FBFD', // soft white band, cards
		'mint'       => '#EAF6FB', // sky mist band (the GHCA "mint" role)
		'pale_green' => '#CFE8F5', // pale sky: badges, soft panels (the GHCA "pale green" role)
		'faq_cream'  => '#FEF1D2', // pale sunshine: FAQ band only
		'pure_white' => '#FFFFFF',
	];

	/** Section background rotation: pastel only. At most one solid dark block per page. */
	const SECTION_BACKGROUNDS = [ '#FFF8E8', '#F7FBFD', '#FFFFFF', '#EAF6FB' ];

	/**
	 * Heading colour: one colour per background, no rotation. Navy on white, cream, sky mist and pale sky;
	 * white on navy, deep teal and other dark backgrounds. Never black, teal, sunshine or orange as a heading colour.
	 */
	const HEADING_ON_LIGHT = '#042F46';
	const HEADING_ON_DARK  = '#FFFFFF';

	/** Heading size for widgets: 1.8rem is 28.8px. Headings use Poppins, as in the logo wordmark. */
	const HEADING_SIZE   = '1.8rem';
	const HEADING_WEIGHT = '700';
	const HEADING_FONT   = "'Poppins',sans-serif";
	const BODY_FONT      = "'Open Sans',sans-serif";

	/** Card look. */
	const CARD_RADIUS = 16;
	const CARD_SHADOW = '0 2px 8px rgba(4,47,70,0.08)';

	/**
	 * Banners (CTA Dark, Guide Strip; the Stats Bar uses the same radius) are always 16px rounded, on every screen size.
	 * A banner that runs edge to edge would put the rounded corners against the screen edge, so it is given a 16px
	 * gap on each side. A box as wide as the screen has 100vw - 100% = 0, which gives the full 16px; a box with a
	 * gap of 32px or more in total (the usual 20px section padding on a phone) gets no extra margin.
	 */
	const BANNER_RADIUS = '16px';
	const BANNER_GUTTER = 'max(0px, calc(16px - (100vw - 100%) / 2))';

	/** Space under a CTA banner, so two banners stacked one after the other never touch. */
	const BANNER_SPACE = '16px';

	/**
	 * Organisation constants. Change here once, not in each widget.
	 * Phone and email are blank until DDL confirms a public contact channel; widgets hide phone output when blank.
	 * Never fill these with a placeholder number.
	 */
	const ORG_NAME      = 'Diversity Dreams Limited';
	const ORG_SHORT     = 'Diversity Dreams';
	const TAGLINE       = 'Empowering Communities';
	const ABN           = '23 688 629 156';
	const ABN_URL       = 'https://abr.business.gov.au/ABN/View?id=23688629156';
	const PHONE_DISPLAY = '';
	const PHONE_TEL     = '';
	const EMAIL         = '';
	const SUPPORT_URL   = '/find-support/';
	const INVOLVED_URL  = '/get-involved/';
	const DONATE_URL    = '/donate/';
	const CONTACT_URL   = '/contact-us/';

	/** Colour by role, falling back to the primary deep teal if the role is unknown. */
	public static function colour( $role ) {
		return self::COLOUR[ $role ] ?? self::COLOUR['primary'];
	}

	/** True if the hex is one of the brand colours (case and short form insensitive). */
	public static function is_brand_hex( $hex ) {
		$hex = strtoupper( trim( (string) $hex ) );
		if ( preg_match( '/^#([0-9A-F])([0-9A-F])([0-9A-F])$/', $hex, $m ) ) {
			$hex = '#' . $m[1] . $m[1] . $m[2] . $m[2] . $m[3] . $m[3];
		}
		return in_array( $hex, array_map( 'strtoupper', self::COLOUR ), true );
	}

	/** URL of a bundled brand file, for example DDL_Tokens::asset( 'logos/ddl-logo-horizontal-white.svg' ). */
	public static function asset( $path ) {
		return plugins_url( 'assets/' . ltrim( $path, '/' ), DDL_WIDGETS_FILE );
	}
}
