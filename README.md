# French Footer Switcher

A small WordPress plugin that replaces the site's footer with a French-language custom footer when the current language is French.

## Summary

This single-file plugin detects whether the current page is French and, if so, injects a set of CSS rules and a fully-formed footer HTML block into the page. It also emits a small debug script to the console showing whether the French footer was injected.

Key behaviors:
- Detect French by (in order):
  1. WPML helper `icl_get_current_language()` (if present)
  2. `?lang=fr` URL query parameter
  3. `get_bloginfo('language')` starting with `fr`
- If detected, add CSS in `wp_head` to hide the default footer and display a `footer.french-footer-custom` block.
- Inject the HTML for the French footer in `wp_footer`.
- Always add a debug script (`wp_footer` priority 999) that logs detection state and existence of the injected footer.

## Where the file belongs

Place the file in a plugin folder and activate it. Example path structure:

wp-content/plugins/french-footer-switcher/french-footer-switcher.php

Or drop the file into `wp-content/mu-plugins/` if you prefer it always active.

## Installation

1. Create plugin folder: `wp-content/plugins/french-footer-switcher/`
2. Copy `french-footer-switcher.php` into that folder.
3. From WP admin, go to Plugins and activate "French Footer Switcher".

Alternatively, copy the file into `wp-content/mu-plugins/` to force activation without the plugins UI.

## How detection works (contract)

Inputs:
- WordPress environment (functions like `add_action`, `get_bloginfo`, etc.)
- Optionally WPML's `icl_get_current_language()` if WPML is installed
- Optional query parameter `?lang=fr`

Outputs / Side-effects:
- CSS added to the document head to hide default footer and reveal the French footer
- HTML inserted into the document footer (`<footer class="french-footer-custom">...`)
- Console logs indicating detection status

Error modes:
- If WordPress functions are not available the file exits early (`if (!defined('ABSPATH')) exit;`).

Success criteria:
- Visiting a page where language resolves to French should show `footer.french-footer-custom` and hide the default footer.

## Main components in the file

- Class `French_Footer_Switcher` — encapsulates detection, CSS injection, HTML injection, and debug.
- Methods:
  - `__construct()` — runs language detection, adds actions for CSS and HTML injection when French is detected, and always adds `debug_info()` to `wp_footer`.
  - `detect_french_language()` — tries WPML, then `?lang` URL, then `get_bloginfo('language')`.
  - `inject_french_footer_css()` — echoes a `<style>` block with all CSS used by the French footer.
  - `inject_french_footer_html()` — echoes the footer HTML markup and uses `esc_url()` for external links and `home_url()` for internal links.
  - `debug_info()` — prints a small JS snippet to the console showing whether the French footer was injected.

Other bits:
- The file registers an activation hook to log activation and call `flush_rewrite_rules()`.

## Security & sanitization notes

- The plugin uses `sanitize_text_field()` when reading `$_GET['lang']`.
- `esc_url()` is used when outputting URLs inside the footer HTML.
- The plugin ensures it runs only inside WordPress via the `ABSPATH` check.

Potential improvements: make the external asset URLs configurable via constants or options rather than hard-coded values.

## How to test manually

1. Activate the plugin.
2. Visit your site with `?lang=fr` appended to the URL — e.g. `https://example.com/?lang=fr`.
3. Inspect the page source or DOM: you should see a `footer.french-footer-custom` and the default `footer.wp-block-template-part` should be hidden.
4. Open the browser console — you should see the debug messages from `French Footer Switcher Debug` and `Is French: true`.
5. Test with: WPML set to `fr`, or set Site Language to French in Settings → General.

## Customization

- Replace the image and social links at the top of `inject_french_footer_html()` with your own URLs.
- If you want to disable debug console output, remove or change the `add_action('wp_footer', array($this, 'debug_info'), 999);` line.
- To make the plugin multilingual or configurable, consider adding plugin options (Settings page) or using constants for URLs and texts.

## Edge cases & notes

- If multiple themes or plugins also inject `.french-footer-custom` elements, the plugin will still show them (CSS uses classes). If the theme's footer markup differs, the hide rule uses `footer.wp-block-template-part:not(.french-footer-custom)` which may not hide all theme footers; adjust selectors if needed.
- Because CSS is injected early (priority 1 on `wp_head`) it should apply before rendering; however some themes may enqueue footer styles later — test across your theme.

## Next steps (suggested)

- Move URLs and visible text into constants or plugin options.
- Add unit or integration tests (PHPUnit) for `detect_french_language()` by abstracting detection into a more testable design.
- Add a toggle for enabling debug output.

## Changelog

- 1.0 — Initial single-file plugin
