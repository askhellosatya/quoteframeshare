import {
	PanelBody,
	TabPanel,
	RangeControl,
	SelectControl,
} from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import { dispatch, select } from '@wordpress/data';

import { SIZES } from './utils/responsive';

/**
 * Switches the editor's preview to the chosen device, where the editor
 * supports it (WordPress 6.5+), so the overrides can be seen while editing.
 *
 * @param {string} device desktop, tablet or mobile.
 */
function previewDevice( device ) {
	const editor = select( 'core/editor' );
	const name = device.charAt( 0 ).toUpperCase() + device.slice( 1 );
	if ( editor && editor.getDeviceType && editor.getDeviceType() !== name ) {
		dispatch( 'core/editor' ).setDeviceType( name );
	}
}

/**
 * The "Responsive" panel: per-device alignment, and tablet and mobile sizes
 * that override the desktop values from the other style panels.
 *
 * @param {Object}   props               Panel props.
 * @param {Object}   props.responsive    The block's "responsive" attribute.
 * @param {Function} props.setAttributes Attribute setter.
 * @return {Element} Panel.
 */
export default function ResponsivePanel( { responsive, setAttributes } ) {
	const value = responsive || {};

	const update = ( device, key, next ) => {
		const values = { ...( value[ device ] || {} ) };
		if ( next === undefined || next === '' ) {
			delete values[ key ];
		} else {
			values[ key ] = next;
		}
		setAttributes( { responsive: { ...value, [ device ]: values } } );
	};

	const labels = {
		quoteFontSize: __(
			'Quote font size (px)',
			'quoteframeshare-blockquote-share-copy'
		),
		citationFontSize: __(
			'Citation font size (px)',
			'quoteframeshare-blockquote-share-copy'
		),
		padding: __( 'Padding (px)', 'quoteframeshare-blockquote-share-copy' ),
		btnSize: __(
			'Button size (px)',
			'quoteframeshare-blockquote-share-copy'
		),
		borderRadius: __(
			'Corner radius (px)',
			'quoteframeshare-blockquote-share-copy'
		),
	};

	return (
		<PanelBody
			title={ __(
				'Responsive',
				'quoteframeshare-blockquote-share-copy'
			) }
			initialOpen={ false }
		>
			<TabPanel
				className="qfs-device-tabs"
				onSelect={ previewDevice }
				tabs={ [
					{
						name: 'desktop',
						title: __(
							'Desktop',
							'quoteframeshare-blockquote-share-copy'
						),
					},
					{
						name: 'tablet',
						title: __(
							'Tablet',
							'quoteframeshare-blockquote-share-copy'
						),
					},
					{
						name: 'mobile',
						title: __(
							'Mobile',
							'quoteframeshare-blockquote-share-copy'
						),
					},
				] }
			>
				{ ( tab ) => {
					const device = tab.name;
					const values = value[ device ] || {};
					return (
						<div className="qfs-device-controls">
							<SelectControl
								label={ __(
									'Alignment',
									'quoteframeshare-blockquote-share-copy'
								) }
								value={ values.textAlign || '' }
								options={ [
									{
										label:
											device === 'desktop'
												? __(
														'Default (center)',
														'quoteframeshare-blockquote-share-copy'
													)
												: __(
														'Same as larger screens'
													),
										value: '',
									},
									{
										label: __(
											'Left',
											'quoteframeshare-blockquote-share-copy'
										),
										value: 'left',
									},
									{
										label: __(
											'Center',
											'quoteframeshare-blockquote-share-copy'
										),
										value: 'center',
									},
									{
										label: __(
											'Right',
											'quoteframeshare-blockquote-share-copy'
										),
										value: 'right',
									},
								] }
								onChange={ ( next ) =>
									update( device, 'textAlign', next )
								}
							/>
							{ device === 'desktop' ? (
								<p className="components-base-control__help">
									{ __(
										'Desktop sizes come from the Typography, Dimensions, Border and Socials settings. Use the Tablet and Mobile tabs to change them on smaller screens.'
									) }
								</p>
							) : (
								Object.keys( SIZES ).map( ( key ) => (
									<RangeControl
										key={ key }
										label={ labels[ key ] }
										value={ values[ key ] }
										min={ SIZES[ key ][ 1 ] }
										max={ SIZES[ key ][ 2 ] }
										allowReset
										onChange={ ( next ) =>
											update( device, key, next )
										}
									/>
								) )
							) }
						</div>
					);
				} }
			</TabPanel>
		</PanelBody>
	);
}
