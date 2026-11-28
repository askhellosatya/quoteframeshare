/**
 * Tablet and mobile overrides (the "responsive" attribute).
 *
 * They are written as CSS custom properties on the block and applied by media
 * queries in style.scss. On the front end quoteframeshare_render_block() writes
 * the same properties, so saved markup doesn't change and existing blocks stay
 * valid. Keep this in sync with quoteframeshare_responsive_vars() in PHP.
 */

export const DEVICES = [ 'desktop', 'tablet', 'mobile' ];

// Attribute key => [ CSS variable suffix, min, max ].
export const SIZES = {
	quoteFontSize: [ 'quote', 10, 72 ],
	citationFontSize: [ 'cite', 8, 48 ],
	padding: [ 'pad', 0, 96 ],
	btnSize: [ 'btn', 24, 96 ],
	borderRadius: [ 'radius', 0, 96 ],
};

export const ALIGNMENTS = [ 'left', 'center', 'right' ];

const PREFIX = { desktop: 'd', tablet: 't', mobile: 'm' };
const JUSTIFY = { left: 'flex-start', center: 'center', right: 'flex-end' };

/**
 * CSS custom properties for the overrides.
 *
 * @param {Object} responsive The block's "responsive" attribute.
 * @return {Object} Style object, such as { '--qfs-m-quote': '18px' }.
 */
export function responsiveVars( responsive ) {
	const vars = {};
	DEVICES.forEach( ( device ) => {
		const values = ( responsive && responsive[ device ] ) || {};
		const p = PREFIX[ device ];
		if ( device !== 'desktop' ) {
			Object.keys( SIZES ).forEach( ( key ) => {
				const [ suffix, min, max ] = SIZES[ key ];
				const value = Number( values[ key ] );
				if (
					values[ key ] !== undefined &&
					value >= min &&
					value <= max
				) {
					vars[ `--qfs-${ p }-${ suffix }` ] = `${ value }px`;
				}
			} );
		}
		if ( ALIGNMENTS.includes( values.textAlign ) ) {
			vars[ `--qfs-${ p }-align` ] = values.textAlign;
			vars[ `--qfs-${ p }-justify` ] = JUSTIFY[ values.textAlign ];
		}
	} );
	return vars;
}
