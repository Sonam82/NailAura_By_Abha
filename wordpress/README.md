# NailAura WordPress integration

Target: `C:\Users\sonam\Local Sites\nailaura\app\public`.

The `nailaura-design` plugin is installed and active at http://nailaura.local. It provides a reversible presentation layer without replacing the active Twenty Twenty-Five theme or modifying its files. Disabling it restores the theme's normal templates. It uses `wp_head`, `wp_footer`, `wp_body_open`, the WordPress content loop and native WooCommerce rendering. The frontend's simulated cart is not loaded.

Eight designs are published as native variable WooCommerce products, with the frontend's INR prices and size, shape and finish options. Each has its own optimized WebP illustration in the media library. Product cards and detail pages explicitly label these as AI-created illustrations shown in almond shape. No review counts or ratings were imported.

## Preparation

1. Start NailAura in Local. Confirm the site and database respond.
2. Run `wp eval-file inventory.php` and keep its output as the before-state record. It contains page IDs and settings, not customer data or credentials.
3. Export a database backup into a protected location outside the web root. Keep a copy of any existing plugin folder before replacing it.
4. Install `nailaura-design.zip`, or copy its folder to `wp-content/plugins`. Installing the files does not activate it.
5. Activate `nailaura-design`, then run `wp eval-file prepare_pages.php` to create only missing About, size, care and FAQ pages. Existing page contents are untouched.

The homepage is rendered by the plugin, but existing front-page content and settings remain in the database. Existing informational content is rendered through WordPress. Existing shop/cart/checkout/account URLs and configured product options, payment/shipping settings remain authoritative. Assign a custom menu to the NailAura navigation location if desired; fallback navigation uses existing published page URLs.

## Validation before handoff

- Compare before/after active theme, existing page IDs, products, orders, currency, gateways and shipping configuration.
- Verify homepage, shop/category/search pagination, simple and variable products, stock states, gallery and reviews.
- Add an actual product/variation, update/remove it, apply a configured coupon, and verify shipping/tax totals.
- Check the existing cart and checkout blocks or shortcodes and account/login/orders endpoints. Do not place an order or charge a payment during testing.
- Inspect desktop, tablet and mobile layouts, keyboard navigation, focus, notices and reduced motion.
- Confirm custom pages/plugins still work. This template integration must be checked against the site's actual active customizations.

## Rollback

Deactivate only `nailaura-design`. This restores the original theme presentation without changing commerce data. Missing editorial pages created by `prepare_pages.php` are reported in its output; they can be moved to draft if rolling back the entire content addition. Existing pages are never replaced.

## Build

`python wordpress/build_package.py` packages the files, including the existing responsive branding and optimized images. Native WooCommerce product images are used for the catalog, not the generated static contact sheet. The hero remains an editorial illustration.

## Verified local installation

`python wordpress/verify_live.py` passed 79 HTTP and Store API checks: branded pages, all eight variable product forms, illustration labels and images, variation selection, INR subtotals, quantity recalculation, invalid-coupon validation, native cart and checkout rendering, and classic form session persistence. Both temporary carts were emptied. No order or payment was submitted.

The original theme, front-page settings, Sample Page and draft Privacy Policy were retained. WooCommerce was previously inactive with no products or assigned store pages. Shop, cart, checkout and account pages were created, along with About, size guide, nail care and FAQs. The pre-change SQL backup and inspection/test reports are in the ignored `wordpress/backups` folder, outside the web root.

Responsive styles, accessible navigation and reduced-motion behavior are included. Browser visual inspection at mobile, tablet and desktop sizes remains unverified because no browser surface was available. Payment gateways, shipping, tax and final business policies still require store-owner configuration before accepting real orders. Privacy and returns policies remain drafts; they were not replaced with invented business terms.

The block-theme WooCommerce compatibility adapter is disabled only for the plugin's classic product/archive rendering, so native product hooks remain intact. Native cart and checkout blocks retain their normal behavior.

