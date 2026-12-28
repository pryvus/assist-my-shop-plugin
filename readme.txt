=== Pryvus Assist My Shop – AI Product Search for WooCommerce ===
Contributors: pryvus
Tags: woocommerce, ai shopping assistant, product search, conversational search, product recommendations
Requires at least: 5.0
Tested up to: 7.2
Requires PHP: 8.0
Stable tag: 1.1.18
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Assist My Shop adds AI product search to WooCommerce. Shoppers describe what they need and get recommendations from your catalog.

== Description ==

Start free with 50 queries a month on the Spark plan. An Assist My Shop account and a store API key are required. [See current plans and limits](https://assistmyshop.com/pricing/).

Assist My Shop adds an AI shopping assistant to your WooCommerce store. Shoppers can ask for products in their own words, even if they don't know the product name. For example, a shopper can ask for a waterproof backpack, then narrow the search to one that fits a laptop.

The assistant uses your synced WooCommerce catalog to recommend products and link shoppers to their product pages. The chat widget works alongside your existing search and checkout.

The plugin connects the store to the Assist My Shop hosted service. A service account and API key are required. Service plans and usage limits are described at https://assistmyshop.com/pricing/. The plugin code is GPL-licensed; the hosted service may have paid plans.

Store owners choose which available content types to sync in the plugin settings. Product data can include names, descriptions, attributes, prices, stock status, and product URLs. If order data is enabled for a store, the plugin can also process order details for order lookups. Chat messages and a session identifier are sent to the service when shoppers use the assistant. For logged-in shoppers, a short-lived signed customer identifier may also be sent for order lookup. See the service and privacy details below before connecting a store.

The [website](https://assistmyshop.com/) shows an illustrative chat preview, and [How It Works](https://assistmyshop.com/how-it-works/) explains setup. The preview is not a live store demo.

== Installation ==

1. Install and activate WooCommerce.
2. Install and activate Pryvus Assist My Shop – AI Product Search for WooCommerce.
3. Create an [Assist My Shop account](https://app.assistmyshop.com/registry) and open [Stores](https://app.assistmyshop.com/stores). Add or select your store and copy its Consumer Key.
4. In WordPress admin, open Settings > Assist My Shop. Enter the API key and choose the content types to sync.
5. Save the settings, check the connection status, and sync Products. Ask the storefront widget about a published product and open a suggested item.

No theme edits are required. The assistant uses the current store's WooCommerce product catalog; it does not replace the existing search box.

== Screenshots ==

1. A shopper asks about botanical prints in the chat widget on a demo WooCommerce store.
2. Preview the chat widget and choose a color preset or adjust individual elements.
3. Set the assistant’s name, profile image and chat title.
4. Choose the sync engine and the types of content to include in the assistant’s catalog.

== Frequently Asked Questions ==

= Is an Assist My Shop account required? =

Yes. The plugin uses the Assist My Shop service to process chat requests and synchronize selected store content. An API key from a service account is required.

= Does the plugin replace WooCommerce search? =

No. It adds a conversational widget alongside existing store search and checkout.

= Can I choose what content is synchronized? =

The settings page lets a store owner select available content types. Products are the intended default content type. Review the selection before connecting a store, especially if the site contains private content or order data.

= Does the plugin guarantee higher sales? =

No. Results depend on the store's catalog, traffic, configuration, and shoppers. Test the assistant with real shopping questions before relying on it.

== External service ==

This plugin uses the Assist My Shop service at https://api.assistmyshop.com/api/v1. The service supplies conversational product search and responds to shopper chat requests. The plugin sends the store URL and API key for connection and authentication. When synchronization is enabled, it sends the selected catalog or content data to the service. When a shopper chats, it sends the shopper's message and session identifier; optional order lookup can involve order data and a signed customer identifier.

The store owner initiates connection by entering an API key and saving the settings. Public storefront visitors can then use the enabled assistant. Store owners should review their own privacy notice and the service's [Privacy Policy](https://assistmyshop.com/legal/privacy-policy.html) and [Terms of Service](https://assistmyshop.com/legal/terms-of-service.html) before enabling it.

== Privacy ==

The hosted service records the first successful connection, product indexing and product recommendation times per store to measure setup. It distinguishes results requested by store managers from other results using a yes/no flag sent with chat requests. No additional customer identifier is required for these measurements.

The plugin may transmit store catalog data, chat messages, session identifiers, and, when optional order features are in use, order details to the Assist My Shop service. Whether order personal data is included depends on the data and consent settings; an order's payment or fulfillment status alone is not treated as consent. See the service [Privacy Policy](https://assistmyshop.com/legal/privacy-policy.html) for retention and processing details.

== Changelog ==

= 1.1.18 =

* Open settings from the Plugins screen and find account setup and store credentials beside the API key field.
* Clarify how to sync products and try a first product search.

= 1.1.17 =

* Update the plugin name, description and directory tags. No changes to store settings or functionality.

= 1.1.16 =

* Prepare WordPress.org distribution with a directory readme and WordPress-managed updates.
* Require affirmative consent before including order personal data in synchronization.
* Use consistent Assist My Shop identifiers and file names, with migration for earlier settings.
* Align the directory display name, text domain, and package folder with the requested permalink.

== Upgrade Notice ==

= 1.1.16 =

This release switches to WordPress-managed plugin updates for directory installations.
