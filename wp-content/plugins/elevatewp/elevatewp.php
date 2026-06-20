<?php
/**
 * Plugin Name: ElevateWP
 * Description: A custom Elementor & WooCommerce widget pack. Includes the "Steps List" widget.
 * Version:     1.0.0
 * Author:      ElevateWP
 * Text Domain: elevatewp
 * Requires Plugins: elementor, woocommerce
 *
 * @package ElevateWP
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // No direct access.
}

define( 'ELEVATEWP_VERSION', '1.0.0' );
define( 'ELEVATEWP_FILE', __FILE__ );
define( 'ELEVATEWP_PATH', plugin_dir_path( __FILE__ ) );
define( 'ELEVATEWP_URL', plugin_dir_url( __FILE__ ) );

/**
 * Main ElevateWP plugin class.
 */
final class ElevateWP {

	/**
	 * Minimum Elementor version required.
	 */
	const MINIMUM_ELEMENTOR_VERSION = '3.0.0';

	/**
	 * Minimum PHP version required.
	 */
	const MINIMUM_PHP_VERSION = '7.0';

	/**
	 * Singleton instance.
	 *
	 * @var ElevateWP|null
	 */
	private static $instance = null;

	/**
	 * Get the singleton instance.
	 *
	 * @return ElevateWP
	 */
	public static function instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		add_action( 'plugins_loaded', array( $this, 'init' ) );
	}

	/**
	 * Initialize the plugin once all plugins are loaded.
	 */
	public function init() {
		// Check Elementor is installed and active.
		if ( ! did_action( 'elementor/loaded' ) ) {
			add_action( 'admin_notices', array( $this, 'notice_missing_elementor' ) );
			return;
		}

		// Check Elementor version.
		if ( ! version_compare( ELEMENTOR_VERSION, self::MINIMUM_ELEMENTOR_VERSION, '>=' ) ) {
			add_action( 'admin_notices', array( $this, 'notice_minimum_elementor_version' ) );
			return;
		}

		// Check WooCommerce is active.
		if ( ! class_exists( 'WooCommerce' ) ) {
			add_action( 'admin_notices', array( $this, 'notice_missing_woocommerce' ) );
			return;
		}

		// Register widget category.
		add_action( 'elementor/elements/categories_registered', array( $this, 'register_category' ) );

		// Register widgets.
		add_action( 'elementor/widgets/register', array( $this, 'register_widgets' ) );

		// Frontend & editor styles.
		add_action( 'elementor/frontend/after_enqueue_styles', array( $this, 'enqueue_styles' ) );
	}

	/**
	 * Register the "ElevateWP" widget category.
	 *
	 * @param \Elementor\Elements_Manager $elements_manager Elementor elements manager.
	 */
	public function register_category( $elements_manager ) {
		$elements_manager->add_category(
			'elevatewp',
			array(
				'title' => esc_html__( 'ElevateWP', 'elevatewp' ),
				'icon'  => 'fa fa-plug',
			)
		);
	}

	/**
	 * Register all ElevateWP widgets.
	 *
	 * @param \Elementor\Widgets_Manager $widgets_manager Elementor widgets manager.
	 */
	public function register_widgets( $widgets_manager ) {
		require_once ELEVATEWP_PATH . 'widgets/class-steps-list-widget.php';
		$widgets_manager->register( new \ElevateWP\Widgets\Steps_List_Widget() );

		require_once ELEVATEWP_PATH . 'widgets/class-new-product-grid-widget.php';
		$widgets_manager->register( new \ElevateWP\Widgets\New_Product_Grid_Widget() );
	}

	/**
	 * Enqueue frontend styles.
	 */
	public function enqueue_styles() {
		wp_enqueue_style(
			'elevatewp-steps-list',
			ELEVATEWP_URL . 'assets/css/steps-list.css',
			array(),
			ELEVATEWP_VERSION
		);

		wp_enqueue_style(
			'elevatewp-new-product-grid',
			ELEVATEWP_URL . 'assets/css/new-product-grid.css',
			array(),
			ELEVATEWP_VERSION
		);
	}

	/**
	 * Admin notice: Elementor missing.
	 */
	public function notice_missing_elementor() {
		$this->render_notice(
			sprintf(
				/* translators: %s: Elementor plugin name. */
				esc_html__( '%s requires Elementor to be installed and activated.', 'elevatewp' ),
				'<strong>ElevateWP</strong>'
			)
		);
	}

	/**
	 * Admin notice: Elementor version too low.
	 */
	public function notice_minimum_elementor_version() {
		$this->render_notice(
			sprintf(
				/* translators: 1: Plugin name, 2: Required version. */
				esc_html__( '%1$s requires Elementor version %2$s or greater.', 'elevatewp' ),
				'<strong>ElevateWP</strong>',
				self::MINIMUM_ELEMENTOR_VERSION
			)
		);
	}

	/**
	 * Admin notice: WooCommerce missing.
	 */
	public function notice_missing_woocommerce() {
		$this->render_notice(
			sprintf(
				/* translators: %s: WooCommerce plugin name. */
				esc_html__( '%s requires WooCommerce to be installed and activated.', 'elevatewp' ),
				'<strong>ElevateWP</strong>'
			)
		);
	}

	/**
	 * Render an admin notice.
	 *
	 * @param string $message Already-escaped message HTML.
	 */
	private function render_notice( $message ) {
		printf( '<div class="notice notice-warning is-dismissible"><p>%s</p></div>', wp_kses_post( $message ) );
	}
}

ElevateWP::instance();
