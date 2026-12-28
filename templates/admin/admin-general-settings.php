<?php
/**
 * Admin General Settings Template
 *
 * This template displays the general settings page for the Woo AI plugin.
 *
 * @package Woo_AI
 *
 * @var string   $enabled               Whether the Assist My Shop is enabled.
 * @var string   $api_url               The SaaS backend API URL.
 * @var string   $api_key               The store's API key.
 * @var array    $available_post_types  Available post types for syncing.
 * @var array    $selected_post_types   Currently selected post types.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$assistmyshop_store_status_snapshot = ASSISTMYSHOP_Api_Messenger::get()->get_store_status_snapshot();
if ( ! empty( $assistmyshop_store_status_snapshot['success'] ) && ! empty( $assistmyshop_store_status_snapshot['limit_reached'] ) ) :
	?>
	<div class="notice notice-error">
		<p><?php esc_html_e( 'Your store has reached its query limit. The chat widget is hidden on the storefront until requests become available again or the plan is upgraded.', 'pryvus-assist-my-shop-conversational-product-search' ); ?></p>
	</div>
	<?php
endif;
?>

<form method="post" action="">
    <?php wp_nonce_field( 'assistmyshop_save_settings', 'assistmyshop_settings_nonce' ); ?>
	<input type="hidden" name="tab" value="general">
	<table class="form-table">
		<tr>
				<th scope="row"><?php esc_html_e( 'Connection Status', 'pryvus-assist-my-shop-conversational-product-search' ); ?></th>
				<td>
					<div class="ams-status-card">
						<div class="ams-status-card__header">
							<strong><?php esc_html_e( 'Status', 'pryvus-assist-my-shop-conversational-product-search' ); ?></strong>
						</div>
						<div class="ams-status-card__body">
							<span id="ams-connection-indicator" class="ams-connection-indicator"></span>
							<span id="ams-connection-status-text" class="ams-status-card__value"><?php esc_html_e( 'Checking connection...', 'pryvus-assist-my-shop-conversational-product-search' ); ?></span>
						</div>
						<div class="ams-status-card__message"><?php esc_html_e( 'Live status of plugin connection to backend API.', 'pryvus-assist-my-shop-conversational-product-search' ); ?></div>
					</div>
				</td>
		</tr>
		<tr>
			<th scope="row"><?php esc_html_e( 'Current Plan & Limits', 'pryvus-assist-my-shop-conversational-product-search' ); ?></th>
			<td>
				<div id="ams-plan-summary" class="ams-plan-summary">
					<div class="ams-plan-summary__header">
						<strong id="ams-plan-name"><?php esc_html_e( 'Loading...', 'pryvus-assist-my-shop-conversational-product-search' ); ?></strong>
						<button type="button" id="ams-refresh-store-status" class="ams-plan-summary__refresh">
							<?php esc_html_e( 'Refresh', 'pryvus-assist-my-shop-conversational-product-search' ); ?>
						</button>
					</div>
					<div id="ams-plan-status-message" class="ams-plan-summary__message">
						<?php esc_html_e( 'Connect the plugin to load your current plan and limits.', 'pryvus-assist-my-shop-conversational-product-search' ); ?>
					</div>
					<div id="ams-plan-usage" class="ams-plan-summary__usage ams-hidden">-</div>
					<div id="ams-plan-progress" class="ams-plan-summary__progress ams-hidden" aria-hidden="true">
						<div id="ams-plan-progress-bar" class="ams-plan-summary__progress-bar"></div>
					</div>
					<div class="ams-plan-summary__hint">
						<?php esc_html_e( 'Usage updates automatically every 5 minutes. Use Refresh to update it immediately after a plan or billing change.', 'pryvus-assist-my-shop-conversational-product-search' ); ?>
					</div>
				</div>
			</td>
		</tr>
		<tr>
			<th scope="row"><?php esc_html_e( 'Enable Assist My Shop', 'pryvus-assist-my-shop-conversational-product-search' ); ?></th>
			<td>
				<input type="checkbox" name="enabled" value="1" <?php checked( $enabled, '1' ); ?> />
				<p class="description"><?php esc_html_e( 'Enable the AI chat widget on your store', 'pryvus-assist-my-shop-conversational-product-search' ); ?></p>
			</td>
		</tr>
		<tr>
			<th scope="row"><label for="assistmyshop-api-key"><?php esc_html_e( 'API Key', 'pryvus-assist-my-shop-conversational-product-search' ); ?></label></th>
			<td>
				<input type="text" id="assistmyshop-api-key" name="api_key" autocomplete="off" spellcheck="false" aria-describedby="assistmyshop-key-help" value="<?php echo esc_attr( $api_key ); ?>"
				       class="regular-text" required/>
				<p id="assistmyshop-key-help" class="description">
					<?php if ( empty( $api_key ) ) : ?>
						<a href="https://app.assistmyshop.com/registry" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Create a free account', 'pryvus-assist-my-shop-conversational-product-search' ); ?></a>
						&middot;
					<?php endif; ?>
					<a href="https://app.assistmyshop.com/stores" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Find my store key', 'pryvus-assist-my-shop-conversational-product-search' ); ?></a>
					<br>
					<?php esc_html_e( 'Open or add this store in Assist My Shop. Copy its Consumer Key here. Keep the Consumer Secret private.', 'pryvus-assist-my-shop-conversational-product-search' ); ?>
				</p>
			</td>
		</tr>
		<tr>
			<th scope="row"><?php esc_html_e( 'Sync Engine', 'pryvus-assist-my-shop-conversational-product-search' ); ?></th>
			<td>
				<?php $assistmyshop_sync_engine = get_option( 'assistmyshop_sync_engine', 'batcher' ); ?>
				<fieldset>
					<label>
						<input type="radio" name="sync_engine" value="batcher" <?php checked( $assistmyshop_sync_engine, 'batcher' ); ?> />
						<?php esc_html_e( 'Batcher (default)', 'pryvus-assist-my-shop-conversational-product-search' ); ?>
					</label><br>
					<label>
						<input type="radio" name="sync_engine" value="action_scheduler" <?php checked( $assistmyshop_sync_engine, 'action_scheduler' ); ?> />
						<?php esc_html_e( 'Action Scheduler jobs (50 items per job)', 'pryvus-assist-my-shop-conversational-product-search' ); ?>
					</label>
					<p class="description"><?php esc_html_e( 'Batcher uses the internal queue with cron-driven chunking. Action Scheduler schedules one job per 50 items; jobs run sequentially in the assist-my-shop group.', 'pryvus-assist-my-shop-conversational-product-search' ); ?></p>
				</fieldset>
			</td>
		</tr>
		<tr>
			<th scope="row"><?php esc_html_e( 'Content Types to Sync', 'pryvus-assist-my-shop-conversational-product-search' ); ?></th>
			<td>
				<fieldset>
					<legend class="screen-reader-text"><span><?php esc_html_e( 'Content Types', 'pryvus-assist-my-shop-conversational-product-search' ); ?></span></legend>
					<?php foreach ( $available_post_types as $post_type => $post_type_object ): ?>
						<label>
								<input type="checkbox" name="post_types[]"
								       value="<?php echo esc_attr( $post_type ); ?>"
									<?php checked( in_array( $post_type, $selected_post_types ) ); ?> />
								<?php echo esc_html( $post_type_object->labels->name ); ?>
								<span class="ams-post-type-code">(<?php echo esc_html( $post_type ); ?>)</span>
							</label><br>
						<?php endforeach; ?>
					<p class="description"><?php esc_html_e( 'Select which content types the AI should have knowledge about. Products are recommended for e-commerce stores.', 'pryvus-assist-my-shop-conversational-product-search' ); ?></p>
				</fieldset>
			</td>
		</tr>
	</table>
	<?php if ( empty( $api_key ) ) : ?>
		<p><?php esc_html_e( 'Select Products, enable the widget and save changes. Once connected, sync your products and ask the widget about a published product on your storefront.', 'pryvus-assist-my-shop-conversational-product-search' ); ?></p>
	<?php endif; ?>
	<?php submit_button(); ?>
</form>

<h2><?php esc_html_e( 'Data Sync Status', 'pryvus-assist-my-shop-conversational-product-search' ); ?></h2>
<p>
	<?php
	printf(
		'%s %s',
		esc_html__( 'Last sync:', 'pryvus-assist-my-shop-conversational-product-search' ),
		esc_html( get_option( 'assistmyshop_last_sync', esc_html__( 'Never', 'pryvus-assist-my-shop-conversational-product-search' ) ) )
	);
	?>
</p>
<?php
$assistmyshop_batcher = null;
$assistmyshop_sync_progress = null;
$assistmyshop_active_engine = get_option( 'assistmyshop_sync_engine', 'batcher' );

if ( $assistmyshop_active_engine === 'batcher' && class_exists( 'ASSISTMYSHOP_Batcher' ) ) {
	$assistmyshop_batcher = new ASSISTMYSHOP_Batcher();
	$assistmyshop_sync_progress = $assistmyshop_batcher->get_sync_progress_snapshot();
}

if ( ! $assistmyshop_sync_progress ) {
	$assistmyshop_sync_progress = get_option( 'assistmyshop_sync_progress', null );
}

if ( is_array( $assistmyshop_sync_progress ) && ! empty( $assistmyshop_sync_progress ) ) {
	if ( isset( $assistmyshop_sync_progress['total'] ) ) {
		$assistmyshop_total = (int) $assistmyshop_sync_progress['total'];
	} elseif ( isset( $assistmyshop_sync_progress['overall_total'] ) ) {
		$assistmyshop_total = (int) $assistmyshop_sync_progress['overall_total'];
	} else {
		$assistmyshop_total = 0;
	}

	if ( isset( $assistmyshop_sync_progress['processed'] ) ) {
		$assistmyshop_processed = (int) $assistmyshop_sync_progress['processed'];
	} elseif ( isset( $assistmyshop_sync_progress['overall_processed'] ) ) {
		$assistmyshop_processed = (int) $assistmyshop_sync_progress['overall_processed'];
	} else {
		$assistmyshop_processed = 0;
	}

	$assistmyshop_percent = $assistmyshop_total > 0 ? (int) round( ( $assistmyshop_processed / $assistmyshop_total ) * 100 ) : 0;
	$status = isset( $assistmyshop_sync_progress['status'] ) ? (string) $assistmyshop_sync_progress['status'] : 'in_progress';

	echo '<div class="notice notice-info inline">';
	if ( $status === 'queued' ) {
		echo '<p><strong>' . esc_html__( 'Background sync queued.', 'pryvus-assist-my-shop-conversational-product-search' ) . '</strong> ' . esc_html__( 'Waiting for worker...', 'pryvus-assist-my-shop-conversational-product-search' ) . '</p>';
	} elseif ( $status === 'completed' ) {
		echo '<p><strong>' . esc_html__( 'Last sync completed.', 'pryvus-assist-my-shop-conversational-product-search' ) . '</strong></p>';
	}
	echo '<p><strong>' . esc_html__( 'Progress:', 'pryvus-assist-my-shop-conversational-product-search' ) . '</strong> '
		. esc_html( (string) $assistmyshop_processed ) . ' '
		. esc_html__( 'of', 'pryvus-assist-my-shop-conversational-product-search' ) . ' '
		. esc_html( (string) $assistmyshop_total ) . ' '
		. esc_html__( 'items', 'pryvus-assist-my-shop-conversational-product-search' )
		. ' (' . esc_html( (string) $assistmyshop_percent ) . '%)</p>';

	if ( ! empty( $assistmyshop_sync_progress['current_post_type'] ) ) {
		$assistmyshop_current_total = isset( $assistmyshop_sync_progress['current_total'] ) ? (int) $assistmyshop_sync_progress['current_total'] : 0;
		$assistmyshop_current_processed = isset( $assistmyshop_sync_progress['current_processed'] ) ? (int) $assistmyshop_sync_progress['current_processed'] : 0;
		echo '<p>';
		printf(
			// translators: 1: content type, 2: processed item count, 3: total item count.
			esc_html__( 'Currently syncing: %1$s (%2$d of %3$d)', 'pryvus-assist-my-shop-conversational-product-search' ),
			esc_html( (string) $assistmyshop_sync_progress['current_post_type'] ),
			esc_html( (string) $assistmyshop_current_processed ),
			esc_html( (string) $assistmyshop_current_total )
		);
		echo '</p>';
	}
	echo '</div>';
}

$assistmyshop_debug_active_job = [];
$assistmyshop_debug_queue_items = [];
if ( $assistmyshop_batcher instanceof ASSISTMYSHOP_Batcher ) {
	$assistmyshop_debug_active_job = $assistmyshop_batcher->get_active_job();
	$assistmyshop_debug_queue_items = $assistmyshop_batcher->get_queue_items();
}
?>
<p>
	<button type="button" class="button" id="ams-sync-now"><?php esc_html_e( 'Sync Now', 'pryvus-assist-my-shop-conversational-product-search' ); ?></button>
		<span id="sync-status" class="ams-sync-status"></span>
	</p>
<?php  if (defined( 'WP_DEBUG' ) && WP_DEBUG ) : ?>
<h3>Sync Queue Debug</h3>
<p class="description">Raw queue data for debugging.</p>
<p><strong>Active job:</strong></p>
<pre style="max-height:220px; overflow:auto; background:#f6f7f7; border:1px solid #dcdcde; padding:10px;"><?php echo esc_html( wp_json_encode( $assistmyshop_debug_active_job, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES ) ?: '{}' ); ?></pre>
<p><strong>Queued requests:</strong></p>
<pre style="max-height:260px; overflow:auto; background:#f6f7f7; border:1px solid #dcdcde; padding:10px;"><?php echo esc_html( wp_json_encode( $assistmyshop_debug_queue_items, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES ) ?: '[]' ); ?></pre>

<div id="ams-sync-progress-container" style="display:none; margin-top:10px; max-width:480px;">
	<div style="background:#eee; border:1px solid #ddd; height:18px; border-radius:3px; overflow:hidden;">
		<div id="ams-sync-progress" style="height:100%; width:0%; background:linear-gradient(90deg,#6bb9f0,#2b9cf3);"></div>
	</div>
</div>
<?php endif; ?>
