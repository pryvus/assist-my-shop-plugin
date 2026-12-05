<?php

declare( strict_types=1 );

use PHPUnit\Framework\TestCase;

if ( ! class_exists( 'WC_Order' ) ) {
	class WC_Order {
		public function get_meta( string $key ) {}
		public function get_status() {}
	}
}

require_once __DIR__ . '/../../includes/privacy/contest/interface-assistmyshop-consent-adapter.php';
require_once __DIR__ . '/../../includes/privacy/contest/adapters/class-assistmyshop-cookieyes-adapter.php';
require_once __DIR__ . '/../../includes/privacy/class-assistmyshop-privacy.php';

final class AssistMyShopPrivacyTest extends TestCase {
	private function manager(): ASSISTMYSHOP_Privacy {
		return ( new ReflectionClass( ASSISTMYSHOP_Privacy::class ) )->newInstanceWithoutConstructor();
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

	public function test_active_cookieyes_does_not_infer_consent_from_order_status(): void {
		$adapter = new class extends ASSISTMYSHOP_CookieYes_Adapter {
			public function is_plugin_active(): bool {
				return true;
			}
		};
		$manager = $this->manager();
		$manager->register_adapter( $adapter );

		foreach ( [ 'completed', 'processing', 'on-hold' ] as $status ) {
			$order = $this->createMock( WC_Order::class );
			$order->method( 'get_meta' )->willReturn( '' );
			$order->method( 'get_status' )->willReturn( $status );
			$this->assertFalse( $manager->detect_consent( $order ), $status );
		}
	}

	public function test_active_cookieyes_accepts_explicit_order_consent(): void {
		$adapter = new class extends ASSISTMYSHOP_CookieYes_Adapter {
			public function is_plugin_active(): bool {
				return true;
			}
		};
		$manager = $this->manager();
		$manager->register_adapter( $adapter );
		$order = $this->createMock( WC_Order::class );
		$order->method( 'get_meta' )->willReturnCallback(
			static fn( string $key ) => $key === '_cookieyes_consent' ? '1' : ''
		);
		$this->assertTrue( $manager->detect_consent( $order ) );
	}
}
