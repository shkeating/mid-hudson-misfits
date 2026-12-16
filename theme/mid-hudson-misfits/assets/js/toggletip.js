/*
 * Toggletip: a button that shows a short explanation on demand. The text goes into
 * a live region, so screen readers announce it. Without this script the text just shows.
 */
document.querySelectorAll( '.mhm-toggletip' ).forEach( ( tip ) => {
	const button = tip.querySelector( 'button' );
	const bubble = tip.querySelector( '[role="status"]' );
	const text = bubble.textContent;
	let timer;

	const close = () => {
		clearTimeout( timer );
		bubble.textContent = '';
		button.setAttribute( 'aria-expanded', 'false' );
	};

	button.addEventListener( 'click', () => {
		if ( button.getAttribute( 'aria-expanded' ) === 'true' ) {
			close();
			return;
		}
		button.setAttribute( 'aria-expanded', 'true' );
		// Filled a moment after emptying, so it is announced every time.
		timer = setTimeout( () => {
			bubble.textContent = text;
		}, 100 );
	} );
	document.addEventListener( 'keydown', ( event ) => {
		if ( event.key === 'Escape' && button.getAttribute( 'aria-expanded' ) === 'true' ) {
			close();
			button.focus();
		}
	} );
	document.addEventListener( 'click', ( event ) => {
		if ( ! tip.contains( event.target ) ) {
			close();
		}
	} );
	tip.addEventListener( 'focusout', ( event ) => {
		if ( event.relatedTarget && ! tip.contains( event.relatedTarget ) ) {
			close();
		}
	} );

	close();
	button.hidden = false;
} );
