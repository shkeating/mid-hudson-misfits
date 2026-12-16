<?php
/**
 * "Combined calendar" block: several calendar feeds in one list, with checkboxes
 * to show or hide each and links to subscribe.
 *
 * The feeds are set in wp-config.php, so private addresses stay out of the repo:
 *
 *   define( 'MHM_CALENDARS', array(
 *     'team'     => array(
 *       'label'     => 'Team events',
 *       'ics'       => 'https://calendar.google.com/calendar/ical/.../basic.ics',
 *       'google_id' => '...@group.calendar.google.com',
 *     ),
 *     'coaching' => array(
 *       'label'     => 'Coaching',
 *       'ics'       => 'https://calendar.google.com/calendar/ical/.../private-.../basic.ics',
 *       'google_id' => '...@group.calendar.google.com',
 *       'roles'     => array( 'coach', 'board_member' ),
 *     ),
 *   ) );
 *
 * Public Stave calendars are built in (see mhm_stave_calendars()). An entry in
 * MHM_CALENDARS with the same key replaces the built-in one.
 *
 * The block has two sections, "Misfits" and "Other leagues". Entries in
 * MHM_CALENDARS go under Misfits unless they set 'group' => 'others'.
 *
 * A calendar with "roles" is only shown to logged-in people with one of those
 * roles, and to administrators. A private Google address with no roles set is
 * treated as administrators only.
 *
 * Block attribute: days (how far ahead to list, default 90).
 *
 * @package mid-hudson-misfits
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_theme_file_path( 'inc/ics.php' );

/** Public Stave calendars: ours, then leagues within about three hours' drive of Accord. */
function mhm_stave_calendars() {
	$leagues = array(
		'mid-hudson-misfits'          => 'Mid-Hudson Misfits',
		'hudson-valley-horrors'       => 'Hudson Valley Horrors',
		'ctrollerderby'               => 'Connecticut Roller Derby',
		'gotham'                      => 'Gotham Roller Derby',
		'garden-state-roller-derby'   => 'Garden State Roller Derby',
		'dirty-jersey'                => 'Dirty Jersey Roller Derby',
		'jersey-shore-roller-derby'   => 'Jersey Shore Roller Derby',
		'ithaca-roller-derby'         => 'Ithaca Roller Derby',
		'Black-Diamond-Rollers'       => 'Black Diamond Rollers',
	);
	$calendars = array();
	foreach ( $leagues as $slug => $name ) {
		$calendars[ sanitize_key( $slug ) ] = array(
			'label' => $name . ' (Stave)',
			'ics'   => 'https://stave.app/_/' . $slug . '/calendar/',
			'group' => 'mid-hudson-misfits' === $slug ? 'misfits' : 'others',
		);
	}
	return $calendars;
}

/** Calendars the current visitor may see. */
function mhm_visible_calendars() {
	$own = defined( 'MHM_CALENDARS' ) && is_array( MHM_CALENDARS ) ? MHM_CALENDARS : array();
	$mine    = (array) wp_get_current_user()->roles;
	$visible = array();
	foreach ( array_merge( mhm_stave_calendars(), $own ) as $key => $calendar ) {
		if ( empty( $calendar['ics'] ) || empty( $calendar['label'] ) ) {
			continue;
		}
		$private = ! empty( $calendar['roles'] ) || false !== strpos( $calendar['ics'], '/private-' );
		$allowed = array_merge( (array) ( $calendar['roles'] ?? array() ), array( 'administrator' ) );
		if ( $private && ! array_intersect( $mine, $allowed ) ) {
			continue;
		}
		$visible[ sanitize_key( $key ) ] = $calendar + array( 'private' => $private );
	}
	return $visible;
}

/** A feed's text, cached for 30 minutes (5 after a failure). Null when it cannot be read. */
function mhm_calendar_fetch( $url ) {
	$key    = 'mhm_ics_v1_' . md5( $url );
	$cached = get_transient( $key );
	if ( false !== $cached ) {
		return '' === $cached ? null : $cached;
	}
	$response = wp_safe_remote_get( $url, array( 'timeout' => 5 ) );
	$body     = 200 === wp_remote_retrieve_response_code( $response ) ? wp_remote_retrieve_body( $response ) : '';
	if ( false === strpos( $body, 'BEGIN:VCALENDAR' ) ) {
		$body = '';
	}
	set_transient( $key, $body, '' === $body ? 5 * MINUTE_IN_SECONDS : 30 * MINUTE_IN_SECONDS );
	return '' === $body ? null : $body;
}

