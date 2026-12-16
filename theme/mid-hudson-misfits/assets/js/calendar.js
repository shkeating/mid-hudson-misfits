/* Show or hide events by calendar. The choice is remembered on this device. */
document.querySelectorAll( '.mhm-calendar' ).forEach( ( calendar ) => {
	// The checkboxes are in the sidebar beside the list.
	const layout = calendar.closest( '.mhm-calendar-layout' );
	const boxes = [ ...layout.querySelectorAll( '.mhm-calendar__filters input' ) ];
	const events = [ ...calendar.querySelectorAll( '[data-calendar]' ) ];
	const empty = calendar.querySelector( '.mhm-calendar__empty' );
	const status = calendar.querySelector( '[role="status"]' );
	const key = 'mhm-calendar-choices';
	// Read again before each save, in case another tab changed it.
	const saved = () => {
		try {
			return JSON.parse( localStorage.getItem( key ) ) || {};
		} catch ( e ) {
			return {};
		}
	};
	const choices = saved();

	const update = () => {
		const shown = boxes.filter( ( box ) => box.checked ).map( ( box ) => box.value );
		events.forEach( ( event ) => {
			// A card can stand for one event on two calendars.
			event.hidden = ! event.dataset.calendar.split( ' ' ).some( ( id ) => shown.includes( id ) );
			event.querySelectorAll( '[data-source]' ).forEach( ( part ) => {
				part.hidden = ! shown.includes( part.dataset.source );
			} );
		} );
		calendar.querySelectorAll( '.mhm-calendar__month' ).forEach( ( month ) => {
			month.hidden = ! month.querySelector( '[data-calendar]:not([hidden])' );
		} );
		const count = events.filter( ( event ) => ! event.hidden ).length;
		empty.hidden = count > 0;
		return count;
	};

	const changed = () => {
		const count = update();
		status.textContent = count === 1 ? '1 event shown' : `${ count } events shown`;
		try {
			const now = Object.fromEntries( boxes.map( ( box ) => [ box.value, box.checked ] ) );
			localStorage.setItem( key, JSON.stringify( { ...saved(), ...now } ) );
		} catch ( e ) {}
	};

	boxes.forEach( ( box ) => {
		box.checked = choices[ box.value ] ?? box.defaultChecked;
		box.addEventListener( 'change', changed );
	} );
	update();
} );

// Show the sidebar now it works. On narrow screens it starts folded up.
document.querySelectorAll( '.mhm-calendar-wrap:not(.mhm-league-directory)' ).forEach( ( wrap ) => {
	const sidebar = wrap.querySelector( '.mhm-calendar-sidebar' );
	sidebar.querySelector( 'details' ).open = wrap.clientWidth >= 704;
	sidebar.hidden = false;
} );
