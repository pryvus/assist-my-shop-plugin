<?php
/**
 * Plugin Name: Assist My Shop
 * Plugin URI: https://assistmyshop.com
 * Description: Conversational product search for WooCommerce stores, powered by the Assist My Shop service.
 * Version: 1.1.19
 * Author: Pryvus Inc.
 * Author URI: https://pryvus.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Requires Plugins: woocommerce
 * Text Domain: assist-my-shop
 * Domain Path: /languages
 * Requires at least: 5.0
 * Requires PHP: 8.0
 *
 * @package ASSIMYSH_WP
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class ASSIMYSH_WP_Plugin
 *
 * Main plugin class that handles AI-powered customer support functionality.
 * Manages WooCommerce and WordPress content synchronization with an external
 *
 * @since 1.0.0
 */
class ASSIMYSH_WP_Plugin {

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
		$this->register_rest_controllers();

	}

	/**
	 * Define plugin path and URL constants.
	 *
	 * @return void Registers constants used across plugin classes.
	 */
	private function define_constants() {
		define( 'ASSIMYSH_PATH', plugin_dir_path( __FILE__ ) );
		define( 'ASSIMYSH_URL', plugin_dir_url( __FILE__ ) );
	}

	/**
	 * Preserve settings saved by versions that used the shorter prefix.
	 */
	private function migrate_legacy_options(): void {
		if ( get_option( 'assimysh_prefix_migrated', '0' ) === '1' ) {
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
			$new_name = 'assimysh_' . $suffix;
			if ( get_option( $new_name, $missing ) !== $missing ) {
				continue;
			}

			$old_value = get_option( 'ams_' . $suffix, $missing );
			if ( $old_value !== $missing ) {
				update_option( $new_name, $old_value );
			}
		}

		wp_clear_scheduled_hook( 'ams_sync_process_queue' );
		wp_clear_scheduled_hook( 'ams_sync_process_queue_recurring' );
		if ( function_exists( 'as_unschedule_all_actions' ) ) {
			as_unschedule_all_actions( 'ams_sync_process_queue', [], 'assist-my-shop' );
			as_unschedule_all_actions( 'ams_sync_process_queue_recurring', [], 'assist-my-shop' );
			as_unschedule_all_actions( 'ams_sync_as_chunk', [], 'assist-my-shop' );
		}

		update_option( 'assimysh_prefix_migrated', '1' );
	}

	/**
	 * Initialize admin settings page handlers.
	 *
	 * @return void Boots admin settings class.
	 */
	private function add_admin_pages(): void {
		new ASSIMYSH_Admin_Settings();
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
		ASSIMYSH_Sync::init();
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
		new ASSIMYSH_Chat_Manager();
	}

	/**
	 * Register REST API controllers consumed by the SaaS backend.
	 *
	 * @return void
	 */
	private function register_rest_controllers(): void {
		new ASSIMYSH_Orders_Rest_Controller();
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

		if ( ! function_exists( 'assimysh_psr0_autoloader' ) ) {
			require_once plugin_dir_path( __FILE__ ) . 'psr0.php';
		}
		spl_autoload_register( 'assimysh_psr0_autoloader' );
	}

	/**
	 * Enqueue frontend chat assets.
	 *
	 * @return void Loads scripts, styles and localized config.
	 */
	public function enqueue_scripts() {
		if ( get_option( 'assimysh_enabled', '1' ) !== '1' ) {
			return;
		}

		$store_status = ASSIMYSH_Api_Messenger::get()->get_store_status_snapshot();
		if ( ! empty( $store_status['success'] ) && ! empty( $store_status['limit_reached'] ) ) {
			return;
		}

		$chat_js  = $this->resolve_asset_path( 'assets/chat.js' );
		$chat_css = $this->resolve_asset_path( 'assets/chat.css' );

		// Enqueue bundled DOMPurify (local only).
		wp_register_script(
			'assimysh-dompurify',
			plugin_dir_url( __FILE__ ) . 'assets/vendor/dompurify.min.js',
			[],
			'2.4.0',
			true
		);
		wp_enqueue_script( 'assimysh-dompurify' );

		wp_enqueue_script(
			'assimysh-chat',
			plugin_dir_url( __FILE__ ) . $chat_js,
			[ 'jquery', 'assimysh-dompurify' ],
			(string) $this->get_asset_version( $chat_js ),
			true
		);

		wp_enqueue_style(
			'assimysh-chat',
			plugin_dir_url( __FILE__ ) . $chat_css,
			[],
			(string) $this->get_asset_version( $chat_css )
		);

		wp_localize_script( 'assimysh-chat', 'Assimysh', $this->get_localize_object() );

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

		$assimysh_widget_title_color   = sanitize_hex_color( $styles['assimysh_widget_title_color'] ?? '#ffffff' );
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
					  "--ams-chat-title-color: " . esc_attr( $assimysh_widget_title_color ) . ";" .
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

		wp_add_inline_style( 'assimysh-chat', $custom_css );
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
			'assimysh_widget_title_color' 	=> get_option( 'assimysh_widget_title_color', '#ffffff' ),
			'primary_gradient_start'    => get_option( 'assimysh_primary_gradient_start', '#667eea' ),
			'primary_gradient_end'      => get_option( 'assimysh_primary_gradient_end', '#764ba2' ),
			'primary_gradient_color'    => get_option( 'assimysh_primary_gradient_color', '#ffffff' ),
			'primary_color'             => get_option( 'assimysh_primary_color', '#764ba2' ),
			'primary_hover'             => get_option( 'assimysh_primary_hover', '#6769cb' ),
			'secondary_color'           => get_option( 'assimysh_secondary_color', '#6769cb' ),
			'text_primary'              => get_option( 'assimysh_text_primary', '#333' ),
			'text_secondary'            => get_option( 'assimysh_text_secondary', '#666' ),
			'text_light'                => get_option( 'assimysh_text_light', '#999' ),
			'background'                => get_option( 'assimysh_background', '#ffffff' ),
			'background_light'          => get_option( 'assimysh_background_light', '#f8f9fa' ),
			'border_color'              => get_option( 'assimysh_border_color', '#e0e0e0' ),
			'border_light'              => get_option( 'assimysh_border_light', '#ddd' ),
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
		$store_status    = ASSIMYSH_Api_Messenger::get()->get_store_status_snapshot();

		return [
			'AssimyshAjax'     => [
				'ajax_url'          => admin_url( 'admin-ajax.php' ),
				'nonce'             => wp_create_nonce( 'assimysh_chat' ),
				'store_url'         => home_url(),
				'streaming_enabled' => false, // Disabled for OpenAI, only Ollama supports streaming
				'cart_url'          => $cart_url,
				'currency_code'     => $currency_code,
				'currency_symbol'   => $currency_symbol,
				'locale'            => str_replace( '_', '-', get_locale() ),
				'limit_reached'     => ! empty( $store_status['limit_reached'] ),
			],
			'assistantName' => get_option( 'assimysh_assistant_name', '' ),
		];
	}
}

// Initialize the plugin
new ASSIMYSH_WP_Plugin();
