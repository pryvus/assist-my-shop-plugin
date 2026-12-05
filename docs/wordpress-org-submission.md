# WordPress.org submission handoff

## Prepared package

Run `scripts/build-wordpress-org-zip.sh dist`. The script reads the version from `ams.php` and creates two archives:

- `dist/assist-my-shop-<version>-with-translations.zip` includes the bundled `.po`, `.mo`, and `.pot` files.
- `dist/assist-my-shop-<version>-without-translations.zip` omits the `languages` directory for WordPress.org-managed translations.

Both archives contain the same top-level `assist-my-shop` plugin directory. Upload the chosen archive at https://wordpress.org/plugins/developers/add/ while signed in as the verified WordPress.org account `pryvus`. Do not upload the GitHub Actions release ZIP: it includes development files and the old release layout.

The proposed WordPress.org slug is `assist-my-shop`, matching the plugin text domain and ZIP folder. Confirm the slug assigned by the Plugins Team before committing the first SVN release. The existing GitHub ZIP uses a different folder, `assist-my-shop-plugin`; stores with that version installed must not activate both copies. Plan the migration for existing stores before announcing the directory version.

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
