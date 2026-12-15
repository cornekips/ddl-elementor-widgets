<?php
/**
 * DDL Widgets self updater.
 *
 * Checks the latest GitHub release of the plugin repository and plugs it into
 * the normal WordPress plugin update screen. No third party code.
 *
 * How it works:
 * 1. WordPress builds its list of plugin updates (the "update_plugins" site
 *    transient). We ask the GitHub Releases API for the latest release and, if
 *    its tag is newer than the installed version, add it to that list.
 * 2. WordPress then shows "There is a new version available" on the Plugins page.
 * 3. When you click "Update now", we download the release zip ourselves (with the
 *    token for a private repo) and hand the file to WordPress to install.
 *
 * Private repositories: define DDL_WIDGETS_GITHUB_TOKEN in wp-config.php with a
 * fine grained token that has read only access to this repository's Contents.
 * The token is only ever sent to api.github.com.
 *
 * @package DDL_Widgets
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class DDL_Widgets_Updater {

	const API_BASE    = 'https://api.github.com/repos/';
	const CACHE_KEY   = 'ddl_widgets_latest_release';
	const CACHE_TTL   = 1 * HOUR_IN_SECONDS;   // How long a successful check is remembered.
	const ERROR_TTL   = 30 * MINUTE_IN_SECONDS; // Back off after a failed check.
	const ASSET_NAME  = 'ddl-elementor-widgets.zip';
	const CHECK_QUERY = 'ddl-widgets-check-update';

	/** @var string Full path to the main plugin file. */
	private $file;

	/** @var string Plugin basename, e.g. ddl-elementor-widgets/ddl-elementor-widgets.php */
	private $basename;

	/** @var string Plugin folder name, used as the slug. */
	private $slug;

	/** @var string owner/repo on GitHub. */
	private $repo;

	/** @var string Installed version. */
	private $version;

	/**
	 * @param string $file    Full path to the main plugin file (__FILE__).
	 * @param string $repo    GitHub repository as owner/repo.
	 * @param string $version Installed plugin version.
	 */
	public function __construct( $file, $repo, $version ) {
		$this->file     = $file;
		$this->basename = plugin_basename( $file );
		$this->slug     = dirname( $this->basename );
		$this->repo     = $repo;
		$this->version  = $version;

		add_filter( 'pre_set_site_transient_update_plugins', array( $this, 'inject_update' ) );
		add_filter( 'plugins_api', array( $this, 'plugin_info' ), 20, 3 );
		add_filter( 'upgrader_pre_download', array( $this, 'download_package' ), 10, 4 );
		add_action( 'upgrader_process_complete', array( $this, 'clear_cache_after_update' ), 10, 2 );
		add_filter( 'plugin_action_links_' . $this->basename, array( $this, 'action_links' ) );
		add_action( 'admin_init', array( $this, 'handle_manual_check' ) );
	}

	/* ------------------------------------------------------------------ */
	/* GitHub                                                              */
	/* ------------------------------------------------------------------ */

	/**
	 * Headers for GitHub API requests. Adds the token when one is configured.
	 *
	 * @param string $accept Accept header value.
	 * @return array
	 */
	private function headers( $accept = 'application/vnd.github+json' ) {
		$headers = array(
			'Accept'               => $accept,
			'User-Agent'           => 'DDL-Widgets-Updater/' . $this->version,
			'X-GitHub-Api-Version' => '2022-11-28',
		);
		if ( defined( 'DDL_WIDGETS_GITHUB_TOKEN' ) && DDL_WIDGETS_GITHUB_TOKEN ) {
			$headers['Authorization'] = 'Bearer ' . DDL_WIDGETS_GITHUB_TOKEN;
		}
		return $headers;
	}

	/**
	 * Latest published release (drafts and pre releases are ignored by GitHub's
	 * /releases/latest endpoint). Cached so WordPress does not call GitHub on
	 * every admin page load.
	 *
	 * @param bool $force Skip the cache.
	 * @return array|null { version, tag, package, notes, published, html_url } or null.
	 */
	public function get_latest_release( $force = false ) {
		if ( ! $force ) {
			$cached = get_site_transient( self::CACHE_KEY );
			if ( is_array( $cached ) ) {
				return empty( $cached['version'] ) ? null : $cached;
			}
		}

		$response = wp_remote_get(
			self::API_BASE . $this->repo . '/releases/latest',
			array(
				'headers' => $this->headers(),
				'timeout' => 15,
			)
		);

		$code = wp_remote_retrieve_response_code( $response );
		if ( is_wp_error( $response ) || 200 !== (int) $code ) {
			// Remember the failure briefly so a GitHub outage or bad token
			// does not slow down every admin page.
			set_site_transient( self::CACHE_KEY, array( 'version' => '' ), self::ERROR_TTL );
			return null;
		}

		$data = json_decode( wp_remote_retrieve_body( $response ), true );
		if ( ! is_array( $data ) || empty( $data['tag_name'] ) ) {
			set_site_transient( self::CACHE_KEY, array( 'version' => '' ), self::ERROR_TTL );
			return null;
		}

		// Tags look like v1.1.9 or 1.1.9.
		$version = ltrim( (string) $data['tag_name'], 'vV' );
		if ( ! preg_match( '/^\d+(\.\d+)*$/', $version ) ) {
			set_site_transient( self::CACHE_KEY, array( 'version' => '' ), self::ERROR_TTL );
			return null;
		}

		// Find the zip that the release workflow attached.
		$package = '';
		if ( ! empty( $data['assets'] ) && is_array( $data['assets'] ) ) {
			foreach ( $data['assets'] as $asset ) {
				if ( isset( $asset['name'], $asset['url'] ) && self::ASSET_NAME === $asset['name'] ) {
					// API url of the asset; we download it in download_package().
					$package = $asset['url'];
					break;
				}
			}
		}

		$release = array(
			'version'   => $version,
			'tag'       => (string) $data['tag_name'],
			'package'   => $package,
			'notes'     => isset( $data['body'] ) ? (string) $data['body'] : '',
			'published' => isset( $data['published_at'] ) ? (string) $data['published_at'] : '',
			'html_url'  => isset( $data['html_url'] ) ? (string) $data['html_url'] : '',
		);

		set_site_transient( self::CACHE_KEY, $release, self::CACHE_TTL );
		return $release;
	}

	/* ------------------------------------------------------------------ */
	/* WordPress update screen                                             */
	/* ------------------------------------------------------------------ */

	/**
	 * Adds our plugin to WordPress's list of available updates.
	 *
	 * @param object $transient update_plugins transient.
	 * @return object
	 */
	public function inject_update( $transient ) {
		if ( ! is_object( $transient ) ) {
			return $transient;
		}

		$release = $this->get_latest_release();
		if ( ! $release || empty( $release['package'] ) ) {
			return $transient;
		}

		$item = (object) array(
			'id'          => 'github.com/' . $this->repo,
			'slug'        => $this->slug,
			'plugin'      => $this->basename,
			'new_version' => $release['version'],
			'url'         => 'https://github.com/' . $this->repo,
			'package'     => $release['package'],
			'icons'       => array(),
			'banners'     => array(),
			'tested'      => '',
			'requires'    => '',
		);

		if ( version_compare( $release['version'], $this->version, '>' ) ) {
			if ( ! isset( $transient->response ) || ! is_array( $transient->response ) ) {
				$transient->response = array();
			}
			$transient->response[ $this->basename ] = $item;
		} else {
			// Listing the plugin as "no update" lets WordPress show the
			// auto updates toggle for it.
			if ( ! isset( $transient->no_update ) || ! is_array( $transient->no_update ) ) {
				$transient->no_update = array();
			}
			$transient->no_update[ $this->basename ] = $item;
		}

		return $transient;
	}

	/**
	 * Content of the "View version details" popup.
	 *
	 * @param false|object|array $result Default result.
	 * @param string             $action plugins_api action.
	 * @param object             $args   Request arguments.
	 * @return false|object|array
	 */
	public function plugin_info( $result, $action, $args ) {
		if ( 'plugin_information' !== $action || empty( $args->slug ) || $this->slug !== $args->slug ) {
			return $result;
		}

		$release = $this->get_latest_release();
		$notes   = $release && '' !== $release['notes']
			? wpautop( esc_html( $release['notes'] ) )
			: '<p>' . esc_html__( 'No release notes.', 'ddl-widgets' ) . '</p>';

		return (object) array(
			'name'          => 'DDL Elementor Widgets',
			'slug'          => $this->slug,
			'version'       => $release ? $release['version'] : $this->version,
			'author'        => 'Diversity Dreams',
			'homepage'      => 'https://ddl.com.au',
			'last_updated'  => $release ? $release['published'] : '',
			'download_link' => $release ? $release['package'] : '',
			'sections'      => array(
				'changelog' => $notes,
			),
		);
	}

	/**
	 * Downloads the release zip.
	 *
	 * GitHub serves release files from the API url with
	 * "Accept: application/octet-stream". For a private repo that request needs
	 * the token, then GitHub redirects to a short lived signed link. We follow
	 * that redirect WITHOUT the token so it never leaves api.github.com.
	 *
	 * @param bool|string|WP_Error $reply    Default false (let WordPress download).
	 * @param string               $package  Package url.
	 * @param WP_Upgrader          $upgrader Upgrader instance.
	 * @param array                $extra    Extra data.
	 * @return bool|string|WP_Error Path to the downloaded file, an error, or $reply.
	 */
	public function download_package( $reply, $package, $upgrader = null, $extra = array() ) {
		$ours = self::API_BASE . $this->repo . '/releases/assets/';
		if ( false !== $reply || ! is_string( $package ) || 0 !== strpos( $package, $ours ) ) {
			return $reply; // Not our package; leave it to WordPress.
		}

		if ( ! function_exists( 'download_url' ) ) {
			require_once ABSPATH . 'wp-admin/includes/file.php';
		}

		$response = wp_remote_get(
			$package,
			array(
				'headers'     => $this->headers( 'application/octet-stream' ),
				'redirection' => 0,
				'timeout'     => 60,
			)
		);
		if ( is_wp_error( $response ) ) {
			return $response;
		}

		$code = (int) wp_remote_retrieve_response_code( $response );

		// Normal case: GitHub redirects to a signed download link.
		$location = wp_remote_retrieve_header( $response, 'location' );
		if ( $code >= 300 && $code < 400 && $location ) {
			return download_url( $location, 300 );
		}

		// Some setups return the file straight away.
		if ( 200 === $code ) {
			$tmp = wp_tempnam( self::ASSET_NAME );
			if ( ! $tmp || false === file_put_contents( $tmp, wp_remote_retrieve_body( $response ) ) ) {
				return new WP_Error( 'ddl_widgets_download', __( 'Could not save the DDL Widgets update file.', 'ddl-widgets' ) );
			}
			return $tmp;
		}

		return new WP_Error(
			'ddl_widgets_download',
			sprintf(
				/* translators: %d: HTTP status code */
				__( 'Could not download the DDL Widgets update from GitHub (HTTP %d). Check DDL_WIDGETS_GITHUB_TOKEN in wp-config.php.', 'ddl-widgets' ),
				$code
			)
		);
	}

	/**
	 * Forget the cached release after this plugin is updated.
	 *
	 * @param WP_Upgrader $upgrader Upgrader instance.
	 * @param array       $options  Details of the update.
	 */
	public function clear_cache_after_update( $upgrader, $options ) {
		if ( isset( $options['type'], $options['plugins'] ) && 'plugin' === $options['type']
			&& is_array( $options['plugins'] ) && in_array( $this->basename, $options['plugins'], true ) ) {
			delete_site_transient( self::CACHE_KEY );
		}
	}

	/* ------------------------------------------------------------------ */
	/* "Check for updates" link on the Plugins page                        */
	/* ------------------------------------------------------------------ */

	/**
	 * @param array $links Existing action links.
	 * @return array
	 */
	public function action_links( $links ) {
		if ( current_user_can( 'update_plugins' ) ) {
			$url     = wp_nonce_url( add_query_arg( self::CHECK_QUERY, '1', self_admin_url( 'plugins.php' ) ), self::CHECK_QUERY );
			$links[] = '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Check for updates', 'ddl-widgets' ) . '</a>';
		}
		return $links;
	}

	/**
	 * Clears both caches and asks WordPress to check again straight away.
	 */
	public function handle_manual_check() {
		if ( empty( $_GET[ self::CHECK_QUERY ] ) ) {
			return;
		}
		if ( ! current_user_can( 'update_plugins' ) ) {
			return;
		}
		check_admin_referer( self::CHECK_QUERY );

		delete_site_transient( self::CACHE_KEY );
		delete_site_transient( 'update_plugins' );
		wp_update_plugins();

		wp_safe_redirect( self_admin_url( 'plugins.php' ) );
		exit;
	}
}
