<?php
/**
 * Smoke test: runs inside a real WordPress with a real Elementor and the DDL plugin active.
 *
 *   wp eval-file tests/smoke/smoke-test.php
 *
 * It checks that every widget registers, builds its editor controls and editor template, and renders with
 * its default settings, then that a published page holding all of them loads over HTTP. It also catches
 * PHP errors and deprecated Elementor or WordPress calls that come from the DDL plugin's own files.
 * Exit code 0 means pass, 1 means fail. Set GITHUB_STEP_SUMMARY to also write a markdown report.
 *
 * This file covers the parts that only a real Elementor can answer.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit( 1 );
}

$plugin_dir = wp_normalize_path( WP_PLUGIN_DIR . '/ddl-elementor-widgets' );
$failures   = [];
$warnings   = [];
$base_ob    = ob_get_level();
$rows       = [];   // widget name => [ controls, editor template, render ]

/** True when a file path belongs to the DDL plugin. */
$is_ours = function ( $path ) use ( $plugin_dir ) {
	return is_string( $path ) && 0 === strpos( wp_normalize_path( $path ), $plugin_dir . '/' );
};

/** True when an exception was thrown from, or passed through, the DDL plugin's files. */
$touches_ours = function ( Throwable $e ) use ( $is_ours ) {
	if ( $is_ours( $e->getFile() ) ) {
		return true;
	}
	foreach ( $e->getTrace() as $frame ) {
		if ( isset( $frame['file'] ) && $is_ours( $frame['file'] ) ) {
			return true;
		}
	}
	return false;
};

/** Record a problem, as a failure when it is ours and a warning when it comes from elsewhere. */
$report = function ( $label, Throwable $e ) use ( &$failures, &$warnings, $touches_ours ) {
	$line = sprintf( '%s: %s (%s:%d)', $label, $e->getMessage(), basename( $e->getFile() ), $e->getLine() );
	if ( $touches_ours( $e ) ) {
		$failures[] = $line;
	} else {
		$warnings[] = $line . ' [not from DDL files]';
	}
};


/**
 * Sample content for a widget: two rows for every repeater and a short text for every blank text control, so
 * widgets that draw nothing until content is added (cards, lists, the FAQ) are really rendered.
 */
$sample_settings = function ( $widget ) {
	$settings = [];
	foreach ( $widget->get_controls() as $id => $control ) {
		$type = $control['type'] ?? '';
		if ( 'repeater' === $type ) {
			$rows = [];
			for ( $i = 1; $i <= 2; $i++ ) {
				$row = [ '_id' => substr( hash( 'sha256', $id . $i ), 0, 7 ) ];
				foreach ( (array) ( $control['fields'] ?? [] ) as $key => $field ) {
					$fid = is_string( $key ) ? $key : ( $field['name'] ?? '' );
					if ( $fid && in_array( $field['type'] ?? '', [ 'text', 'textarea', 'wysiwyg' ], true ) && empty( $field['default'] ) ) {
						$row[ $fid ] = "Sample $fid $i";
					}
				}
				$rows[] = $row;
			}
			$settings[ $id ] = $rows;
		} elseif ( in_array( $type, [ 'text', 'textarea', 'wysiwyg' ], true ) && empty( $control['default'] ) && empty( $control['condition'] ) ) {
			$settings[ $id ] = "Sample $id";
		}
	}
	return $settings;
};

// PHP warnings, notices and deprecations raised inside the DDL plugin's files.
set_error_handler(
	function ( $no, $str, $file, $line ) use ( &$failures, $is_ours ) {
		if ( $is_ours( $file ) && ( error_reporting() & $no ) ) {
			$failures[] = sprintf( 'PHP error %d in %s:%d: %s', $no, basename( $file ), $line, $str );
		}
		return false;
	},
	E_ALL
);

