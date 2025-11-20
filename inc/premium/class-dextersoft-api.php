<?php
/**
 * DexterSoft API Handler
 *
 * Handles communication with dextersoft.com API
 *
 * @package     DexterSoft
 * @since       1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * DexterSoft_API
 */
class DexterSoft_API {

	/**
	 * API Base URL
	 *
	 * @var string
	 */
	private $api_url;

	/**
	 * Store URL
	 *
	 * @var string
	 */
	private $store_url;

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
		$this->api_url   = DEXTERSOFT_API_URL;
		$this->store_url = DEXTERSOFT_STORE_URL;
	}

	/**
	 * Get available premium addons
	 *
	 * @return array|WP_Error
	 */
	public function get_addons() {
		$transient_key = 'dextersoft_addons_list';
		$addons        = get_transient( $transient_key );

		if ( false === $addons ) {
			$response = wp_remote_get(
				$this->api_url . '/addons',
				array(
					'timeout' => 15,
					'headers' => array(
						'Content-Type' => 'application/json',
					),
				)
			);

			if ( is_wp_error( $response ) ) {
				return $response;
			}

			$body = wp_remote_retrieve_body( $response );
			$data = json_decode( $body, true );

			if ( isset( $data['addons'] ) ) {
				$addons = $data['addons'];
				set_transient( $transient_key, $addons, HOUR_IN_SECONDS * 6 );
			} else {
				$addons = array();
			}
		}

		return $addons;
	}

	/**
	 * Verify license key
	 *
	 * @param string $license_key License key.
	 * @param string $addon_slug Addon slug.
	 * @return array|WP_Error
	 */
	public function verify_license( $license_key, $addon_slug = '' ) {
		$response = wp_remote_post(
			$this->api_url . '/license/verify',
			array(
				'timeout' => 15,
				'headers' => array(
					'Content-Type' => 'application/json',
				),
				'body'    => wp_json_encode(
					array(
						'license_key' => sanitize_text_field( $license_key ),
						'site_url'    => home_url(),
						'addon_slug'  => sanitize_text_field( $addon_slug ),
					)
				),
			)
		);

		if ( is_wp_error( $response ) ) {
			return $response;
		}

		$body = wp_remote_retrieve_body( $response );
		$data = json_decode( $body, true );

		return $data;
	}

	/**
	 * Download addon package
	 *
	 * @param string $addon_slug Addon slug.
	 * @param string $license_key License key.
	 * @return string|WP_Error Download URL or error.
	 */
	public function get_download_url( $addon_slug, $license_key ) {
		$response = wp_remote_post(
			$this->api_url . '/addons/download',
			array(
				'timeout' => 15,
				'headers' => array(
					'Content-Type' => 'application/json',
				),
				'body'    => wp_json_encode(
					array(
						'addon_slug'  => sanitize_text_field( $addon_slug ),
						'license_key' => sanitize_text_field( $license_key ),
						'site_url'    => home_url(),
					)
				),
			)
		);

		if ( is_wp_error( $response ) ) {
			return $response;
		}

		$body = wp_remote_retrieve_body( $response );
		$data = json_decode( $body, true );

		if ( isset( $data['download_url'] ) ) {
			return $data['download_url'];
		}

		return new WP_Error( 'no_download_url', __( 'Download URL not provided.', 'dextersoft' ) );
	}

	/**
	 * Activate license
	 *
	 * @param string $license_key License key.
	 * @param string $addon_slug Addon slug.
	 * @return array|WP_Error
	 */
	public function activate_license( $license_key, $addon_slug = '' ) {
		$response = wp_remote_post(
			$this->api_url . '/license/activate',
			array(
				'timeout' => 15,
				'headers' => array(
					'Content-Type' => 'application/json',
				),
				'body'    => wp_json_encode(
					array(
						'license_key' => sanitize_text_field( $license_key ),
						'site_url'    => home_url(),
						'addon_slug'  => sanitize_text_field( $addon_slug ),
					)
				),
			)
		);

		if ( is_wp_error( $response ) ) {
			return $response;
		}

		$body = wp_remote_retrieve_body( $response );
		$data = json_decode( $body, true );

		return $data;
	}

	/**
	 * Deactivate license
	 *
	 * @param string $license_key License key.
	 * @param string $addon_slug Addon slug.
	 * @return array|WP_Error
	 */
	public function deactivate_license( $license_key, $addon_slug = '' ) {
		$response = wp_remote_post(
			$this->api_url . '/license/deactivate',
			array(
				'timeout' => 15,
				'headers' => array(
					'Content-Type' => 'application/json',
				),
				'body'    => wp_json_encode(
					array(
						'license_key' => sanitize_text_field( $license_key ),
						'site_url'    => home_url(),
						'addon_slug'  => sanitize_text_field( $addon_slug ),
					)
				),
			)
		);

		if ( is_wp_error( $response ) ) {
			return $response;
		}

		$body = wp_remote_retrieve_body( $response );
		$data = json_decode( $body, true );

		return $data;
	}

	/**
	 * Get purchase URL
	 *
	 * @param string $addon_slug Addon slug.
	 * @return string
	 */
	public function get_purchase_url( $addon_slug = '' ) {
		if ( ! empty( $addon_slug ) ) {
			return $this->store_url . '/addons/' . sanitize_text_field( $addon_slug ) . '/';
		}
		return $this->store_url . '/addons/';
	}
}

