<?php
/**
 * Plugin Name: DDL Elementor Widgets
 * Plugin URI:  https://diversitydreams.org.au
 * Description: 38 custom Elementor widgets for Diversity Dreams Limited (DDL), a NSW registered charity. Configurable design components built on the ddp-* CSS design system, in the Diversity Dreams brand colours.
 * Version:     1.2.3
 * Author:      Diversity Dreams Limited
 * Text Domain: ddl-widgets
 * Requires Plugins: elementor
 * Elementor tested up to: 4.4.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DDL_WIDGETS_VERSION', '1.2.3' );
define( 'DDL_WIDGETS_FILE', __FILE__ );
define( 'DDL_WIDGETS_PATH', plugin_dir_path( __FILE__ ) );

// Brand tokens used by the helpers in DDL_Widget_Base.
require_once DDL_WIDGETS_PATH . 'includes/class-ddl-tokens.php';
require_once DDL_WIDGETS_PATH . 'includes/class-ddl-faq-renderer.php';

// Keeps post content in step when Elementor data is written outside the editor (for example by the Novamira connector).
// Define DDL_CONTENT_SYNC as false in wp-config.php to turn it off.
if ( ! defined( 'DDL_CONTENT_SYNC' ) || DDL_CONTENT_SYNC ) {
	require_once DDL_WIDGETS_PATH . 'includes/class-ddl-content-sync.php';
}

// Re-renders DDL widgets in the Elementor editor when a global colour is picked (editor only).
require_once DDL_WIDGETS_PATH . 'includes/class-ddl-global-preview.php';

// The 92 DDL brand icons: Tools → DDL icons copies them into the media library for Elementor's "Upload SVG" icons.
require_once DDL_WIDGETS_PATH . 'includes/class-ddl-icons.php';
if ( is_admin() ) {
	DDL_Icons::init();
}

// Self updater: shows new GitHub releases on the WordPress Plugins page.
// Private repo: set DDL_WIDGETS_GITHUB_TOKEN in wp-config.php (read only token).
// Change DDL_WIDGETS_REPO in wp-config.php if the repository moves.
if ( ! defined( 'DDL_WIDGETS_REPO' ) ) {
	define( 'DDL_WIDGETS_REPO', 'cornekips/ddl-elementor-widgets' );
}
if ( is_admin() || wp_doing_cron() || ( defined( 'WP_CLI' ) && WP_CLI ) ) {
	require_once DDL_WIDGETS_PATH . 'includes/class-ddl-updater.php';
	new DDL_Widgets_Updater( __FILE__, DDL_WIDGETS_REPO, DDL_WIDGETS_VERSION );
}

/**
 * The ddp-* design system (buttons, cards, badges, heroes, footer) and the Poppins heading font ship with the plugin,
 * so the widgets look right on any theme. Loaded on the front end and inside the Elementor preview.
 */
function ddl_widgets_enqueue_styles() {
	wp_enqueue_style( 'ddl-widgets-fonts', plugins_url( 'assets/fonts/poppins.css', __FILE__ ), [], DDL_WIDGETS_VERSION );
	wp_enqueue_style( 'ddl-widgets', plugins_url( 'assets/ddl-widgets.css', __FILE__ ), [ 'ddl-widgets-fonts' ], DDL_WIDGETS_VERSION );
}
add_action( 'wp_enqueue_scripts', 'ddl_widgets_enqueue_styles' );
add_action( 'elementor/preview/enqueue_styles', 'ddl_widgets_enqueue_styles' );

// Detect hero widget in first Elementor section => add body class (used by auto-offset CSS)
add_action( 'wp', function () {
	if ( is_admin() || ! is_singular() ) return;
	$id   = get_the_ID();
	$data = get_post_meta( $id, '_elementor_data', true );
	if ( ! $data ) return;
	$sections = json_decode( $data, true );
	if ( ! is_array( $sections ) || empty( $sections ) ) return;
	$first_settings = $sections[0]['settings'] ?? [];
	if ( ( $first_settings['content_width'] ?? '' ) === 'full' ) {
		add_filter( 'body_class', function ( $classes ) {
			$classes[] = 'ddl-has-hero';
			return $classes;
		} );
	}
} );

/**
 * Optional top clearance for pages that do not start with a full width hero, for themes with a transparent
 * or overlapping header (GHCA needed 130px). Off by default. To turn it on, add to wp-config.php:
 *   define( 'DDL_HEADER_OFFSET', 130 );
 * Printed inline so page caching never interferes.
 */
add_action( 'wp_head', function () {
	$offset = defined( 'DDL_HEADER_OFFSET' ) ? (int) DDL_HEADER_OFFSET : 0;
	if ( $offset <= 0 ) {
		return;
	}
	echo '<style id="ddl-header-offset">@media(min-width:1025px){body:not(.ddl-has-hero) .elementor[data-elementor-type=wp-page]>.elementor-section:first-child,body:not(.ddl-has-hero) .elementor[data-elementor-type=wp-page]>.e-con:first-child{padding-top:' . $offset . 'px!important}}</style>';
}, 99 );