/** Link that offers to add a calendar to the visitor's Google Calendar. */
function mhm_calendar_subscribe_url( array $calendar ) {
	$id = $calendar['google_id'] ?? '';
	// Without a Google ID, a public feed can be added by address. Never expose a private one.
	if ( ! $id && ! $calendar['private'] ) {
		$id = preg_replace( '#^https?://#', 'webcal://', $calendar['ics'] );
	}
	return $id ? 'https://calendar.google.com/calendar/render?cid=' . rawurlencode( $id ) : '';
}

/** Render the block: our calendars first, then other leagues'. */
function mhm_render_calendar( $attrs ) {
	$calendars = mhm_visible_calendars();
	if ( ! $calendars ) {
		return wp_is_serving_rest_request()
			? '<p class="mhm-event-empty">' . esc_html__( 'No calendars to show.', 'mid-hudson-misfits' ) . '</p>'
			: '';
	}

	$groups = array(
		'misfits' => array(),
		'others'  => array(),
	);
	foreach ( $calendars as $key => $calendar ) {
		$groups[ 'others' === ( $calendar['group'] ?? '' ) ? 'others' : 'misfits' ][ $key ] = $calendar;
	}

	wp_enqueue_script(
		'mhm-calendar',
		get_theme_file_uri( 'assets/js/calendar.js' ),
		array(),
		(string) filemtime( get_theme_file_path( 'assets/js/calendar.js' ) ),
		true
	);

	$days   = max( 1, (int) ( $attrs['days'] ?? 90 ) );
	$titles = array(
		'misfits' => __( 'Misfits', 'mid-hudson-misfits' ),
		'others'  => __( 'Other leagues', 'mid-hudson-misfits' ),
	);
	$html = '';
	foreach ( array_filter( $groups ) as $group => $members ) {
		$html .= mhm_render_calendar_section( $titles[ $group ], $members, $days );
	}
	return $html;
}

