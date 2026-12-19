<?php
/**
 * Plugin Name: QuoteFrameShare – Beautiful Blockquotes with Citation, Copy & Social Share
 * Description: Easily add bordered blockquotes with citations. Copy or share quotes on social media in one click. Lightweight, SEO-friendly Gutenberg plugin for beginners. An optional Pro add-on adds quote images and a quote library.
 * Version: 3.4.0
 * Author: Satyam Vishwakarma (Satya)
 * Author URI: https://profiles.wordpress.org/hellosatya/
 * Plugin URI: https://quoteframeshare.com/
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * Text Domain: quoteframeshare-blockquote-share-copy
 *
 * @package QuoteFrameShare
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'QUOTEFRAMESHARE_VERSION' ) ) {
	/**
	 * Define the plugin version.
	 */
	define( 'QUOTEFRAMESHARE_VERSION', '3.4.0' );
}

if ( ! defined( 'QUOTEFRAMESHARE_EXTENSION_API' ) ) {
	/**
	 * Version of the hooks other plugins can use to extend the block, such as
	 * the quoteframeshare_action_buttons filter. Raised when hooks are added.
	 */
	define( 'QUOTEFRAMESHARE_EXTENSION_API', 1 );
}



/**
 * Register the copy script. It is enqueued only when a block with a Copy
 * button renders (see quoteframeshare_render_quote()), not on every page.
 *
 * @return void
 */