## Frontend design alignment and wishlist (1.1)

The collection uses the original frontend's heading, toolbar, filter chips, product-picture/card structure, typography, spacing and icon header. Product pages retain native galleries and variation forms, with the original two-column proportions and size-button enhancement. Cart, checkout, account, password-reset, notices and order-detail styles use the same ivory, rose and ink tokens. The empty bag uses the frontend's original empty-state content. Checkout still renders real WooCommerce fields and totals rather than the static frontend's demonstration-only checkout.

The published `/wishlist/` page (ID 173) uses the frontend's “love list” design. Hearts on cards and product pages save up to 100 product IDs in browser localStorage; the count and state synchronize between tabs. Saves are local to that browser, not account-synced. The read-only `/wp-json/nailaura/v1/wishlist` endpoint returns current public product cards and prices, rejecting private/hidden products, variations and invalid IDs. The UI handles empty lists, blocked storage, removal, stale products, loading and retry after network failure. It never adds a product to the cart without selecting its options.

Additional verification: `node --test tests/wordpress-wishlist.test.cjs` covers persistence, toggling, malformed storage and ID limits. `python wordpress/verify_design.py` covers the live headings, cards, wishlist links/content, image labels, search/category results and native variation controls. Visual equality and browser interaction checks remain unverified because the computer-use inventory contained no available browser.

The preceding plugin version is backed up at `wordpress/backups/before-design-parity`. `commerce.php` contains presentation hooks and the wishlist endpoint; `assets/js/commerce.js` enhances native controls. No WooCommerce core files, payment methods or shipping settings were changed.

### Shop and product CSS scope correction

Shop/category and single-product sections now include an inner `woocommerce` class. Having `woocommerce` and `nailaura-wp` only on the same body did not match the bridge stylesheet's descendant selectors, leaving default WooCommerce card widths, typography and form styling active. `python wordpress/verify_style_scope.py` reproduces this failure and verifies that all rendered cards and summaries are inside the expected style scope. It failed on all four tested routes before the fix and passed afterward.

### Product gallery and form correction

WooCommerce skips classic product scripts when `wp_is_block_theme()` is true. The integration now explicitly enqueues its registered single-product, zoom, slider and PhotoSwipe assets on product pages, including the native settings and lightbox container. This also restores native review tabs and star-rating enhancement. The gallery has a CSS visibility fallback so its image remains visible before JavaScript initializes. `python wordpress/verify_gallery.py` checks image and dependency URLs, native review markup, gallery settings and caption behavior. The removed display label stays out of both initial and variation lightbox captions.

Review forms now use an ivory panel with grouped fields, larger rating targets and a mobile single-column layout. Login, account, address, password-reset and checkout controls share field spacing, focus outlines, checkbox sizing, error styles and button treatment. Native validation, submission routes and WooCommerce state remain unchanged. Browser visual/interaction verification is still unavailable.

### Studio contact and account pages

The supplied email `sharmaabha0913@gmail.com` and phone `+91 84230 40913` appear as mailto/tel links in the footer, on the published `/contact/` page (ID 174), and in account support panels. Contact links open the visitor's email or phone app; no message is sent automatically. WordPress administrator and transactional email settings were not changed.

`account.php` provides endpoint-specific headings, dashboard shortcut cards and support links. `account.css` styles the authenticated account navigation, orders and order-detail tables, downloads, billing/shipping address cards and forms, profile/password forms, saved payment methods and authentication pages. Native menus, permissions, nonces, gateways and registration settings remain authoritative. The account navigation adapts to a compact grid on smaller screens.

`verify_contact_account.py` checks eight public routes, including authenticated-route login protection. `verify_account.php` renders ten signed-in account templates read-only in a WP-CLI process, checks native forms and support links, then restores the process's current user. It outputs only pass/fail metadata and does not create users, orders, addresses or payment tokens.

Local's PHP installation reports a missing optional Imagick extension; GD successfully generated the product image sizes. The integration does not alter Local's PHP configuration.
