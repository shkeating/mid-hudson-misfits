/* Show or hide events by calendar. The choice is remembered on this device. */
document.querySelectorAll( '.mhm-calendar' ).forEach( ( calendar ) => {
	const filters = calendar.querySelector( '.mhm-calendar__filters' );
	const boxes = [ ...filters.querySelectorAll( 'input' ) ];
	const events = [ ...calendar.querySelectorAll( '[data-calendar]' ) ];
	const empty = calendar.querySelector( '.mhm-calendar__empty' );
	const status = calendar.querySelector( '[role="status"]' );
	const key = 'mhm-hidden-calendars';
	let hidden = [];
	try {
		hidden = JSON.parse( localStorage.getItem( key ) ) || [];
	} catch ( e ) {}

	const update = () => {
		const shown = boxes.filter( ( box ) => box.checked ).map( ( box ) => box.value );
		events.forEach( ( event ) => {
			event.hidden = ! shown.includes( event.dataset.calendar );
		} );
		calendar.querySelectorAll( '.mhm-calendar__month' ).forEach( ( month ) => {
			month.hidden = ! month.querySelector( '[data-calendar]:not([hidden])' );
		} );
		const count = events.filter( ( event ) => ! event.hidden ).length;
		empty.hidden = count > 0;
		return count;
	};

	boxes.forEach( ( box ) => {
		box.checked = ! hidden.includes( box.value );
		box.addEventListener( 'change', () => {
			const count = update();
			status.textContent = count === 1 ? '1 event shown' : `${ count } events shown`;
			try {
				localStorage.setItem( key, JSON.stringify( boxes.filter( ( b ) => ! b.checked ).map( ( b ) => b.value ) ) );
			} catch ( e ) {}
		} );
	} );
	filters.hidden = false;
	update();
} );
