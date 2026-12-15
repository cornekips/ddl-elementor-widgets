<?php
/**
 * DDL icons: the 92 Diversity Dreams brand icons (multi colour SVG) shipped in assets/icons/.
 *
 * Elementor icon controls can show an uploaded SVG ("Upload SVG" in the icon picker), but only one that is in the
 * media library. This class adds a Tools → DDL icons page with one button that copies the bundled icons into the
 * media library, once. Each attachment is titled "DDL icon: <name>" and carries the post meta _ddl_icon = <name>,
 * so pages and the DDL Website Builder skill can find an icon by name. Running the import again adds any new icons
 * and refreshes files that changed in a plugin update; it never makes duplicates.
 *
 * The files are written straight into the uploads folder from the plugin, so SVG uploads do not need to be allowed
 * for users, and nothing a visitor or editor uploads goes through this path.
 *
 * @package DDL_Widgets
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DDL_Icons {

	const META      = '_ddl_icon';
	const META_HASH = '_ddl_icon_hash';
	const PAGE      = 'ddl-icons';
	const ACTION    = 'ddl_icons_import';

	public static function init() {
		add_action( 'admin_menu', [ __CLASS__, 'menu' ] );
		add_action( 'admin_post_' . self::ACTION, [ __CLASS__, 'handle_import' ] );
	}

	/** Folder that holds the bundled SVG files. */
	public static function dir() {
		return DDL_WIDGETS_PATH . 'assets/icons/';
	}

	/** Bundled icon names (file names without .svg), sorted. */
	public static function names() {
		$files = glob( self::dir() . '*.svg' );
		$names = [];
		foreach ( (array) $files as $file ) {
			$name = basename( $file, '.svg' );
			if ( preg_match( '/^[a-z0-9-]+$/', $name ) ) {
				$names[] = $name;
			}
		}
		sort( $names );
		return $names;
	}

	/** Attachment id of an imported icon, or 0. */
	public static function attachment_id( $name ) {
		$ids = get_posts( [
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => self::META, // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'     => $name,      // phpcs:ignore WordPress.DB.SlowDBQuery
			'no_found_rows'  => true,
		] );
		return $ids ? (int) $ids[0] : 0;
	}

	/**
	 * Elementor icon control value for an imported icon, ready to put in page data:
	 * [ 'value' => [ 'url' => ..., 'id' => ... ], 'library' => 'svg' ]. Empty array when the icon is not imported.
	 */
	public static function elementor_value( $name ) {
		$id = self::attachment_id( $name );
		if ( ! $id ) {
			return [];
		}
		return [ 'value' => [ 'url' => wp_get_attachment_url( $id ), 'id' => $id ], 'library' => 'svg' ];
	}

	/**
	 * Copy the bundled icons into the media library. New icons are added, changed files are refreshed in place
	 * (same attachment id, so pages that use them keep working), unchanged ones are left alone.
	 *
	 * @return array{added:int,updated:int,unchanged:int,failed:string[]}
	 */
	public static function import() {
		$result  = [ 'added' => 0, 'updated' => 0, 'unchanged' => 0, 'failed' => [] ];
		$uploads = wp_upload_dir();
		if ( ! empty( $uploads['error'] ) ) {
			$result['failed'][] = 'uploads folder: ' . $uploads['error'];
			return $result;
		}

		foreach ( self::names() as $name ) {
			$src  = self::dir() . $name . '.svg';
			$hash = md5_file( $src );
			$id   = self::attachment_id( $name );

			if ( $id ) {
				$path = get_attached_file( $id );
				if ( $path && file_exists( $path ) && get_post_meta( $id, self::META_HASH, true ) === $hash ) {
					$result['unchanged']++;
					continue;
				}
				if ( ! $path || ! copy( $src, $path ) ) {
					$result['failed'][] = $name;
					continue;
				}
				update_post_meta( $id, self::META_HASH, $hash );
				delete_post_meta( $id, '_elementor_inline_svg' ); // Elementor's cached copy of the old file.
				$result['updated']++;
				continue;
			}

			$file = wp_unique_filename( $uploads['path'], 'ddl-icon-' . $name . '.svg' );
			$dest = trailingslashit( $uploads['path'] ) . $file;
			if ( ! copy( $src, $dest ) ) {
				$result['failed'][] = $name;
				continue;
			}
			$id = wp_insert_attachment( [
				'post_title'     => 'DDL icon: ' . $name,
				'post_mime_type' => 'image/svg+xml',
				'post_status'    => 'inherit',
				'guid'           => trailingslashit( $uploads['url'] ) . $file,
			], $dest, 0, true );
			if ( is_wp_error( $id ) || ! $id ) {
				wp_delete_file( $dest );
				$result['failed'][] = $name;
				continue;
			}
			update_post_meta( $id, self::META, $name );
			update_post_meta( $id, self::META_HASH, $hash );
			update_post_meta( $id, '_wp_attachment_image_alt', '' ); // Decorative: widgets mark icons aria-hidden.
			wp_update_attachment_metadata( $id, [ 'width' => 512, 'height' => 512, 'file' => _wp_relative_upload_path( $dest ) ] );
			$result['added']++;
		}
		return $result;
	}

	public static function menu() {
		add_management_page( 'DDL icons', 'DDL icons', 'upload_files', self::PAGE, [ __CLASS__, 'page' ] );
	}

	public static function handle_import() {
		if ( ! current_user_can( 'upload_files' ) ) {
			wp_die( esc_html__( 'You are not allowed to add files to the media library.', 'ddl-widgets' ), 403 );
		}
		check_admin_referer( self::ACTION );
		$r = self::import();
		$args = [
			'page'      => self::PAGE,
			'added'     => $r['added'],
			'updated'   => $r['updated'],
			'unchanged' => $r['unchanged'],
			'failed'    => count( $r['failed'] ),
		];
		wp_safe_redirect( add_query_arg( $args, admin_url( 'tools.php' ) ) );
		exit;
	}

	public static function page() {
		if ( ! current_user_can( 'upload_files' ) ) {
			return;
		}
		$names    = self::names();
		$imported = 0;
		foreach ( $names as $name ) {
			if ( self::attachment_id( $name ) ) {
				$imported++;
			}
		}
		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- display only.
		$done = isset( $_GET['added'] );
		echo '<div class="wrap"><h1>DDL icons</h1>';
		if ( $done ) {
			printf(
				'<div class="notice notice-%s"><p>%d added, %d updated, %d already up to date%s.</p></div>',
				empty( $_GET['failed'] ) ? 'success' : 'warning',
				absint( $_GET['added'] ),
				absint( $_GET['updated'] ?? 0 ),
				absint( $_GET['unchanged'] ?? 0 ),
				empty( $_GET['failed'] ) ? '' : ', ' . absint( $_GET['failed'] ) . ' failed'
			);
		}
		// phpcs:enable
		printf(
			'<p>%d Diversity Dreams brand icons ship with the DDL widgets. %d of them are in the media library.</p>',
			count( $names ),
			(int) $imported
		);
		echo '<p>Importing adds them to the media library, so you can pick them in any widget icon: <strong>Icon library → Upload SVG → Media Library</strong>, then search "DDL icon". Running it again only adds new icons and refreshes changed ones.</p>';
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
		echo '<input type="hidden" name="action" value="' . esc_attr( self::ACTION ) . '">';
		wp_nonce_field( self::ACTION );
		submit_button( $imported === count( $names ) ? 'Check for changed icons' : 'Import DDL icons', 'primary', 'submit', false );
		echo '</form>';

		echo '<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(110px,1fr));gap:12px;margin-top:24px">';
		$base = plugins_url( 'assets/icons/', DDL_WIDGETS_FILE );
		foreach ( $names as $name ) {
			echo '<div style="background:#fff;border:1px solid #CFE8F5;border-radius:12px;padding:10px;text-align:center">';
			echo '<img src="' . esc_url( $base . $name . '.svg' ) . '" alt="" width="56" height="56" loading="lazy">';
			echo '<div style="font-size:11px;margin-top:6px;word-break:break-all">' . esc_html( $name ) . '</div></div>';
		}
		echo '</div></div>';
	}
}
