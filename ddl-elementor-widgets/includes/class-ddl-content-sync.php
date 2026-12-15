<?php
/**
 * DDL Elementor Content Sync (part of the DDL Elementor Widgets plugin).
 * Description: When Elementor data is changed outside the Elementor editor (connector, scripts, imports), resave the page through Elementor at the end of the request so the plain text post content stays in step. Ported from the GHCA plugin.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

final class DDL_Elementor_Content_Sync {
	private static $queue = array();
	private static $elementor_saving = 0;

	public static function init() {
		add_action( 'added_post_meta', array( __CLASS__, 'meta_changed' ), 10, 3 );
		add_action( 'updated_post_meta', array( __CLASS__, 'meta_changed' ), 10, 3 );
		add_action( 'elementor/document/before_save', function () { self::$elementor_saving++; } );
		add_action( 'elementor/document/after_save', function () { self::$elementor_saving = max( 0, self::$elementor_saving - 1 ); } );
		add_action( 'shutdown', array( __CLASS__, 'flush' ), 1 );
	}

	public static function meta_changed( $meta_id, $post_id, $meta_key ) {
		if ( '_elementor_data' !== $meta_key || self::$elementor_saving > 0 ) return;
		if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) return;
		self::$queue[ (int) $post_id ] = true;
	}

	public static function flush() {
		if ( empty( self::$queue ) || ! did_action( 'elementor/loaded' ) ) return;
		$ids = array_keys( self::$queue );
		self::$queue = array();
		foreach ( $ids as $id ) {
			try {
				if ( 'builder' !== get_post_meta( $id, '_elementor_edit_mode', true ) ) continue;
				$doc = \Elementor\Plugin::$instance->documents->get( $id, false );
				if ( ! $doc ) continue;
				$elements = $doc->get_elements_data();
				if ( empty( $elements ) ) continue;
				$doc->save( array( 'elements' => $elements ) );
				clean_post_cache( $id );
			} catch ( \Throwable $e ) {
				error_log( 'DDL Elementor Content Sync failed for post ' . $id . ': ' . $e->getMessage() );
			}
		}
	}
}
DDL_Elementor_Content_Sync::init();