function quoteframeshare_register_assets() {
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
 * Where to read about the optional QuoteFrameShare Pro add-on.
 *
 * @return string
 */
function quoteframeshare_pro_url() {
	return 'https://quoteframeshare.com/pro/';
}

/**
 * Whether the QuoteFrameShare Pro add-on is active. Every mention of Pro in
 * this plugin hides when it is.
 *
 * @return bool
 */
function quoteframeshare_pro_active() {
	return defined( 'QFS_PRO_VERSION' );
}

/**
 * A "Pro features" link in this plugin's row on the Plugins screen, next to
 * "View details". Only that link: no notice, no colour, nothing elsewhere.
 *
 * @param string[] $links Row meta links.
 * @param string   $file  Plugin file of the row.
 * @return string[]
 */
function quoteframeshare_row_meta( $links, $file ) {
	if ( plugin_basename( __FILE__ ) === $file && ! quoteframeshare_pro_active() ) {
		$links[] = sprintf(
			'<a href="%1$s" target="_blank" rel="noopener noreferrer">%2$s<span class="screen-reader-text"> %3$s</span></a>',
			esc_url( quoteframeshare_pro_url() ),
			esc_html__( 'Pro features', 'quoteframeshare-blockquote-share-copy' ),
			esc_html__( '(opens in a new tab)', 'quoteframeshare-blockquote-share-copy' )
		);
	}
	return $links;
}
add_filter( 'plugin_row_meta', 'quoteframeshare_row_meta', 10, 2 );

/**
 * Tell the block editor whether to offer the "More with QuoteFrameShare Pro"
 * panel: only to people who can install plugins, and only without Pro. Each
 * person can hide it for good from the panel itself.
 *
 * @return void
 */
function quoteframeshare_editor_data() {
	wp_add_inline_script(
		'satya-quoteframeshare-editor-script',
		'window.quoteframeshareEditor = ' . wp_json_encode(
			array(
				'showPro' => ! quoteframeshare_pro_active() && current_user_can( 'install_plugins' ),
				'proUrl'  => quoteframeshare_pro_url(),
			)
		) . ';',
		'before'
	);
}
add_action( 'enqueue_block_editor_assets', 'quoteframeshare_editor_data' );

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
 * Render the block on the server, for every block registered from block.json.
 *
 * @param array  $args       Block type arguments.
 * @param string $block_name Block name.
 * @return array
 */
function quoteframeshare_block_type_args( $args, $block_name ) {
	if ( 'satya/quoteframeshare' === $block_name ) {
		$args['render_callback'] = 'quoteframeshare_render_quote';
	}
	return $args;
}
add_filter( 'register_block_type_args', 'quoteframeshare_block_type_args', 10, 2 );

/**
 * Plain text of a rich-text attribute, with the same curly quotes and dashes
 * WordPress shows on the page (wptexturize), for copying and sharing.
 *
 * @param string $html Rich-text HTML.
 * @return string
 */
function quoteframeshare_plain_text( $html ) {
	// Line breaks (poems, couplets) become new lines, not run-together words.
	$text = trim( wp_strip_all_tags( (string) preg_replace( '/<br\s*\/?>/i', "\n", (string) $html ) ) );
	return '' === $text ? '' : trim( html_entity_decode( wptexturize( $text ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
}

/**
 * Share URLs for one quote.
 *
 * @param string $text Quote text with its citation.
 * @param string $url  URL of the page being shared.
 * @return array<string, string> Share URL by network (facebook, whatsapp, telegram, x).
 */
function quoteframeshare_share_urls( $text, $url ) {
	$with_url = trim( $text . ' ' . $url );
	return array(
		// Facebook takes only the link (it ignores any text parameter) and
		// shows the page's own title, description and image.
		'facebook' => 'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode( $url ),
		'whatsapp' => 'https://wa.me/?text=' . rawurlencode( $with_url ),
		'telegram' => 'https://t.me/share/url?url=' . rawurlencode( $url ) . ( '' !== $text ? '&text=' . rawurlencode( $text ) : '' ),
		'x'        => 'https://x.com/intent/post?text=' . rawurlencode( $with_url ),
	);
}

/**
 * Inline SVG for one of the icons the block offers (see includes/icons.php).
 *
 * @param string $name     Icon class, such as fa-copy.
 * @param string $fallback Icon to use when $name is unknown.
 * @return string
 */
function quoteframeshare_icon( $name, $fallback ) {
	static $icons = null;
	if ( null === $icons ) {
		$icons = require __DIR__ . '/includes/icons.php';
	}
	$icon = isset( $icons[ $name ] ) ? $icons[ $name ] : $icons[ $fallback ];
	return '<svg class="qfs-icon" aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" viewBox="' . esc_attr( $icon[0] ) . '"><path fill="currentColor" d="' . esc_attr( $icon[1] ) . '"/></svg>';
}

/**
 * Core block-support styles for a block saved by version 3.2.0.1 or earlier,
 * which kept them in its own attributes. Mirrors migrateV1() in
 * src/quote-frame-share/deprecated/index.js, so old blocks look the same on the
 * page as they will once re-saved.
 *
 * @param array $attrs Attributes as stored in the post.
 * @return array The core "style" attribute, or an empty array.
 */
function quoteframeshare_v1_style( $attrs ) {
	$defaults = array(
		'bgColor'         => '#e0e0e0',
		'textColor'       => '#222',
		'borderRadius'    => 32,
		'padding'         => 32,
		'margin'          => 24,
		'quoteFontSize'   => 24,
		'quoteFontFamily' => 'inherit',
		'quoteFontWeight' => 'normal',
	);
	$get      = static function ( $key ) use ( $attrs ) {
		return isset( $attrs[ $key ] ) ? $attrs[ $key ] : null;
	};
	$changed  = static function ( $key, $value ) use ( $defaults ) {
		return null !== $value && ( ! isset( $defaults[ $key ] ) || $value !== $defaults[ $key ] );
	};
	$style    = array();

	$text = $get( 'quoteColor' ) ? $get( 'quoteColor' ) : $get( 'textColor' );
	if ( $changed( 'bgColor', $get( 'bgColor' ) ) ) {
		$style['color']['background'] = (string) $get( 'bgColor' );
	}
	if ( $changed( 'textColor', $text ) ) {
		$style['color']['text'] = (string) $text;
	}
	if ( $changed( 'borderRadius', $get( 'borderRadius' ) ) ) {
		$style['border']['radius'] = (float) $get( 'borderRadius' ) . 'px';
	}
	if ( (float) $get( 'borderWidth' ) > 0 ) {
		$style['border']['width'] = (float) $get( 'borderWidth' ) . 'px';
		$style['border']['style'] = $get( 'borderStyle' ) ? (string) $get( 'borderStyle' ) : 'solid';
		if ( $get( 'borderColor' ) ) {
			$style['border']['color'] = (string) $get( 'borderColor' );
		}
	}
	if ( $changed( 'padding', $get( 'padding' ) ) ) {
		$pad                         = (float) $get( 'padding' ) . 'px';
		$style['spacing']['padding'] = array(
			'top'    => $pad,
			'right'  => $pad,
			'bottom' => $pad,
			'left'   => $pad,
		);
	}
	if ( $changed( 'margin', $get( 'margin' ) ) ) {
		$style['spacing']['margin'] = array( 'bottom' => (float) $get( 'margin' ) . 'px' );
	}
	if ( false === $get( 'shadow' ) ) {
		$style['shadow'] = 'none';
	}
	if ( $changed( 'quoteFontSize', $get( 'quoteFontSize' ) ) ) {
		$style['typography']['fontSize'] = (float) $get( 'quoteFontSize' ) . 'px';
	}
	if ( $changed( 'quoteFontFamily', $get( 'quoteFontFamily' ) ) ) {
		$style['typography']['fontFamily'] = (string) $get( 'quoteFontFamily' );
	}
	if ( $changed( 'quoteFontWeight', $get( 'quoteFontWeight' ) ) ) {
		$style['typography']['fontWeight'] = (string) $get( 'quoteFontWeight' );
	}
	return $style;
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
	foreach ( array(
		'desktop' => 'd',
		'tablet'  => 't',
		'mobile'  => 'm',
	) as $device => $p ) {
		$values = isset( $responsive[ $device ] ) && is_array( $responsive[ $device ] ) ? $responsive[ $device ] : array();
		if ( 'desktop' !== $device ) {
			foreach ( $sizes as $key => $size ) {
				if ( isset( $values[ $key ] ) && is_numeric( $values[ $key ] ) ) {
					$value = (float) $values[ $key ];
					if ( $value >= $size[1] && $value <= $size[2] ) {
						$css .= '--qfs-' . $p . '-' . $size[0] . ':' . $value . 'px;';
					}
				}
			}
		}
		if ( isset( $values['textAlign'] ) && isset( $justify[ $values['textAlign'] ] ) ) {
			$css .= '--qfs-' . $p . '-align:' . $values['textAlign'] . ';--qfs-' . $p . '-justify:' . $justify[ $values['textAlign'] ] . ';';
		}
	}
	return $css;
}

/**
 * Render a QuoteFrameShare block.
 *
 * Works the same in every view (the page, feeds, the REST API, admin-ajax
 * renders), with keyboard-reachable buttons that have accessible names, real
 * share links that need no JavaScript, and inline SVG icons.
 *
 * @param array    $attributes Block attributes, with defaults.
 * @param string   $content    Saved markup (ignored: older versions saved some).
 * @param WP_Block $block      Block instance.
 * @return string
 */
function quoteframeshare_render_quote( $attributes, $content = '', $block = null ) {
	unset( $content );
	$a = wp_parse_args(
		$attributes,
		array(
			'quote'              => '',
			'citation'           => '',
			'showCopy'           => true,
			'showFacebook'       => true,
			'showWhatsapp'       => true,
			'showTelegram'       => true,
			'showX'              => true,
			'btnSize'            => 64,
			'citationFontSize'   => 18,
			'citationFontFamily' => 'inherit',
			'citationFontWeight' => 'normal',
			'citationColor'      => '#555',
			'copyIcon'           => 'fa-copy',
			'facebookIcon'       => 'fa-facebook-f',
			'whatsappIcon'       => 'fa-whatsapp',
			'telegramIcon'       => 'fa-telegram',
			'xIcon'              => 'fa-x-twitter',
			'maxWidth'           => 500,
			'responsive'         => array(),
		)
	);

	$quote_text = quoteframeshare_plain_text( $a['quote'] );
	$cite_text  = quoteframeshare_plain_text( $a['citation'] );
	if ( '' === $quote_text && '' === $cite_text ) {
		return '';
	}

	// Blocks saved by 3.2.0.1 or earlier keep their styles in old attributes.
	if ( $block instanceof WP_Block && class_exists( 'WP_Block_Supports' ) && is_array( WP_Block_Supports::$block_to_render ) ) {
		$raw = isset( $block->parsed_block['attrs'] ) ? (array) $block->parsed_block['attrs'] : array();
		// v1 stored hex values in textColor and borderColor, which core reads
		// as preset slugs (has-…-color classes). Core slugs never start with "#".
		foreach ( array( 'textColor', 'borderColor' ) as $key ) {
			if ( isset( $raw[ $key ] ) && is_string( $raw[ $key ] ) && preg_match( '/^(#|rgb|hsl)/i', $raw[ $key ] ) ) {
				unset( WP_Block_Supports::$block_to_render['attrs'][ $key ] );
			}
		}
		$legacy = quoteframeshare_v1_style( $raw );
		if ( $legacy ) {
			$current = isset( WP_Block_Supports::$block_to_render['attrs']['style'] ) ? (array) WP_Block_Supports::$block_to_render['attrs']['style'] : array();
			WP_Block_Supports::$block_to_render['attrs']['style'] = array_replace_recursive( $legacy, $current );
		}
	}

	$style = '';
	if ( (float) $a['maxWidth'] > 0 ) {
		$style .= 'max-width:' . (float) $a['maxWidth'] . 'px;';
	}
	$style  .= quoteframeshare_responsive_vars( $a['responsive'] );
	$wrapper = get_block_wrapper_attributes(
		array(
			'class' => 'qfs-blockquote',
			'style' => $style,
		)
	);

	$html = '<blockquote ' . $wrapper . '>';
	if ( '' !== trim( wp_strip_all_tags( (string) $a['quote'] ) ) ) {
		$html .= '<p>' . wp_kses_post( $a['quote'] ) . '</p>';
	}
	if ( '' !== $cite_text ) {
		// A custom property, not font-size, so the Responsive panel can override it
		// from the stylesheet (style.scss) without !important.
		$cite_style = '--qfs-cite:' . (float) $a['citationFontSize'] . 'px;';
		if ( 'inherit' !== $a['citationFontFamily'] ) {
			$cite_style .= 'font-family:' . $a['citationFontFamily'] . ';';
		}
		if ( 'normal' !== $a['citationFontWeight'] ) {
			$cite_style .= 'font-weight:' . $a['citationFontWeight'] . ';';
		}
		if ( $a['citationColor'] ) {
			$cite_style .= 'color:' . $a['citationColor'] . ';';
		}
		$cite_html = '<cite style="' . esc_attr( safecss_filter_attr( $cite_style ) ) . '">' . wp_kses_post( $a['citation'] ) . '</cite>';

		/**
		 * Filters the citation's HTML, so add-ons can wrap it, such as an
		 * author photo beside it or a role under it. Escape everything you add.
		 *
		 * @since 3.2.10
		 *
		 * @param string $cite_html  The <cite> element.
		 * @param array  $attributes Block attributes, with defaults.
		 */
		$html .= (string) apply_filters( 'quoteframeshare_citation_html', $cite_html, $a );
	}

	// A citation on its own is shown without Copy or share buttons.
	if ( '' === $quote_text ) {
		return $html . '</blockquote>';
	}

	$size     = (float) $a['btnSize'] > 0 ? (float) $a['btnSize'] : 64;
	$btn_size = '--qfs-btn:' . $size . 'px;'; // Applied by style.scss, overridable per device.
	$buttons  = '';

	if ( $a['showCopy'] ) {
		wp_enqueue_script( 'quoteframeshare-frontend' );
		$buttons .= sprintf(
			'<button type="button" class="qfs-copy" style="%1$s" aria-label="%2$s" data-copied="%3$s" data-copy-failed="%4$s">%5$s</button>',
			esc_attr( $btn_size ),
			esc_attr__( 'Copy quote', 'quoteframeshare-blockquote-share-copy' ),
			esc_attr__( 'Copied!', 'quoteframeshare-blockquote-share-copy' ),
			esc_attr__( 'Could not copy. Select the quote and copy it instead.', 'quoteframeshare-blockquote-share-copy' ),
			quoteframeshare_icon( $a['copyIcon'], 'fa-copy' )
		);
	}

	// Share links can't carry line breaks (esc_url() strips them), so the lines
	// of a poem are joined with " / ", the usual way to quote verse inline.
	$text = '' !== $quote_text ? '“' . preg_replace( '/\s*\n\s*/', ' / ', $quote_text ) . '”' : '';
	if ( '' !== $cite_text ) {
		$text .= ( '' !== $text ? ' ' : '' ) . '— ' . $cite_text;
	}
	$url  = (string) get_permalink(); // The post being shown, also inside archive loops.
	$url  = '' !== $url ? $url : home_url( '/' );
	$urls = quoteframeshare_share_urls( $text, $url );

	$networks = array(
		'facebook' => array( 'showFacebook', 'Facebook', 'facebookIcon', 'fa-facebook-f' ),
		'whatsapp' => array( 'showWhatsapp', 'WhatsApp', 'whatsappIcon', 'fa-whatsapp' ),
		'telegram' => array( 'showTelegram', 'Telegram', 'telegramIcon', 'fa-telegram' ),
		'x'        => array( 'showX', 'X', 'xIcon', 'fa-x-twitter' ),
	);
	foreach ( $networks as $network => $info ) {
		if ( ! $a[ $info[0] ] ) {
			continue;
		}
		// Facebook drops any text from a share link, so the front end also copies
		// the quote when this button is clicked, ready to paste into the post.
		$copies = '';
		if ( 'facebook' === $network ) {
			wp_enqueue_script( 'quoteframeshare-frontend' );
			$copies = sprintf(
				' data-copied="%s"',
				esc_attr__( 'Quote copied, paste it in your post', 'quoteframeshare-blockquote-share-copy' )
			);
		}
		$buttons .= sprintf(
			'<a class="qfs-share qfs-%1$s" href="%2$s" target="_blank" rel="noopener noreferrer" style="%3$s" aria-label="%4$s"%6$s>%5$s</a>',
			esc_attr( $network ),
			esc_url( $urls[ $network ] ),
			esc_attr( $btn_size ),
			/* translators: %s: social network name, such as Facebook. */
			esc_attr( sprintf( __( 'Share on %s (opens in a new tab)', 'quoteframeshare-blockquote-share-copy' ), $info[1] ) ),
			quoteframeshare_icon( $a[ $info[2] ], $info[3] ),
			$copies
		);
	}

	/**
	 * Filters the Copy and share buttons of one quote, so other plugins can
	 * add their own button to the row. Escape everything you add.
	 *
	 * @since 3.2.10
	 *
	 * @param string $buttons    Buttons HTML.
	 * @param array  $attributes Block attributes, with defaults.
	 * @param array  $context {
	 *     About the quote.
	 *
	 *     @type string $quote_text Quote as plain text.
	 *     @type string $cite_text  Citation as plain text.
	 *     @type string $share_text Text the share buttons send (quote and citation).
	 *     @type string $url        URL of the page being shared.
	 *     @type string $btn_style  Inline style that sizes a button like the others.
	 * }
	 */
	$buttons = (string) apply_filters(
		'quoteframeshare_action_buttons',
		$buttons,
		$a,
		array(
			'quote_text' => $quote_text,
			'cite_text'  => $cite_text,
			'share_text' => $text,
			'url'        => $url,
			'btn_style'  => $btn_size,
		)
	);

	if ( '' !== $buttons ) {
		$html .= '<div class="qfs-actions">' . $buttons . '</div>';
	}

	return $html . '</blockquote>';
}
