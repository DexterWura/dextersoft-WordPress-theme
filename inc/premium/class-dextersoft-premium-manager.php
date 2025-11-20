<?php
/**
 * DexterSoft Premium Addon Manager
 *
 * Manages premium addons installation, activation, and updates
 *
 * @package     DexterSoft
 * @since       1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * DexterSoft_Premium_Manager
 */
class DexterSoft_Premium_Manager {

	/**
	 * Instance
	 *
	 * @var object
	 */
	private static $instance;

	/**
	 * API instance
	 *
	 * @var object
	 */
	private $api;

	/**
	 * Licensing instance
	 *
	 * @var object
	 */
	private $licensing;

	/**
	 * Get instance
	 *
	 * @return object
	 */
	public static function get_instance() {
		if ( ! isset( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor
	 */
	public function __construct() {
		$this->api       = DexterSoft_API::get_instance();
		$this->licensing = DexterSoft_Licensing::get_instance();

		add_action( 'wp_ajax_dextersoft_install_addon', array( $this, 'ajax_install_addon' ) );
		add_action( 'wp_ajax_dextersoft_activate_addon', array( $this, 'ajax_activate_addon' ) );
		add_action( 'wp_ajax_dextersoft_deactivate_addon', array( $this, 'ajax_deactivate_addon' ) );
		add_action( 'wp_ajax_dextersoft_update_addon', array( $this, 'ajax_update_addon' ) );
	}

	/**
	 * Get installed premium addons
	 *
	 * @return array
	 */
	public function get_installed_addons() {
		$addons_dir = DEXTERSOFT_ADDONS_DIR;
		$addons     = array();

		if ( ! is_dir( $addons_dir ) ) {
			return $addons;
		}

		$files = glob( $addons_dir . '*/class-dextersoft-addon-*.php' );

		foreach ( $files as $file ) {
			$addon_slug = basename( dirname( $file ) );
			$addon_data = $this->get_addon_data( $addon_slug );
			if ( $addon_data ) {
				$addons[ $addon_slug ] = $addon_data;
			}
		}

		return $addons;
	}

	/**
	 * Get addon data
	 *
	 * @param string $addon_slug Addon slug.
	 * @return array|false
	 */
	public function get_addon_data( $addon_slug ) {
		$addon_file = DEXTERSOFT_ADDONS_DIR . $addon_slug . '/class-dextersoft-addon-' . $addon_slug . '.php';

		if ( ! file_exists( $addon_file ) ) {
			return false;
		}

		$default_headers = array(
			'Name'        => 'Addon Name',
			'Version'     => 'Version',
			'Description' => 'Description',
			'Author'      => 'Author',
			'Requires'    => 'Requires',
		);

		$addon_data = get_file_data( $addon_file, $default_headers );

		$addon_data['slug']     = $addon_slug;
		$addon_data['file']     = $addon_file;
		$addon_data['licensed'] = $this->licensing->is_licensed( $addon_slug );
		$addon_data['active']   = $this->is_addon_active( $addon_slug );

		return $addon_data;
	}

	/**
	 * Check if addon is active
	 *
	 * @param string $addon_slug Addon slug.
	 * @return bool
	 */
	public function is_addon_active( $addon_slug ) {
		$active_addons = get_option( 'dextersoft_active_addons', array() );
		return in_array( $addon_slug, $active_addons, true );
	}

	/**
	 * Activate addon
	 *
	 * @param string $addon_slug Addon slug.
	 * @return bool|WP_Error
	 */
	public function activate_addon( $addon_slug ) {
		// Check if licensed.
		if ( ! $this->licensing->is_licensed( $addon_slug ) ) {
			return new WP_Error( 'not_licensed', __( 'Addon is not licensed.', 'dextersoft' ) );
		}

		$addon_file = DEXTERSOFT_ADDONS_DIR . $addon_slug . '/class-dextersoft-addon-' . $addon_slug . '.php';

		if ( ! file_exists( $addon_file ) ) {
			return new WP_Error( 'file_not_found', __( 'Addon file not found.', 'dextersoft' ) );
		}

		// Include the addon file.
		require_once $addon_file;

		// Get active addons.
		$active_addons = get_option( 'dextersoft_active_addons', array() );

		if ( ! in_array( $addon_slug, $active_addons, true ) ) {
			$active_addons[] = $addon_slug;
			update_option( 'dextersoft_active_addons', $active_addons );
		}

		// Initialize addon if class exists.
		$class_name = 'DexterSoft_Addon_' . str_replace( '-', '_', ucwords( $addon_slug, '-' ) );
		if ( class_exists( $class_name ) ) {
			$addon_instance = new $class_name();
			if ( method_exists( $addon_instance, 'init' ) ) {
				$addon_instance->init();
			}
		}

		return true;
	}

	/**
	 * Deactivate addon
	 *
	 * @param string $addon_slug Addon slug.
	 * @return bool
	 */
	public function deactivate_addon( $addon_slug ) {
		$active_addons = get_option( 'dextersoft_active_addons', array() );
		$key           = array_search( $addon_slug, $active_addons, true );

		if ( false !== $key ) {
			unset( $active_addons[ $key ] );
			update_option( 'dextersoft_active_addons', array_values( $active_addons ) );
			return true;
		}

		return false;
	}

	/**
	 * Install addon from download URL
	 *
	 * @param string $addon_slug Addon slug.
	 * @param string $download_url Download URL.
	 * @return bool|WP_Error
	 */
	public function install_addon( $addon_slug, $download_url ) {
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
		require_once ABSPATH . 'wp-admin/includes/class-plugin-upgrader.php';

		// Create addons directory if it doesn't exist.
		if ( ! is_dir( DEXTERSOFT_ADDONS_DIR ) ) {
			wp_mkdir_p( DEXTERSOFT_ADDONS_DIR );
		}

		$upgrader = new WP_Upgrader( new WP_Ajax_Upgrader_Skin() );

		// Download package.
		$package = $upgrader->download_package( $download_url );

		if ( is_wp_error( $package ) ) {
			return $package;
		}

		// Unpack package.
		$working_dir = $upgrader->unpack_package( $package, true );

		if ( is_wp_error( $working_dir ) ) {
			return $working_dir;
		}

		// Install package.
		$result = $upgrader->install_package(
			array(
				'source'                      => $working_dir,
				'destination'                 => DEXTERSOFT_ADDONS_DIR,
				'clear_destination'           => false,
				'clear_working'               => true,
				'hook_extra'                  => array(),
				'abort_if_destination_exists' => false,
			)
		);

		if ( is_wp_error( $result ) ) {
			return $result;
		}

		return true;
	}

	/**
	 * AJAX: Install addon
	 */
	public function ajax_install_addon() {
		check_ajax_referer( 'dextersoft_admin_nonce', 'nonce' );

		if ( ! current_user_can( 'install_themes' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'dextersoft' ) ) );
		}

		$addon_slug = isset( $_POST['addon_slug'] ) ? sanitize_text_field( wp_unslash( $_POST['addon_slug'] ) ) : '';

		if ( empty( $addon_slug ) ) {
			wp_send_json_error( array( 'message' => __( 'Addon slug is required.', 'dextersoft' ) ) );
		}

		// Check license.
		if ( ! $this->licensing->is_licensed( $addon_slug ) ) {
			wp_send_json_error( array( 'message' => __( 'Addon is not licensed. Please activate your license first.', 'dextersoft' ) ) );
		}

		$license = $this->licensing->get_license( $addon_slug );
		$download_url = $this->api->get_download_url( $addon_slug, $license['license_key'] );

		if ( is_wp_error( $download_url ) ) {
			wp_send_json_error( array( 'message' => $download_url->get_error_message() ) );
		}

		$result = $this->install_addon( $addon_slug, $download_url );

		if ( is_wp_error( $result ) ) {
			wp_send_json_error( array( 'message' => $result->get_error_message() ) );
		}

		wp_send_json_success( array( 'message' => __( 'Addon installed successfully.', 'dextersoft' ) ) );
	}

	/**
	 * AJAX: Activate addon
	 */
	public function ajax_activate_addon() {
		check_ajax_referer( 'dextersoft_admin_nonce', 'nonce' );

		if ( ! current_user_can( 'activate_plugins' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'dextersoft' ) ) );
		}

