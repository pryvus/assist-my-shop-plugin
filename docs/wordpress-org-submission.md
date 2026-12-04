# WordPress.org submission handoff

## Prepared package

Run `scripts/build-wordpress-org-zip.sh dist` and upload `dist/assist-my-shop-1.1.16.zip` at https://wordpress.org/plugins/developers/add/ after creating a WordPress.org account. Do not upload the GitHub Actions release ZIP: it includes development files and the old release layout.

The proposed WordPress.org slug is `assist-my-shop`, matching the plugin text domain and ZIP folder. Confirm the slug assigned by the Plugins Team before committing the first SVN release. The existing GitHub ZIP uses a different folder, `assist-my-shop-plugin`; stores with that version installed must not activate both copies. Plan the migration for existing stores before announcing the directory version.

## Checks completed

- WordPress.org readme validator: no errors. It noted the missing Contributors field, screenshots, and donate link. Contributors can be filled after a WordPress.org username exists; screenshots and a donate link are optional.
- WordPress 7.1 and WooCommerce 11.3: packaged ZIP installed and activated locally; homepage returned HTTP 200.
- Plugin Check 2.2.0 on the installed ZIP: zero findings.
- PHPUnit: seven tests, 39 assertions passed, including a new order-consent regression test.
- PHP syntax check: all plugin PHP files passed.

## Before submission

1. Register and verify a WordPress.org account at https://login.wordpress.org/register/. Use a monitored email address so the review team can reach the developer.
2. Add the new WordPress.org username to `Contributors:` in `readme.txt`, then rerun the readme validator and rebuild the ZIP.
3. Test the real API connection, catalog sync, chat, and optional order lookup on a WooCommerce staging store using a nonproduction API key. The local check did not cover these connected flows.
4. Review the service disclosure, privacy policy, terms, and plan descriptions against the deployed backend. Update the readme if data fields or limits differ.
5. Capture screenshots of the actual plugin settings and storefront widget on the staging store if desired. The animated `.chat-demo` on https://assistmyshop.com/ab/ is an illustrative preview, not a live-product screenshot.
6. Check the assigned slug and existing GitHub-installed stores before publishing the first SVN version. After approval, publish the same version to WordPress.org SVN `trunk` and `tags/1.1.16` and place any listing images in the SVN root `assets/` directory.

## Related website copy

The current https://assistmyshop.com/how-it-works/ and https://assistmyshop.com/ab/ say the plugin is already available in the WordPress directory. Change those claims to the GitHub release installation path until the directory listing is live.

## Official guidance

- https://developer.wordpress.org/plugins/wordpress-org/detailed-plugin-guidelines/
- https://developer.wordpress.org/plugins/wordpress-org/how-your-readme-txt-works/
- https://developer.wordpress.org/plugins/wordpress-org/how-to-use-subversion/
- https://developer.wordpress.org/plugins/wordpress-org/plugin-assets/
- https://wordpress.org/plugins/plugin-check/
