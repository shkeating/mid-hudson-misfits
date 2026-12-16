/*
 * Filter the league directory. Within a set, any ticked box matches; across sets, all must.
 * Nothing changes until "Apply filters" or "Clear filters" is pressed.
 */
const STATE_CODES = {
	Connecticut: 'CT',
	Massachusetts: 'MA',
	'New Hampshire': 'NH',
	'New Jersey': 'NJ',
	'New York': 'NY',
	Pennsylvania: 'PA',
	'Rhode Island': 'RI',
	Vermont: 'VT',
};
const list = new Intl.ListFormat( 'en-US', { type: 'conjunction' } );

// "43 teams", or "Showing 3 teams in NY and NJ using the USARS ruleset."
const describe = ( count, states, rulesets ) => {
	const teams = `${ count } ${ count === 1 ? 'team' : 'teams' }`;
	if ( ! states.length && ! rulesets.length ) {
		return teams;
	}
	const where = states.length ? ` in ${ list.format( states.map( ( state ) => STATE_CODES[ state ] ?? state ) ) }` : '';
	const rules = rulesets.length
		? ` using the ${ list.format( rulesets.map( ( ruleset ) => ruleset.toUpperCase() ) ) } ${ rulesets.length === 1 ? 'ruleset' : 'rulesets' }`
		: '';
	return `Showing ${ teams }${ where }${ rules }.`;
};

document.querySelectorAll( '.mhm-league-directory' ).forEach( ( directory ) => {
	const sidebar = directory.querySelector( '.mhm-calendar-sidebar' );
	const form = sidebar.querySelector( 'form' );
	const leagues = [ ...directory.querySelectorAll( '.mhm-league' ) ];
	const status = directory.querySelector( '.mhm-league-count' );
	const none = directory.querySelector( '.mhm-league-none' );

	const update = ( onLoad ) => {
		const chosen = new FormData( form );
		let count = 0;
		leagues.forEach( ( league ) => {
			league.hidden = ! [ 'state', 'ruleset' ].every( ( name ) => {
				const wanted = chosen.getAll( name );
				// A league can play more than one ruleset.
				const has = name === 'ruleset' ? league.dataset.ruleset.split( ' ' ) : [ league.dataset[ name ] ];
				return ! wanted.length || has.some( ( value ) => wanted.includes( value ) );
			} );
			count += league.hidden ? 0 : 1;
		} );
		directory.querySelectorAll( '.mhm-league-state' ).forEach( ( state ) => {
			state.hidden = ! state.querySelector( '.mhm-league:not([hidden])' );
		} );
		const message = describe( count, chosen.getAll( 'state' ), chosen.getAll( 'ruleset' ) );
		if ( onLoad ) {
			// Nobody has pressed anything, so leave the live region alone unless it is wrong.
			if ( status.textContent !== message ) {
				status.textContent = message;
			}
		} else {
			// Emptied first, so the count is announced even when it has not changed.
			status.textContent = '';
			setTimeout( () => {
				status.textContent = message;
			}, 100 );
		}
		none.hidden = count > 0;
	};

	form.addEventListener( 'submit', ( event ) => {
		event.preventDefault();
		update();
	} );
	// The boxes are cleared after this event, so wait a moment.
	form.addEventListener( 'reset', () => setTimeout( () => update() ) );
	update( true );

	// Show the sidebar now it works. On narrow screens it starts folded up.
	const wide = directory.clientWidth >= 704;
	sidebar.querySelectorAll( 'details' ).forEach( ( group ) => {
		group.open = wide;
	} );
	// There the whole panel starts closed, behind a button inside its heading.
	if ( ! wide ) {
		const title = sidebar.querySelector( '.mhm-league-filters__title' );
		const toggle = document.createElement( 'button' );
		toggle.type = 'button';
		toggle.className = 'mhm-league-filters__toggle';
		toggle.textContent = title.textContent;
		toggle.setAttribute( 'aria-expanded', 'false' );
		title.replaceChildren( toggle );
		form.hidden = true;
		toggle.addEventListener( 'click', () => {
			form.hidden = ! form.hidden;
			toggle.setAttribute( 'aria-expanded', String( ! form.hidden ) );
		} );
	}
	sidebar.hidden = false;
} );
