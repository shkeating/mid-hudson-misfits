<?php
/**
 * "Zeffy events list" block for the Events & tickets page.
 *
 * Lists every upcoming Zeffy campaign (not just the next one), or this
 * year's past ones. It reuses the
 * fetch from the "Zeffy latest campaign shortcode" snippet (Code Snippets
 * plugin), so the API key stays in wp-config.php and there is one place that
 * talks to Zeffy. The filtering rules match the snippet's: no deleted,
 * archived or inactive campaigns, and only those with a ticket link.
 *
 * Block attributes (all optional, set in the block's code view):
 *   when      "upcoming" (default, soonest first) or "past" (this calendar
 *             year so far, most recent first, linking the YouTube
 *             recording when there is one).
 *   category  Zeffy category to show. Default "event". Empty shows all.
 *   include   Comma-separated words; only titles containing one are shown.
 *             Example: "scrimmage, practice".
 *   exclude   Comma-separated words; titles containing one are left out.
 *             Example on the bouts list: "scrimmage, practice, training".
 *   limit     Most rows to show. 0 shows them all.
 *   empty     Text shown when nothing is coming up. Empty hides the block.
 *   button    Button label. Default "Get tickets", or for past events
 *             "Watch" / "Event details".
 *
 * A Zeffy event with several dates is listed once per date.
 *
 * @package mid-hudson-misfits
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Every date of every live Zeffy campaign in a category, soonest first.
 * Cached for 30 minutes (5 when Zeffy returns nothing, so an outage
 * clears quickly).
 *
 * @param string $category Zeffy category, lower case. Empty for all.
 * @return array[] Rows with title, description, url, banner_url, start, end, place.
 */
function mhm_zeffy_all_dates( $category = 'event' ) {
	if ( ! function_exists( 'mhm_zeffy_fetch_campaigns' ) ) {
		return array();
	}
	$key    = 'mhm_zeffy_dates_v1_' . md5( $category );
	$cached = get_transient( $key );
	if ( false !== $cached ) {
		return $cached;
	}

	$rows = array();
	foreach ( (array) mhm_zeffy_fetch_campaigns() as $c ) {
		$live = empty( $c['deleted_at'] )
			&& empty( $c['is_archived'] )
			&& ( ! isset( $c['status'] ) || 'active' === $c['status'] )
			&& ! empty( $c['url'] ) && 0 === strpos( $c['url'], 'https://' )
			&& ( '' === $category || ( isset( $c['category'] ) && strtolower( $c['category'] ) === $category ) );
		if ( ! $live ) {
			continue;
		}

		$base = array(
			'title'       => (string) ( $c['title'] ?? '' ),
			'description' => (string) ( $c['description'] ?? '' ),
			'url'         => $c['url'],
			'banner_url'  => (string) ( $c['banner_url'] ?? '' ),
			'place'       => mhm_zeffy_place( $c ),
		);

		// Multi-date events: one row per date.
		$dates = array();
		if ( ! empty( $c['occurrences'] ) && is_array( $c['occurrences'] ) ) {
			foreach ( $c['occurrences'] as $o ) {
				$start = (int) ( $o['start'] ?? $o['start_date'] ?? 0 );
				$end   = (int) ( $o['end'] ?? $o['end_date'] ?? $start );
				if ( $start ) {
					$dates[] = array( $start, $end );
				}
			}
		}
		if ( ! $dates ) {
			$start   = (int) ( $c['start_date'] ?? 0 );
			$end     = function_exists( 'mhm_zeffy_event_end' ) ? (int) mhm_zeffy_event_end( $c ) : (int) ( $c['end_date'] ?? $start );
			$dates[] = array( $start, $end ? $end : $start );
		}

		foreach ( $dates as list( $start, $end ) ) {
			if ( $start ) {
				$rows[] = $base + array(
					'start' => $start,
					'end'   => $end,
				);
			}
		}
	}

	usort(
		$rows,
		static function ( $a, $b ) {
			return $a['start'] <=> $b['start'];
		}
	);

	set_transient( $key, $rows, $rows ? 30 * MINUTE_IN_SECONDS : 5 * MINUTE_IN_SECONDS );
	return $rows;
}

/**
 * Venue name or address, if Zeffy sends one. The field is not documented, so
 * this accepts a plain string or an object with a name or address.
 *
 * @param array $c Campaign.
 * @return string
 */
function mhm_zeffy_place( $c ) {
	foreach ( array( 'location', 'address', 'venue' ) as $field ) {
		if ( empty( $c[ $field ] ) ) {
			continue;
		}
		$value = $c[ $field ];
		if ( is_string( $value ) ) {
			return $value;
		}
		if ( is_array( $value ) ) {
			foreach ( array( 'name', 'formatted_address', 'formatted', 'address', 'line1' ) as $part ) {
				if ( ! empty( $value[ $part ] ) && is_string( $value[ $part ] ) ) {
					return $value[ $part ];
				}
			}
		}
	}
	return '';
}

/**
 * Split a comma-separated word list into lower-case words.
 *
 * @param string $list Words.
 * @return string[]
 */
function mhm_event_words( $list ) {
	return array_values( array_filter( array_map( 'trim', explode( ',', strtolower( (string) $list ) ) ) ) );
}

/**
 * Render the list.
 *
 * @param array $attrs Block attributes.
 * @return string
 */
