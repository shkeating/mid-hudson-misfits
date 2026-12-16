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
 * Each calendar has a colour ('color' => a CSS keyword or #rrggbb). A new one
 * without a colour gets a spare keyword (see mhm_all_calendars()).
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
	// Name, then the league's own colour as the closest CSS keyword.
	$leagues = array(
		'mid-hudson-misfits'        => array( 'Mid-Hudson Misfits', '#a4258e' ),
		'hudson-valley-horrors'     => array( 'Hudson Valley Horrors', 'crimson' ),
		'ctrollerderby'             => array( 'Connecticut Roller Derby', 'royalblue' ),
		'gotham'                    => array( 'Gotham Roller Derby', 'tomato' ),
		'garden-state-roller-derby' => array( 'Garden State Roller Derby', 'limegreen' ),
		'dirty-jersey'              => array( 'Dirty Jersey Roller Derby', 'mediumpurple' ),
		'jersey-shore-roller-derby' => array( 'Jersey Shore Roller Derby', 'deepskyblue' ),
		'ithaca-roller-derby'       => array( 'Ithaca Roller Derby', 'goldenrod' ),
		'Black-Diamond-Rollers'     => array( 'Black Diamond Rollers', 'silver' ),
	);
	$calendars = array();
	foreach ( $leagues as $slug => list( $name, $color ) ) {
		$calendars[ sanitize_key( $slug ) ] = array(
			'label' => $name,
			'ics'   => 'https://stave.app/_/' . $slug . '/calendar/',
			'group' => 'mid-hudson-misfits' === $slug ? 'misfits' : 'others',
			'color' => $color,
		);
	}
	return $calendars;
}

/**
 * Every configured calendar with a colour. One without a colour gets a spare
 * one that no other calendar uses, picked by its key, so it looks random but
 * stays the same from one visit to the next.
 */
function mhm_all_calendars() {
	$built_in = mhm_stave_calendars();
	$all      = $built_in;
	foreach ( defined( 'MHM_CALENDARS' ) && is_array( MHM_CALENDARS ) ? MHM_CALENDARS : array() as $key => $calendar ) {
		$all[ $key ] = $calendar + array_intersect_key( $built_in[ $key ] ?? array(), array( 'color' => 1 ) );
	}
	// Our own two calendars use the site's colours.
	foreach ( array( 'team' => '#df0882', 'coaching' => 'white' ) as $key => $color ) {
		if ( isset( $all[ $key ] ) ) {
			$all[ $key ] += array( 'color' => $color );
		}
	}

	$used  = array_map( 'strtolower', array_filter( array_column( $all, 'color' ) ) );
	$spare = array_values( array_diff( array( 'gold', 'orange', 'turquoise', 'yellowgreen', 'salmon', 'khaki', 'plum', 'aquamarine', 'sandybrown', 'chartreuse', 'lightseagreen', 'peru', 'lavender' ), $used ) );
	foreach ( $all as $key => $calendar ) {
		if ( ! empty( $calendar['color'] ) ) {
			continue;
		}
		if ( ! $spare ) {
			$all[ $key ]['color'] = 'silver';
			continue;
		}
		$pick                 = array_splice( $spare, crc32( (string) $key ) % count( $spare ), 1 );
		$all[ $key ]['color'] = $pick[0];
	}
	return $all;
}

