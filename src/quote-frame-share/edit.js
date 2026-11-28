import {
	PanelBody,
	ToggleControl,
	SelectControl,
	RangeControl,
	ColorPalette,
	Button,
} from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import { useState } from '@wordpress/element';
import {
	RichText,
	InspectorControls,
	useBlockProps,
} from '@wordpress/block-editor';
import '@fortawesome/fontawesome-free/css/all.min.css';
import { getSocialBg } from './utils/getSocialBg';
import { responsiveVars } from './utils/responsive';
import ResponsivePanel from './responsive-panel';

import './editor.scss';

/**
 * Colors, typography, spacing, border and shadow for the quote use core block
 * supports, so their controls appear in the block's Styles tab and work with
 * theme.json presets and fluid typography.
 *
 * @param {Object}   props               Block props.
 * @param {Object}   props.attributes    Block attributes.
 * @param {Function} props.setAttributes Attribute setter.
 * @return {Element} Block editor UI.
 */
export default function Edit( { attributes, setAttributes } ) {
	const [ copied, setCopied ] = useState( false );

	const {
		showCopy,
		copyIcon,
		showFacebook,
		facebookIcon,
		showWhatsapp,
		whatsappIcon,
		showTelegram,
		telegramIcon,
		showX,
		xIcon,
		btnSize,
		citationFontSize,
		citationFontFamily,
		citationFontWeight,
		citationColor,
		maxWidth,
		responsive,
		quote,
		citation,
	} = attributes;

	const blockProps = useBlockProps( {
		className: 'qfs-blockquote',
		style: {
			maxWidth: maxWidth ? `${ maxWidth }px` : undefined,
			...responsiveVars( responsive ),
		},
	} );

	function showCopied() {
		setCopied( true );
		setTimeout( () => setCopied( false ), 1200 );
	}

	return (
		<>
			<InspectorControls>
				<PanelBody
					title={ __(
						'Socials',
						'quoteframeshare-blockquote-share-copy'
					) }
					initialOpen
				>
					<ToggleControl
						label={ __(
							'Show Copy Button',
							'quoteframeshare-blockquote-share-copy'
						) }
						checked={ showCopy }
						onChange={ ( val ) =>
							setAttributes( { showCopy: val } )
						}
					/>
					<SelectControl
						label={ __(
							'Copy Icon',
							'quoteframeshare-blockquote-share-copy'
						) }
						value={ copyIcon }
						options={ [
							{
								label: __(
									'Default (Copy)',
									'quoteframeshare-blockquote-share-copy'
								),
								value: 'fa-copy',
							},
							{
								label: __(
									'Clipboard',
									'quoteframeshare-blockquote-share-copy'
								),
								value: 'fa-clipboard',
							},
							{
								label: __(
									'Check',
									'quoteframeshare-blockquote-share-copy'
								),
								value: 'fa-check',
							},
						] }
						onChange={ ( val ) =>
							setAttributes( { copyIcon: val } )
						}
					/>
					<ToggleControl
						label={ __(
							'Show Facebook',
							'quoteframeshare-blockquote-share-copy'
						) }
						checked={ showFacebook }
						onChange={ ( val ) =>
							setAttributes( {
								showFacebook: val,
							} )
						}
					/>
					<SelectControl
						label={ __(
							'Facebook Icon',
							'quoteframeshare-blockquote-share-copy'
						) }
						value={ facebookIcon }
						options={ [
							{
								label: __(
									'Default (f)',
									'quoteframeshare-blockquote-share-copy'
								),
								value: 'fa-facebook-f',
							},
							{
								label: __(
									'Square',
									'quoteframeshare-blockquote-share-copy'
								),
								value: 'fa-facebook-square',
							},
							{
								label: __(
									'Circle',
									'quoteframeshare-blockquote-share-copy'
								),
								value: 'fa-facebook',
							},
						] }
						onChange={ ( val ) =>
							setAttributes( {
								facebookIcon: val,
							} )
						}
					/>
					<ToggleControl
						label={ __(
							'Show WhatsApp',
							'quoteframeshare-blockquote-share-copy'
						) }
						checked={ showWhatsapp }
						onChange={ ( val ) =>
							setAttributes( {
								showWhatsapp: val,
							} )
						}
					/>
					<SelectControl
						label={ __(
							'WhatsApp Icon',
							'quoteframeshare-blockquote-share-copy'
						) }
						value={ whatsappIcon }
						options={ [
							{
								label: __(
									'Default',
									'quoteframeshare-blockquote-share-copy'
								),
								value: 'fa-whatsapp',
							},
							{
								label: __(
									'Square',
									'quoteframeshare-blockquote-share-copy'
								),
								value: 'fa-whatsapp-square',
							},
						] }
						onChange={ ( val ) =>
							setAttributes( {
								whatsappIcon: val,
							} )
						}
					/>
					<ToggleControl
						label={ __(
							'Show Telegram',
							'quoteframeshare-blockquote-share-copy'
						) }
						checked={ showTelegram }
						onChange={ ( val ) =>
							setAttributes( {
								showTelegram: val,
							} )
						}
					/>
					<SelectControl
						label={ __(
							'Telegram Icon',
							'quoteframeshare-blockquote-share-copy'
						) }
						value={ telegramIcon }
						options={ [
							{
								label: __(
									'Default',
									'quoteframeshare-blockquote-share-copy'
								),
								value: 'fa-telegram',
							},
							{
								label: __(
									'Plane',
									'quoteframeshare-blockquote-share-copy'
								),
								value: 'fa-paper-plane',
							},
						] }
						onChange={ ( val ) =>
							setAttributes( {
								telegramIcon: val,
							} )
						}
					/>
					<ToggleControl
						label={ __(
							'Show X (Twitter)',
							'quoteframeshare-blockquote-share-copy'
						) }
						checked={ showX }
						onChange={ ( val ) => setAttributes( { showX: val } ) }
					/>
					<SelectControl
						label={ __(
							'X (Twitter) Icon',
							'quoteframeshare-blockquote-share-copy'
						) }
						value={ xIcon }
						options={ [
							{
								label: __(
									'X (Twitter)',
									'quoteframeshare-blockquote-share-copy'
								),
								value: 'fa-x-twitter',
							},
							{
								label: __(
									'Twitter',
									'quoteframeshare-blockquote-share-copy'
								),
								value: 'fa-twitter',
							},
							{
								label: __(
									'Twitter Square',
									'quoteframeshare-blockquote-share-copy'
								),
								value: 'fa-twitter-square',
							},
						] }
						onChange={ ( val ) => setAttributes( { xIcon: val } ) }
					/>
					<RangeControl
						label={ __(
							'Button Size (px)',
							'quoteframeshare-blockquote-share-copy'
						) }
						value={ btnSize }
						min={ 40 }
						max={ 100 }
						onChange={ ( val ) =>
							setAttributes( { btnSize: val } )
						}
					/>
				</PanelBody>
			</InspectorControls>

			<InspectorControls group="styles">
				<PanelBody
					title={ __(
						'Citation',
						'quoteframeshare-blockquote-share-copy'
					) }
					initialOpen={ false }
				>
					<RangeControl
						label={ __(
							'Font Size (px)',
							'quoteframeshare-blockquote-share-copy'
						) }
						value={ citationFontSize }
						min={ 10 }
						max={ 32 }
						onChange={ ( val ) =>
							setAttributes( {
								citationFontSize: val,
							} )
						}
					/>
					<SelectControl
						label={ __(
							'Font Family',
							'quoteframeshare-blockquote-share-copy'
						) }
						value={ citationFontFamily }
						options={ [
							{
								label: __(
									'Default',
									'quoteframeshare-blockquote-share-copy'
								),
								value: 'inherit',
							},
							{
								label: __(
									'Serif',
									'quoteframeshare-blockquote-share-copy'
								),
								value: 'serif',
							},
							{
								label: __(
									'Sans-serif',
									'quoteframeshare-blockquote-share-copy'
								),
								value: 'sans-serif',
							},
							{
								label: __(
									'Monospace',
									'quoteframeshare-blockquote-share-copy'
								),
								value: 'monospace',
							},
						] }
						onChange={ ( val ) =>
							setAttributes( {
								citationFontFamily: val,
							} )
						}
					/>
					<SelectControl
						label={ __(
							'Font Weight',
							'quoteframeshare-blockquote-share-copy'
						) }
						value={ citationFontWeight }
						options={ [
							{
								label: __(
									'Normal',
									'quoteframeshare-blockquote-share-copy'
								),
								value: 'normal',
							},
							{
								label: __(
									'Bold',
									'quoteframeshare-blockquote-share-copy'
								),
								value: 'bold',
							},
							{
								label: __(
									'Bolder',
									'quoteframeshare-blockquote-share-copy'
								),
								value: 'bolder',
							},
							{
								label: __(
									'Light',
									'quoteframeshare-blockquote-share-copy'
								),
								value: 'lighter',
							},
						] }
						onChange={ ( val ) =>
							setAttributes( {
								citationFontWeight: val,
							} )
						}
					/>
					<p>
						{ __(
							'Citation Text Color',
							'quoteframeshare-blockquote-share-copy'
						) }
					</p>
					<ColorPalette
						value={ citationColor }
						onChange={ ( color ) =>
							setAttributes( {
								citationColor: color,
							} )
						}
					/>
				</PanelBody>
				<PanelBody
					title={ __(
						'Width',
						'quoteframeshare-blockquote-share-copy'
					) }
					initialOpen={ false }
				>
					<RangeControl
						label={ __(
							'Block Max Width (px)',
							'quoteframeshare-blockquote-share-copy'
						) }
						value={ maxWidth }
						min={ 300 }
						max={ 900 }
						step={ 10 }
						onChange={ ( val ) =>
							setAttributes( { maxWidth: val } )
						}
					/>
				</PanelBody>
				<ResponsivePanel
					responsive={ responsive }
					setAttributes={ setAttributes }
				/>
			</InspectorControls>

			<blockquote { ...blockProps }>
				<RichText
					tagName="p"
					value={ quote }
					onChange={ ( val ) => setAttributes( { quote: val } ) }
					placeholder={ __(
						'Add quote…',
						'quoteframeshare-blockquote-share-copy'
					) }
				/>
				<RichText
					tagName="cite"
					value={ citation }
					onChange={ ( val ) => setAttributes( { citation: val } ) }
					placeholder={ __(
						'Citation (optional)',
						'quoteframeshare-blockquote-share-copy'
					) }
					style={ {
						fontSize: `${ citationFontSize }px`,
						fontFamily: citationFontFamily,
						fontWeight: citationFontWeight,
						color: citationColor,
					} }
				/>
				<div className="qfs-actions">
					{ showCopy && (
						<Button
							className="qfs-copy"
							type="button"
							tabIndex={ -1 }
							style={ {
								width: `${ btnSize }px`,
								height: `${ btnSize }px`,
								textDecoration: 'none',
								background: getSocialBg( 'copy' ),
							} }
							onClick={ showCopied }
						>
							<i className={ `fa ${ copyIcon }` }></i>
						</Button>
					) }
					{ showFacebook && (
						<a
							className="qfs-share qfs-facebook"
							href="#"
							target="_blank"
							rel="noopener noreferrer"
							tabIndex={ -1 }
							style={ {
								width: `${ btnSize }px`,
								height: `${ btnSize }px`,
								textDecoration: 'none',
								background: getSocialBg( 'facebook' ),
							} }
						>
							<i className={ `fa-brands ${ facebookIcon }` }></i>
						</a>
					) }
					{ showWhatsapp && (
						<a
							className="qfs-share qfs-whatsapp"
							href="#"
							target="_blank"
							rel="noopener noreferrer"
							tabIndex={ -1 }
							style={ {
								width: `${ btnSize }px`,
								height: `${ btnSize }px`,
								textDecoration: 'none',
								background: getSocialBg( 'whatsapp' ),
							} }
						>
							<i className={ `fa-brands ${ whatsappIcon }` }></i>
						</a>
					) }
					{ showTelegram && (
						<a
							className="qfs-share qfs-telegram"
							href="#"
							target="_blank"
							rel="noopener noreferrer"
							tabIndex={ -1 }
							style={ {
								width: `${ btnSize }px`,
								height: `${ btnSize }px`,
								textDecoration: 'none',
								background: getSocialBg( 'telegram' ),
							} }
						>
							<i className={ `fa-brands ${ telegramIcon }` }></i>
						</a>
					) }
					{ showX && (
						<a
							className="qfs-share qfs-x"
							href="#"
							target="_blank"
							rel="noopener noreferrer"
							tabIndex={ -1 }
							style={ {
								width: `${ btnSize }px`,
								height: `${ btnSize }px`,
								textDecoration: 'none',
								background: getSocialBg( 'x' ),
							} }
						>
							<i className={ `fa-brands ${ xIcon }` }></i>
						</a>
					) }
				</div>
				{ copied && (
					<div className="qfs-copied-alert" role="status">
						{ __(
							'Copied!',
							'quoteframeshare-blockquote-share-copy'
						) }
					</div>
				) }
			</blockquote>
		</>
	);
}
