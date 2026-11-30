/**
 * Share links as they were saved by v1 and v2.
 *
 * Those versions saved href="#" on every share link, but the WordPress Importer
 * can rewrite it to a site path such as "/" when a post is moved. Reading each
 * href back from the saved markup lets the old save() reproduce it, so imported
 * blocks still validate. Only the old versions use these attributes: the links
 * are dropped on migration, because the server now builds the real ones.
 */
const NETWORKS = {
	savedFacebookHref: '.qfs-facebook',
	savedWhatsappHref: '.qfs-whatsapp',
	savedTelegramHref: '.qfs-telegram',
	savedXHref: '.qfs-x',
};

export const savedLinkAttributes = Object.fromEntries(
	Object.entries( NETWORKS ).map( ( [ name, selector ] ) => [
		name,
		{
			type: 'string',
			source: 'attribute',
			selector,
			attribute: 'href',
			default: '#',
		},
	] )
);

/**
 * Remove the saved links from a block's attributes.
 *
 * @param {Object} attributes Attributes of an old block version.
 * @return {Object} Attributes without the saved links.
 */
export function withoutSavedLinks( attributes ) {
	return Object.fromEntries(
		Object.entries( attributes ).filter(
			( [ name ] ) => ! ( name in NETWORKS )
		)
	);
}
