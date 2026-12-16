/*
 * Links that leave the Misfits site open in a new tab and say so: an icon named
 * "opens in new tab" goes inside the link. Relative and same-site links are left alone.
 */
( () => {
	const SVG = 'http://www.w3.org/2000/svg';
	const site = ( host ) => host.replace( /^www\./, '' );
	const ours = [ site( window.location.hostname ), 'midhudsonmisfits.com' ];
	const label = 'opens in new tab';

	const icon = () => {
		const svg = document.createElementNS( SVG, 'svg' );
		svg.setAttribute( 'class', 'mhm-ext-icon' );
		svg.setAttribute( 'viewBox', '0 0 24 24' );
		svg.setAttribute( 'role', 'img' );
		// The leading space keeps the name apart from the link text in tools that just join the two.
		svg.setAttribute( 'aria-label', ` ${ label }` );
		svg.setAttribute( 'focusable', 'false' );
		const path = document.createElementNS( SVG, 'path' );
		path.setAttribute( 'd', 'M14 4h6v6M20 4l-9 9M18 14v6H4V6h6' );
		svg.append( path );
		return svg;
	};

	document.querySelectorAll( 'a[href]' ).forEach( ( link ) => {
		if ( ! /^https?:$/.test( link.protocol ) || ours.includes( site( link.hostname ) ) || link.closest( '#wpadminbar' ) ) {
			return;
		}
		link.target = '_blank';
		link.rel = [ ...new Set( [ ...link.rel.split( ' ' ), 'noopener' ] ) ].join( ' ' ).trim();

		// Social icons and picture links keep their look; only their name changes.
		const name = link.getAttribute( 'aria-label' );
		const iconOnly = link.closest( '.wp-block-social-link' ) || ! link.textContent.trim();
		if ( /new tab/i.test( name ?? link.textContent ) ) {
			return;
		}
		if ( name ) {
			link.setAttribute( 'aria-label', `${ name } (${ label })` );
		}
		if ( ! iconOnly ) {
			link.append( icon() );
		} else if ( ! name ) {
			const text = document.createElement( 'span' );
			text.className = 'mhm-sr';
			text.textContent = ` (${ label })`;
			link.append( text );
		}
	} );
} )();
