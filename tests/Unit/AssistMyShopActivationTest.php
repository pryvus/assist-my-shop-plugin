<?php

declare( strict_types=1 );

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../../includes/class-assistmyshop-chat-manager.php';

function check_ajax_referer( $action, $field ) {}
function sanitize_text_field( $value ) { return $value; }
function wp_unslash( $value ) { return $value; }
function is_user_logged_in() { return false; }
function is_wp_error( $response ) { return false; }
function wp_send_json( $response ) {}
function current_user_can( $capability ) {
	return $capability === ( $GLOBALS['assistmyshop_test_capability'] ?? '' );
}

final class AssistMyShopActivationTest extends TestCase {
	public function test_manager_flag_uses_capabilities_instead_of_posted_input(): void {
		$original = $_POST;
		$reflection = new ReflectionClass( ASSISTMYSHOP_Chat_Manager::class );
		$chat = $reflection->newInstanceWithoutConstructor();
		$property = $reflection->getProperty( 'api_messenger' );
		if ( PHP_VERSION_ID < 80100 ) {
			$property->setAccessible( true );
		}
		$property->setValue( $chat, ASSISTMYSHOP_Api_Messenger::get() );
		try {
			foreach ( [ 'manage_options', 'manage_woocommerce', 'read' ] as $capability ) {
				$GLOBALS['assistmyshop_test_capability'] = $capability;
				$_POST = [ 'message' => 'Hat', 'is_store_manager' => 'read' === $capability ];
				$chat->handle_chat_request();
				$request = array_pop( ASSISTMYSHOP_Api_Messenger::$requests );
				self::assertSame( '/chat', $request['endpoint'] );
				self::assertSame( 'read' !== $capability, $request['data']['is_store_manager'] );
			}
		} finally {
			$_POST = $original;
			unset( $GLOBALS['assistmyshop_test_capability'] );
		}
	}
}
