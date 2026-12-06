<?php
/**
 * Admin Styling Settings Template
 *
 * @package Woo_AI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<form method="post" action="">
	<?php wp_nonce_field( 'assistmyshop_save_settings', 'assistmyshop_settings_nonce' ); ?>
	<input type="hidden" name="tab" value="styling">
	<p><?php esc_html_e( 'Customize the appearance of your AI chat widget to match your brand.', 'pryvus-assist-my-shop-conversational-product-search' ); ?></p>
	<h2><?php esc_html_e( 'Chat Widget Styling', 'pryvus-assist-my-shop-conversational-product-search' ); ?></h2>

	<table class="form-table">
		<tbody>
		<tr>
			<th><h3><?php esc_html_e( 'Assistant Persona', 'pryvus-assist-my-shop-conversational-product-search' ); ?></h3></th>
		</tr>
		<tr>
			<th><?php esc_html_e( 'Assistant Photo Icon', 'pryvus-assist-my-shop-conversational-product-search' ); ?></th>
			<td>
				<?php $this->output_photo_icon_field(); ?>
				<p class="description"><?php esc_html_e( 'Set assistant photo icon, square images up to 150x150 would be the best fit.', 'pryvus-assist-my-shop-conversational-product-search' ); ?></p>
			</td>
		</tr>
		<tr>
			<th><?php esc_html_e( 'Assistant\'s Name', 'pryvus-assist-my-shop-conversational-product-search' ); ?></th>
			<td>
				<?php $this->output_text_field( 'assistmyshop_assistant_name' ); ?>
				<p class="description"><?php esc_html_e( 'Set assistant\'s name for the intro chat message.', 'pryvus-assist-my-shop-conversational-product-search' ); ?></p>
			</td>
		</tr>
		<tr>
			<th><?php esc_html_e( 'Widget Title', 'pryvus-assist-my-shop-conversational-product-search' ); ?></th>
			<td>
				<?php $this->output_text_field( 'assistmyshop_chat_title' ); ?>
				<p class="description"><?php esc_html_e( 'Set chat widget title (visible if photo icon is not set)', 'pryvus-assist-my-shop-conversational-product-search' ); ?></p>
			</td>
		</tr>
		</tbody>
	</table>

	<h3><?php esc_html_e( 'Chat Widget Appearance', 'pryvus-assist-my-shop-conversational-product-search' ); ?></h3>
	<p><?php esc_html_e( 'Click an element in the preview, choose a color, then save.', 'pryvus-assist-my-shop-conversational-product-search' ); ?></p>

	<div class="ams-styling-layout">
		<div>
			<div id="ams-builder-preview-widget" class="ams-builder-preview-widget">
				<div data-builder-target="header_gradient" class="ams-builder-header">
					<div data-builder-target="header_text" class="ams-builder-header-title"><?php esc_html_e( 'Assist My Shop', 'pryvus-assist-my-shop-conversational-product-search' ); ?></div>
					<div class="ams-builder-close">×</div>
				</div>

				<div data-builder-target="widget_background" class="ams-builder-body">
					<div class="ams-builder-row">
						<div data-builder-target="assistant_bubble_bg" class="ams-builder-bubble ams-builder-bubble-assistant">
							<span data-builder-target="assistant_text" class="ams-builder-text-click"><?php esc_html_e( 'Hello! How can I help you today?', 'pryvus-assist-my-shop-conversational-product-search' ); ?></span>
						</div>
					</div>
					<div class="ams-builder-row ams-builder-row-user">
						<div data-builder-target="user_bubble_bg" class="ams-builder-bubble ams-builder-bubble-user">
							<span data-builder-target="user_text" class="ams-builder-text-click"><?php esc_html_e( 'I need black sneakers', 'pryvus-assist-my-shop-conversational-product-search' ); ?></span>
						</div>
					</div>
					<div class="ams-builder-row">
						<div data-builder-target="assistant_bubble_bg" class="ams-builder-bubble ams-builder-bubble-assistant ams-builder-bubble-wide">
							<span data-builder-target="assistant_text" class="ams-builder-text-click"><?php esc_html_e( 'Great choice! Here is one option:', 'pryvus-assist-my-shop-conversational-product-search' ); ?></span>
							<div data-builder-target="card_border" class="ams-builder-card">
								<div class="ams-builder-card-row">
									<div
										data-builder-target="card_thumb_bg"
										class="ams-builder-thumb"
										title="<?php echo esc_attr__( 'Product Thumbnail Placeholder', 'pryvus-assist-my-shop-conversational-product-search' ); ?>"
									></div>
									<div class="ams-builder-card-info">
										<div data-builder-target="assistant_text" class="ams-builder-card-title"><?php esc_html_e( 'Running Shoe Pro', 'pryvus-assist-my-shop-conversational-product-search' ); ?></div>
										<div data-builder-target="price_text" class="ams-builder-card-price">$89.99</div>
										<button type="button" data-builder-target="button_bg" class="ams-builder-card-button"><?php esc_html_e( 'View Product', 'pryvus-assist-my-shop-conversational-product-search' ); ?></button>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div data-builder-target="meta_text" class="ams-builder-meta"><?php esc_html_e( '04:35 PM', 'pryvus-assist-my-shop-conversational-product-search' ); ?></div>
				</div>

				<div data-builder-target="input_area_bg" class="ams-builder-input-area">
					<input type="text" value="<?php echo esc_attr__( 'Ask me...', 'pryvus-assist-my-shop-conversational-product-search' ); ?>" class="ams-builder-input" readonly>
					<button type="button" data-builder-target="button_bg" class="ams-builder-send"><?php esc_html_e( 'Send', 'pryvus-assist-my-shop-conversational-product-search' ); ?></button>
				</div>
			</div>
		</div>

		<div>
			<div class="postbox ams-styling-postbox">
				<h3 class="ams-mt-0"><?php esc_html_e( 'Element Color Editor', 'pryvus-assist-my-shop-conversational-product-search' ); ?></h3>
				<p class="ams-mt-0"><?php esc_html_e( 'Selected:', 'pryvus-assist-my-shop-conversational-product-search' ); ?> <strong id="ams-builder-selected-label"><?php esc_html_e( 'None', 'pryvus-assist-my-shop-conversational-product-search' ); ?></strong></p>
				<div id="ams-builder-controls"></div>
			</div>

			<div class="postbox ams-styling-postbox ams-styling-postbox-spaced">
				<h3 class="ams-mt-0"><?php esc_html_e( 'Presets', 'pryvus-assist-my-shop-conversational-product-search' ); ?></h3>
				<div class="ams-preset-cards">
					<button type="button" class="ams-preset-card" data-preset="light">
						<strong><?php esc_html_e( 'Light', 'pryvus-assist-my-shop-conversational-product-search' ); ?></strong>
						<div class="ams-preset-mini">
							<div class="ams-preset-mini-header ams-preset-mini-header--light"></div>
							<div class="ams-preset-mini-body ams-preset-mini-body--light">
								<div class="ams-preset-mini-bubble assistant ams-preset-mini-bubble--light-assistant"></div>
								<div class="ams-preset-mini-bubble user ams-preset-mini-bubble--light-user"></div>
							</div>
						</div>
					</button>
					<button type="button" class="ams-preset-card" data-preset="dark">
						<strong><?php esc_html_e( 'Dark', 'pryvus-assist-my-shop-conversational-product-search' ); ?></strong>
						<div class="ams-preset-mini">
							<div class="ams-preset-mini-header ams-preset-mini-header--dark"></div>
							<div class="ams-preset-mini-body ams-preset-mini-body--dark">
								<div class="ams-preset-mini-bubble assistant ams-preset-mini-bubble--dark-assistant"></div>
								<div class="ams-preset-mini-bubble user ams-preset-mini-bubble--dark-user"></div>
							</div>
						</div>
					</button>
					<button type="button" class="ams-preset-card" data-preset="warm_pastel">
						<strong><?php esc_html_e( 'Warm Pastel', 'pryvus-assist-my-shop-conversational-product-search' ); ?></strong>
						<div class="ams-preset-mini">
							<div class="ams-preset-mini-header ams-preset-mini-header--warm-pastel"></div>
							<div class="ams-preset-mini-body ams-preset-mini-body--warm-pastel">
								<div class="ams-preset-mini-bubble assistant ams-preset-mini-bubble--warm-pastel-assistant"></div>
								<div class="ams-preset-mini-bubble user ams-preset-mini-bubble--warm-pastel-user"></div>
							</div>
						</div>
					</button>
					<button type="button" class="ams-preset-card" data-preset="clean">
						<strong><?php esc_html_e( 'Clean', 'pryvus-assist-my-shop-conversational-product-search' ); ?></strong>
						<div class="ams-preset-mini">
							<div class="ams-preset-mini-header ams-preset-mini-header--clean"></div>
							<div class="ams-preset-mini-body ams-preset-mini-body--clean">
								<div class="ams-preset-mini-bubble assistant ams-preset-mini-bubble--clean-assistant"></div>
								<div class="ams-preset-mini-bubble user ams-preset-mini-bubble--clean-user"></div>
							</div>
						</div>
					</button>
				</div>
			</div>

			<?php
			$assistmyshop_hidden_colors = [
				'assistmyshop_widget_title_color'     => $assistmyshop_widget_title_color,
				'assistmyshop_primary_gradient_start' => $primary_gradient_start,
				'assistmyshop_primary_gradient_end'   => $primary_gradient_end,
				'assistmyshop_primary_gradient_color' => $primary_gradient_color,
				'assistmyshop_primary_color'          => $primary_color,
				'assistmyshop_primary_hover'          => $primary_hover,
				'assistmyshop_secondary_color'        => $secondary_color,
				'assistmyshop_text_primary'           => $text_primary,
				'assistmyshop_text_secondary'         => $text_secondary,
				'assistmyshop_text_light'             => $text_light,
				'assistmyshop_background'             => $background,
				'assistmyshop_background_light'       => $background_light,
				'assistmyshop_border_color'           => $border_color,
				'assistmyshop_border_light'           => $border_light,
			];
			foreach ( $assistmyshop_hidden_colors as $assistmyshop_name => $assistmyshop_value ) : ?>
				<input type="hidden" name="<?php echo esc_attr( $assistmyshop_name ); ?>" value="<?php echo esc_attr( $assistmyshop_value ); ?>">
			<?php endforeach; ?>
		</div>
	</div>

	<?php submit_button( esc_html__( 'Save Styling Settings', 'pryvus-assist-my-shop-conversational-product-search' ) ); ?>
</form>
