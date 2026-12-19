/**
 * QuoteFrameShare front end: the Copy button, and the copy that goes with the
 * Facebook button (Facebook takes only the link, never the quote's text).
 *
 * The server renders everything else (quoteframeshare_render_quote() in
 * quoteframeshare.php): the share links, the labels and the icons.
 */
document.addEventListener( 'DOMContentLoaded', function () {
	// Copies with the Clipboard API. The hidden-textarea fallback uses
	// document.execCommand( 'copy' ), which is deprecated but is the only
	// option where the Clipboard API is missing (http pages, older browsers,
	// sandboxed iframes). It is never the first choice.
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
			} catch {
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

	document.querySelectorAll( '.qfs-blockquote' ).forEach( function ( block ) {
		const copyBtn = block.querySelector( '.qfs-copy' );
		const facebookBtn = block.querySelector( '.qfs-facebook[data-copied]' );
		if ( ! copyBtn && ! facebookBtn ) {
			return;
		}

		// One polite live region per block, present from the start and only
		// visually hidden while idle, so screen readers announce every change.
		const status = document.createElement( 'div' );
		status.className = 'qfs-copied-alert';
		status.setAttribute( 'role', 'status' );
		status.setAttribute( 'aria-live', 'polite' );
		// A row break before the message, so it always sits under the buttons.
		const actions = block.querySelector( '.qfs-actions' ) || block;
		const rowBreak = document.createElement( 'span' );
		rowBreak.className = 'qfs-actions-break';
		rowBreak.setAttribute( 'aria-hidden', 'true' );
		actions.appendChild( rowBreak );
		actions.appendChild( status );
		let timer;

		// isHint: the short one-line note after a Facebook share.
		function announce( message, isError, isHint ) {
			clearTimeout( timer );
			status.classList.toggle( 'qfs-copy-failed', !! isError );
			status.classList.toggle( 'qfs-copy-hint', !! isHint );
			status.classList.add( 'is-visible' );
			actions.classList.add( 'qfs-has-message' );
			// Empty first, then set: repeating the same message is announced again.
			status.textContent = '';
			window.setTimeout( function () {
				status.textContent = message;
			}, 50 );
			timer = window.setTimeout(
				function () {
					status.classList.remove( 'is-visible' );
					actions.classList.remove( 'qfs-has-message' );
					status.textContent = '';
				},
				isError || isHint ? 4000 : 1500
			);
		}

		function quoteText() {
			const quoteEl = block.querySelector( 'p' );
			const citationEl = block.querySelector( 'cite' );
			const quote = quoteEl ? quoteEl.innerText.trim() : '';
			const citation = citationEl ? citationEl.innerText.trim() : '';
			let text = quote;
			if ( citation ) {
				text += ( text ? '\n' : '' ) + '— ' + citation;
			}
			return text;
		}

		if ( copyBtn ) {
			copyBtn.addEventListener( 'click', function () {
				copyText( quoteText() ).then(
					function () {
						announce( copyBtn.dataset.copied || 'Copied!' );
					},
					function () {
						announce(
							copyBtn.dataset.copyFailed || 'Could not copy.',
							true
						);
					}
				);
			} );
		}

		// The link still opens Facebook in a new tab; the copy happens alongside.
		// A failed copy stays quiet: the share itself still works.
		if ( facebookBtn ) {
			facebookBtn.addEventListener( 'click', function () {
				copyText( quoteText() ).then(
					function () {
						announce( facebookBtn.dataset.copied, false, true );
					},
					function () {}
				);
			} );
		}
	} );
} );
