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
 * The block lists either our calendars or other leagues' (its "group" setting).
 * Entries in MHM_CALENDARS count as ours unless they set 'group' => 'others'.
 * 'area' is the city or metro shown beside a league's name.
 *
 * Each calendar has a colour ('color' => a CSS keyword or #rrggbb). A new one
 * without a colour gets a spare keyword (see mhm_all_calendars()).
 *
 * A calendar with "roles" is only shown to logged-in people with one of those
 * roles, and to administrators. A private Google address with no roles set is
 * treated as administrators only.
 *
 * Block attributes: group ('misfits', the default, or 'others') and days (how
 * far ahead to list, default 90).
 *
 * @package mid-hudson-misfits
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_theme_file_path( 'inc/ics.php' );

/** Public Stave calendars: ours, then leagues within about three hours' drive of Accord. */
function mhm_stave_calendars() {
	// Name, the league's own colour as the closest CSS keyword, and where it is based.
	$leagues = array(
		'mid-hudson-misfits'        => array( 'Mid-Hudson Misfits', '#a4258e', '' ),
		'hudson-valley-horrors'     => array( 'Hudson Valley Horrors', 'crimson', 'Kingston and Hyde Park, NY' ),
		'ctrollerderby'             => array( 'Connecticut Roller Derby', 'royalblue', 'Waterbury, CT' ),
		'gotham'                    => array( 'Gotham Roller Derby', 'tomato', 'New York, NY' ),
		'garden-state-roller-derby' => array( 'Garden State Roller Derby', 'limegreen', 'North Arlington, NJ' ),
		'dirty-jersey'              => array( 'Dirty Jersey Roller Derby', 'mediumpurple', 'Hazlet, NJ' ),
		'jersey-shore-roller-derby' => array( 'Jersey Shore Roller Derby', 'deepskyblue', 'Toms River, NJ' ),
		'ithaca-roller-derby'       => array( 'Ithaca Roller Derby', 'goldenrod', 'Ithaca, NY' ),
		'Black-Diamond-Rollers'     => array( 'Black Diamond Rollers', 'silver', 'Elmira, NY and Troy, PA' ),
	);
	// Stave slug to the league's key in mhm_leagues(), for its logo.
	$keys      = array( 'hudson-valley-horrors' => 'hudson-valley-horrors', 'ctrollerderby' => 'connecticut', 'gotham' => 'gotham', 'garden-state-roller-derby' => 'garden-state', 'dirty-jersey' => 'dirty-jersey', 'jersey-shore-roller-derby' => 'jersey-shore', 'ithaca-roller-derby' => 'ithaca', 'Black-Diamond-Rollers' => 'black-diamond' );
	$calendars = array();
	foreach ( $leagues as $slug => list( $name, $color, $area ) ) {
		$calendars[ sanitize_key( $slug ) ] = array(
			'label' => $name,
			'ics'   => 'https://stave.app/_/' . $slug . '/calendar/',
			'group' => 'mid-hudson-misfits' === $slug ? 'misfits' : 'others',
			'color' => $color,
			'area'  => $area,
			'league' => $keys[ $slug ] ?? '',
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
		$all[ $key ] = $calendar + array_intersect_key(
			$built_in[ $key ] ?? array(),
			array(
				'color'  => 1,
				'area'   => 1,
				'league' => 1,
			)
		);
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

/**
 * Fold together one event that is on two calendars, such as a practice on both
 * the team and coaching calendars: same start, and every word of the shorter
 * name is in the longer one.
 *
 * @param array[] $rows Events sorted by start.
 * @return array[] Each with the longer name, the later end and 'sources', the events it stands for.
 */
function mhm_merge_events( array $rows ) {
	$words  = static function ( $title ) {
		return preg_split( '/[^a-z0-9]+/', strtolower( $title ), -1, PREG_SPLIT_NO_EMPTY );
	};
	$merged = array();
	foreach ( $rows as $row ) {
		$mine = $words( $row['title'] );
		foreach ( $merged as $i => $other ) {
			if ( $other['start'] !== $row['start'] || $other['all_day'] !== $row['all_day']
				|| in_array( $row['key'], array_column( $other['sources'], 'key' ), true ) ) {
				continue;
			}
			$theirs = $words( $other['title'] );
			if ( ! $mine || ! $theirs || ( array_diff( $mine, $theirs ) && array_diff( $theirs, $mine ) ) ) {
				continue;
			}
			if ( count( $mine ) > count( $theirs ) ) {
				$merged[ $i ]['title'] = $row['title'];
			}
			$merged[ $i ]['end']       = max( $other['end'], $row['end'] );
			$merged[ $i ]['sources'][] = $row;
			continue 2;
		}
		$merged[] = $row + array( 'sources' => array( $row ) );
	}
	return $merged;
}

/** An event description as plain text, keeping line breaks and where links go. */
function mhm_description_text( $text ) {
	$text = preg_replace_callback(
		'#<a\s[^>]*href=["\']([^"\']+)["\'][^>]*>(.*?)</a>#is',
		static function ( $link ) {
			$name = trim( wp_strip_all_tags( $link[2] ) );
			return $name === $link[1] || 0 === strpos( $name, 'http' ) ? $link[1] : $name . ' ' . $link[1];
		},
		(string) $text
	);
	$text = preg_replace( '#<br\s*/?>|</(p|div|li|h[1-6])>#i', "\n", $text );
	$text = html_entity_decode( wp_strip_all_tags( $text ), ENT_QUOTES | ENT_HTML5 );
	return trim( preg_replace( "/\n{3,}/", "\n\n", $text ) );
}

/** What names a calendar: a league's logo and name, or else a coloured tag. */
function mhm_calendar_name( $label, $color, $league ) {
	return $league
		? '<p class="mhm-league-name">' . mhm_league_logo( $league, $label, $color ) . '<span>' . esc_html( $label ) . '</span></p>'
		: mhm_source_tag( $label, $color );
}

/** The league's city or metro, or nothing. */
function mhm_calendar_area( array $calendar ) {
	return empty( $calendar['area'] ) ? '' : '<span class="mhm-area">' . esc_html( $calendar['area'] ) . '</span>';
}

/** The state a league is listed under, from the first ", XX" in its area. */
function mhm_calendar_state( array $calendar ) {
	$names = array(
		'NY' => 'New York',
		'CT' => 'Connecticut',
		'MA' => 'Massachusetts',
		'NJ' => 'New Jersey',
		'PA' => 'Pennsylvania',
	);
	return preg_match( '/, ([A-Z]{2})\b/', $calendar['area'] ?? '', $found ) ? ( $names[ $found[1] ] ?? $found[1] ) : 'Elsewhere';
}

/** Leagues by state, then name. Those with no area go last. */
function mhm_sort_by_state( array $calendars ) {
	uasort(
		$calendars,
		static function ( $a, $b ) {
			$one = mhm_calendar_state( $a );
			$two = mhm_calendar_state( $b );
			return array( 'Elsewhere' === $one, $one, $a['label'] ) <=> array( 'Elsewhere' === $two, $two, $b['label'] );
		}
	);
	return $calendars;
}

/**
 * One place to subscribe: what the buttons do, then a button for each calendar.
 *
 * @param string  $id     Element id, so the sidebar can link here.
 * @param array[] $groups Calendars by group.
 * @param array   $titles Group names.
 * @return string Empty when no calendar can be subscribed to.
 */
function mhm_render_calendar_subscribe( $id, array $groups, array $titles ) {
	$lists   = '';
	$private = false;
	foreach ( array_filter( $groups ) as $group => $members ) {
		$items = '';
		foreach ( $members as $calendar ) {
			$url = mhm_calendar_subscribe_url( $calendar );
			if ( ! $url ) {
				continue;
			}
			$private = $private || $calendar['private'];
			$items  .= '<li>' . mhm_calendar_name( $calendar['label'], $calendar['color'], $calendar['league'] ?? '' )
				. mhm_calendar_area( $calendar )
				. ( $calendar['private'] ? '<span class="mhm-subscribe__note">Members only</span>' : '' )
				. '<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="' . esc_url( $url ) . '" target="_blank" rel="noopener">'
				. 'Add to Google Calendar<span class="mhm-sr">: ' . esc_html( $calendar['label'] ) . '</span></a></div></li>';
		}
		if ( $items ) {
			$lists .= '<h3>' . esc_html( $titles[ $group ] ) . '</h3><ul>' . $items . '</ul>';
		}
	}
	if ( ! $lists ) {
		return '';
	}
	wp_enqueue_style( 'wp-block-button' );
	return '<section class="mhm-subscribe" id="' . esc_attr( $id ) . '" aria-labelledby="' . esc_attr( $id ) . '-title">'
		. '<h2 id="' . esc_attr( $id ) . '-title">Get these dates in your own calendar</h2>'
		. '<p>Subscribing shows a calendar’s events inside your Google Calendar. Each button opens Google Calendar in a new tab, and nothing is added until you confirm.</p>'
		. '<ol><li>Select the button next to the calendar you want. Sign in to Google if asked.</li>'
		. '<li>Confirm that you want to add the calendar.</li>'
		. '<li>Find it under “Other calendars”. New and changed events arrive on their own, which can take up to 24 hours.</li></ol>'
		. '<p>Do this on a computer or in your phone’s web browser. The Google Calendar phone app can’t add subscriptions.</p>'
		. ( $private ? '<p>Members-only calendars also need your Google account to have been given access. If Google says you don’t have it, ask a coach or board member.</p>' : '' )
		. $lists . '</section>';
}

/** Render the block for one group: our calendars, or other leagues'. */
function mhm_render_calendar( $attrs ) {
	$only      = 'others' === ( $attrs['group'] ?? '' ) ? 'others' : 'misfits';
	$calendars = array_filter(
		mhm_visible_calendars(),
		static function ( $calendar ) use ( $only ) {
			return ( 'others' === ( $calendar['group'] ?? '' ) ) === ( 'others' === $only );
		}
	);
	if ( ! $calendars ) {
		return wp_is_serving_rest_request()
			? '<p class="mhm-event-empty">' . esc_html__( 'No calendars to show.', 'mid-hudson-misfits' ) . '</p>'
			: '';
	}

	if ( 'others' === $only ) {
		$calendars = mhm_sort_by_state( $calendars );
	}
	$groups = array( $only => $calendars );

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
		'others'  => __( 'Leagues', 'mid-hudson-misfits' ),
	);
	// Checkboxes go in a sidebar beside the lists, one set per section.
	$filters = '';
	$lists   = '';
	foreach ( array_filter( $groups ) as $group => $members ) {
		$boxes = '';
		$state = '';
		foreach ( $members as $key => $calendar ) {
			// Other leagues are listed under their state.
			if ( 'others' === $group && mhm_calendar_state( $calendar ) !== $state ) {
				$state_id = wp_unique_id( 'mhm-calendar-state-' );
				$boxes   .= ( $state ? '</div>' : '' );
				$state    = mhm_calendar_state( $calendar );
				$boxes   .= '<div role="group" aria-labelledby="' . esc_attr( $state_id ) . '"><p class="mhm-calendar__state" id="' . esc_attr( $state_id ) . '">' . esc_html( $state ) . '</p>';
			}
			$boxes .= '<label style="' . esc_attr( mhm_source_style( $calendar['color'] ) ) . '"><input type="checkbox" value="' . esc_attr( $key ) . '"' . ( empty( $calendar['off'] ) ? ' checked' : '' ) . '> <span>' . esc_html( $calendar['label'] ) . mhm_calendar_area( $calendar ) . '</span></label>';
		}
		$boxes   .= $state ? '</div>' : '';
		$filters .= '<fieldset class="mhm-calendar__filters" data-group="' . esc_attr( $group ) . '">';
		if ( 'others' === $group ) {
			// One checkbox for all of them, and a button that opens the list to pick from.
			$list_id  = wp_unique_id( 'mhm-calendar-leagues-' );
			$filters .= '<legend class="mhm-sr">' . esc_html( $titles[ $group ] ) . '</legend>'
				. '<div class="mhm-calendar__parent"><label><input type="checkbox" class="mhm-calendar__all" checked> ' . esc_html__( 'All leagues', 'mid-hudson-misfits' ) . '</label>'
				. '<button type="button" aria-expanded="true" aria-controls="' . esc_attr( $list_id ) . '"><span class="mhm-sr">' . esc_html__( 'Choose leagues', 'mid-hudson-misfits' ) . '</span></button></div>'
				. '<div class="mhm-calendar__children" id="' . esc_attr( $list_id ) . '">' . $boxes . '</div>';
		} else {
			$filters .= '<legend>' . esc_html( $titles[ $group ] ) . '</legend>' . $boxes;
		}
		$filters .= '</fieldset>';
		$heading  = 'others' === $group ? __( 'Upcoming events', 'mid-hudson-misfits' ) : $titles[ $group ];
		$lists   .= mhm_render_calendar_section( $group, $heading, $members, $days );
	}
	// One note for all the Stave feeds, in place of tagging each name.
	foreach ( $calendars as $calendar ) {
		if ( 'stave.app' === wp_parse_url( $calendar['ics'], PHP_URL_HOST ) ) {
			$filters .= '<p class="mhm-calendar__note">Local league dates sourced from <a href="https://stave.app/">Stave</a></p>';
			break;
		}
	}
	$subscribe_id = wp_unique_id( 'mhm-subscribe-' );
	$subscribe    = mhm_render_calendar_subscribe( $subscribe_id, $groups, $titles );
	if ( $subscribe ) {
		$filters .= '<p class="mhm-calendar__jump"><a href="#' . esc_attr( $subscribe_id ) . '">Get these dates in your own calendar</a></p>';
	}
	$id = wp_unique_id( 'mhm-calendar-filters-' );
	// The sidebar is hidden until the script runs, so there are never checkboxes that do nothing.
	return '<div class="mhm-calendar-wrap"><div class="mhm-calendar-layout">'
		. '<aside class="mhm-calendar-sidebar" aria-labelledby="' . esc_attr( $id ) . '" hidden><details open>'
		. '<summary id="' . esc_attr( $id ) . '">' . esc_html( 'others' === $only ? __( 'Filter leagues', 'mid-hudson-misfits' ) : __( 'Filter calendars', 'mid-hudson-misfits' ) ) . '</summary>'
		. $filters . '</details></aside>'
		. '<div class="mhm-calendar-main">' . $lists . $subscribe . '</div></div></div>';
}

/** One section: its event list. */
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
				'area'     => $calendar['area'] ?? '',
				'league'   => $calendar['league'] ?? '',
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

	$month  = '';
	$used   = array();
	$opened = false;
	foreach ( mhm_merge_events( $rows ) as $row ) {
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
		$place = '';
		$seen  = array();
		$tags  = '';
		$notes = '';
		foreach ( $row['sources'] as $source ) {
			$key   = $source['key'];
			$where = trim( $source['place'] );
			if ( preg_match( '#^https://\S+$#', $where ) ) {
				if ( ! isset( $seen[ $where ] ) ) {
					$buttons[]      = array( $where, __( 'Join online', 'mid-hudson-misfits' ), ': ' . $context, $key );
					$seen[ $where ] = true;
				}
			} elseif ( '' === $place ) {
				$place = $where;
			}
			if ( 'team' === $key ) {
				$links = mhm_description_links( $source['details'], array( $where, $source['url'] ) );
				foreach ( $links as $url ) {
					$label = __( 'Details', 'mid-hudson-misfits' );
					if ( count( $links ) > 1 ) {
						$label .= ': ' . preg_replace( '#^www\.#', '', (string) wp_parse_url( $url, PHP_URL_HOST ) );
					}
					$buttons[] = array( $url, $label, ' for ' . $context, $key );
				}
			}
			$tags .= '<div data-source="' . esc_attr( $key ) . '">' . mhm_calendar_name( $source['calendar'], $source['color'], $source['league'] ) . mhm_calendar_area( $source ) . '</div>';
			// Coaching notes go on the card, open for the next event that has some.
			$text = 'coaching' === $key ? mhm_description_text( $source['details'] ) : '';
			if ( '' !== $text ) {
				$open   = ! $opened && $row['end'] >= time();
				$opened = $opened || $open;
				$notes .= '<details class="mhm-event-row__notes" data-source="' . esc_attr( $key ) . '"' . ( $open ? ' open' : '' ) . '>'
					. '<summary>' . esc_html__( 'Coaching notes', 'mid-hudson-misfits' ) . '<span class="mhm-sr">: ' . esc_html( $context ) . '</span></summary>'
					. '<p>' . nl2br( make_clickable( esc_html( $text ) ) ) . '</p></details>';
			}
		}
		$actions = '';
		foreach ( $buttons as list( $url, $label, $hidden, $from_key ) ) {
			// Two buttons to one site still need different names.
			$id = $label . $hidden;
			$used[ $id ] = ( $used[ $id ] ?? 0 ) + 1;
			if ( $used[ $id ] > 1 ) {
				$hidden .= ', link ' . $used[ $id ];
			}
			$actions .= '<div class="wp-block-button" data-source="' . esc_attr( $from_key ) . '"><a class="wp-block-button__link wp-element-button" href="' . esc_url( $url ) . '">'
				. esc_html( $label ) . '<span class="mhm-sr">' . esc_html( $hidden ) . '</span></a></div>';
		}
		if ( $actions ) {
			wp_enqueue_style( 'wp-block-buttons' );
			wp_enqueue_style( 'wp-block-button' );
			$actions = '<div class="wp-block-buttons">' . $actions . '</div>';
		}
		$html .= '<li class="mhm-event-row" data-calendar="' . esc_attr( implode( ' ', array_column( $row['sources'], 'key' ) ) ) . '" style="' . esc_attr( mhm_source_style( $row['color'] ) ) . '">'
			. mhm_event_date( $row['start'], $tz, $row['all_day'] )
			. '<div class="mhm-event-row__text"><h4 class="mhm-event-row__title">' . $name . '</h4>'
			. '<p class="mhm-event-row__meta">' . esc_html( $when ) . '</p>'
			. ( '' !== $place ? '<p class="mhm-event-row__meta">' . esc_html( $place ) . '</p>' : '' )
			. '<div class="mhm-event-row__sources">' . $tags . '</div>' . $notes . '</div>' . $actions . '</li>';
	}
	$html .= $month ? '</ul></section>' : '';
	$html .= '<p class="mhm-calendar__empty"' . ( $rows ? ' hidden' : '' ) . '>' . esc_html__( 'No upcoming events to show.', 'mid-hudson-misfits' ) . '</p>';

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
				'group' => array(
					'type'    => 'string',
					'enum'    => array( 'misfits', 'others' ),
					'default' => 'misfits',
				),
				'days'  => array(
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