// Deprecated Elementor or WordPress calls made from the DDL plugin's files.
$deprecation = function () use ( &$failures, $is_ours ) {
	$args = func_get_args();
	foreach ( debug_backtrace( DEBUG_BACKTRACE_IGNORE_ARGS, 30 ) as $frame ) {
		if ( isset( $frame['file'] ) && $is_ours( $frame['file'] ) ) {
			$failures[] = sprintf( 'Deprecated call from %s:%d: %s', basename( $frame['file'] ), $frame['line'] ?? 0, wp_json_encode( $args ) );
			return;
		}
	}
};
foreach ( [ 'deprecated_function_run', 'deprecated_argument_run', 'deprecated_hook_run', 'doing_it_wrong_run' ] as $hook ) {
	add_action( $hook, $deprecation, 10, 3 );
}

// ---------------------------------------------------------------------------------------------------
// 1. Environment
// ---------------------------------------------------------------------------------------------------
if ( ! defined( 'ELEMENTOR_VERSION' ) || ! class_exists( '\Elementor\Plugin' ) ) {
	fwrite( STDERR, "Elementor is not active.\n" );
	WP_CLI::halt( 1 );
}
if ( ! defined( 'DDL_WIDGETS_VERSION' ) ) {
	fwrite( STDERR, "The DDL Elementor Widgets plugin is not active.\n" );
	WP_CLI::halt( 1 );
}
$env = sprintf( 'Elementor %s, WordPress %s, PHP %s, DDL widgets %s', ELEMENTOR_VERSION, get_bloginfo( 'version' ), PHP_VERSION, DDL_WIDGETS_VERSION );
echo "== $env ==\n";

// ---------------------------------------------------------------------------------------------------
// 2. Which widgets should exist: read the class map from the main plugin file, so adding a widget
//    there is enough and this test never needs editing.
// ---------------------------------------------------------------------------------------------------
$main = file_get_contents( $plugin_dir . '/ddl-elementor-widgets.php' );
preg_match_all( "/'(ddl-[a-z0-9-]+)'\s*=>\s*'(DDL_Widget_[A-Za-z0-9_]+)'/", $main, $m, PREG_SET_ORDER );
$expected = [];
foreach ( $m as $row ) {
	$expected[ $row[1] ] = $row[2];
}
if ( count( $expected ) < 30 ) {
	$failures[] = 'Could not read the widget list from ddl-elementor-widgets.php (found ' . count( $expected ) . ').';
}

$elementor = \Elementor\Plugin::$instance;
$types     = $elementor->widgets_manager->get_widget_types(); // First call fires elementor/widgets/register.

$category = $elementor->elements_manager->get_categories();
if ( empty( $category['ddl'] ) ) {
	$failures[] = 'The "ddl" panel category was not registered.';
}

// ---------------------------------------------------------------------------------------------------
// 3. Each widget: registers, builds controls, builds its editor template, renders its defaults.
// ---------------------------------------------------------------------------------------------------
foreach ( $expected as $name => $class ) {
	$row = [ 'registered' => '-', 'controls' => '-', 'editor' => '-', 'render' => '-' ];

	if ( ! isset( $types[ $name ] ) ) {
		$failures[]        = "$name: not registered with Elementor.";
		$row['registered'] = 'FAIL';
		$rows[ $name ]     = $row;
		continue;
	}
	$widget = $types[ $name ];
	if ( ! ( $widget instanceof $class ) ) {
		$failures[] = "$name: registered, but not as $class.";
	}
	$row['registered'] = 'ok';

	// Editor panel controls.
	try {
		$controls        = $widget->get_controls();
		$row['controls'] = empty( $controls ) ? 'FAIL' : count( $controls );
		if ( empty( $controls ) ) {
			$failures[] = "$name: no controls were built.";
		}
		$widget->get_config(); // The data the editor panel receives.
	} catch ( Throwable $e ) {
		$row['controls'] = 'FAIL';
		$report( "$name controls", $e );
	}

	// Editor live preview template (the JavaScript template the editor prints).
	try {
		ob_start();
		$widget->print_template();
		ob_end_clean();
		$row['editor'] = 'ok';
	} catch ( Throwable $e ) {
		while ( ob_get_level() > $base_ob ) {
			ob_end_clean();
		}
		$row['editor'] = 'FAIL';
		$report( "$name editor template", $e );
	}

	// Front end render with default settings.
	try {
		$element = $elementor->elements_manager->create_element_instance(
			[
				'id'         => 'sm' . substr( hash( 'sha256', $name ), 0, 6 ),
				'elType'     => 'widget',
				'widgetType' => $name,
				'settings'   => $sample_settings( $widget ),
				'elements'   => [],
			]
		);
		ob_start();
		$element->print_element();
		$html = ob_get_clean();
		// Five widgets style the .elementor-widget-container wrapper that Elementor prints around a widget. If a
		// newer Elementor stops printing it (for example with optimised markup), their CSS stops applying.
		if ( in_array( $name, [ 'ddl-hero-centered', 'ddl-hero-slider', 'ddl-image-card', 'ddl-mobile-topbar', 'ddl-mobile-menu' ], true )
			&& false === strpos( $html, 'elementor-widget-container' ) ) {
			$failures[] = "$name: Elementor no longer prints .elementor-widget-container around it, and this widget's CSS targets that wrapper.";
		}
		if ( '' === trim( wp_strip_all_tags( $html, true ) ) && false === strpos( $html, '<img' ) && false === strpos( $html, '<svg' ) ) {
			$warnings[]    = "$name: rendered no visible content even with sample content.";
			$row['render'] = 'empty';
		} else {
			$row['render'] = 'ok';
		}
	} catch ( Throwable $e ) {
		while ( ob_get_level() > $base_ob ) {
			ob_end_clean();
		}
		$row['render'] = 'FAIL';
		$report( "$name render", $e );
	}

	$rows[ $name ] = $row;
}

