<?php
/**
 * Example Premium Addon Structure
 * 
 * This is an example of how to structure a premium addon for DexterSoft.
 * Copy this structure when creating new addons.
 * 
 * @package     DexterSoft
 * @subpackage  Premium Addons
 * @since       1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Example: DexterSoft Addon - Advanced Typography
 * 
 * Replace "Advanced_Typography" with your addon's class name
 * Replace "advanced-typography" with your addon's slug
 */
class DexterSoft_Addon_Advanced_Typography {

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
		// Add constructor code here
	}

	/**
	 * Initialize addon
	 * 
	 * This method is called automatically when the addon is activated.
	 * Add all your hooks, filters, and initialization code here.
	 */
	public function init() {
		// Enqueue scripts and styles
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_scripts' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_scripts' ) );

		// Add customizer options
		add_action( 'customize_register', array( $this, 'register_customizer_options' ) );

		// Add your custom functionality here
		// add_filter( 'dextersoft_filter_example', array( $this, 'filter_example' ) );
		// add_action( 'dextersoft_action_example', array( $this, 'action_example' ) );
	}

	/**
	 * Enqueue frontend scripts and styles
	 */
	public function enqueue_scripts() {
		$addon_slug = 'advanced-typography';
		$version    = '1.0.0';

		wp_enqueue_style(
			'dextersoft-addon-' . $addon_slug,
			DEXTERSOFT_ADDONS_URI . $addon_slug . '/assets/css/style.css',
			array(),
			$version
		);

		wp_enqueue_script(
			'dextersoft-addon-' . $addon_slug,
			DEXTERSOFT_ADDONS_URI . $addon_slug . '/assets/js/script.js',
			array( 'jquery' ),
			$version,
			true
		);
	}

	/**
	 * Enqueue admin scripts and styles
	 */
	public function enqueue_admin_scripts() {
		$addon_slug = 'advanced-typography';
		$version    = '1.0.0';

		wp_enqueue_style(
			'dextersoft-addon-' . $addon_slug . '-admin',
			DEXTERSOFT_ADDONS_URI . $addon_slug . '/assets/css/admin.css',
			array(),
			$version
		);

		wp_enqueue_script(
			'dextersoft-addon-' . $addon_slug . '-admin',
			DEXTERSOFT_ADDONS_URI . $addon_slug . '/assets/js/admin.js',
			array( 'jquery' ),
			$version,
			true
		);
	}

	/**
	 * Register customizer options
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager instance.
	 */
	public function register_customizer_options( $wp_customize ) {
		// Add your customizer sections, panels, and controls here
		// Example:
		/*
		$wp_customize->add_section(
			'dextersoft_advanced_typography',
			array(
				'title'    => __( 'Advanced Typography', 'dextersoft' ),
				'priority' => 200,
			)
		);
		*/
	}

	/**
	 * Example filter method
	 *
	 * @param mixed $value Filter value.
	 * @return mixed
	 */
	public function filter_example( $value ) {
		// Modify and return value
		return $value;
	}

	/**
	 * Example action method
	 */
	public function action_example() {
		// Do something
	}
}

