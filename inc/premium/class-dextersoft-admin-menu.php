<?php
/**
 * DexterSoft Premium Addons Admin Menu
 *
 * Creates admin menu for managing premium addons
 *
 * @package     DexterSoft
 * @since       1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * DexterSoft_Admin_Menu
 */
class DexterSoft_Admin_Menu {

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
		add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_scripts' ) );
	}

	/**
	 * Add admin menu
	 */
	public function add_admin_menu() {
		add_submenu_page(
			'themes.php',
			__( 'Premium Addons', 'dextersoft' ),
			__( 'Premium Addons', 'dextersoft' ),
			'manage_options',
			'dextersoft-premium',
			array( $this, 'render_page' )
		);
	}

	/**
	 * Enqueue scripts and styles
	 *
	 * @param string $hook Current page hook.
	 */
	public function enqueue_scripts( $hook ) {
		if ( 'appearance_page_dextersoft-premium' !== $hook ) {
			return;
		}

		wp_enqueue_style(
			'dextersoft-premium-admin',
			DEXTERSOFT_THEME_URI . 'inc/premium/assets/css/admin.css',
			array(),
			DEXTERSOFT_THEME_VERSION
		);

		wp_enqueue_script(
			'dextersoft-premium-admin',
			DEXTERSOFT_THEME_URI . 'inc/premium/assets/js/admin.js',
			array( 'jquery' ),
			DEXTERSOFT_THEME_VERSION,
			true
		);

		wp_localize_script(
			'dextersoft-premium-admin',
			'dextersoftPremium',
			array(
				'ajax_url' => admin_url( 'admin-ajax.php' ),
				'nonce'    => wp_create_nonce( 'dextersoft_admin_nonce' ),
				'strings'  => array(
					'installing' => __( 'Installing...', 'dextersoft' ),
					'activating' => __( 'Activating...', 'dextersoft' ),
					'deactivating' => __( 'Deactivating...', 'dextersoft' ),
					'updating'   => __( 'Updating...', 'dextersoft' ),
					'error'      => __( 'An error occurred. Please try again.', 'dextersoft' ),
				),
			)
		);
	}

	/**
	 * Render admin page
	 */
	public function render_page() {
		$api              = DexterSoft_API::get_instance();
		$premium_manager  = DexterSoft_Premium_Manager::get_instance();
		$licensing        = DexterSoft_Licensing::get_instance();

		$available_addons = $api->get_addons();
		$installed_addons = $premium_manager->get_installed_addons();

		if ( is_wp_error( $available_addons ) ) {
			$available_addons = array();
		}

		?>
		<div class="wrap dextersoft-premium-wrap">
			<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>

			<div class="dextersoft-premium-header">
				<p class="description">
					<?php esc_html_e( 'Extend DexterSoft with premium addons. Purchase addons from', 'dextersoft' ); ?>
					<a href="<?php echo esc_url( DEXTERSOFT_STORE_URL . '/addons/' ); ?>" target="_blank">dextersoft.com</a>
				</p>
			</div>

			<div class="dextersoft-premium-tabs">
				<nav class="nav-tab-wrapper">
					<a href="#installed" class="nav-tab nav-tab-active"><?php esc_html_e( 'Installed', 'dextersoft' ); ?></a>
					<a href="#available" class="nav-tab"><?php esc_html_e( 'Available', 'dextersoft' ); ?></a>
					<a href="#licenses" class="nav-tab"><?php esc_html_e( 'Licenses', 'dextersoft' ); ?></a>
				</nav>

				<div id="installed" class="tab-content active">
					<?php $this->render_installed_addons( $installed_addons, $licensing, $premium_manager ); ?>
				</div>

				<div id="available" class="tab-content">
					<?php $this->render_available_addons( $available_addons, $installed_addons, $licensing ); ?>
				</div>

				<div id="licenses" class="tab-content">
					<?php $this->render_licenses_section( $installed_addons, $licensing ); ?>
				</div>
			</div>
		</div>
		<?php
	}

	/**
	 * Render installed addons
	 *
	 * @param array $installed_addons Installed addons.
	 * @param object $licensing Licensing instance.
	 * @param object $premium_manager Premium manager instance.
	 */
	private function render_installed_addons( $installed_addons, $licensing, $premium_manager ) {
		if ( empty( $installed_addons ) ) {
			?>
			<p><?php esc_html_e( 'No addons installed yet.', 'dextersoft' ); ?></p>
			<?php
			return;
		}

		?>
		<div class="dextersoft-addons-grid">
			<?php foreach ( $installed_addons as $addon ) : ?>
				<div class="dextersoft-addon-card">
					<div class="addon-header">
						<h3><?php echo esc_html( $addon['Name'] ); ?></h3>
						<span class="addon-version">v<?php echo esc_html( $addon['Version'] ); ?></span>
					</div>
					<div class="addon-description">
						<p><?php echo esc_html( $addon['Description'] ); ?></p>
					</div>
					<div class="addon-status">
						<?php if ( $addon['licensed'] ) : ?>
							<span class="status-badge licensed"><?php esc_html_e( 'Licensed', 'dextersoft' ); ?></span>
						<?php else : ?>
							<span class="status-badge unlicensed"><?php esc_html_e( 'Unlicensed', 'dextersoft' ); ?></span>
						<?php endif; ?>

						<?php if ( $addon['active'] ) : ?>
							<span class="status-badge active"><?php esc_html_e( 'Active', 'dextersoft' ); ?></span>
						<?php else : ?>
							<span class="status-badge inactive"><?php esc_html_e( 'Inactive', 'dextersoft' ); ?></span>
						<?php endif; ?>
					</div>
					<div class="addon-actions">
						<?php if ( ! $addon['active'] && $addon['licensed'] ) : ?>
							<button class="button button-primary activate-addon" data-addon="<?php echo esc_attr( $addon['slug'] ); ?>">
								<?php esc_html_e( 'Activate', 'dextersoft' ); ?>
							</button>
						<?php elseif ( $addon['active'] ) : ?>
							<button class="button deactivate-addon" data-addon="<?php echo esc_attr( $addon['slug'] ); ?>">
								<?php esc_html_e( 'Deactivate', 'dextersoft' ); ?>
							</button>
						<?php endif; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
		<?php
	}

	/**
	 * Render available addons
	 *
	 * @param array $available_addons Available addons.
	 * @param array $installed_addons Installed addons.
	 * @param object $licensing Licensing instance.
	 */
	private function render_available_addons( $available_addons, $installed_addons, $licensing ) {
		if ( empty( $available_addons ) ) {
			?>
			<p><?php esc_html_e( 'No addons available at the moment. Please check back later.', 'dextersoft' ); ?></p>
			<?php
			return;
		}

		?>
		<div class="dextersoft-addons-grid">
			<?php foreach ( $available_addons as $addon ) : ?>
				<?php
				$addon_slug = isset( $addon['slug'] ) ? $addon['slug'] : '';
				$is_installed = isset( $installed_addons[ $addon_slug ] );
				$is_licensed  = $licensing->is_licensed( $addon_slug );
				?>
				<div class="dextersoft-addon-card">
					<div class="addon-header">
						<h3><?php echo esc_html( isset( $addon['name'] ) ? $addon['name'] : '' ); ?></h3>
						<?php if ( isset( $addon['price'] ) ) : ?>
							<span class="addon-price">$<?php echo esc_html( $addon['price'] ); ?></span>
						<?php endif; ?>
					</div>
					<div class="addon-description">
						<p><?php echo esc_html( isset( $addon['description'] ) ? $addon['description'] : '' ); ?></p>
					</div>
					<div class="addon-actions">
						<?php if ( $is_installed ) : ?>
							<span class="installed-badge"><?php esc_html_e( 'Installed', 'dextersoft' ); ?></span>
						<?php elseif ( $is_licensed ) : ?>
							<button class="button button-primary install-addon" data-addon="<?php echo esc_attr( $addon_slug ); ?>">
								<?php esc_html_e( 'Install', 'dextersoft' ); ?>
							</button>
						<?php else : ?>
							<a href="<?php echo esc_url( isset( $addon['purchase_url'] ) ? $addon['purchase_url'] : DEXTERSOFT_STORE_URL . '/addons/' . $addon_slug . '/' ); ?>" class="button button-primary" target="_blank">
								<?php esc_html_e( 'Purchase', 'dextersoft' ); ?>
							</a>
						<?php endif; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
		<?php
	}

	/**
	 * Render licenses section
	 *
	 * @param array $installed_addons Installed addons.
	 * @param object $licensing Licensing instance.
	 */
	private function render_licenses_section( $installed_addons, $licensing ) {
		$all_licenses = $licensing->get_licenses();
		?>
		<div class="dextersoft-licenses-section">
			<h2><?php esc_html_e( 'Manage Licenses', 'dextersoft' ); ?></h2>
			<p class="description"><?php esc_html_e( 'Enter your license keys to activate premium addons.', 'dextersoft' ); ?></p>

			<?php if ( ! empty( $installed_addons ) ) : ?>
				<table class="wp-list-table widefat fixed striped">
					<thead>
						<tr>
							<th><?php esc_html_e( 'Addon', 'dextersoft' ); ?></th>
							<th><?php esc_html_e( 'License Key', 'dextersoft' ); ?></th>
							<th><?php esc_html_e( 'Status', 'dextersoft' ); ?></th>
							<th><?php esc_html_e( 'Actions', 'dextersoft' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $installed_addons as $addon ) : ?>
							<?php
							$license = $licensing->get_license( $addon['slug'] );
							$is_licensed = $licensing->is_licensed( $addon['slug'] );
							?>
							<tr>
								<td><strong><?php echo esc_html( $addon['Name'] ); ?></strong></td>
								<td>
									<?php if ( $license ) : ?>
										<input type="text" class="regular-text license-key-input" value="<?php echo esc_attr( $license['license_key'] ); ?>" readonly />
									<?php else : ?>
										<input type="text" class="regular-text license-key-input" placeholder="<?php esc_attr_e( 'Enter license key', 'dextersoft' ); ?>" data-addon="<?php echo esc_attr( $addon['slug'] ); ?>" />
									<?php endif; ?>
								</td>
								<td>
									<?php if ( $is_licensed ) : ?>
										<span class="status-badge licensed"><?php esc_html_e( 'Active', 'dextersoft' ); ?></span>
									<?php else : ?>
										<span class="status-badge unlicensed"><?php esc_html_e( 'Inactive', 'dextersoft' ); ?></span>
									<?php endif; ?>
								</td>
								<td>
									<?php if ( $license ) : ?>
										<button class="button deactivate-license" data-addon="<?php echo esc_attr( $addon['slug'] ); ?>">
											<?php esc_html_e( 'Deactivate', 'dextersoft' ); ?>
										</button>
									<?php else : ?>
										<button class="button button-primary activate-license" data-addon="<?php echo esc_attr( $addon['slug'] ); ?>">
											<?php esc_html_e( 'Activate', 'dextersoft' ); ?>
										</button>
									<?php endif; ?>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			<?php else : ?>
				<p><?php esc_html_e( 'No addons installed. Install an addon first to manage its license.', 'dextersoft' ); ?></p>
			<?php endif; ?>
		</div>
		<?php
	}
}