// ---------------------------------------------------------------------------------------------------
// 4. A published page holding every widget loads over HTTP (needs `wp server` running at home_url()).
//    This also runs the page level hooks: the hero body class, the header offset, the FAQ restyle filter.
// ---------------------------------------------------------------------------------------------------
$elements = [];
foreach ( array_keys( $expected ) as $name ) {
	$elements[] = [
		'id'       => 'c' . substr( hash( 'sha256', $name ), 0, 6 ),
		'elType'   => 'container',
		'settings' => [],
		'elements' => [
			[
				'id'         => 'w' . substr( hash( 'sha256', $name ), 0, 6 ),
				'elType'     => 'widget',
				'widgetType' => $name,
				'settings'   => $sample_settings( $types[ $name ] ),
				'elements'   => [],
			],
		],
	];
}
$page_id = wp_insert_post(
	[
		'post_type'   => 'page',
		'post_status' => 'publish',
		'post_title'  => 'DDL smoke test',
	]
);
update_post_meta( $page_id, '_elementor_edit_mode', 'builder' );
update_post_meta( $page_id, '_elementor_template_type', 'wp-page' );
update_post_meta( $page_id, '_elementor_version', ELEMENTOR_VERSION );
update_post_meta( $page_id, '_elementor_data', wp_slash( wp_json_encode( $elements ) ) );

$page = 'skipped';
$url  = add_query_arg( 'p', $page_id, home_url( '/' ) );
if ( getenv( 'DDL_SMOKE_SKIP_HTTP' ) ) {
	$warnings[] = 'HTTP page check skipped (DDL_SMOKE_SKIP_HTTP is set).';
} else {
	$response = wp_remote_get( $url, [ 'timeout' => 60, 'redirection' => 3 ] );
	if ( is_wp_error( $response ) ) {
		$failures[] = 'Page request failed: ' . $response->get_error_message();
		$page       = 'FAIL';
	} else {
		$code = wp_remote_retrieve_response_code( $response );
		$body = wp_remote_retrieve_body( $response );
		$page = "HTTP $code";
		if ( 200 !== $code ) {
			$failures[] = "Page returned HTTP $code instead of 200.";
		}
		if ( preg_match( '/(Fatal error|Parse error|Uncaught|There has been a critical error)/i', $body ) ) {
			$failures[] = 'Page output contains a PHP fatal error message.';
		}
		$missing = [];
		foreach ( array_keys( $expected ) as $name ) {
			if ( false === strpos( $body, 'data-widget_type="' . $name . '.default"' ) ) {
				$missing[] = $name;
			}
		}
		if ( $missing ) {
			$failures[] = 'Widgets missing from the rendered page: ' . implode( ', ', $missing );
		}
		if ( false === strpos( $body, 'ddl-header-offset' ) ) {
			$warnings[] = 'The inline header offset style (ddl-header-offset) was not on the page.';
		}
	}
}
wp_delete_post( $page_id, true );

