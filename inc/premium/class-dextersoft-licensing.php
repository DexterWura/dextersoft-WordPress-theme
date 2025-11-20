<?php
/**
 * DexterSoft Licensing Handler
 *
 * Handles license activation, deactivation, and validation
 *
 * @package     DexterSoft
 * @since       1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * DexterSoft_Licensing
 */
class DexterSoft_Licensing {

	/**
	 * Option name for storing licenses
	 *
	 * @var string
	 */
	private $option_name = 'dextersoft_licenses';

	/**
	 * Instance
	 *
	 * @var object
	 */
	private static $instance;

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
		add_action( 'wp_ajax_dextersoft_activate_license', array( $this, 'ajax_activate_license' ) );
		add_action( 'wp_ajax_dextersoft_deactivate_license', array( $this, 'ajax_deactivate_license' ) );
		add_action( 'wp_ajax_dextersoft_check_license', array( $this, 'ajax_check_license' ) );
	}

	/**
	 * Get all licenses
	 *
	 * @return array
	 */
	public function get_licenses() {
		return get_option( $this->option_name, array() );
	}

	/**
	 * Get license for specific addon
	 *
	 * @param string $addon_slug Addon slug.
	 * @return array|false
	 */
	public function get_license( $addon_slug ) {
		$licenses = $this->get_licenses();
		return isset( $licenses[ $addon_slug ] ) ? $licenses[ $addon_slug ] : false;
	}

	/**
	 * Check if addon is licensed
	 *
	 * @param string $addon_slug Addon slug.
	 * @return bool
	 */
	public function is_licensed( $addon_slug ) {
		$license = $this->get_license( $addon_slug );
		if ( ! $license ) {
			return false;
		}

		// Check if license is valid and not expired.
		if ( isset( $license['status'] ) && 'active' === $license['status'] ) {
			// Check expiration if set.
			if ( isset( $license['expires'] ) && 'lifetime' !== $license['expires'] ) {
				$expires = strtotime( $license['expires'] );
				if ( $expires < time() ) {
					return false;
				}
			}
			return true;
		}

		return false;
	}

	/**
	 * Save license
	 *
	 * @param string $addon_slug Addon slug.
	 * @param array  $license_data License data.
	 * @return bool
	 */
	public function save_license( $addon_slug, $license_data ) {
		$licenses                 = $this->get_licenses();
		$licenses[ $addon_slug ] = $license_data;
		return update_option( $this->option_name, $licenses );
	}

	/**
	 * Remove license
	 *
	 * @param string $addon_slug Addon slug.
	 * @return bool
	 */
	public function remove_license( $addon_slug ) {
		$licenses = $this->get_licenses();
		if ( isset( $licenses[ $addon_slug ] ) ) {
			unset( $licenses[ $addon_slug ] );
			return update_option( $this->option_name, $licenses );
		}
		return false;
	}

	/**
	 * AJAX: Activate license
	 */
	public function ajax_activate_license() {
		check_ajax_referer( 'dextersoft_admin_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'dextersoft' ) ) );
		}

		$license_key = isset( $_POST['license_key'] ) ? sanitize_text_field( wp_unslash( $_POST['license_key'] ) ) : '';
		$addon_slug  = isset( $_POST['addon_slug'] ) ? sanitize_text_field( wp_unslash( $_POST['addon_slug'] ) ) : '';

		if ( empty( $license_key ) ) {
			wp_send_json_error( array( 'message' => __( 'License key is required.', 'dextersoft' ) ) );
		}

		$api = DexterSoft_API::get_instance();
		$result = $api->activate_license( $license_key, $addon_slug );

		if ( is_wp_error( $result ) ) {
			wp_send_json_error( array( 'message' => $result->get_error_message() ) );
		}

		if ( isset( $result['success'] ) && $result['success'] ) {
			$license_data = array(
				'license_key' => $license_key,
				'status'      => 'active',
				'expires'     => isset( $result['expires'] ) ? $result['expires'] : 'lifetime',
				'activated_at' => current_time( 'mysql' ),
			);

			$this->save_license( $addon_slug, $license_data );
			wp_send_json_success( array( 'message' => __( 'License activated successfully.', 'dextersoft' ) ) );
		} else {
			$message = isset( $result['message'] ) ? $result['message'] : __( 'License activation failed.', 'dextersoft' );
			wp_send_json_error( array( 'message' => $message ) );
		}
	}

	/**
	 * AJAX: Deactivate license
	 */
	public function ajax_deactivate_license() {
		check_ajax_referer( 'dextersoft_admin_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'dextersoft' ) ) );
		}

		$addon_slug = isset( $_POST['addon_slug'] ) ? sanitize_text_field( wp_unslash( $_POST['addon_slug'] ) ) : '';
		$license    = $this->get_license( $addon_slug );

		if ( ! $license ) {
			wp_send_json_error( array( 'message' => __( 'No license found.', 'dextersoft' ) ) );
		}

		$api    = DexterSoft_API::get_instance();
		$result = $api->deactivate_license( $license['license_key'], $addon_slug );

		if ( is_wp_error( $result ) ) {
			wp_send_json_error( array( 'message' => $result->get_error_message() ) );
		}

		$this->remove_license( $addon_slug );
		wp_send_json_success( array( 'message' => __( 'License deactivated successfully.', 'dextersoft' ) ) );
	}

	/**
	 * AJAX: Check license status
	 */
	public function ajax_check_license() {
		check_ajax_referer( 'dextersoft_admin_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'dextersoft' ) ) );
		}

		$addon_slug = isset( $_POST['addon_slug'] ) ? sanitize_text_field( wp_unslash( $_POST['addon_slug'] ) ) : '';
		$license    = $this->get_license( $addon_slug );

		if ( ! $license ) {
			wp_send_json_error( array( 'message' => __( 'No license found.', 'dextersoft' ) ) );
		}

		$api    = DexterSoft_API::get_instance();
		$result = $api->verify_license( $license['license_key'], $addon_slug );

		if ( is_wp_error( $result ) ) {
			wp_send_json_error( array( 'message' => $result->get_error_message() ) );
		}

		if ( isset( $result['status'] ) ) {
			$license['status']  = $result['status'];
			$license['expires'] = isset( $result['expires'] ) ? $result['expires'] : $license['expires'];
			$this->save_license( $addon_slug, $license );
		}

		wp_send_json_success( $license );
	}
}