/** Calendars the current visitor may see. */
function mhm_visible_calendars() {
	$mine    = (array) wp_get_current_user()->roles;
	$visible = array();
	foreach ( mhm_all_calendars() as $key => $calendar ) {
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

/**
 * Web addresses in an event description, which may be plain text or HTML.
 *
 * @param string $text    Description.
 * @param array  $already Addresses the card links to elsewhere.
 * @return string[] At most three.
 */
function mhm_description_links( $text, array $already = array() ) {
	preg_match_all( '#https://[^\s<>"\']+#i', html_entity_decode( (string) $text, ENT_QUOTES | ENT_HTML5 ), $found );
	$links = array();
	foreach ( $found[0] as $url ) {
		$url = rtrim( $url, '.,;:!?)]' );
		// Google Calendar wraps some links in a redirect; go straight there.
		if ( preg_match( '#^https://www\.google\.com/url\?(?:[^\#]*&)?q=([^&]+)#', $url, $wrapped ) ) {
			$url = rawurldecode( $wrapped[1] );
		}
		if ( 0 === strpos( $url, 'https://' ) && ! in_array( $url, $already, true ) ) {
			$links[ $url ] = $url;
		}
	}
	return array_slice( array_values( $links ), 0, 3 );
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
	// Checkboxes go in a sidebar beside the lists, one set per section.
	$filters = '';
	$lists   = '';
	foreach ( array_filter( $groups ) as $group => $members ) {
		$boxes = '';
		foreach ( $members as $key => $calendar ) {
			$boxes .= '<label style="' . esc_attr( mhm_source_style( $calendar['color'] ) ) . '"><input type="checkbox" value="' . esc_attr( $key ) . '"' . ( empty( $calendar['off'] ) ? ' checked' : '' ) . '> ' . esc_html( $calendar['label'] ) . '</label>';
		}
		$filters .= '<fieldset class="mhm-calendar__filters" data-group="' . esc_attr( $group ) . '">';
		if ( 'others' === $group ) {
			// One checkbox for all of them, and a button that opens the list to pick from.
			$list_id  = wp_unique_id( 'mhm-calendar-leagues-' );
			$filters .= '<legend class="mhm-sr">' . esc_html( $titles[ $group ] ) . '</legend>'
				. '<div class="mhm-calendar__parent"><label><input type="checkbox" class="mhm-calendar__all" checked> ' . esc_html( $titles[ $group ] ) . '</label>'
				. '<button type="button" aria-expanded="false" aria-controls="' . esc_attr( $list_id ) . '"><span class="mhm-sr">' . esc_html__( 'Choose leagues', 'mid-hudson-misfits' ) . '</span></button></div>'
				. '<div class="mhm-calendar__children" id="' . esc_attr( $list_id ) . '" hidden>' . $boxes . '</div>';
		} else {
			$filters .= '<legend>' . esc_html( $titles[ $group ] ) . '</legend>' . $boxes;
		}
		$filters .= '</fieldset>';
		$lists   .= mhm_render_calendar_section( $group, $titles[ $group ], $members, $days );
	}
	// One note for all the Stave feeds, in place of tagging each name.
	foreach ( $calendars as $calendar ) {
		if ( 'stave.app' === wp_parse_url( $calendar['ics'], PHP_URL_HOST ) ) {
			$filters .= '<p class="mhm-calendar__note">Local league dates sourced from <a href="https://stave.app/">Stave</a></p>';
			break;
		}
	}
	$id = wp_unique_id( 'mhm-calendar-filters-' );
	// The sidebar is hidden until the script runs, so there are never checkboxes that do nothing.
	return '<div class="mhm-calendar-wrap"><div class="mhm-calendar-layout">'
		. '<aside class="mhm-calendar-sidebar" aria-labelledby="' . esc_attr( $id ) . '" hidden><details open>'
		. '<summary id="' . esc_attr( $id ) . '">' . esc_html__( 'Filter calendars', 'mid-hudson-misfits' ) . '</summary>'
		. $filters . '</details></aside>'
		. '<div class="mhm-calendar-main">' . $lists . '</div></div></div>';
}

/** One section: its event list and subscribe links. */
function mhm_render_calendar_section( $group, $title, array $calendars, $days ) {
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
				'color'    => $calendar['color'],
			);
		}
	}
	usort(
		$rows,
		static function ( $a, $b ) {
			return $a['start'] <=> $b['start'];
		}
	);

	$html = '<section class="mhm-calendar" data-group="' . esc_attr( $group ) . '"><h2>' . esc_html( $title ) . '</h2>'
		. '<p class="mhm-sr" role="status"></p>';

	if ( $failed ) {
		$html .= '<p>' . esc_html( sprintf( 'Could not load right now: %s.', implode( ', ', $failed ) ) ) . '</p>';
	}

	$month = '';
	$used  = array();
	foreach ( $rows as $row ) {
		$heading = wp_date( 'F Y', $row['start'], $tz );
		if ( $heading !== $month ) {
			$html .= ( $month ? '</ul></section>' : '' ) . '<section class="mhm-calendar__month"><h3>' . esc_html( $heading ) . '</h3><ul class="mhm-event-list">';
			$month = $heading;
		}
		// The date block has day and month, so this line adds the weekday and time.
		$first_day = wp_date( 'Ymd', $row['start'], $tz );
		$when      = wp_date( 'l', $row['start'], $tz );
		if ( $row['all_day'] ) {
			$last  = $row['end'] - DAY_IN_SECONDS / 2;
			$when .= wp_date( 'Ymd', $last, $tz ) === $first_day ? ', all day' : ' through ' . wp_date( 'l, F j', $last, $tz );
		} else {
			$when .= ', ' . wp_date( 'g:ia', $row['start'], $tz );
			if ( $row['end'] > $row['start'] ) {
				$same  = wp_date( 'Ymd', $row['end'], $tz ) === $first_day;
				$when .= ' to ' . wp_date( $same ? 'g:ia' : 'l, F j, g:ia', $row['end'], $tz );
			}
		}
		$name = esc_html( $row['title'] );
		if ( 0 === strpos( $row['url'], 'https://' ) ) {
			$name = '<a href="' . esc_url( $row['url'] ) . '">' . $name . '</a>';
		}
		// Links become buttons at the end of the row, like ticket links on the Zeffy list.
		// Each button's name adds the event and date, so no two read the same.
		$date    = wp_date( 'F j', $row['start'], $tz ) . ( $row['all_day'] ? '' : ' at ' . wp_date( 'g:ia', $row['start'], $tz ) );
		$context = $row['title'] . ', ' . $date;
		$buttons = array();
		$place   = trim( $row['place'] );
		if ( preg_match( '#^https://\S+$#', $place ) ) {
			$buttons[] = array( $place, __( 'Join online', 'mid-hudson-misfits' ), ': ' . $context );
			$place     = '';
		}
		if ( 'team' === $row['key'] ) {
			$links = mhm_description_links( $row['details'], array( trim( $row['place'] ), $row['url'] ) );
			foreach ( $links as $url ) {
				$label = __( 'Details', 'mid-hudson-misfits' );
				if ( count( $links ) > 1 ) {
					$label .= ': ' . preg_replace( '#^www\.#', '', (string) wp_parse_url( $url, PHP_URL_HOST ) );
				}
				$buttons[] = array( $url, $label, ' for ' . $context );
			}
		}
		$actions = '';
		foreach ( $buttons as list( $url, $label, $hidden ) ) {
			// Two buttons to one site still need different names.
			$id = $label . $hidden;
			$used[ $id ] = ( $used[ $id ] ?? 0 ) + 1;
			if ( $used[ $id ] > 1 ) {
				$hidden .= ', link ' . $used[ $id ];
			}
			$actions .= '<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="' . esc_url( $url ) . '">'
				. esc_html( $label ) . '<span class="mhm-sr">' . esc_html( $hidden ) . '</span></a></div>';
		}
		if ( $actions ) {
			wp_enqueue_style( 'wp-block-buttons' );
			wp_enqueue_style( 'wp-block-button' );
			$actions = '<div class="wp-block-buttons">' . $actions . '</div>';
		}
		$html .= '<li class="mhm-event-row" data-calendar="' . esc_attr( $row['key'] ) . '" style="' . esc_attr( mhm_source_style( $row['color'] ) ) . '">'
			. mhm_event_date( $row['start'], $tz, $row['all_day'] )
			. '<div class="mhm-event-row__text"><h4 class="mhm-event-row__title">' . $name . '</h4>'
			. '<p class="mhm-event-row__meta">' . esc_html( $when ) . '</p>'
			. ( '' !== $place ? '<p class="mhm-event-row__meta">' . esc_html( $place ) . '</p>' : '' )
			. mhm_source_tag( $row['calendar'], $row['color'] ) . '</div>' . $actions . '</li>';
	}
	$html .= $month ? '</ul></section>' : '';
	$html .= '<p class="mhm-calendar__empty"' . ( $rows ? ' hidden' : '' ) . '>' . esc_html__( 'No upcoming events to show.', 'mid-hudson-misfits' ) . '</p>';

	$links = '';
	foreach ( $calendars as $calendar ) {
		$url = mhm_calendar_subscribe_url( $calendar );
		if ( $url ) {
			$links .= '<li><a href="' . esc_url( $url ) . '" target="_blank" rel="noopener">'
				. esc_html( sprintf( 'Add %s to Google Calendar', $calendar['label'] ) ) . '</a></li>';
		}
	}
	if ( $links ) {
		$heading = 'others' === $group ? __( 'Subscribe to other leagues’ calendars', 'mid-hudson-misfits' ) : __( 'Subscribe to Misfits calendars', 'mid-hudson-misfits' );
		$html   .= '<h3>' . esc_html( $heading ) . '</h3><ul>' . $links . '</ul>';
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
