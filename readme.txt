=== QuoteFrameShare – Beautiful Blockquotes with Citation, Copy & Social Share ===
Contributors: hellosatya, bhargavbhandari90, hchouhan, mkrndmane
Donate link: https://www.paypal.com/paypalme/hellosatya
Tags: blockquote, pull quote, quotes, social share, gutenberg
Requires at least: 6.5
Tested up to: 7.2
Stable tag: 3.4.0
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Add stylish quotes with citation, copy, and social share. Lightweight, privacy-friendly block plugin that works with all WordPress themes.

== Description ==

## QuoteFrameShare – Create, Customize & Share Beautiful Blockquotes in WordPress

**QuoteFrameShare** is a modern WordPress quote plugin and Gutenberg block that lets you add elegant blockquotes with optional citations, copy-to-clipboard, and social share buttons.
Designed for content creators, poets, authors, and storytellers, it’s perfect for showcasing quotes, testimonials, verses, or bite-sized wisdom.
Lightweight, privacy-first, and compatible with any theme — this block plugin delivers fast performance without bloat or tracking. Whether you're sharing words that inspire or insights that convert, QuoteFrameShare helps you do it beautifully.

Guides, a live demo and support: [quoteframeshare.com](https://quoteframeshare.com/).

- **Fast & Easy:** Add stylish, responsive blockquotes in seconds.
- **Increase Engagement:** Let visitors copy or share quotes via Facebook, WhatsApp, Telegram, and X (Twitter).
- **Fully Customizable:** Adjust fonts, colors, borders, and more to match your site.
- **Private by Design:** 100% open source, no tracking, no ads, no external assets.
- **SEO & Accessibility:** Clean markup, accessible controls, and mobile ready.

== Features ==

* **Gutenberg Block:** Place blockquotes anywhere in posts/pages.
* **Design Controls:** Customize background, text, border, shadow, padding, margin, and width.
* **Separate Typography:** Control fonts for quote and citation independently.
* **Citation Field:** Attribute quotes easily.
* **Copy to Clipboard:** With instant “Copied!” feedback.
* **Social Share Buttons:** Toggle Facebook, WhatsApp, Telegram, and X (Twitter) per block.
* **Font Awesome Icons:** Choose your icon; always in official brand colors.
* **Responsive Controls:** Set font sizes, padding, button size, corner radius and alignment separately for desktop, tablet and mobile.
* **Accessible:** Copy and share buttons work with a keyboard and screen readers, and share links work without JavaScript.
* **Mobile Friendly:** Touch-optimized, inline icons, fully responsive.
* **Multilingual:** Compatible with any language or script.
* **Bundled Assets:** No external requests—for privacy and speed.

= Want to do more with your quotes? Get QuoteFrameShare Pro =

Everything above is free and stays free. [QuoteFrameShare Pro](https://quoteframeshare.com/pro/) is a separate, paid add-on that adds sharing a quote as an image, a reusable quote library, quote of the day, quote templates such as Poetry / Shayari, and private share stats. You don't need it to use this plugin.

== Installation ==

1. In WordPress, go to Plugins → Add New and search for "QuoteFrameShare", or download the zip from the latest GitHub release.
2. Install it from there, or upload the `quoteframeshare-blockquote-share-copy` folder to `/wp-content/plugins/`.
3. Activate via WordPress admin.
4. Add the Quote Frame Share block in Gutenberg.

== Frequently Asked Questions ==

= Can I customize the block style? =
Yes! The block uses the standard WordPress style controls in the block's Styles tab: background and text color, typography (including your theme's font sizes and fluid typography), padding, margin, border and shadow. Citation typography and the maximum width have their own panels in the same tab. Themes can also set defaults for the block in theme.json.

= Can the quote look different on phones and tablets? =
Yes. Open the block's Styles tab and the Responsive panel. On the Tablet and Mobile tabs you can set a smaller quote and citation font size, padding, button size and corner radius, and the alignment for each screen size. Picking a tab also switches the editor preview to that device.

= Can I disable certain social icons? =
Absolutely. Toggle each icon in block settings.

= Why does Facebook share only the link, not the quote? =
Facebook ignores any text a share button sends and builds the post from the page's own title, description and image. So the Facebook button also copies the quote and its author for you: paste it into your post. WhatsApp, Telegram and X share the quote text with the link.

= Is there a Pro version? =
Yes, an optional paid add-on called [QuoteFrameShare Pro](https://quoteframeshare.com/pro/). Nothing in this plugin is locked or limited without it. This plugin mentions Pro in only two places, and only to people who can install plugins: a "Pro features" link in its row on the Plugins screen, and a closed "More with QuoteFrameShare Pro" panel at the end of the block's settings, which you can hide for good with "Hide this". Both disappear once Pro is active.

= Does it support Hindi or Unicode text? =
Yes, any language or script is supported.

= Will it slow down my site? =
No. It’s lightweight, loads only what’s needed, and uses no external assets.

= Is it compatible with my theme? =
Works with any modern WordPress theme.

== Screenshots ==

1. A beautifully styled quote block using the QuoteFrameShare plugin.
2. Style the quote with the block editor's standard controls: text and background color, font size and line height.
3. Set padding, margin, border, corner radius and shadow in the Dimensions and Borders panels.
4. Easily control the visibility and size of the copy/share icons from block settings.
5. Give the citation its own font size, family, weight and color, and set the block's maximum width.
6. Use the Responsive panel to change sizes, padding and alignment for tablets and phones; the editor previews each device.
7. On the page: the same quotes on desktop and on a phone, where the Responsive settings make the text and buttons smaller.

== Changelog ==

= 3.4.0 =

* Improved: the block's Background and Text colour settings show straight away in the Styles tab, with no extra click.
* Improved: share buttons can be as small as 24px.
* Improved: the Facebook button also copies the quote and its author, ready to paste into your post, because Facebook only takes the link.
* Improved: the X button always shows the X logo. The old Twitter bird icons are gone, and quotes that used them now show the X logo.
* New: a "Pro features" link on the Plugins screen and a closed panel at the end of the block settings point to the optional QuoteFrameShare Pro add-on. Only people who can install plugins see them, you can hide the panel, and nothing in this plugin is locked.

= 3.3.0 =

* New: add-ons such as QuoteFrameShare Pro can add their own buttons next to Copy and the share buttons.
* Improved: quotes placed side by side, in a grid, a row or columns, keep their buttons on one line at the bottom.
* Improved: poems and couplets keep their line breaks when a quote is copied or shared.

= 3.2.9 =

* Older quotes moved with the WordPress Importer open without block recovery

= 3.2.8 =

* “Copied!” appears on its own row below the buttons

= 3.2.7 =

* Themes can restyle the quote without !important
* Smaller plugin: no sourcemaps or empty editor stylesheet

= 3.2.6 =

* The editor shows the same icons as the published quote
* Quotes stay readable if the plugin is deactivated
* Share on X with the current x.com link
* Facebook share sends only the page link
* Themes can restyle the share buttons without !important
* A quote without quote text shows just the citation
* Smaller plugin: no Font Awesome files

= 3.2.5 =

* Show the full changelog for 3.2.3 and 3.2.4 on WordPress.org

= 3.2.4 =
* Accessible buttons and real share links everywhere the quote appears
* The block can be rendered through the REST API
* Load only the icons the block uses instead of the full Font Awesome set
* Copied and shared quotes match the curly quotes shown on the page
* An empty quote no longer shares stray quotation marks
* Screen readers announce “Copied!” every time
* Themes can restyle the share button colors
* Support PHP 7.4 and later
* Declare the WordPress version the block really needs

= 3.2.3 =
* Add the 3.2.2 upgrade notice and bring the README up to date

= 3.2.2 =
* Add animated GIF in README
* Enable Device-Specific Style Controls & Fluid Typography for Improved Mobile UX

= 3.2.1 =
* Use the editor's standard color, typography, spacing, border and shadow controls for the block
* Copy and share buttons work with a keyboard and screen readers
* Share links work without JavaScript
* Load the block's styles and scripts only on pages that use it
* Make the plugin translatable
* Copy to clipboard works in more browsers
* Use standard X.Y.Z version numbers
* Block files can no longer be opened directly
* Declare the minimum WordPress and PHP versions (PHP 8.3 or later)

= 3.2.0.2 =
- Changed the stable tag 
- Changed the tested version for WordPress compatibility

= 3.2.0.1 =  
- Minor fix: the Plugins screen no longer shows two "View details" links
= 3.2.0 =
**Release date:** **2025-07-20**
- Fixed "Attempt Block Recovery" issue when re-editing the same page
- Improved frontend script recovery and block styling
- Added `src/` folder for better file organization and future development
- Cleaned up code for better readability and performance
- Minor UI/UX improvements

= 3.1.8.11 =
- Improved Font Awesome icon compatibility
- Fixed missing icons
- Enhanced X (Twitter) icon options
- Minor CSS & accessibility improvements
- Documentation updates

= 2.1.8 =
- Separate typography controls for quote/citation
- Added X (Twitter) icon
- Customizable block shadow, padding, margin, border style
- Improved scalable SVG social icons
- Copy button with "Copied!" alert
- Plugin row "View details" link
- Tested up to WP 6.8

= 1.0.0 =
- Initial release

== Upgrade Notice ==

= 3.4.0 =
Easier colour settings, buttons down to 24px, and the Facebook button now copies the quote for you. Quotes that used the old Twitter bird icon now show the X logo; everything else in your quotes is unchanged.

= 3.3.0 =
Add-ons such as QuoteFrameShare Pro can add their own buttons, poems keep their line breaks when shared, and quotes side by side line up their buttons. Your existing quotes are unchanged.

= 3.2.9 =
Fixes "Attempt Block Recovery" on older quotes after moving posts with the WordPress Importer. Quotes that were already imported open normally after updating.

= 3.2.8 =
Fixes the position of the “Copied!” message: it now always shows on its own row under the buttons.

= 3.2.7 =
Themes can restyle the quote without !important, the plugin is smaller (no sourcemaps or empty editor stylesheet), and quotes added with 3.2.4 or 3.2.5 get the readable fallback the next time you update their post.

= 3.2.6 =
Same icons in the editor as on the page, no Font Awesome files (the plugin is about 1 MB smaller), quotes stay readable if the plugin is deactivated, and current X share links.

= 3.2.5 =
Readme update: the full changelog for 3.2.3 and 3.2.4 on WordPress.org. No code changes.

= 3.2.4 =
Quotes now render on the server: accessible buttons and real share links in every view (feeds, REST API, exports), inline SVG icons instead of the 385 KB Font Awesome download, and support for PHP 7.4+. Now requires WordPress 6.5 or later.

= 3.2.3 =
Readme and documentation updates. Includes the 3.2.2 Responsive panel: set the quote and citation size, padding, button size, corner radius and alignment separately for tablets and phones.

= 3.2.2 =
Adds a Responsive panel: set the quote and citation size, padding, button size, corner radius and alignment separately for tablets and phones. Existing quotes keep working; no changes needed.

= 3.2.0.2 =
- Changed the stable tag 
- Changed the tested version for WordPress compatibility

= 3.2.0.1 =
Fixes the duplicate "View details" link on the Plugins screen.
= 3.2.0 =
Fixes "Attempt Block Recovery" issue and improves styling, structure, and frontend script handling.

= 2.1.8 =
More customization, X (Twitter) icon, improved icons, copy alert.

= 1.0.0 =
Initial release.

== Support & Feedback ==

For issues, feature requests, or contributions, open an issue or pull request on [GitHub](https://github.com/askhellosatya/quoteframeshare).

== License ==

GPLv2 or later
[https://www.gnu.org/licenses/gpl-2.0.html](https://www.gnu.org/licenses/gpl-2.0.html)
