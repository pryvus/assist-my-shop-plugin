<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Admin settings controller for plugin configuration pages.
 */
class ASSISTMYSHOP_Admin_Settings {

    /**
     * Registered styling options and sanitizer callbacks.
     *
     * @var array<int, array{0:string,1:callable|string}>
     */
    private array $global_styling_options = [];

	/**
	 * Constructor.
	 *
	 * @return void Initializes option map and admin hooks.
	 */
	public function __construct() {
        $this->set_global_styling_options();

		add_action( 'admin_menu', [ $this, 'add_admin_menu' ] );
        add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_admin_assets' ] );
        add_action( 'wp_ajax_assistmyshop_check_connection', [ $this, 'handle_connection_check' ] );
	}

    /**
     * Enqueue admin scripts and styles.
     *
     * @param string $hook_suffix Current admin page hook.
     * @return void Loads assets for settings and shared admin interactions.
     */
    public function enqueue_admin_assets( string $hook_suffix ): void {
        $media_uploader_js = $this->resolve_asset_path( 'assets/admin/js/assistmyshop-media-uploader.js' );
        $assistmyshop_admin_js      = $this->resolve_asset_path( 'assets/admin/js/assistmyshop-admin.js' );
        $styling_tools_js  = $this->resolve_asset_path( 'assets/admin/js/assistmyshop-styling-tools.js' );
        $styling_tools_css = $this->resolve_asset_path( 'assets/admin/css/assistmyshop-styling-tools.css' );

        // Enqueue the WordPress media script
        wp_enqueue_media();
        wp_enqueue_script(
            'assistmyshop-media-upload',
            ASSISTMYSHOP_URL . $media_uploader_js,
            array( 'jquery' ),
            (string) $this->get_asset_version( $media_uploader_js ),
            true
        );

        // Enqueue admin helper script for sync UI and localize data
        wp_enqueue_script(
            'assistmyshop-admin',
            ASSISTMYSHOP_URL . $assistmyshop_admin_js,
            array( 'jquery' ),
            (string) $this->get_asset_version( $assistmyshop_admin_js ),
            true
        );

        wp_localize_script( 'assistmyshop-admin', 'AssistMyShopAdmin', [
            'ajax_url' => admin_url( 'admin-ajax.php' ),
            'nonce'    => wp_create_nonce( 'assistmyshop_sync' ),
            'i18n'     => [
                'connected'             => __( 'Connected', 'pryvus-assist-my-shop-conversational-product-search' ),
                'not_connected'         => __( 'Not connected', 'pryvus-assist-my-shop-conversational-product-search' ),
                'checking_connection'   => __( 'Checking connection...', 'pryvus-assist-my-shop-conversational-product-search' ),
                'refresh'               => __( 'Refresh', 'pryvus-assist-my-shop-conversational-product-search' ),
                'refreshing'            => __( 'Refreshing...', 'pryvus-assist-my-shop-conversational-product-search' ),
                'unexpected_response'   => __( 'Unexpected response', 'pryvus-assist-my-shop-conversational-product-search' ),
                'request_failed'        => __( 'Request failed', 'pryvus-assist-my-shop-conversational-product-search' ),
                'limit_reached'         => __( 'Query limit reached', 'pryvus-assist-my-shop-conversational-product-search' ),
                'failed_fetch_progress' => __( 'Failed to fetch progress', 'pryvus-assist-my-shop-conversational-product-search' ),
                'sync_in_progress'      => __( 'Sync in progress...', 'pryvus-assist-my-shop-conversational-product-search' ),
                'sync_complete'         => __( 'Sync complete — last sync:', 'pryvus-assist-my-shop-conversational-product-search' ),
                'error_polling'         => __( 'Error polling sync progress', 'pryvus-assist-my-shop-conversational-product-search' ),
                'scheduling_sync'       => __( 'Scheduling background sync...', 'pryvus-assist-my-shop-conversational-product-search' ),
                'sync_scheduled'        => __( 'Background sync scheduled — polling progress...', 'pryvus-assist-my-shop-conversational-product-search' ),
                'sync_failed'           => __( 'Sync failed:', 'pryvus-assist-my-shop-conversational-product-search' ),
                'failed_schedule'       => __( 'Failed to schedule sync', 'pryvus-assist-my-shop-conversational-product-search' ),
                'overall'               => __( 'Overall:', 'pryvus-assist-my-shop-conversational-product-search' ),
                'of'                    => __( 'of', 'pryvus-assist-my-shop-conversational-product-search' ),
                'items'                 => __( 'items', 'pryvus-assist-my-shop-conversational-product-search' ),
                'currently_syncing'     => __( 'Currently syncing:', 'pryvus-assist-my-shop-conversational-product-search' ),
                'unknown'               => __( 'Unknown', 'pryvus-assist-my-shop-conversational-product-search' ),
                'plan_unknown'          => __( 'Unknown plan', 'pryvus-assist-my-shop-conversational-product-search' ),
                'request_limit'         => __( 'Request limit', 'pryvus-assist-my-shop-conversational-product-search' ),
                'requests_used'         => __( 'Requests used', 'pryvus-assist-my-shop-conversational-product-search' ),
                'requests_remaining'    => __( 'Requests remaining', 'pryvus-assist-my-shop-conversational-product-search' ),
                'billing_cycle'         => __( 'Billing cycle', 'pryvus-assist-my-shop-conversational-product-search' ),
                'not_available'         => __( 'Not available', 'pryvus-assist-my-shop-conversational-product-search' ),
                'not_connected_yet'     => __( 'Connect the plugin to load your current plan and limits.', 'pryvus-assist-my-shop-conversational-product-search' ),
            ],
        ] );

        if ( 'settings_page_assistmyshop-settings' === $hook_suffix ) {
            wp_enqueue_style(
                'assistmyshop-styling-tools',
                ASSISTMYSHOP_URL . $styling_tools_css,
                [],
                (string) $this->get_asset_version( $styling_tools_css )
            );

            wp_enqueue_script(
                'assistmyshop-styling-tools',
                ASSISTMYSHOP_URL . $styling_tools_js,
                [],
                (string) $this->get_asset_version( $styling_tools_js ),
                true
            );

            wp_localize_script( 'assistmyshop-styling-tools', 'AssistMyShopStylingTools', [
                'hello_prompt' => __( 'Hello! How can I help you today?', 'pryvus-assist-my-shop-conversational-product-search' ),
                'presets'      => $this->get_style_presets(),
            ] );
        }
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
        if ( is_string( $min_path ) && file_exists( ASSISTMYSHOP_PATH . $min_path ) ) {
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
        $full_path = ASSISTMYSHOP_PATH . $relative_path;
        if ( file_exists( $full_path ) ) {
            return (int) filemtime( $full_path );
        }

        return 1;
    }

	/**
	 * Register admin menu page.
	 *
	 * Adds the Assist My Shop settings page under the WordPress Settings menu.
	 *
	 * @since  1.0.0
	 * @return void
	 */
	public function add_admin_menu(): void {
		add_submenu_page(
			'options-general.php',
			'Assist My Shop Settings',
			'Assist My Shop',
			'manage_options',
			'assistmyshop-settings',
			[ $this, 'admin_page' ]
		);
	}

	/**
	 * Render the admin settings page.
	 *
	 * Handles form submissions for general settings and styling options,
	 * displays tabbed interface for configuration, and shows sync status.
	 *
	 * @since  1.0.0
	 * @return void
	 */
	public function admin_page(): void {
        // Handle form submissions with nonce and capability checks
        if ( isset( $_POST['submit'] ) ) {
            // Verify nonce (will die with message on failure)
            check_admin_referer( 'assistmyshop_save_settings', 'assistmyshop_settings_nonce' );

            // Verify user capability
            if ( ! current_user_can( 'manage_options' ) ) {
                echo '<div class="notice notice-error"><p>' . esc_html__( 'Insufficient permissions to save settings.', 'pryvus-assist-my-shop-conversational-product-search' ) . '</p></div>';
            } else {
                $this->handle_submit( $_POST );
            }
        }

		// Get current tab
		$current_tab = isset( $_GET['tab'] ) ? sanitize_text_field( wp_unslash( $_GET['tab'] ) ) : 'general';

		// Get current values
		$api_key             = get_option( 'assistmyshop_api_key', '' );
		$enabled             = get_option( 'assistmyshop_enabled', '1' );
		$selected_post_types = get_option( 'assistmyshop_post_types', [ 'product' ] );

		// Get available post types
		$available_post_types = get_post_types( [ 'public' => true ], 'objects' );
		// Remove attachment from the list as it's not useful for AI
		unset( $available_post_types['attachment'] );

		// Get styling options
		extract(ASSISTMYSHOP_WP_Plugin::get_style_options());

		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Assist My Shop Settings', 'pryvus-assist-my-shop-conversational-product-search' ); ?></h1>

			<!-- Tab Navigation -->
			<nav class="nav-tab-wrapper">
				<a href="?page=assistmyshop-settings&tab=general"
				   class="nav-tab <?php echo $current_tab === 'general' ? 'nav-tab-active' : ''; ?>"><?php esc_html_e( 'General Settings', 'pryvus-assist-my-shop-conversational-product-search' ); ?></a>
				<a href="?page=assistmyshop-settings&tab=styling"
				   class="nav-tab <?php echo $current_tab === 'styling' ? 'nav-tab-active' : ''; ?>"><?php esc_html_e( 'Chat Styling', 'pryvus-assist-my-shop-conversational-product-search' ); ?></a>
			</nav>

			<?php
            if ( $current_tab === 'general' ) {
			    include ASSISTMYSHOP_PATH . '/templates/admin/admin-general-settings.php';
            } elseif ( $current_tab === 'styling' ) {
                include ASSISTMYSHOP_PATH . '/templates/admin/admin-styling-settings.php';
			}
            ?>
		</div>

        <?php
    }

    /**
     * Render media selector field for assistant icon.
     *
     * @return void Outputs HTML for image preview and controls.
     */
    private function output_photo_icon_field() {
        $media_id = get_option( 'assistmyshop_photo_icon' );
        $media_url = $media_id ? wp_get_attachment_url( $media_id ) : '';
        ?>
        <input type="hidden" id="assistmyshop_photo_icon" name="assistmyshop_photo_icon" value="<?php echo esc_attr( $media_id ); ?>" class="custom_media_url" />
        <img id="assistmyshop_photo_image_preview"
             src="<?php echo esc_attr( $media_url ); ?>"
             class="ams-photo-image-preview <?php echo $media_id ? '' : 'is-hidden'; ?>"
        />
        <button class="button assistmyshop_photo_media_upload"><?php esc_html_e( 'Upload Image', 'pryvus-assist-my-shop-conversational-product-search' ); ?></button>
        <button class="button assistmyshop_photo_media_remove"
                class="<?php echo $media_id ? '' : 'is-hidden'; ?>"><?php esc_html_e( 'Remove Image', 'pryvus-assist-my-shop-conversational-product-search' ); ?></button>
        <?php
    }

    /**
     * Render a text input field for an option-backed setting.
     *
     * @param string $option_name Option name stored in WordPress.
     * @return void Outputs sanitized text input markup.
     */
    private function output_text_field( string $option_name ): void {
        $value = get_option( $option_name, '' );
        ?>
        <input
            type="text"
            name="<?php echo esc_attr( $option_name ); ?>"
            value="<?php echo esc_attr( (string) $value ); ?>"
            class="regular-text"
        />
        <?php
    }

    /**
     * Persist submitted styling options.
     *
     * @param array<string, mixed> $POST Sanitized request payload.
     * @return void Updates style-related options.
     */
    private function update_styling_options( array $POST ): void {
        foreach ( $this->global_styling_options as $option_pair ) {
            $option_name     = $option_pair[0];
            $option_callback = $option_pair[1];
            if ( isset( $POST[ $option_name ] ) ) {
                update_option( $option_name, call_user_func( $option_callback, $POST[ $option_name ] ) );
            }
        }
    }

    /**
     * Persist submitted general settings options.
     *
     * @param array<string, mixed> $POST Request payload.
     * @return void Updates API key, enable flag and synced post types.
     */
    private function update_general_options( array $POST ) {
        if ( update_option( 'assistmyshop_api_key', sanitize_text_field( wp_unslash( $POST['api_key'] ) ) ) ) {
            ASSISTMYSHOP_Api_Messenger::get()->reload_credentials();
        }
        update_option( 'assistmyshop_enabled', isset( $POST['enabled'] ) ? '1' : '0' );
        // Always use OpenAI (ChatGPT)
        update_option( 'assistmyshop_ai_model', 'openai' );

        // Handle post types selection
        $selected_post_types = isset( $POST['post_types'] )
                ? array_map( 'sanitize_text_field', $POST['post_types'] )
                : [];
        update_option( 'assistmyshop_post_types', $selected_post_types );

        // Sync engine selection.
        $engine = 'batcher';
        if ( isset( $POST['sync_engine'] ) && $POST['sync_engine'] === 'action_scheduler' ) {
            $engine = 'action_scheduler';
        }
        update_option( 'assistmyshop_sync_engine', $engine );
    }

    /**
     * Route settings form submission by active tab.
     *
     * @param array<string, mixed> $POST Request payload.
     * @return void Saves settings and shows admin notice.
     */
    private function handle_submit( array $POST ): void {
        if ( isset( $POST['tab'] ) && $POST['tab'] === 'styling' ) {
            // Handle styling options
            $this->update_styling_options( $POST );

            echo '<div class="notice notice-success"><p>' . esc_html__( 'Styling settings saved!', 'pryvus-assist-my-shop-conversational-product-search' ) . '</p></div>';
        } else {
            // Handle general settings
            $this->update_general_options( $POST );

            echo '<div class="notice notice-success"><p>' . esc_html__( 'Settings saved! Store sync has been scheduled in the background.', 'pryvus-assist-my-shop-conversational-product-search' ) . '</p></div>';

        }
    }
    /**
     * Register styling option names and sanitizers.
     *
     * @return void Populates sanitizer map for styling save flow.
     */
    private function set_global_styling_options(): void {
        $this->global_styling_options = [
            [ 'assistmyshop_primary_gradient_start', 'sanitize_hex_color' ],
            [ 'assistmyshop_primary_gradient_end', 'sanitize_hex_color' ],
            [ 'assistmyshop_primary_gradient_color', 'sanitize_hex_color' ],
            [ 'assistmyshop_primary_color', 'sanitize_hex_color' ],
            [ 'assistmyshop_primary_hover', 'sanitize_hex_color' ],
            [ 'assistmyshop_secondary_color', 'sanitize_hex_color' ],
            [ 'assistmyshop_text_primary', 'sanitize_hex_color' ],
            [ 'assistmyshop_text_secondary', 'sanitize_hex_color' ],
            [ 'assistmyshop_text_light', 'sanitize_hex_color' ],
            [ 'assistmyshop_background', 'sanitize_hex_color' ],
            [ 'assistmyshop_background_light', 'sanitize_hex_color' ],
            [ 'assistmyshop_border_color', 'sanitize_hex_color' ],
            [ 'assistmyshop_border_light', 'sanitize_hex_color' ],
            [ 'assistmyshop_photo_icon', 'sanitize_text_field' ],
            [ 'assistmyshop_assistant_name', 'sanitize_text_field' ],
            [ 'assistmyshop_chat_title', 'sanitize_text_field' ],
            [ 'assistmyshop_widget_title_color', 'sanitize_hex_color' ]
        ];
    }

    /**
     * Return predefined color preset configuration.
     *
     * @return array<string, array<string, string>> Preset map keyed by preset id.
     */
    private function get_style_presets(): array {
        return [
            'light' => [
                'assistmyshop_widget_title_color'    => '#ffffff',
                'assistmyshop_primary_gradient_start'=> '#667eea',
                'assistmyshop_primary_gradient_end'  => '#764ba2',
                'assistmyshop_primary_gradient_color'=> '#ffffff',
                'assistmyshop_primary_color'         => '#764ba2',
                'assistmyshop_primary_hover'         => '#6769cb',
                'assistmyshop_secondary_color'       => '#6769cb',
                'assistmyshop_text_primary'          => '#333333',
                'assistmyshop_text_secondary'        => '#666666',
                'assistmyshop_text_light'            => '#999999',
                'assistmyshop_background'            => '#ffffff',
                'assistmyshop_background_light'      => '#f8f9fa',
                'assistmyshop_border_color'          => '#e0e0e0',
                'assistmyshop_border_light'          => '#dddddd',
            ],
            'dark' => [
                'assistmyshop_widget_title_color'    => '#ffffff',
                'assistmyshop_primary_gradient_start'=> '#7b2ff7',
                'assistmyshop_primary_gradient_end'  => '#f107a3',
                'assistmyshop_primary_gradient_color'=> '#fefcff',
                'assistmyshop_primary_color'         => '#b144ff',
                'assistmyshop_primary_hover'         => '#cc66ff',
                'assistmyshop_secondary_color'       => '#6f59d9',
                'assistmyshop_text_primary'          => '#efe9ff',
                'assistmyshop_text_secondary'        => '#c2b7dc',
                'assistmyshop_text_light'            => '#9788bd',
                'assistmyshop_background'            => '#16052f',
                'assistmyshop_background_light'      => '#22103d',
                'assistmyshop_border_color'          => '#5e3f8f',
                'assistmyshop_border_light'          => '#7d61b0',
            ],
            'warm_pastel' => [
                'assistmyshop_widget_title_color'    => '#ffffff',
                'assistmyshop_primary_gradient_start'=> '#d57a8c',
                'assistmyshop_primary_gradient_end'  => '#c9875e',
                'assistmyshop_primary_gradient_color'=> '#ffffff',
                'assistmyshop_primary_color'         => '#bc6b53',
                'assistmyshop_primary_hover'         => '#a95a45',
                'assistmyshop_secondary_color'       => '#b8899f',
                'assistmyshop_text_primary'          => '#2f2521',
                'assistmyshop_text_secondary'        => '#5b4b45',
                'assistmyshop_text_light'            => '#8a7a73',
                'assistmyshop_background'            => '#fff8f3',
                'assistmyshop_background_light'      => '#f7e5db',
                'assistmyshop_border_color'          => '#e2c6b8',
                'assistmyshop_border_light'          => '#edd8cd',
            ],
            'clean' => [
                'assistmyshop_widget_title_color'    => '#ffffff',
                'assistmyshop_primary_gradient_start'=> '#1f7ae0',
                'assistmyshop_primary_gradient_end'  => '#24b3ff',
                'assistmyshop_primary_gradient_color'=> '#ffffff',
                'assistmyshop_primary_color'         => '#1889eb',
                'assistmyshop_primary_hover'         => '#0f76ce',
                'assistmyshop_secondary_color'       => '#23a8f6',
                'assistmyshop_text_primary'          => '#1f2937',
                'assistmyshop_text_secondary'        => '#4b5563',
                'assistmyshop_text_light'            => '#9ca3af',
                'assistmyshop_background'            => '#ffffff',
                'assistmyshop_background_light'      => '#f4f9ff',
                'assistmyshop_border_color'          => '#d5e6f7',
                'assistmyshop_border_light'          => '#e7f0fa',
            ],
        ];
    }

    /**
     * Handle AJAX connection validation request.
     *
     * @return void Sends JSON response with connectivity status.
     */
    public function handle_connection_check(): void {
        check_ajax_referer( 'assistmyshop_sync', 'nonce' );

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( [ 'message' => __( 'Insufficient permissions', 'pryvus-assist-my-shop-conversational-product-search' ) ], 403 );
        }

        $force_refresh = ! empty( $_POST['refresh'] );
        $result = ASSISTMYSHOP_Api_Messenger::get()->get_store_status_snapshot( $force_refresh );
        wp_send_json_success( [
            'connected' => ! empty( $result['success'] ),
            'message'   => $result['message'] ?? '',
            'limit_reached' => ! empty( $result['limit_reached'] ),
            'store_info' => $result['store_info'] ?? [],
            'plan_info' => $result['plan_info'] ?? [],
        ] );
    }

}