/** One section: its own checkboxes, event list and subscribe links. */
function mhm_render_calendar_section( $title, array $calendars, $days ) {
	$tz     = new DateTimeZone( 'America/New_York' );
	$from   = new DateTimeImmutable( 'today', $tz );
	$to     = $from->modify( '+' . $days . ' days' );
	$rows   = array();
	$failed = array();
	foreach ( $calendars as $key => $calendar ) {
		$text = mhm_calendar_fetch( $calendar['ics'] );
		if ( null === $text ) {
			$failed[] = $calendar['label'];
			continue;
		}
		$stave = 'stave.app' === wp_parse_url( $calendar['ics'], PHP_URL_HOST );
		foreach ( mhm_ics_events( $text, $from, $to, $stave ) as $row ) {
			$rows[] = $row + array(
				'key'      => $key,
				'calendar' => $calendar['label'],
			);
		}
	}
	usort(
		$rows,
		static function ( $a, $b ) {
			return $a['start'] <=> $b['start'];
		}
	);

	// Hidden until the script runs, so there are never checkboxes that do nothing.
	$html = '<section class="mhm-calendar"><h2>' . esc_html( $title ) . '</h2>'
		. '<fieldset class="mhm-calendar__filters" hidden><legend>'
		. esc_html( sprintf( 'Show %s calendars', $title ) ) . '</legend>';
	foreach ( $calendars as $key => $calendar ) {
		$html .= '<label data-key="' . esc_attr( $key ) . '"><input type="checkbox" value="' . esc_attr( $key ) . '"' . ( empty( $calendar['off'] ) ? ' checked' : '' ) . '> ' . esc_html( $calendar['label'] ) . '</label>';
	}
	$html .= '</fieldset><p class="mhm-sr" role="status"></p>';

	if ( $failed ) {
		$html .= '<p>' . esc_html( sprintf( 'Could not load right now: %s.', implode( ', ', $failed ) ) ) . '</p>';
	}

	$month = '';
	foreach ( $rows as $row ) {
		$heading = wp_date( 'F Y', $row['start'], $tz );
		if ( $heading !== $month ) {
			$html .= ( $month ? '</ul></section>' : '' ) . '<section class="mhm-calendar__month"><h3>' . esc_html( $heading ) . '</h3><ul class="mhm-calendar__list">';
			$month = $heading;
		}
		// The date sits in its own column, so the text line only needs the time or the span.
		$first_day = wp_date( 'Ymd', $row['start'], $tz );
		if ( $row['all_day'] ) {
			$last = $row['end'] - DAY_IN_SECONDS / 2;
			$when = wp_date( 'Ymd', $last, $tz ) === $first_day ? 'All day' : 'Through ' . wp_date( 'l, F j', $last, $tz );
		} else {
			$when = wp_date( 'g:ia', $row['start'], $tz );
			if ( $row['end'] > $row['start'] ) {
				$same  = wp_date( 'Ymd', $row['end'], $tz ) === $first_day;
				$when .= ' to ' . wp_date( $same ? 'g:ia' : 'l, F j, g:ia', $row['end'], $tz );
			}
		}
		$name = esc_html( $row['title'] );
		if ( 0 === strpos( $row['url'], 'https://' ) ) {
			$name = '<a href="' . esc_url( $row['url'] ) . '">' . $name . '</a>';
		}
		// A meeting link in the location field reads as a link, not a long address.
		$place = '';
		if ( preg_match( '#^https://\S+$#', trim( $row['place'] ) ) ) {
			$place = '<a href="' . esc_url( trim( $row['place'] ) ) . '">Join online<span class="mhm-sr"> '
				. esc_html( $row['title'] . ', ' . wp_date( 'F j', $row['start'], $tz ) ) . '</span></a>';
		} elseif ( '' !== trim( $row['place'] ) ) {
			$place = esc_html( $row['place'] );
		}
		$html .= '<li data-calendar="' . esc_attr( $row['key'] ) . '">'
			. '<p class="mhm-calendar__date"><time datetime="' . esc_attr( wp_date( $row['all_day'] ? 'Y-m-d' : 'c', $row['start'], $tz ) ) . '">'
			. '<span class="mhm-calendar__day">' . esc_html( wp_date( 'j', $row['start'], $tz ) ) . '</span> '
			. '<span class="mhm-calendar__weekday">' . esc_html( wp_date( 'D', $row['start'], $tz ) ) . '</span>'
			. '<span class="mhm-sr"> ' . esc_html( wp_date( 'F Y', $row['start'], $tz ) ) . '</span></time></p>'
			. '<div><h4>' . $name . '</h4>'
			. '<p>' . esc_html( $when ) . '</p>'
			. ( $place ? '<p class="mhm-calendar__place">' . $place . '</p>' : '' )
			. '<p class="mhm-calendar__source">' . esc_html( $row['calendar'] ) . '</p></div></li>';
	}
	$html .= $month ? '</ul></section>' : '';
	$html .= '<p class="mhm-calendar__empty"' . ( $rows ? ' hidden' : '' ) . '>' . esc_html__( 'No upcoming events to show.', 'mid-hudson-misfits' ) . '</p>';

	$links = '';
	foreach ( $calendars as $calendar ) {
		$url = mhm_calendar_subscribe_url( $calendar );
		if ( $url ) {
			$links .= '<li><a href="' . esc_url( $url ) . '" target="_blank" rel="noopener">'
				. esc_html( sprintf( 'Add %s to Google Calendar (opens in a new tab)', $calendar['label'] ) ) . '</a></li>';
		}
	}
	if ( $links ) {
		$html .= '<h3>' . esc_html( sprintf( 'Subscribe to %s calendars', $title ) ) . '</h3><ul>' . $links . '</ul>';
	}
	return $html . '</section>';
}

/** Register the block. autoRegister gives it a live preview in the editor. */
function mhm_register_calendar_block() {
	register_block_type(
		'mid-hudson-misfits/calendar',
		array(
			'api_version'     => 3,
			'title'           => __( 'Combined calendar', 'mid-hudson-misfits' ),
			'description'     => __( 'Events from several calendars, with show and hide checkboxes and subscribe links.', 'mid-hudson-misfits' ),
			'category'        => 'theme',
			'icon'            => 'calendar-alt',
			'render_callback' => 'mhm_render_calendar',
			'attributes'      => array(
				'days' => array(
					'type'    => 'integer',
					'default' => 90,
				),
			),
			'supports'        => array(
				'autoRegister' => true,
				'html'         => false,
			),
		)
	);
}
add_action( 'init', 'mhm_register_calendar_block' );
