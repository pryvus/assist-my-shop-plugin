<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Debug logging that uses WordPress' configured PHP error log.
 */
trait ASSISTMYSHOP_Trait_Logger {
    public static function enabled(): bool {
        return defined( 'WP_DEBUG' ) && WP_DEBUG && defined( 'WP_DEBUG_LOG' ) && WP_DEBUG_LOG;
    }

    /**
     * Remove credentials from nested context before logging.
     *
     * @param mixed $data Log context.
     * @return mixed Redacted context.
     */
    public static function sanitize_for_log( $data ) {
        if ( ! is_array( $data ) ) {
            return $data;
        }

        $clean = [];
        foreach ( $data as $key => $value ) {
            $clean[ $key ] = in_array( (string) $key, [ 'api_key', 'customer_token', 'Authorization' ], true )
                ? '[redacted]'
                : self::sanitize_for_log( $value );
        }
        return $clean;
    }

    /**
     * Write diagnostic metadata only when WordPress debug logging is enabled.
     *
     * @param string $message Log message.
     * @param mixed  $context Optional metadata.
     * @param string $level Severity label.
     */
    public static function log( string $message, $context = null, string $level = 'info' ): void {
        if ( ! self::enabled() ) {
            return;
        }

        $details = $context === null ? '' : ' ' . wp_json_encode( self::sanitize_for_log( $context ) );
        error_log( 'AMS [' . strtoupper( $level ) . '] ' . $message . $details ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- Explicit WP_DEBUG_LOG only.
    }
}
