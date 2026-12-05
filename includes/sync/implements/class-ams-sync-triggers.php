<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ASSIMYSH_Sync_Triggers {
	private ASSIMYSH_Sync_TriggerWP $wp_triggers;
	private ASSIMYSH_Sync_TriggerWC $wc_triggers;

	public function __construct( ASSIMYSH_Sync_Orchestrator $orchestrator ) {
		$this->wp_triggers = new ASSIMYSH_Sync_TriggerWP( $orchestrator );
		$this->wc_triggers = new ASSIMYSH_Sync_TriggerWC( $orchestrator );
	}

	public function register(): void {
		$this->wp_triggers->register();
		$this->wc_triggers->register();
	}
}