/**
 * Flat look: no shadows on DDL buttons and the card styles listed below, no border on Choose cards, no
 * green top bar on Icon cards, and no tick before the text of a pill (Trust Pills and the three heroes). One block here covers every page and every widget that uses these classes,
 * including the hover states. Printed inline so WP Rocket file-cache never interferes.
 */
add_action( 'wp_head', function () {
	echo '<style id="ddl-flat">'
		. '.ddp-brw-btn,.ddp-brw-btn:hover,.ddp-brw-btn:focus,.ddp-btn-p,.ddp-btn-p:hover{box-shadow:none!important}'
		. '.ddp-step,.ddp-step-c-num,.ddp-fund-card,.ddp-icon-card,.ddp-icon-card:hover{box-shadow:none!important}'
		. '.ddp-choose-card{box-shadow:none!important;border:0!important}'
		. '.ddp-icon-card::before{display:none!important}'
		. '.ddp-pill::before{display:none!important}'
		. '</style>';
}, 99 );

// Register the custom panel category
add_action( 'elementor/elements/categories_registered', function ( $elements_manager ) {
	$elements_manager->add_category( 'ddl', [
		'title' => __( 'DDL Widgets', 'ddl-widgets' ),
		'icon'  => 'eicon-favorite',
	] );
} );

// Register all widgets — fires only after Elementor is fully initialised
add_action( 'elementor/widgets/register', function ( $widgets_manager ) {

	// Load the abstract base class inside this hook so \Elementor\Widget_Base
	// is guaranteed to exist before we extend it.
	require_once DDL_WIDGETS_PATH . 'widgets/class-ddl-widget-base.php';

	$map = [
		'ddl-hero-split'        => 'DDL_Widget_Hero_Split',
		'ddl-hero-clean'        => 'DDL_Widget_Hero_Clean',
		'ddl-hero-slider'       => 'DDL_Widget_Hero_Slider',
		'ddl-hero-centered'     => 'DDL_Widget_Hero_Centered',
		'ddl-contact-cards'     => 'DDL_Widget_Contact_Cards',
		'ddl-section-header'    => 'DDL_Widget_Section_Header',
		'ddl-stats-bar'         => 'DDL_Widget_Stats_Bar',
		'ddl-service-card-grid' => 'DDL_Widget_Service_Card_Grid',
		'ddl-service-grid'      => 'DDL_Widget_Service_Grid',
		'ddl-service-link-grid' => 'DDL_Widget_Service_Link_Grid',
		'ddl-why-grid'          => 'DDL_Widget_Why_Grid',
		'ddl-work-grid'         => 'DDL_Widget_Work_Grid',
		'ddl-feature-grid'      => 'DDL_Widget_Feature_Grid',
		'ddl-step-grid'         => 'DDL_Widget_Step_Grid',
		'ddl-step-circle'       => 'DDL_Widget_Step_Circle',
		'ddl-choose-grid'       => 'DDL_Widget_Choose_Grid',
		'ddl-funding-cards'     => 'DDL_Widget_Funding_Cards',
		'ddl-icon-cards'        => 'DDL_Widget_Icon_Cards',
		'ddl-dark-cards'        => 'DDL_Widget_Dark_Cards',
		'ddl-cta-dark'          => 'DDL_Widget_CTA_Dark',
		'ddl-guide-strip'       => 'DDL_Widget_Guide_Strip',
		'ddl-trust-pills'       => 'DDL_Widget_Trust_Pills',
		'ddl-cert-bar'          => 'DDL_Widget_Cert_Bar',
		'ddl-image-card'        => 'DDL_Widget_Image_Card',
		'ddl-button-row'        => 'DDL_Widget_Button_Row',
		'ddl-check-list'        => 'DDL_Widget_Check_List',
		'ddl-nav-card-strip'    => 'DDL_Widget_Nav_Card_Strip',
		'ddl-benefit-grid'      => 'DDL_Widget_Benefit_Grid',
		'ddl-article-cards'     => 'DDL_Widget_Article_Cards',
		'ddl-tabbed-list'       => 'DDL_Widget_Tabbed_List',
		'ddl-promo-split'       => 'DDL_Widget_Promo_Split',
		'ddl-mobile-topbar'     => 'DDL_Widget_Mobile_Topbar',
		'ddl-mobile-menu'       => 'DDL_Widget_Mobile_Menu',
		'ddl-arc-grid'          => 'DDL_Widget_Arc_Grid',
		'ddl-footer'            => 'DDL_Widget_Footer',
		'ddl-mega-menu'         => 'DDL_Widget_Mega_Menu',
		'ddl-faq'               => 'DDL_Widget_FAQ',
		'ddl-price-list'        => 'DDL_Widget_Price_List',
	];

	foreach ( $map as $file => $class ) {
		require_once DDL_WIDGETS_PATH . 'widgets/' . $file . '.php';
		$widgets_manager->register( new $class() );
	}
} );
