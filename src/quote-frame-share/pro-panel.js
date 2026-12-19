import { PanelBody, Button, ExternalLink } from '@wordpress/components';
import { useSelect, useDispatch } from '@wordpress/data';
import { store as preferencesStore } from '@wordpress/preferences';
import { __ } from '@wordpress/i18n';

/**
 * "More with QuoteFrameShare Pro": the last panel in the block's settings,
 * closed by default. Informational only: nothing in this block is locked.
 *
 * Shown only to people who can install plugins, only when Pro is not active
 * (window.quoteframeshareEditor, set in quoteframeshare.php), and until the
 * person chooses "Hide this", which is saved in their editor preferences.
 *
 * @return {Element|null} The panel, or null when hidden.
 */
export default function ProPanel() {
	const data = window.quoteframeshareEditor || {};
	const hidden = useSelect(
		( select ) =>
			!! select( preferencesStore ).get(
				'quoteframeshare',
				'hideProPanel'
			),
		[]
	);
	const { set } = useDispatch( preferencesStore );

	if ( ! data.showPro || hidden ) {
		return null;
	}

	return (
		<PanelBody
			title={ __(
				'More with QuoteFrameShare Pro',
				'quoteframeshare-blockquote-share-copy'
			) }
			initialOpen={ false }
		>
			<p>
				{ __(
					'An optional add-on. Everything in this block stays free.',
					'quoteframeshare-blockquote-share-copy'
				) }
			</p>
			<ul style={ { listStyle: 'disc', paddingLeft: '18px' } }>
				<li>
					{ __(
						'Share a quote as an image',
						'quoteframeshare-blockquote-share-copy'
					) }
				</li>
				<li>
					{ __(
						'A reusable quote library',
						'quoteframeshare-blockquote-share-copy'
					) }
				</li>
				<li>
					{ __(
						'Quote of the day',
						'quoteframeshare-blockquote-share-copy'
					) }
				</li>
				<li>
					{ __(
						'Templates, including Poetry / Shayari',
						'quoteframeshare-blockquote-share-copy'
					) }
				</li>
				<li>
					{ __(
						'Private share stats',
						'quoteframeshare-blockquote-share-copy'
					) }
				</li>
			</ul>
			<p style={ { display: 'flex', gap: '16px', alignItems: 'center' } }>
				<ExternalLink href={ data.proUrl }>
					{ __(
						'See Pro features',
						'quoteframeshare-blockquote-share-copy'
					) }
				</ExternalLink>
				<Button
					variant="link"
					onClick={ () =>
						set( 'quoteframeshare', 'hideProPanel', true )
					}
				>
					{ __(
						'Hide this',
						'quoteframeshare-blockquote-share-copy'
					) }
				</Button>
			</p>
		</PanelBody>
	);
}