function mhm_render_zeffy_events( $attrs ) {
	$attrs = wp_parse_args(
		$attrs,
		array(
			'when'     => 'upcoming',
			'category' => 'event',
			'include'  => '',
			'exclude'  => '',
			'limit'    => 0,
			'empty'    => '',
			'button'   => '',
		)
	);
	$include = mhm_event_words( $attrs['include'] );
	$exclude = mhm_event_words( $attrs['exclude'] );
	$past    = 'past' === $attrs['when'];
	$tz      = new DateTimeZone( 'America/New_York' );
	$now     = time();
	$jan1    = ( new DateTime( 'first day of january this year', $tz ) )->setTime( 0, 0 )->getTimestamp();

	$has = static function ( $title, $words ) {
		foreach ( $words as $word ) {
			if ( false !== strpos( $title, $word ) ) {
				return true;
			}
		}
		return false;
	};

	$rows = array();
	foreach ( mhm_zeffy_all_dates( sanitize_key( $attrs['category'] ) ) as $row ) {
		$is_past = $row['end'] < $now;
		if ( $past !== $is_past || ( $past && $row['start'] < $jan1 ) ) {
			continue;
		}
		$title = strtolower( $row['title'] );
		if ( ( $include && ! $has( $title, $include ) ) || ( $exclude && $has( $title, $exclude ) ) ) {
			continue;
		}
		$rows[] = $row;
	}
	if ( $past ) {
		$rows = array_reverse( $rows );
	}
	if ( (int) $attrs['limit'] > 0 ) {
		$rows = array_slice( $rows, 0, (int) $attrs['limit'] );
	}

	if ( ! $rows ) {
		if ( '' !== trim( $attrs['empty'] ) ) {
			return '<p class="mhm-event-empty">' . esc_html( $attrs['empty'] ) . '</p>';
		}
		// Visitors see nothing; the editor says why.
		return wp_is_serving_rest_request()
			? '<p class="mhm-event-empty">' . esc_html( $past ? __( 'No Zeffy events earlier this year match this list.', 'mid-hudson-misfits' ) : __( 'No upcoming Zeffy events match this list.', 'mid-hudson-misfits' ) ) . '</p>'
			: '';
	}

	$html = '<ul class="mhm-event-list' . ( $past ? ' mhm-event-list--past' : '' ) . '">';
	foreach ( $rows as $row ) {
		$start = $row['start'];
		// Times read "1pm" or "6:30pm"; past rows just give the place.
		$meta  = array_filter( array( $row['place'], $past ? '' : str_replace( ':00', '', wp_date( 'g:ia', $start, $tz ) ) ) );
		$url   = $row['url'];
		if ( '' !== trim( $attrs['button'] ) ) {
			$label = $attrs['button'];
		} elseif ( ! $past ) {
			$label = __( 'Get tickets', 'mid-hudson-misfits' );
		} else {
			$videos = function_exists( 'mhm_zeffy_recordings' ) ? mhm_zeffy_recordings( $start ) : array();
			if ( $videos ) {
				$url   = $videos[0]['url'];
				$label = __( 'Watch', 'mid-hudson-misfits' );
			} else {
				$label = __( 'Event details', 'mid-hudson-misfits' );
			}
		}
		$opens = 0 === strpos( $url, 'https://www.youtube.com/' ) ? 'YouTube' : 'Zeffy';
		$html .= '<li class="mhm-event-row">'
			. '<p class="mhm-event-row__date"><time datetime="' . esc_attr( wp_date( 'c', $start, $tz ) ) . '">'
			. '<span class="mhm-event-row__day">' . esc_html( wp_date( 'j', $start, $tz ) ) . '</span>'
			. '<span class="mhm-event-row__month">' . esc_html( wp_date( 'M', $start, $tz ) ) . '</span>'
			. '<span class="mhm-sr"> ' . esc_html( wp_date( 'Y, l', $start, $tz ) ) . '</span>'
			. '</time></p>'
			. '<div class="mhm-event-row__text">'
			. '<h3 class="mhm-event-row__title">' . esc_html( $row['title'] ) . '</h3>'
			. '<p class="mhm-event-row__meta">' . esc_html( implode( ' · ', $meta ) ) . '</p>'
			. '</div>'
			. '<div class="wp-block-buttons"><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="'
			. esc_url( $url ) . '" target="_blank" rel="noopener">' . esc_html( $label )
			. '<span class="mhm-sr"> ' . esc_html( sprintf( '%1$s, %2$s (opens %3$s in a new tab)', $row['title'], wp_date( 'F j', $start, $tz ), $opens ) ) . '</span>'
			. '</a></div></div>'
			. '</li>';
	}
	return $html . '</ul>';
}

/**
 * Register the block. autoRegister gives it a live preview in the editor.
 */
function mhm_register_events_list_block() {
	register_block_type(
		'mid-hudson-misfits/zeffy-events',
		array(
			'api_version'     => 3,
			'title'           => __( 'Zeffy events list', 'mid-hudson-misfits' ),
			'description'     => __( 'Upcoming Zeffy events with ticket links, or this year\'s past events.', 'mid-hudson-misfits' ),
			'category'        => 'theme',
			'icon'            => 'tickets-alt',
			'render_callback' => 'mhm_render_zeffy_events',
			'attributes'      => array(
				'when'     => array(
					'type'    => 'string',
					'enum'    => array( 'upcoming', 'past' ),
					'default' => 'upcoming',
				),
				'category' => array(
					'type'    => 'string',
					'default' => 'event',
				),
				'include'  => array(
					'type'    => 'string',
					'default' => '',
				),
				'exclude'  => array(
					'type'    => 'string',
					'default' => '',
				),
				'limit'    => array(
					'type'    => 'integer',
					'default' => 0,
				),
				'empty'    => array(
					'type'    => 'string',
					'default' => '',
				),
				'button'   => array(
					'type'    => 'string',
					'default' => '',
				),
			),
			'supports'        => array(
				'autoRegister' => true,
				'html'         => false,
			),
		)
	);
}
add_action( 'init', 'mhm_register_events_list_block' );
