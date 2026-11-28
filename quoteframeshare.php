<?php
/**
 * Plugin Name: QuoteFrameShare – Beautiful Blockquotes with Citation, Copy & Social Share
 * Description: Easily add bordered blockquotes with citations. Copy or share quotes on social media in one click. Lightweight, SEO-friendly Gutenberg plugin for beginners.
 * Version: 3.2.2
 * Author: Satyam Vishwakarma (Satya)
 * Author URI: https://profiles.wordpress.org/hellosatya/
 * Plugin URI: https://wordpress.org/plugins/quoteframeshare-blockquote-share-copy/
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Requires at least: 5.8
 * Requires PHP: 8.3
 * Text Domain: quoteframeshare-blockquote-share-copy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'QUOTEFRAMESHARE_VERSION' ) ) {
	/**
	 * Define the plugin version.
	 */
	define( 'QUOTEFRAMESHARE_VERSION', '3.2.2' );
}



/**
 * Register the front-end assets. They are enqueued only when a QuoteFrameShare
 * block is rendered (see quoteframeshare_render_block()), not on every page.
 * The editor gets its icons from the block's own editor stylesheet.
 *
 * @return void
 */
function quoteframeshare_register_assets() {
	wp_register_style(
		'quoteframeshare-fontawesome',
		plugins_url( 'assets/fontawesome/all.min.css', __FILE__ ),
		array(),
		'6.7.2'
	);
	wp_register_script(
		'quoteframeshare-frontend',
		plugins_url( 'assets/js/frontend.js', __FILE__ ),
		array(),
		QUOTEFRAMESHARE_VERSION,
		true
	);
}
add_action( 'init', 'quoteframeshare_register_assets', 9 );

/**
 * Register the QuoteFrameShare block.
 *
 * @return void
 */
function quoteframeshare_register_block() {
	/**
	 * Registers the block(s) metadata from the `blocks-manifest.php` and registers the block type(s)
	 * based on the registered block metadata.
	 * Added in WordPress 6.8 to simplify the block metadata registration process added in WordPress 6.7.
	 *
	 * @see https://make.wordpress.org/core/2025/03/13/more-efficient-block-type-registration-in-6-8/
	 */
	if ( function_exists( 'wp_register_block_types_from_metadata_collection' ) ) {
		wp_register_block_types_from_metadata_collection( __DIR__ . '/build', __DIR__ . '/build/blocks-manifest.php' );
		return;
	}

	/**
	 * Registers the block(s) metadata from the `blocks-manifest.php` file.
	 * Added to WordPress 6.7 to improve the performance of block type registration.
	 *
	 * @see https://make.wordpress.org/core/2024/10/17/new-block-type-registration-apis-to-improve-performance-in-wordpress-6-7/
	 */
	if ( function_exists( 'wp_register_block_metadata_collection' ) ) {
		wp_register_block_metadata_collection( __DIR__ . '/build', __DIR__ . '/build/blocks-manifest.php' );
	}
	/**
	 * Registers the block type(s) in the `blocks-manifest.php` file.
	 *
	 * @see https://developer.wordpress.org/reference/functions/register_block_type/
	 */
	$manifest_data = require __DIR__ . '/build/blocks-manifest.php';
	foreach ( array_keys( $manifest_data ) as $block_type ) {
		register_block_type( __DIR__ . "/build/{$block_type}" );
	}
}
add_action( 'init', 'quoteframeshare_register_block' );

/**
 * Share URLs for one quote, as in assets/js/frontend.js.
 *
 * @param string $text Quote text with its citation.
 * @param string $url  URL of the page being shared.
 * @return array<string, string> Share URL by network class (qfs-facebook, ...).
 */
function quoteframeshare_share_urls( $text, $url ) {
	return array(
		'qfs-facebook' => 'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode( $url ) . '&quote=' . rawurlencode( $text ),
		'qfs-whatsapp' => 'https://wa.me/?text=' . rawurlencode( $text . ' ' . $url ),
		'qfs-telegram' => 'https://t.me/share/url?url=' . rawurlencode( $url ) . '&text=' . rawurlencode( $text ),
		'qfs-x'        => 'https://twitter.com/intent/tweet?text=' . rawurlencode( $text . ' ' . $url ),
	);
}

/**
 * Whether the current tag has a class (WP_HTML_Tag_Processor::has_class() needs WordPress 6.4).
 *
 * @param WP_HTML_Tag_Processor $tags       Processor positioned on a tag.
 * @param string                $class_name Class to look for.
 * @return bool
 */
function quoteframeshare_tag_has_class( $tags, $class_name ) {
	$classes = $tags->get_attribute( 'class' );
	return is_string( $classes ) && in_array( $class_name, preg_split( '/\s+/', trim( $classes ) ), true );
}

/**
 * CSS custom properties for the block's tablet and mobile overrides (the
 * "responsive" attribute). Keep in sync with src/quote-frame-share/utils/responsive.js.
 *
 * @param mixed $responsive The block's "responsive" attribute.
 * @return string Declarations such as "--qfs-m-quote:18px;", or ''.
 */