// DDL icons: the import puts every bundled icon in the media library once, and Elementor draws an imported icon
// inline with its own colours (navy outline, Sunshine fill), not as a one colour shape.
if ( ! class_exists( 'DDL_Icons' ) ) {
	$failures[] = 'DDL_Icons is not loaded.';
} else {
	try {
		$icon_names = DDL_Icons::names();
		$first      = DDL_Icons::import();
		$second     = DDL_Icons::import();
		if ( count( $icon_names ) < 90 ) {
			$failures[] = 'DDL icons: only ' . count( $icon_names ) . ' bundled SVG files found.';
		}
		if ( $first['failed'] || $first['added'] + $first['updated'] + $first['unchanged'] !== count( $icon_names ) ) {
			$failures[] = 'DDL icons: first import ' . wp_json_encode( $first );
		}
		if ( $second['added'] || $second['updated'] || $second['failed'] || $second['unchanged'] !== count( $icon_names ) ) {
			$failures[] = 'DDL icons: a second import changed something (it should only skip): ' . wp_json_encode( $second );
		}
		$value = DDL_Icons::elementor_value( 'home' );
		if ( empty( $value['value']['id'] ) || 'svg' !== ( $value['library'] ?? '' ) ) {
			$failures[] = 'DDL icons: no Elementor value for "home": ' . wp_json_encode( $value );
		} else {
			ob_start();
			\Elementor\Icons_Manager::render_icon( $value, [ 'aria-hidden' => 'true' ] );
			$svg = ob_get_clean();
			if ( false === stripos( $svg, '<svg' ) || false === stripos( $svg, '#FCB615' ) || false === stripos( $svg, '#042F46' ) ) {
				$failures[] = 'DDL icons: Elementor did not draw "home" inline with its DDL colours: ' . substr( wp_strip_all_tags( $svg ), 0, 120 ) . ' (' . strlen( $svg ) . ' bytes)';
			}
		}
		echo 'DDL icons: ' . count( $icon_names ) . ' bundled, first import ' . wp_json_encode( $first ) . "\n";
	} catch ( Throwable $e ) {
		$report( 'DDL icons', $e );
	}
}

// ---------------------------------------------------------------------------------------------------
// 5. Report
// ---------------------------------------------------------------------------------------------------
restore_error_handler();

$failures = array_values( array_unique( $failures ) );
$warnings = array_values( array_unique( $warnings ) );

printf( "%-26s %-11s %-9s %-8s %s\n", 'Widget', 'Registered', 'Controls', 'Editor', 'Render' );
foreach ( $rows as $name => $r ) {
	printf( "%-26s %-11s %-9s %-8s %s\n", $name, $r['registered'], $r['controls'], $r['editor'], $r['render'] );
}
echo "Page with all widgets: $page\n";
foreach ( $warnings as $w ) {
	echo "::warning::$w\n";
}
foreach ( $failures as $f ) {
	echo "::error::$f\n";
}
printf( "\n%d widgets checked, %d failure(s), %d warning(s)\n", count( $expected ), count( $failures ), count( $warnings ) );

$summary = getenv( 'GITHUB_STEP_SUMMARY' );
if ( $summary ) {
	$md  = "### Smoke test: $env\n\n";
	$md .= ( $failures ? '**FAILED**' : '**Passed**' ) . ' - ' . count( $expected ) . " widgets, page with all widgets: $page\n\n";
	if ( $failures ) {
		$md .= "**Failures**\n\n- " . implode( "\n- ", $failures ) . "\n\n";
	}
	if ( $warnings ) {
		$md .= "**Warnings**\n\n- " . implode( "\n- ", $warnings ) . "\n\n";
	}
	$md .= "| Widget | Registered | Controls | Editor template | Render |\n|---|---|---|---|---|\n";
	foreach ( $rows as $name => $r ) {
		$md .= "| $name | {$r['registered']} | {$r['controls']} | {$r['editor']} | {$r['render']} |\n";
	}
	file_put_contents( $summary, $md . "\n", FILE_APPEND );
}

WP_CLI::halt( $failures ? 1 : 0 );