		$addon_slug = isset( $_POST['addon_slug'] ) ? sanitize_text_field( wp_unslash( $_POST['addon_slug'] ) ) : '';

		if ( empty( $addon_slug ) ) {
			wp_send_json_error( array( 'message' => __( 'Addon slug is required.', 'dextersoft' ) ) );
		}

		$result = $this->activate_addon( $addon_slug );

		if ( is_wp_error( $result ) ) {
			wp_send_json_error( array( 'message' => $result->get_error_message() ) );
		}

		wp_send_json_success( array( 'message' => __( 'Addon activated successfully.', 'dextersoft' ) ) );
	}

	/**
	 * AJAX: Deactivate addon
	 */
	public function ajax_deactivate_addon() {
		check_ajax_referer( 'dextersoft_admin_nonce', 'nonce' );

		if ( ! current_user_can( 'activate_plugins' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'dextersoft' ) ) );
		}

		$addon_slug = isset( $_POST['addon_slug'] ) ? sanitize_text_field( wp_unslash( $_POST['addon_slug'] ) ) : '';

		if ( empty( $addon_slug ) ) {
			wp_send_json_error( array( 'message' => __( 'Addon slug is required.', 'dextersoft' ) ) );
		}

		$this->deactivate_addon( $addon_slug );
		wp_send_json_success( array( 'message' => __( 'Addon deactivated successfully.', 'dextersoft' ) ) );
	}

	/**
	 * AJAX: Update addon
	 */
	public function ajax_update_addon() {
		check_ajax_referer( 'dextersoft_admin_nonce', 'nonce' );

		if ( ! current_user_can( 'update_themes' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'dextersoft' ) ) );
		}

		$addon_slug = isset( $_POST['addon_slug'] ) ? sanitize_text_field( wp_unslash( $_POST['addon_slug'] ) ) : '';

		if ( empty( $addon_slug ) ) {
			wp_send_json_error( array( 'message' => __( 'Addon slug is required.', 'dextersoft' ) ) );
		}

		// Check license.
		if ( ! $this->licensing->is_licensed( $addon_slug ) ) {
			wp_send_json_error( array( 'message' => __( 'Addon is not licensed.', 'dextersoft' ) ) );
		}

		$license = $this->licensing->get_license( $addon_slug );
		$download_url = $this->api->get_download_url( $addon_slug, $license['license_key'] );

		if ( is_wp_error( $download_url ) ) {
			wp_send_json_error( array( 'message' => $download_url->get_error_message() ) );
		}

		// Deactivate first.
		$this->deactivate_addon( $addon_slug );

		// Remove old version.
		$addon_dir = DEXTERSOFT_ADDONS_DIR . $addon_slug;
		if ( is_dir( $addon_dir ) ) {
			$this->delete_directory( $addon_dir );
		}

		// Install new version.
		$result = $this->install_addon( $addon_slug, $download_url );

		if ( is_wp_error( $result ) ) {
			wp_send_json_error( array( 'message' => $result->get_error_message() ) );
		}

		wp_send_json_success( array( 'message' => __( 'Addon updated successfully.', 'dextersoft' ) ) );
	}

	/**
	 * Delete directory recursively
	 *
	 * @param string $dir Directory path.
	 * @return bool
	 */
	private function delete_directory( $dir ) {
		if ( ! is_dir( $dir ) ) {
			return false;
		}

		$files = array_diff( scandir( $dir ), array( '.', '..' ) );

		foreach ( $files as $file ) {
			$path = $dir . '/' . $file;
			if ( is_dir( $path ) ) {
				$this->delete_directory( $path );
			} else {
				unlink( $path );
			}
		}

		return rmdir( $dir );
	}

	/**
	 * Load active addons
	 */
	public function load_active_addons() {
		$active_addons = get_option( 'dextersoft_active_addons', array() );

		foreach ( $active_addons as $addon_slug ) {
			if ( ! $this->licensing->is_licensed( $addon_slug ) ) {
				continue;
			}

			$addon_file = DEXTERSOFT_ADDONS_DIR . $addon_slug . '/class-dextersoft-addon-' . $addon_slug . '.php';

			if ( file_exists( $addon_file ) ) {
				require_once $addon_file;

				$class_name = 'DexterSoft_Addon_' . str_replace( '-', '_', ucwords( str_replace( '-', ' ', $addon_slug ) ) );
				$class_name = str_replace( ' ', '_', $class_name );
				
				if ( class_exists( $class_name ) ) {
					$addon_instance = new $class_name();
					if ( method_exists( $addon_instance, 'init' ) ) {
						$addon_instance->init();
					}
				}
			}
		}
	}
}