function quoteframeshare_responsive_vars( $responsive ) {
	if ( ! is_array( $responsive ) ) {
		return '';
	}
	$sizes   = array(
		'quoteFontSize'    => array( 'quote', 10, 72 ),
		'citationFontSize' => array( 'cite', 8, 48 ),
		'padding'          => array( 'pad', 0, 96 ),
		'btnSize'          => array( 'btn', 24, 96 ),
		'borderRadius'     => array( 'radius', 0, 96 ),
	);
	$justify = array(
		'left'   => 'flex-start',
		'center' => 'center',
		'right'  => 'flex-end',
	);
	$css     = '';
	foreach ( array( 'desktop' => 'd', 'tablet' => 't', 'mobile' => 'm' ) as $device => $p ) {
		$values = isset( $responsive[ $device ] ) && is_array( $responsive[ $device ] ) ? $responsive[ $device ] : array();
		if ( 'desktop' !== $device ) {
			foreach ( $sizes as $key => list( $suffix, $min, $max ) ) {
				if ( isset( $values[ $key ] ) && is_numeric( $values[ $key ] ) ) {
					$value = (float) $values[ $key ];
					if ( $value >= $min && $value <= $max ) {
						$css .= "--qfs-{$p}-{$suffix}:{$value}px;";
					}
				}
			}
		}
		if ( isset( $values['textAlign'] ) && isset( $justify[ $values['textAlign'] ] ) ) {
			$css .= "--qfs-{$p}-align:{$values['textAlign']};--qfs-{$p}-justify:{$justify[ $values['textAlign'] ]};";
		}
	}
	return $css;
}

/**
 * Finish a QuoteFrameShare block on the front end.
 *
 * Works on the saved markup of every block version, so existing posts are
 * fixed without being edited again:
 * - enqueues the icon font and the copy/share script, only on pages with the block;
 * - fills in real share links, so they work without JavaScript;
 * - puts the copy and share controls back in the keyboard tab order, gives
 *   each an accessible name, and hides the decorative icons from screen readers;
 * - adds the tablet and mobile overrides as CSS custom properties.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 * @return string
 */
function quoteframeshare_render_block( $block_content, $block ) {
	if ( 'satya/quoteframeshare' !== $block['blockName'] || is_admin() ) {
		return $block_content;
	}

	wp_enqueue_style( 'quoteframeshare-fontawesome' );
	wp_enqueue_script( 'quoteframeshare-frontend' );

	if ( ! class_exists( 'WP_HTML_Tag_Processor' ) ) {
		return $block_content; // WordPress before 6.2: frontend.js still sets the links.
	}

	$attrs    = isset( $block['attrs'] ) && is_array( $block['attrs'] ) ? $block['attrs'] : array();
	$quote    = isset( $attrs['quote'] ) ? trim( wp_strip_all_tags( (string) $attrs['quote'] ) ) : '';
	$citation = isset( $attrs['citation'] ) ? trim( wp_strip_all_tags( (string) $attrs['citation'] ) ) : '';
	$text     = '"' . html_entity_decode( $quote, ENT_QUOTES, 'UTF-8' ) . '"';
	if ( '' !== $citation ) {
		$text .= ' — ' . html_entity_decode( $citation, ENT_QUOTES, 'UTF-8' );
	}
	$url  = (string) get_permalink(); // The post being shown, also inside archive loops.
	$url  = '' !== $url ? $url : home_url( '/' );
	$urls = quoteframeshare_share_urls( $text, $url );

	/* translators: %s: social network name, such as Facebook. */
	$share_label = __( 'Share on %s (opens in a new tab)', 'quoteframeshare-blockquote-share-copy' );
	$networks    = array(
		'qfs-facebook' => 'Facebook',
		'qfs-whatsapp' => 'WhatsApp',
		'qfs-telegram' => 'Telegram',
		'qfs-x'        => 'X',
	);

	$tags = new WP_HTML_Tag_Processor( $block_content );

	// The block's root element carries the tablet and mobile overrides.
	$vars = quoteframeshare_responsive_vars( isset( $attrs['responsive'] ) ? $attrs['responsive'] : null );
	if ( '' !== $vars && $tags->next_tag() ) {
		$style = (string) $tags->get_attribute( 'style' );
		$style = '' === $style ? $vars : rtrim( $style, '; ' ) . ';' . $vars;
		$tags->set_attribute( 'style', $style );
	}

	while ( $tags->next_tag() ) {
		$tag = $tags->get_tag();
		if ( 'I' === $tag ) {
			$tags->set_attribute( 'aria-hidden', 'true' );
			continue;
		}
		if ( 'BUTTON' === $tag && quoteframeshare_tag_has_class( $tags, 'qfs-copy' ) ) {
			$tags->remove_attribute( 'tabindex' );
			$tags->set_attribute( 'aria-label', __( 'Copy quote', 'quoteframeshare-blockquote-share-copy' ) );
			$tags->set_attribute( 'data-copied', __( 'Copied!', 'quoteframeshare-blockquote-share-copy' ) );
			$tags->set_attribute( 'data-copy-failed', __( 'Could not copy. Select the quote and copy it instead.', 'quoteframeshare-blockquote-share-copy' ) );
			continue;
		}
		if ( 'A' === $tag ) {
			foreach ( $networks as $class => $name ) {
				if ( quoteframeshare_tag_has_class( $tags, $class ) ) {
					$tags->remove_attribute( 'tabindex' );
					$tags->set_attribute( 'href', esc_url_raw( $urls[ $class ] ) );
					$tags->set_attribute( 'aria-label', sprintf( $share_label, $name ) );
					break;
				}
			}
		}
	}

	return $tags->get_updated_html();
}
add_filter( 'render_block', 'quoteframeshare_render_block', 10, 2 );
