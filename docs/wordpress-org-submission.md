# WordPress.org submission handoff

## Prepared package

Run `scripts/build-wordpress-org-zip.sh dist`. The script reads the version from `assistmyshop.php` and creates two archives:

- `dist/pryvus-assist-my-shop-conversational-product-search-<version>-with-translations.zip` includes the bundled `.po`, `.mo`, and `.pot` files.
- `dist/pryvus-assist-my-shop-conversational-product-search-<version>-without-translations.zip` keeps an empty `languages` directory for the `Domain Path` header and relies on WordPress.org-managed translations.

Both archives contain the same top-level `pryvus-assist-my-shop-conversational-product-search` plugin directory. The GitHub Actions release uses this build script and contains both variants. Upload the chosen archive at https://wordpress.org/plugins/developers/add/ while signed in as the verified WordPress.org account `pryvus`.

The requested WordPress.org slug is `pryvus-assist-my-shop-conversational-product-search`, matching the plugin text domain and ZIP folder. Confirm the slug assigned by the Plugins Team before committing the first SVN release. Older GitHub ZIPs used the folder `assist-my-shop-plugin` and main file `ams.php`; the previous review ZIP used `assist-my-shop/assistmyshop.php`; this package uses `pryvus-assist-my-shop-conversational-product-search/assistmyshop.php`. Existing stores need an upgrade plan because WordPress identifies an installed plugin by its folder and main file path. Do not activate multiple copies on the same store.

## Checks completed

- WordPress.org readme validator: no errors after adding the verified `pryvus` account to Contributors. Only optional screenshot and donate-link notes remain.
- WordPress 7.1 and WooCommerce 11.3: packaged ZIP installed and activated locally; homepage returned HTTP 200.
- Plugin Check 2.2.0 on the installed ZIP: zero findings.
- PHPUnit: nine tests, 43 assertions passed, including regressions for active CookieYes and order-status consent.
- PHP syntax check: all plugin PHP files passed.

## Before submission

1. Test the real API connection, catalog sync, chat, and optional order lookup on a WooCommerce staging store using a nonproduction API key. The local check did not cover these connected flows.
2. Review the service disclosure, privacy policy, terms, and plan descriptions against the deployed backend. Update the readme if data fields or limits differ.
3. Capture screenshots of the actual plugin settings and storefront widget on the staging store if desired. The animated `.chat-demo` on https://assistmyshop.com/ab/ is an illustrative preview, not a live-product screenshot.
4. Check the assigned slug and existing GitHub-installed stores before publishing the first SVN version. After approval, publish the same version to WordPress.org SVN `trunk` and `tags/<version>` and place any listing images in the SVN root `assets/` directory.

## Related website copy

Corrections for https://assistmyshop.com/how-it-works/ and https://assistmyshop.com/ab/ are prepared in https://github.com/pryvus/assist-my-shop-landing/pull/7. Merge and deploy them before publicizing the plugin.

## Official guidance

- https://developer.wordpress.org/plugins/wordpress-org/detailed-plugin-guidelines/
- https://developer.wordpress.org/plugins/wordpress-org/how-your-readme-txt-works/
- https://developer.wordpress.org/plugins/wordpress-org/how-to-use-subversion/
- https://developer.wordpress.org/plugins/wordpress-org/plugin-assets/
- https://wordpress.org/plugins/plugin-check/

## Maintaining the WordPress.org listing

The PNGs in `.wordpress-org/` correspond to the top-level SVN `assets/` directory. Keep that directory in place when updating SVN trunk and tags. If the artwork changes, copy the updated PNGs into SVN `assets/` and commit them with the MIME type `image/png`. The plugin's own `assets/` folder contains runtime files and is packaged separately.

Keep the numbered captions in the `Screenshots` section of `readme.txt` in the same order as `screenshot-1.png`, `screenshot-2.png`, and so on. Verify the captions in the new stable tag and check the public listing after release.
