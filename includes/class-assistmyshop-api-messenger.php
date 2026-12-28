<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * API communication layer for Assist My Shop SaaS backend.
 */
class ASSISTMYSHOP_Api_Messenger {

	use ASSISTMYSHOP_Trait_Logger;

	private static ?ASSISTMYSHOP_Api_Messenger $instance = null;

	/**
	 * Base URL for the SaaS API endpoint.
	 *
	 * @since 1.0.0
	 * @var mixed
	 */
	private const API_BASE_URL = 'https://api.assistmyshop.com/api/v1';

	/**
	 * API key for authenticating with the SaaS service.
	 *
	 * @since 1.0.0
	 * @var mixed
	 */
	private mixed $store_api_key;

	/**
	 * Cache key for store connection and limit status.
	 *
	 * @var string
	 */
	private const STORE_STATUS_TRANSIENT = 'assistmyshop_store_status_snapshot';

	/**
	 * Constructor.
	 *
	 * @return void Initializes option-backed properties.
	 */
	public function __construct() {
		$this->define_properties();
	}

	/**
	 * Resolve effective API base URL.
	 *
	 * @return string API base URL.
	 */
	private static function get_base_url(): string {
		return defined( 'ASSISTMYSHOP_API_BASE_URL' ) ? ASSISTMYSHOP_API_BASE_URL : self::API_BASE_URL;
	}

	/**
	 * Define class properties from WordPress options.
	 *
	 * Retrieves API URL and API key from the database options.
	 *
	 * @since  1.0.0
	 * @return void
	 */
	private function define_properties(): void {
		$this->store_api_key = get_option( 'assistmyshop_api_key', '' );
	}

	/** Discard cached status and credentials after a merchant changes the key. */
	public function reload_credentials(): void {
		$this->define_properties();
		delete_transient( self::STORE_STATUS_TRANSIENT );
		delete_option( 'assistmyshop_store_id' );
	}

	/**
	 * Send JSON request to SaaS API endpoint.
	 *
	 * @param string               $endpoint API endpoint path.
	 * @param array<string, mixed> $data     Request payload.
	 * @return array<string, mixed> API response payload.
	 */
	public function send_to_saas_api( $endpoint, $data ) {
		if ( $data ) {
			$data['api_key'] = $this->store_api_key;
		}

		$this->log( 'Sending request to SaaS API', [ 'endpoint' => $endpoint ], 'debug' );
		

		$response = wp_remote_post( self::get_base_url() . $endpoint, [
			'headers' => [
				'Content-Type' => 'application/json',
			],
			'body'    => wp_json_encode( $data ),
			'timeout' => 120,
		] );

		if ( is_wp_error( $response ) ) {
			
			$this->log( 'wp_remote_post error', $response->get_error_message(), 'error' );
			
			return [ 'success' => false, 'error' => $response->get_error_message() ];
		}

		$code = (int) wp_remote_retrieve_response_code( $response );
		$body = wp_remote_retrieve_body( $response );
		$this->log( 'SaaS API response', [ 'endpoint' => $endpoint, 'code' => $code ], 'debug' );

		// Treat any 2xx as success
		if ( $code >= 200 && $code < 300 ) {
			$decoded = json_decode( $body, true );
			if ( json_last_error() !== JSON_ERROR_NONE ) {
				return [ 'success' => false, 'error' => 'Invalid JSON response from API' ];
			}
			return $decoded;
		}

		switch ( $code ) {
			case 401:
				return [ 'success' => false, 'error' => 'Unauthorized: Invalid API key' ];
			case 403:
				return [ 'success' => false, 'error' => 'Forbidden: You do not have permission to access this resource' ];
			case 404:
				return [ 'success' => false, 'error' => 'Not Found: Check your API Key' ];
			default:
				return [ 'success' => false, 'error' => 'API error: ' . wp_remote_retrieve_response_message( $response ) ];
		}
	}

	/**
	 * Check whether API key is configured.
	 *
	 * @return bool True when API key is present.
	 */
	public function check_api_key(): bool {
		return ! empty( $this->store_api_key );
	}
	
	/**
	 * Validate API credentials and store access.
	 *
	 * @return array<string, mixed> Connection validation result.
	 */
	public function validate_connection(): array {
		if ( empty( $this->check_api_key() ) ) {
			$result = [
				'success' => false,
				'message' => 'API key is missing or invalid',
			];
			$this->cache_store_status( $result );
			return $result;
		}
		$response = $this->send_to_saas_api('/store/validate', [
			'store_url' => home_url(),
		] );
		if ( $response == null ) {
			$result = [
				'success' => false,
				'message' => 'No response from API',
			];
			$this->cache_store_status( $result );
			return $result;
		}
		$result = [
			'success'    => $response['success'] ?? false,
			'message'    => $response['error'] ?? $response['message'] ?? 'Unknown error',
			'limit_reached' => ! empty( $response['limit_reached'] ),
			'store_info' => is_array( $response['store_info'] ?? null ) ? $response['store_info'] : [],
			'plan_info'  => is_array( $response['plan_info'] ?? null ) ? $response['plan_info'] : [],
		];

		if ( isset( $result['store_info']['id'] ) && is_numeric( $result['store_info']['id'] ) ) {
			update_option( 'assistmyshop_store_id', (int) $result['store_info']['id'], false );
		}

		$this->cache_store_status( $result );

		return $result;
	}

	/**
	 * Return cached store status snapshot and refresh when needed.
	 *
	 * @param bool $force_refresh Whether to bypass cache.
	 * @return array<string, mixed> Store status snapshot.
	 */
	public function get_store_status_snapshot( bool $force_refresh = false ): array {
		if ( ! $force_refresh ) {
			$cached = get_transient( self::STORE_STATUS_TRANSIENT );
			if ( is_array( $cached ) ) {
				return $cached;
			}
		}

		return $this->validate_connection();
	}

	/**
	 * Persist store status snapshot in a transient.
	 *
	 * @param array<string, mixed> $status Store status payload.
	 * @return void
	 */
	private function cache_store_status( array $status ): void {
		$status['checked_at'] = time();
		set_transient( self::STORE_STATUS_TRANSIENT, $status, 5 * MINUTE_IN_SECONDS );
	}


	/**
	 * Get singleton instance.
	 *
	 * @return ASSISTMYSHOP_Api_Messenger Shared instance.
	 */
	public static function get(): ASSISTMYSHOP_Api_Messenger {
		if ( is_null( self::$instance ) && ! ( self::$instance instanceof self ) ) {
			self::$instance = new self();
		}

		return self::$instance;
	}
}
