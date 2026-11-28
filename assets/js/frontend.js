/**
 * QuoteFrameShare front end: copy to clipboard and share links.
 *
 * The server already writes the share links and accessible labels
 * (quoteframeshare_render_block() in quoteframeshare.php). This script fills in
 * share links that are still "#" (for example on WordPress before 6.2) and
 * handles the Copy button.
 */
document.addEventListener( 'DOMContentLoaded', function () {
	function blockText( block ) {
		const quoteEl = block.querySelector( 'p' );
		const citationEl = block.querySelector( 'cite' );
		return {
			quote: quoteEl ? quoteEl.innerText.trim() : '',
			citation: citationEl ? citationEl.innerText.trim() : '',
		};
	}

	// Copies with the Clipboard API, or with a hidden textarea where the API
	// isn't available (http pages, older browsers, sandboxed iframes).
	function copyText( text ) {
		if ( window.navigator.clipboard && window.isSecureContext ) {
			return window.navigator.clipboard.writeText( text );
		}
		return new Promise( function ( resolve, reject ) {
			const area = document.createElement( 'textarea' );
			area.value = text;
			area.setAttribute( 'readonly', '' );
			area.style.position = 'fixed';
			area.style.top = '-1000px';
			area.style.opacity = '0';
			document.body.appendChild( area );
			area.select();
			let ok = false;
			try {
				ok = document.execCommand( 'copy' );
			} catch ( e ) {
				ok = false;
			}
			document.body.removeChild( area );
			if ( ok ) {
				resolve();
			} else {
				reject( new Error( 'copy failed' ) );
			}
		} );
	}

	// One polite live region per block, so screen readers announce the result.
	function announce( block, message, isError ) {
		const actions = block.querySelector( '.qfs-actions' ) || block;
		let status = actions.querySelector( '.qfs-copied-alert' );
		if ( ! status ) {
			status = document.createElement( 'div' );
			status.className = 'qfs-copied-alert';
			status.setAttribute( 'role', 'status' );
			status.setAttribute( 'aria-live', 'polite' );
			actions.appendChild( status );
		}
		status.classList.toggle( 'qfs-copy-failed', !! isError );
		status.textContent = message;
		status.hidden = false;
		clearTimeout( status.qfsTimer );
		status.qfsTimer = setTimeout(
			function () {
				status.hidden = true;
				status.textContent = '';
			},
			isError ? 4000 : 1200
		);
	}

	document.querySelectorAll( '.qfs-blockquote' ).forEach( function ( block ) {
		const copyBtn = block.querySelector( '.qfs-copy' );
		if ( copyBtn ) {
			copyBtn.addEventListener( 'click', function () {
				const parts = blockText( block );
				let text = parts.quote;
				if ( parts.citation ) {
					text += '\n— ' + parts.citation;
				}
				copyText( text ).then(
					function () {
						announce( block, copyBtn.dataset.copied || 'Copied!' );
					},
					function () {
						announce(
							block,
							copyBtn.dataset.copyFailed || 'Could not copy.',
							true
						);
					}
				);
			} );
		}

		const parts = blockText( block );
		let text = '"' + parts.quote + '"';
		if ( parts.citation ) {
			text += ' — ' + parts.citation;
		}
		const url = window.location.href;
		const links = {
			'.qfs-facebook':
				'https://www.facebook.com/sharer/sharer.php?u=' +
				encodeURIComponent( url ) +
				'&quote=' +
				encodeURIComponent( text ),
			'.qfs-whatsapp':
				'https://wa.me/?text=' + encodeURIComponent( text + ' ' + url ),
			'.qfs-telegram':
				'https://t.me/share/url?url=' +
				encodeURIComponent( url ) +
				'&text=' +
				encodeURIComponent( text ),
			'.qfs-x':
				'https://twitter.com/intent/tweet?text=' +
				encodeURIComponent( text + ' ' + url ),
		};
		Object.keys( links ).forEach( function ( selector ) {
			const link = block.querySelector( selector );
			if ( link && '#' === link.getAttribute( 'href' ) ) {
				link.href = links[ selector ];
			}
		} );
	} );
} );
