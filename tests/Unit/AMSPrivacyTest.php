<?php

declare( strict_types=1 );

use PHPUnit\Framework\TestCase;

if ( ! class_exists( 'WC_Order' ) ) {
	class WC_Order {
		public function get_meta( string $key ) {}
		public function get_status() {}
	}
}

require_once __DIR__ . '/../../includes/privacy/class-ams-privacy.php';

final class AMSPrivacyTest extends TestCase {
	private function manager(): AMS_Privacy {
		return ( new ReflectionClass( AMS_Privacy::class ) )->newInstanceWithoutConstructor();
	}

	public function test_fulfilled_order_is_not_consent_to_share_personal_data(): void {
		foreach ( [ 'completed', 'processing', 'on-hold' ] as $status ) {
			$order = $this->createMock( WC_Order::class );
			$order->method( 'get_meta' )->willReturn( '' );
			$order->method( 'get_status' )->willReturn( $status );
			$this->assertFalse( $this->manager()->detect_consent( $order ) );
		}
	}

	public function test_explicit_consent_is_honored(): void {
		$order = $this->createMock( WC_Order::class );
		$order->method( 'get_meta' )->willReturn( '1' );
		$this->assertTrue( $this->manager()->detect_consent( $order ) );
	}
}
