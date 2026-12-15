<?php
/**
 * DDL Elementor Global Colour Preview (part of the DDL Elementor Widgets plugin).
 * Description: Re-renders DDL widgets in the Elementor editor when a global colour is picked, so the preview updates straight away. Editor only. Ported from the GHCA plugin.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'elementor/editor/after_enqueue_scripts', function () {
	$js = <<<'JS'
(function () {
	function setup() {
		if ( ! window.$e || ! $e.modules || ! $e.modules.hookUI || ! $e.hooks ) { return false; }
		var commands = [ 'document/globals/enable', 'document/globals/settings', 'document/globals/disable', 'document/globals/unlink' ];
		commands.forEach( function ( command ) {
			class DdlGlobalRender extends $e.modules.hookUI.After {
				getCommand() { return command; }
				getId() { return 'ddl-global-render-' + command.replace( /\//g, '-' ); }
				getContainers( args ) { return args.containers || ( args.container ? [ args.container ] : [] ); }
				getConditions( args ) {
					return this.getContainers( args ).some( function ( c ) {
						return c && c.model && String( c.model.get( 'widgetType' ) || '' ).indexOf( 'ddl-' ) === 0;
					} );
				}
				apply( args ) {
					this.getContainers( args ).forEach( function ( c ) {
						if ( ! c ) { return; }
						setTimeout( function () {
							if ( c.model && c.model.renderRemoteServer ) { c.model.renderRemoteServer(); } else if ( c.render ) { c.render(); }
						}, 50 );
					} );
				}
			}
			$e.hooks.registerUIAfter( new DdlGlobalRender() );
		} );
		return true;
	}
	if ( ! setup() ) {
		jQuery( window ).on( 'elementor:init', function () { if ( ! setup() ) { setTimeout( setup, 1500 ); } } );
	}
})();
JS;
	wp_add_inline_script( 'elementor-editor', $js );
} );