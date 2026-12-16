/* Filter the league directory. Within a set, any ticked box matches; across sets, all must. */
document.querySelectorAll( '.mhm-league-directory' ).forEach( ( directory ) => {
	const sidebar = directory.querySelector( '.mhm-calendar-sidebar' );
	const form = sidebar.querySelector( 'form' );
	const leagues = [ ...directory.querySelectorAll( '.mhm-league' ) ];
	const status = directory.querySelector( '[role="status"]' );
	const none = directory.querySelector( '.mhm-league-none' );

	const update = () => {
		const chosen = new FormData( form );
		let count = 0;
		leagues.forEach( ( league ) => {
			league.hidden = ! [ 'state', 'association', 'juniors' ].every( ( name ) => {
				const wanted = chosen.getAll( name );
				// A league can belong to more than one association.
				const has = name === 'association' ? league.dataset.association.split( ' ' ) : [ league.dataset[ name ] ];
				return ! wanted.length || has.some( ( value ) => wanted.includes( value ) );
			} );
			count += league.hidden ? 0 : 1;
		} );
		directory.querySelectorAll( '.mhm-league-state' ).forEach( ( state ) => {
			state.hidden = ! state.querySelector( '.mhm-league:not([hidden])' );
		} );
		status.textContent = count === leagues.length ? `${ count } leagues` : `Showing ${ count } of ${ leagues.length } leagues`;
		none.hidden = count > 0;
	};

	form.addEventListener( 'change', update );
	// The boxes are cleared after this event, so wait a moment.
	form.addEventListener( 'reset', () => setTimeout( update ) );
	update();

	// Show the sidebar now it works. On narrow screens it starts folded up.
	sidebar.querySelector( 'details' ).open = directory.clientWidth >= 704;
	sidebar.hidden = false;
} );
