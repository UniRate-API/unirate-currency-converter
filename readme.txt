=== UniRate Currency Converter ===
Contributors: unirateapi
Tags: currency converter, exchange rates, forex, widget, block
Requires at least: 6.0
Tested up to: 7.1
Requires PHP: 8.0
Stable tag: 0.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Live currency conversion in posts, pages, and blocks. Powered by UniRate API. API key stays server-side.

== Description ==

**UniRate Currency Converter** brings live exchange rates to your WordPress site using the [UniRate API](https://unirateapi.com) — 170+ currencies, updated daily.

= Features =

* **Gutenberg block** — drag-and-drop currency converter widget or inline rate/conversion display.
* **Shortcodes** — `[unirate_rate]`, `[unirate_convert]`, and `[unirate_widget]` for use in posts, pages, and classic-editor content.
* **API key stays server-side** — the plugin proxies requests through your WordPress REST API; your key is never exposed to visitors.
* **Built-in caching** — responses cached for 1 hour via WordPress transients (no database writes per page load).
* **Zero PHP runtime dependencies** — uses the WordPress HTTP API (`wp_remote_get`), no Composer packages needed on your server.

= Shortcode reference =

**`[unirate_rate from="USD" to="EUR"]`**
Outputs `1 USD = 0.9235 EUR` (server-rendered at page load).

**`[unirate_convert from="USD" to="EUR" amount="100"]`**
Outputs `92.35 EUR` (server-rendered at page load).

**`[unirate_widget from="USD" to="EUR" amount="1"]`**
Renders an interactive converter form — visitors type an amount, hit Convert, and the result appears instantly via the local REST endpoint.

= Credit link =

The converter widget can show a small "Powered by UniRate" link. It is **off by default** and only appears if you enable it under **Settings → UniRate**.

== External services ==

This plugin connects to the **UniRate API** (`https://api.unirateapi.com`), a third-party currency exchange-rate service, to fetch exchange rates and the list of supported currencies. This is required: without it the plugin has no rate data to display.

* **What is sent:** your UniRate API key and the currency codes requested (for example `USD` and `EUR`). For server-rendered shortcodes and blocks the request is made by your server when the page is rendered; for the interactive widget it is made by your server when a visitor clicks Convert. Amounts typed by visitors are multiplied locally and are not sent. No visitor IP address, cookie, or other personal data is sent to UniRate.
* **When:** only when a rate is not already in the one-hour cache.
* **Service provider:** UniRate API — [Terms of service](https://unirateapi.com/terms), [Privacy policy](https://unirateapi.com/privacy).

== Installation ==

1. Upload the `unirate-currency-converter` folder to `/wp-content/plugins/`.
2. Activate the plugin via **Plugins → Installed Plugins**.
3. Go to **Settings → UniRate** and enter your [UniRate API key](https://unirateapi.com).
4. Add the **UniRate Currency Converter** block in the block editor, or use a shortcode in any post or page.

== Frequently Asked Questions ==

= Where do I get an API key? =

Sign up for free at [unirateapi.com](https://unirateapi.com). The free tier covers all shortcodes and the widget.

= How often are rates updated? =

Rates are fetched from UniRate API, which updates daily. The plugin caches the response for one hour.

= Is the API key secure? =

Yes — the plugin never sends your API key to the visitor's browser. All calls to the UniRate API are made server-side (PHP) or through your WordPress REST endpoint (`/wp-json/unirate/v1/`).

= Does this work with page caching plugins? =

Yes for server-rendered shortcodes (`[unirate_rate]`, `[unirate_convert]`). The `[unirate_widget]` and the Gutenberg block widget call the local REST endpoint from JavaScript, so rates stay fresh even on cached pages.

= Which currencies are supported? =

170+ currencies. Call `[unirate_rate from="USD" to="EUR"]` or visit your site's `/wp-json/unirate/v1/currencies` to see the full list.

== Screenshots ==

1. Block editor — UniRate Currency Converter block with sidebar settings.
2. Frontend — interactive widget.
3. Settings page.

== Changelog ==

= 0.1.0 =
* Initial release: Gutenberg block, `[unirate_rate]` / `[unirate_convert]` / `[unirate_widget]` shortcodes, REST proxy endpoint.
* REST endpoints validate three-letter currency codes and accept decimal amounts; widget conversions use the cached pair rate.
* "Powered by UniRate" credit link is opt-in (off by default).

== Upgrade Notice ==

= 0.1.0 =
Initial release.
