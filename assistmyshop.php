<?php
/**
 * Plugin Name: Pryvus Assist My Shop – AI Product Search for WooCommerce
 * Plugin URI: https://assistmyshop.com
 * Description: Assist My Shop adds AI product search to WooCommerce. Shoppers describe what they need and get recommendations from your catalog.
 * Version: 1.1.18
 * Author: Pryvus Inc.
 * Author URI: https://pryvus.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Requires Plugins: woocommerce
 * Text Domain: pryvus-assist-my-shop-conversational-product-search
 * Domain Path: /languages
 * Requires at least: 5.0
 * Requires PHP: 8.0
 *
 * @package ASSISTMYSHOP_WP
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class ASSISTMYSHOP_WP_Plugin
 *
 * Main plugin class that handles AI-powered customer support functionality.
 * Manages WooCommerce and WordPress content synchronization with an external
 *
 * @since 1.0.0
 */
class ASSISTMYSHOP_WP_Plugin {

	/**
	 * Constructor.
	 *
	 * @return void Bootstraps plugin services and hooks.
	 * @since 1.0.0
	 */
	public function __construct() {
		$this->define_constants();
		$this->migrate_legacy_options();
		$this->load_classes();
		// Initialize components
		$this->bootstrap_frontend();
		$this->integrate_chat();
		$this->manage_sync();
		$this->add_admin_pages();
		add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), [ $this, 'settings_link' ] );
		$this->register_rest_controllers();

	}

	/** Add a direct setup link after activation. */
	public function settings_link( array $links ): array {
		if ( current_user_can( 'manage_options' ) ) {
			array_unshift(
				$links,
				'<a href="' . esc_url( admin_url( 'options-general.php?page=assistmyshop-settings' ) ) . '">' .
				esc_html__( 'Settings', 'pryvus-assist-my-shop-conversational-product-search' ) . '</a>'
			);
		}
		return $links;
	}

	/**
	 * Define plugin path and URL constants.
	 *
	 * @return void Registers constants used across plugin classes.
	 */
	private function define_constants() {
		define( 'ASSISTMYSHOP_PATH', plugin_dir_path( __FILE__ ) );
		define( 'ASSISTMYSHOP_URL', plugin_dir_url( __FILE__ ) );
	}

	/**
	 * Preserve settings saved with either previous plugin prefix.
	 */
	private function migrate_legacy_options(): void {
		if ( get_option( 'assistmyshop_prefix_migrated', '0' ) === '1' ) {
			return;
		}

		$missing = new stdClass();
		$suffixes = [
			'ai_model', 'api_key', 'assistant_name', 'background', 'background_light',
			'batcher_active_job', 'batcher_failed_queue', 'batcher_queue',
			'border_color', 'border_light', 'chat_title', 'enabled', 'last_sync',
			'photo_icon', 'post_types', 'primary_color', 'primary_gradient_color',
			'primary_gradient_end', 'primary_gradient_start', 'primary_hover',
			'secondary_color', 'store_id', 'sync_engine', 'sync_progress',
			'text_light', 'text_primary', 'text_secondary', 'widget_title_color',
		];

		foreach ( $suffixes as $suffix ) {
			$new_name = 'assistmyshop_' . $suffix;
			if ( get_option( $new_name, $missing ) !== $missing ) {
				continue;
			}

			foreach ( [ 'assimysh_', 'ams_' ] as $old_prefix ) {
				$old_value = get_option( $old_prefix . $suffix, $missing );
				if ( $old_value !== $missing ) {
					update_option( $new_name, $old_value );
					break;
				}
			}
		}

		foreach ( [ 'ams_', 'assimysh_' ] as $old_prefix ) {
			wp_clear_scheduled_hook( $old_prefix . 'sync_process_queue' );
			wp_clear_scheduled_hook( $old_prefix . 'sync_process_queue_recurring' );
			if ( function_exists( 'as_unschedule_all_actions' ) ) {
				as_unschedule_all_actions( $old_prefix . 'sync_process_queue', [], 'assist-my-shop' );
				as_unschedule_all_actions( $old_prefix . 'sync_process_queue_recurring', [], 'assist-my-shop' );
				as_unschedule_all_actions( $old_prefix . 'sync_as_chunk', [], 'assist-my-shop' );
			}
		}

		update_option( 'assistmyshop_prefix_migrated', '1' );
	}

	/**
	 * Initialize admin settings page handlers.
	 *
	 * @return void Boots admin settings class.
	 */
	private function add_admin_pages(): void {
		new ASSISTMYSHOP_Admin_Settings();
	}


	/**
	 * Bootstrap frontend functionality.
	 *
	 * Enqueues frontend scripts and styles.
	 *
	 * @return void
	 * @since  1.0.0
	 */
	private function bootstrap_frontend(): void {
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_scripts' ] );
	}

	/**
	 * Set up data synchronization hooks.
	 *
	 * Registers AJAX handlers, WooCommerce integration, post type hooks,
	 * and scheduled sync events.
	 *
	 * @return void
	 * @since  1.0.0
	 */
	private function manage_sync(): void {
		ASSISTMYSHOP_Sync::init();
	}

	/**
	 * Initialize chat functionality.
	 *
	 * Instantiates the Chat_Manager class to handle chat widget integration.
	 *
	 * @return void
	 * @since  1.0.0
	 */
	private function integrate_chat(): void {
		new ASSISTMYSHOP_Chat_Manager();
	}

	/**
	 * Register REST API controllers consumed by the SaaS backend.
	 *
	 * @return void
	 */
	private function register_rest_controllers(): void {
		new ASSISTMYSHOP_Orders_Rest_Controller();
	}

	/**
	 * Register class autoloader.
	 *
	 * Sets up SPL autoloader to automatically load plugin classes, traits and interfaces
	 * from the includes directory following WordPress naming conventions.
	 * Supports nested directory structures.
	 *
	 * @return void
	 * @since  1.0.0
	 */
	private function load_classes(): void {
		// Preload trait files so traits are available when classes reference them
		$basedir = plugin_dir_path( __FILE__ ) . 'includes' . DIRECTORY_SEPARATOR;
		$trait_dir = $basedir . 'traits' . DIRECTORY_SEPARATOR;
		if ( is_dir( $trait_dir ) ) {
			foreach ( glob( $trait_dir . 'trait-*.php' ) as $trait_file ) {
				require_once $trait_file;
			}
		}

		if ( ! function_exists( 'assistmyshop_psr0_autoloader' ) ) {
			require_once plugin_dir_path( __FILE__ ) . 'assistmyshop-autoloader.php';
		}
		spl_autoload_register( 'assistmyshop_psr0_autoloader' );
	}

	/**
	 * Enqueue frontend chat assets.
	 *
	 * @return void Loads scripts, styles and localized config.
	 */
	public function enqueue_scripts() {
		if ( get_option( 'assistmyshop_enabled', '1' ) !== '1' ) {
			return;
		}

		$store_status = ASSISTMYSHOP_Api_Messenger::get()->get_store_status_snapshot();
		if ( ! empty( $store_status['success'] ) && ! empty( $store_status['limit_reached'] ) ) {
			return;
		}

		$chat_js  = $this->resolve_asset_path( 'assets/assistmyshop-chat.js' );
		$chat_css = $this->resolve_asset_path( 'assets/assistmyshop-chat.css' );

		// Enqueue bundled DOMPurify (local only).
		wp_register_script(
			'assistmyshop-dompurify',
			plugin_dir_url( __FILE__ ) . 'assets/vendor/dompurify.min.js',
			[],
			'2.4.0',
			true
		);
		wp_enqueue_script( 'assistmyshop-dompurify' );

		wp_enqueue_script(
			'assistmyshop-chat',
			plugin_dir_url( __FILE__ ) . $chat_js,
			[ 'jquery', 'assistmyshop-dompurify' ],
			(string) $this->get_asset_version( $chat_js ),
			true
		);

		wp_enqueue_style(
			'assistmyshop-chat',
			plugin_dir_url( __FILE__ ) . $chat_css,
			[],
			(string) $this->get_asset_version( $chat_css )
		);

		wp_localize_script( 'assistmyshop-chat', 'AssistMyShop', $this->get_localize_object() );

		// Add custom CSS variables
		$this->add_custom_styles();
	}

	/**
	 * Inject custom style variables for chat widget.
	 *
	 * @return void Adds CSS variables as inline style.
	 */
	private function add_custom_styles() {
		// Get custom color values and sanitize
		$styles = self::get_style_options();

		$assistmyshop_widget_title_color   = sanitize_hex_color( $styles['assistmyshop_widget_title_color'] ?? '#ffffff' );
		$primary_gradient_start   = sanitize_hex_color( $styles['primary_gradient_start'] ?? '#667eea' );
		$primary_gradient_end     = sanitize_hex_color( $styles['primary_gradient_end'] ?? '#764ba2' );
		$primary_gradient_color   = sanitize_hex_color( $styles['primary_gradient_color'] ?? '#ffffff' );
		$primary_color            = sanitize_hex_color( $styles['primary_color'] ?? '#764ba2' );
		$primary_hover            = sanitize_hex_color( $styles['primary_hover'] ?? '#6769cb' );
		$secondary_color          = sanitize_hex_color( $styles['secondary_color'] ?? '#6769cb' );
		$text_primary             = sanitize_hex_color( $styles['text_primary'] ?? '#333' );
		$text_secondary           = sanitize_hex_color( $styles['text_secondary'] ?? '#666' );
		$text_light               = sanitize_hex_color( $styles['text_light'] ?? '#999' );
		$background               = sanitize_hex_color( $styles['background'] ?? '#ffffff' );
		$background_light         = sanitize_hex_color( $styles['background_light'] ?? '#f8f9fa' );
		$border_color             = sanitize_hex_color( $styles['border_color'] ?? '#e0e0e0' );
		$border_light             = sanitize_hex_color( $styles['border_light'] ?? '#ddd' );

		$custom_css = ":root {" .
					  "--ams-chat-title-color: " . esc_attr( $assistmyshop_widget_title_color ) . ";" .
					  "--ams-primary-gradient-start: " . esc_attr( $primary_gradient_start ) . ";" .
					  "--ams-primary-gradient-end: " . esc_attr( $primary_gradient_end ) . ";" .
					  "--ams-primary-gradient-color: " . esc_attr( $primary_gradient_color ) . ";" .
					  "--ams-primary-color: " . esc_attr( $primary_color ) . ";" .
					  "--ams-primary-hover: " . esc_attr( $primary_hover ) . ";" .
					  "--ams-secondary-color: " . esc_attr( $secondary_color ) . ";" .
					  "--ams-text-primary: " . esc_attr( $text_primary ) . ";" .
					  "--ams-text-secondary: " . esc_attr( $text_secondary ) . ";" .
					  "--ams-text-light: " . esc_attr( $text_light ) . ";" .
					  "--ams-background: " . esc_attr( $background ) . ";" .
					  "--ams-background-light: " . esc_attr( $background_light ) . ";" .
					  "--ams-border-color: " . esc_attr( $border_color ) . ";" .
					  "--ams-border-light: " . esc_attr( $border_light ) . ";" .
					  "}";

		wp_add_inline_style( 'assistmyshop-chat', $custom_css );
	}

	/**
	 * Resolve asset path to minified variant in production.
	 *
	 * @param string $relative_path Relative asset path from plugin root.
	 * @return string Resolved relative path.
	 */
	private function resolve_asset_path( string $relative_path ): string {
		if ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) {
			return $relative_path;
		}

		$min_path = preg_replace( '/\.(js|css)$/', '.min.$1', $relative_path );
		if ( is_string( $min_path ) && file_exists( plugin_dir_path( __FILE__ ) . $min_path ) ) {
			return $min_path;
		}

		return $relative_path;
	}

	/**
	 * Compute asset version from file modification time.
	 *
	 * @param string $relative_path Relative asset path from plugin root.
	 * @return int Asset version value.
	 */
	private function get_asset_version( string $relative_path ): int {
		$full_path = plugin_dir_path( __FILE__ ) . $relative_path;
		if ( file_exists( $full_path ) ) {
			return (int) filemtime( $full_path );
		}

		return 1;
	}

	/**
	 * Get currently saved style options.
	 *
	 * @return array<string, string> Style option map.
	 */
	public static function get_style_options(): array {
		return [
			'assistmyshop_widget_title_color' 	=> get_option( 'assistmyshop_widget_title_color', '#ffffff' ),
			'primary_gradient_start'    => get_option( 'assistmyshop_primary_gradient_start', '#667eea' ),
			'primary_gradient_end'      => get_option( 'assistmyshop_primary_gradient_end', '#764ba2' ),
			'primary_gradient_color'    => get_option( 'assistmyshop_primary_gradient_color', '#ffffff' ),
			'primary_color'             => get_option( 'assistmyshop_primary_color', '#764ba2' ),
			'primary_hover'             => get_option( 'assistmyshop_primary_hover', '#6769cb' ),
			'secondary_color'           => get_option( 'assistmyshop_secondary_color', '#6769cb' ),
			'text_primary'              => get_option( 'assistmyshop_text_primary', '#333' ),
			'text_secondary'            => get_option( 'assistmyshop_text_secondary', '#666' ),
			'text_light'                => get_option( 'assistmyshop_text_light', '#999' ),
			'background'                => get_option( 'assistmyshop_background', '#ffffff' ),
			'background_light'          => get_option( 'assistmyshop_background_light', '#f8f9fa' ),
			'border_color'              => get_option( 'assistmyshop_border_color', '#e0e0e0' ),
			'border_light'              => get_option( 'assistmyshop_border_light', '#ddd' ),
		];
	}

	/**
	 * Build localized frontend configuration payload.
	 *
	 * @return array<string, mixed> Localized data structure for JS.
	 */
	private function get_localize_object(): array {
		$currency_code   = function_exists( 'get_woocommerce_currency' ) ? get_woocommerce_currency() : 'USD';
		$currency_symbol = function_exists( 'get_woocommerce_currency_symbol' ) ? get_woocommerce_currency_symbol( $currency_code ) : '$';
		$cart_url        = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' );
		$store_status    = ASSISTMYSHOP_Api_Messenger::get()->get_store_status_snapshot();

		return [
			'AssistMyShopAjax'     => [
				'ajax_url'          => admin_url( 'admin-ajax.php' ),
				'nonce'             => wp_create_nonce( 'assistmyshop_chat' ),
				'store_url'         => home_url(),
				'streaming_enabled' => false, // Disabled for OpenAI, only Ollama supports streaming
				'cart_url'          => $cart_url,
				'currency_code'     => $currency_code,
				'currency_symbol'   => $currency_symbol,
				'locale'            => str_replace( '_', '-', get_locale() ),
				'limit_reached'     => ! empty( $store_status['limit_reached'] ),
			],
			'assistantName' => get_option( 'assistmyshop_assistant_name', '' ),
		];
	}
}

// Initialize the plugin
new ASSISTMYSHOP_WP_Plugin();
