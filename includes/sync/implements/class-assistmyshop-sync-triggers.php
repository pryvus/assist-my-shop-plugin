<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ASSISTMYSHOP_Sync_Triggers {
	private ASSISTMYSHOP_Sync_TriggerWP $wp_triggers;
	private ASSISTMYSHOP_Sync_TriggerWC $wc_triggers;

	public function __construct( ASSISTMYSHOP_Sync_Orchestrator $orchestrator ) {
		$this->wp_triggers = new ASSISTMYSHOP_Sync_TriggerWP( $orchestrator );
		$this->wc_triggers = new ASSISTMYSHOP_Sync_TriggerWC( $orchestrator );
	}

	public function register(): void {
		$this->wp_triggers->register();
		$this->wc_triggers->register();
	}
}
