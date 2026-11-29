<?php
/**
 * What the pre-submission runtime check exercises in THIS plugin. The only
 * file in bin/presubmit/ to edit for this plugin; runtime.php does the rest.
 *
 * Every key is optional. Callbacks run on a clean site with WP_DEBUG, as the
 * administrator, after activation. Callbacks that return text add it to the
 * results line as "key=value" pairs.
 *
 * QuoteFrameShare has no admin screens, settings, options or cron events: it
 * registers one block and enqueues its front-end assets.
 *
 * Run by bin/presubmit/run.sh inside WordPress Playground; not part of the plugin.
 */

return array(
	// Start of the plugin's option, transient, cron hook and table names.
	'prefix'       => 'quoteframeshare',

	// Rendered on the front end: the block, with a quote and a citation.
	'render'       => array(
		'<!-- wp:satya/quoteframeshare {"quote":"Simplicity is the soul of efficiency.","citation":"Austin Freeman"} --><blockquote class="wp-block-satya-quoteframeshare qfs-blockquote"><p>Simplicity is the soul of efficiency.</p><cite>Austin Freeman</cite><div class="qfs-actions"><button class="qfs-copy" type="button" tabindex="-1"><i class="fa fa-copy"></i></button><a class="qfs-share qfs-facebook" href="#" target="_blank" rel="noopener noreferrer" tabindex="-1"><i class="fa-brands fa-facebook-f"></i></a></div></blockquote><!-- /wp:satya/quoteframeshare -->',
	),

	// Extra checks on the rendered HTML.
	'check_render' => static function ( $html ) {
		return 'quote_text=' . ( false !== strpos( $html, 'Simplicity is the soul of efficiency.' ) ? 'yes' : 'no' )
			. ' share_href=' . ( false !== strpos( $html, 'href="https://www.facebook.com/sharer/' ) ? 'yes' : 'no' )
			. ' tabindex_left=' . substr_count( $html, 'tabindex="-1"' )
			. ' aria_labels=' . substr_count( $html, 'aria-label=' )
			. ' svg_icons=' . substr_count( $html, '<svg class="qfs-icon"' );
	},
);
