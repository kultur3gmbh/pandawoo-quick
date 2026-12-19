=== PandaWoo Quick ===
Contributors: contactpanda
Tags: woocommerce, products, mobile, pwa
Requires at least: 6.4
Tested up to: 6.8
Requires PHP: 7.4
Stable tag: 0.5.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Mobile-first WooCommerce product capture and editing through a securely paired installable web app.

== Description ==

PandaWoo Quick connects a phone to a WooCommerce installation using a short-lived, single-use QR code. The paired phone receives a revocable session rather than a WordPress password.

It is fully usable without ContactPanda, without an external account and without a paid extension. It does not send tracking or product data to an external service.

Updates are delivered through the official WordPress.org plugin update system.

PandaWoo Quick 0.2.0 supports:

* Product list, search and status filtering.
* Creating and editing simple WooCommerce products.
* Up to twelve JPEG, PNG or WebP images.
* Pointer-based image sorting for touch, pen and mouse.
* Product name, category, price, short description and detailed description.
* Hierarchical category paths and optional WooCommerce brand assignment.
* Immediate publishing, scheduled publishing and drafts.
* Installation as a standalone web app.
* One active shop connection per Quick app/device installation.
* Secure disconnection followed by pairing with a different shop.

The session and API contracts carry a stable shop identifier. This keeps the core ready for the future PandaWoo Mobile product while the Quick interface intentionally has no shop switcher.

Optional information about ContactPanda and future PandaWoo editions appears only in a separate, dismissible section in WordPress. It never interrupts the mobile product workflow.

== Frequently Asked Questions ==

= Is ContactPanda required? =

No. PandaWoo Quick works independently. Optional integrations are activated only when compatible ContactPanda features are detected.

= Does the plugin require an external account? =

No. Pairing and product management take place between the phone and the connected WordPress installation.

= Can Quick connect to several shops at once? =

No. One app/device installation has one active shop connection. You can securely disconnect it and then pair the device with a different shop. Because browser-installed web apps are bound to their original web address, the old home-screen shortcut must be replaced when the new shop uses another domain.

= Are product features restricted unless I upgrade? =

No. The only edition limit is one simultaneous shop connection. Product capture and editing remain available.

== Installation ==

1. Install and activate WooCommerce.
2. Install and activate PandaWoo Quick.
3. Open PandaWoo > Quick.
4. Scan the QR code with the phone.

== Security ==

Pairing codes expire after ten minutes and may be used once. Device secrets are stored only as SHA-256 hashes. Connected devices can be revoked in WordPress.

== Changelog ==

= 0.5.4 – 2026-12-19 =
* Der Radiergummi entfernt fremde Formatierungen aus Produkttexten. Absätze, Zeilenumbrüche und Platzhalter bleiben erhalten.

= 0.5.3 – 2026-12-17 =
* Produktbeschreibungen mit dem gemeinsamen Texteditor, HTML-Ansicht und aufklappbaren Werkzeugen bearbeiten. Geschützte Beschreibungen bleiben unverändert.

= 0.5.2 =
* Use the available width on the PandaWoo Quick administration page.

= 0.5.1 =
* Shared compact checkbox and radio controls preserve inline labels, keyboard focus and responsive layout.


= 0.5.0 =

* Coordinates the standalone PandaWoo base with the PandaWoo Pro 0.8 family and the current shared Panda administration contracts.

= 0.4.4 =

* Coordinated compatibility release for the current PandaWoo and ContactPanda product family.

= 0.4.3 =

* Coordinated maintenance release for the current Panda product family.

= 0.4.2 =
* Unifies all large Quick actions with the shared neutral Panda button style and matching action icons.

= 0.4.1 =
* Reduces memory usage by loading compact product lists and bounding failed connection polling.
* Adds formatted detailed descriptions for standard WooCommerce products.
* Detects Avada, Elementor, WPBakery and block-editor descriptions and preserves their original builder content during Quick edits.

= 0.4.0 =
* Makes Quick the complete free PandaWoo base plugin with one shared PandaWoo menu.
* Adds a stable, versioned extension boundary for separately installed add-ons.
* Moves updates to the official WordPress.org update channel and contains no paid feature unlocking.

= 0.3.0 =
* Adds complete stock availability and optional quantity management to mobile product editing.
* Adds permanent product deletion with a product-specific confirmation warning while keeping media-library images.
* Correctly validates and retains existing product images while editing.

= 0.2.8 =
* Correctly validates and retains existing product images while editing.
* Adds available, not available and quantity-managed stock options.
* Adds permanent product deletion with a product-specific confirmation warning.

= 0.2.7 =
* Reduces oversized phone photos before upload to avoid server failures.
* Replaces unreadable server responses with a clear message and records a privacy-safe technical error entry.
* Hides the scheduling date unless scheduled publication is selected.

= 0.2.6 =
* Keeps the Android installation action visible even when the browser does not provide a direct installation prompt.
* Shows the manual browser-menu installation path as a fallback.

= 0.2.5 =
* Added English, German, German formal and German (Switzerland) localization catalogs.
* Added the official PandaWoo Quick mascot, app icons and connected-shop logo.
* Refined typography and the mobile header.
* Added animated, reduced-motion-aware image reordering.

= 0.2.0 =
* Added automatic iPhone/iPad and Android recognition after pairing.
* Added a large illustrated desktop installation guide tailored to the connected phone.
* Added the direct browser installation prompt on supported Android browsers.
* Added token-free updates from public GitHub release assets through the standard WordPress updater.

= 0.1.0 =
* Initial local test version.

