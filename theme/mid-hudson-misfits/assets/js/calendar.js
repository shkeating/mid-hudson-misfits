/* Show or hide events by calendar. The choice is remembered on this device. */
document.querySelectorAll( '.mhm-calendar' ).forEach( ( calendar ) => {
	// This section's checkboxes are in the sidebar beside it.
	const layout = calendar.closest( '.mhm-calendar-layout' );
	const filters = layout.querySelector( `fieldset[data-group="${ calendar.dataset.group }"]` );
	const boxes = [ ...filters.querySelectorAll( 'input:not(.mhm-calendar__all)' ) ];
	// The parent checkbox and expand button, where a group has them.
	const all = filters.querySelector( '.mhm-calendar__all' );
	const toggle = filters.querySelector( 'button[aria-controls]' );
	const events = [ ...calendar.querySelectorAll( '[data-calendar]' ) ];
	const empty = calendar.querySelector( '.mhm-calendar__empty' );
	const status = calendar.querySelector( '[role="status"]' );
	const key = 'mhm-calendar-choices';
	// Read again before each save, because both sections share this list.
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
		if ( all ) {
			all.checked = shown.length === boxes.length;
			all.indeterminate = shown.length > 0 && shown.length < boxes.length;
		}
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
	all?.addEventListener( 'change', () => {
		boxes.forEach( ( box ) => {
			box.checked = all.checked;
		} );
		changed();
	} );
	toggle?.addEventListener( 'click', () => {
		const open = toggle.getAttribute( 'aria-expanded' ) !== 'true';
		toggle.setAttribute( 'aria-expanded', open );
		document.getElementById( toggle.getAttribute( 'aria-controls' ) ).hidden = ! open;
	} );
	update();
} );

// Show the sidebar now it works. On narrow screens it starts folded up.
document.querySelectorAll( '.mhm-calendar-wrap' ).forEach( ( wrap ) => {
	const sidebar = wrap.querySelector( '.mhm-calendar-sidebar' );
	sidebar.querySelector( 'details' ).open = wrap.clientWidth >= 704;
	sidebar.hidden = false;
} );
