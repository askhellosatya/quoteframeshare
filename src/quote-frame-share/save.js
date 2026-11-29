import { useBlockProps, RichText } from '@wordpress/block-editor';

/**
 * A minimal static fallback: the quote and citation, with the block's colors
 * and typography, and no buttons. While the plugin is active the block renders
 * on the server (quoteframeshare_render_quote() in quoteframeshare.php), which
 * ignores this markup, so every view gets the accessible buttons and real share
 * links. If the plugin is deactivated, the quote stays readable.
 *
 * @param {Object} props            Block props.
 * @param {Object} props.attributes Block attributes.
 * @return {Element} Saved markup.
 */
export default function save( { attributes } ) {
	const { quote, citation } = attributes;
	return (
		<blockquote
			{ ...useBlockProps.save( { className: 'qfs-blockquote' } ) }
		>
			{ quote ? <RichText.Content tagName="p" value={ quote } /> : null }
			{ citation ? (
				<RichText.Content tagName="cite" value={ citation } />
			) : null }
		</blockquote>
	);
}
