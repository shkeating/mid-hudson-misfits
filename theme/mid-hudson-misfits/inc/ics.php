<?php
/**
 * Minimal iCalendar (ICS) reader for the calendar block. Plain PHP, no WordPress calls.
 *
 * Covers what Google Calendar and Stave send: timed and all-day events, repeats
 * (daily, weekly, monthly, yearly), skipped dates, moved and cancelled occurrences.
 *
 * @package mid-hudson-misfits
 */

/** Read a property value as a date. Returns array( DateTimeImmutable, all_day ) or null. */
function mhm_ics_date( $value, $params, DateTimeZone $site ) {
	$tz = $site;
	if ( preg_match( '/TZID="?([^;:"]+)/', $params, $m ) ) {
		try {
			$tz = new DateTimeZone( $m[1] );
		} catch ( Exception $e ) {
			$tz = $site;
		}
	}
	if ( preg_match( '/^\d{8}$/', $value ) ) {
		$date = DateTimeImmutable::createFromFormat( '!Ymd', $value, $site );
		return $date ? array( $date, true ) : null;
	}
	if ( 'Z' === substr( $value, -1 ) ) {
		$tz    = new DateTimeZone( 'UTC' );
		$value = substr( $value, 0, -1 );
	}
	$date = DateTimeImmutable::createFromFormat( '!Ymd\THis', $value, $tz );
	return $date ? array( $date, false ) : null;
}

/** Split an ICS file into events, one array of properties each. */
function mhm_ics_parse( $text, DateTimeZone $site ) {
	$text   = preg_replace( "/\r?\n[ \t]/", '', (string) $text );
	$events = array();
	$event  = null;
	$nested = 0; // Alarms sit inside events and have their own properties.

	foreach ( preg_split( "/\r?\n/", $text ) as $line ) {
		if ( 'BEGIN:VEVENT' === $line ) {
			$event = array( 'exdate' => array() );
		} elseif ( 'END:VEVENT' === $line ) {
			if ( isset( $event['start'] ) ) {
				$events[] = $event;
			}
			$event = null;
		} elseif ( null !== $event && 0 === strpos( $line, 'BEGIN:' ) ) {
			++$nested;
		} elseif ( null !== $event && 0 === strpos( $line, 'END:' ) ) {
			--$nested;
		} elseif ( null !== $event && ! $nested && preg_match( '/^([A-Z-]+)((?:;[^=;:]+=(?:"[^"]*"|[^;:]*))*):(.*)$/', $line, $m ) ) {
			list( , $name, $params, $value ) = $m;
			if ( in_array( $name, array( 'SUMMARY', 'DESCRIPTION', 'LOCATION', 'UID', 'URL', 'STATUS', 'RRULE' ), true ) ) {
				$break = 'DESCRIPTION' === $name ? "\n" : ' ';
				$event[ strtolower( $name ) ] = strtr( $value, array( '\\\\' => '\\', '\\n' => $break, '\\N' => $break, '\\,' => ',', '\;' => ';' ) );
			} elseif ( 'EXDATE' === $name ) {
				foreach ( explode( ',', $value ) as $one ) {
					$date = mhm_ics_date( $one, $params, $site );
					if ( $date ) {
						$event['exdate'][] = $date[0]->getTimestamp();
					}
				}
			} elseif ( in_array( $name, array( 'DTSTART', 'DTEND', 'RECURRENCE-ID' ), true ) ) {
				$date = mhm_ics_date( $value, $params, $site );
				if ( $date ) {
					$key           = array( 'DTSTART' => 'start', 'DTEND' => 'end', 'RECURRENCE-ID' => 'replaces' )[ $name ];
					$event[ $key ] = $date[0];
					if ( 'start' === $key ) {
						$event['all_day'] = $date[1];
					}
				}
			}
		}
	}
	return $events;
}

/** Start times of a repeating event, from its first date up to $to. */
function mhm_ics_repeat( array $event, DateTimeImmutable $to ) {
	$rule = array();
	foreach ( explode( ';', $event['rrule'] ) as $part ) {
		$pair             = explode( '=', $part, 2 ) + array( 1 => '' );
		$rule[ $pair[0] ] = $pair[1];
	}
	$first    = $event['start'];
	$freq     = $rule['FREQ'] ?? '';
	$interval = max( 1, (int) ( $rule['INTERVAL'] ?? 1 ) );
	$count    = (int) ( $rule['COUNT'] ?? 0 );
	$until    = null;
	if ( ! empty( $rule['UNTIL'] ) ) {
		$date  = mhm_ics_date( $rule['UNTIL'], '', $first->getTimezone() );
		$until = $date ? ( $date[1] ? $date[0]->setTime( 23, 59, 59 ) : $date[0] ) : null;
	}
	$byday = empty( $rule['BYDAY'] ) ? array() : explode( ',', $rule['BYDAY'] );
	$days  = array( 'MO' => 1, 'TU' => 2, 'WE' => 3, 'TH' => 4, 'FR' => 5, 'SA' => 6, 'SU' => 7 );
	$time  = array( (int) $first->format( 'H' ), (int) $first->format( 'i' ), (int) $first->format( 's' ) );
	$out   = array();
	$made  = 0;

	// One pass per day, week, month or year. The cap stops a bad rule from looping forever.
	for ( $i = 0; $i < 4000; $i++ ) {
		$step  = $i * $interval;
		$dates = array();
		if ( 'DAILY' === $freq ) {
			$day = $first->modify( "+$step days" );
			if ( ! $byday || in_array( strtoupper( substr( $day->format( 'D' ), 0, 2 ) ), $byday, true ) ) {
				$dates[] = $day;
			}
		} elseif ( 'WEEKLY' === $freq ) {
			$week_start = $days[ $rule['WKST'] ?? 'MO' ] ?? 1;
			$offset     = ( (int) $first->format( 'N' ) - $week_start + 7 ) % 7;
			$week       = $first->modify( "-$offset days" )->modify( '+' . ( 7 * $step ) . ' days' );
			foreach ( $byday ? $byday : array( strtoupper( substr( $first->format( 'D' ), 0, 2 ) ) ) as $code ) {
				if ( isset( $days[ $code ] ) ) {
					$dates[] = $week->modify( '+' . ( ( $days[ $code ] - $week_start + 7 ) % 7 ) . ' days' );
				}
			}
		} elseif ( 'MONTHLY' === $freq ) {
			$month = $first->modify( 'first day of this month' )->modify( "+$step months" );
			$last  = (int) $month->format( 't' );
			if ( $byday ) {
				foreach ( $byday as $code ) {
					if ( ! preg_match( '/^([+-]?\d*)([A-Z]{2})$/', $code, $m ) || ! isset( $days[ $m[2] ] ) ) {
						continue;
					}
					$matches = array();
					for ( $d = 1; $d <= $last; $d++ ) {
						$day = $month->setDate( (int) $month->format( 'Y' ), (int) $month->format( 'n' ), $d );
						if ( (int) $day->format( 'N' ) === $days[ $m[2] ] ) {
							$matches[] = $day;
						}
					}
					$nth = (int) $m[1];
					if ( 0 === $nth ) {
						$dates = array_merge( $dates, $matches );
					} else {
						$index = $nth > 0 ? $nth - 1 : count( $matches ) + $nth;
						if ( isset( $matches[ $index ] ) ) {
							$dates[] = $matches[ $index ];
						}
					}
				}
			} else {
				foreach ( explode( ',', $rule['BYMONTHDAY'] ?? $first->format( 'j' ) ) as $number ) {
					$d = (int) $number < 0 ? $last + 1 + (int) $number : (int) $number;
					if ( $d >= 1 && $d <= $last ) {
						$dates[] = $month->setDate( (int) $month->format( 'Y' ), (int) $month->format( 'n' ), $d );
					}
				}
			}
		} elseif ( 'YEARLY' === $freq ) {
			$year = (int) $first->format( 'Y' ) + $step;
			if ( checkdate( (int) $first->format( 'n' ), (int) $first->format( 'j' ), $year ) ) {
				$dates[] = $first->setDate( $year, (int) $first->format( 'n' ), (int) $first->format( 'j' ) );
			}
		} else {
			return array( $first );
		}

		usort(
			$dates,
			static function ( $a, $b ) {
				return $a <=> $b;
			}
		);
		if ( ! empty( $rule['BYSETPOS'] ) ) {
			$picked = array();
			foreach ( explode( ',', $rule['BYSETPOS'] ) as $pos ) {
				$index = (int) $pos > 0 ? (int) $pos - 1 : count( $dates ) + (int) $pos;
				if ( isset( $dates[ $index ] ) ) {
					$picked[] = $dates[ $index ];
				}
			}
			$dates = $picked;
		}

		foreach ( $dates as $date ) {
			// Keep the clock time the same across daylight saving changes.
			$date = $date->setTime( $time[0], $time[1], $time[2] );
			if ( $date < $first ) {
				continue;
			}
			if ( $date > $to || ( $until && $date > $until ) || ( $count && $made >= $count ) ) {
				return $out;
			}
			$out[] = $date;
			++$made;
		}
	}
	return $out;
}

/**
 * Events overlapping a window, soonest first.
 *
 * @param bool $inclusive_end Stave gives an all-day event's last day as its end; the standard is the day after.
 * @return array[] Rows with title, place, url, start, end (timestamps) and all_day.
 */
function mhm_ics_events( $text, DateTimeImmutable $from, DateTimeImmutable $to, $inclusive_end = false ) {
	$events   = mhm_ics_parse( $text, $from->getTimezone() );
	$replaced = array();
	foreach ( $events as $event ) {
		if ( isset( $event['replaces'], $event['uid'] ) ) {
			$replaced[ $event['uid'] . '|' . $event['replaces']->getTimestamp() ] = true;
		}
	}

	$rows = array();
	foreach ( $events as $event ) {
		if ( 'CANCELLED' === ( $event['status'] ?? '' ) ) {
			continue;
		}
		$first  = $event['start'];
		$end    = $event['end'] ?? $first;
		$length = $end->getTimestamp() - $first->getTimestamp();
		if ( $event['all_day'] ) {
			$nights = (int) $first->diff( $end )->format( '%r%a' ) + ( $inclusive_end ? 1 : 0 );
			$length = max( 1, $nights ) * 86400;
		}
		$repeats = isset( $event['rrule'] ) && ! isset( $event['replaces'] );
		foreach ( $repeats ? mhm_ics_repeat( $event, $to ) : array( $first ) as $start ) {
			$stamp = $start->getTimestamp();
			if ( $repeats && ( in_array( $stamp, $event['exdate'], true ) || isset( $replaced[ ( $event['uid'] ?? '' ) . '|' . $stamp ] ) ) ) {
				continue;
			}
			if ( $start > $to || $stamp + $length <= $from->getTimestamp() ) {
				continue;
			}
			$rows[] = array(
				'title'   => $event['summary'] ?? '',
				'place'   => $event['location'] ?? '',
				'details' => $event['description'] ?? '',
				'url'     => $event['url'] ?? '',
				'start'   => $stamp,
				'end'     => $stamp + $length,
				'all_day' => $event['all_day'],
			);
		}
	}
	usort(
		$rows,
		static function ( $a, $b ) {
			return $a['start'] <=> $b['start'];
		}
	);
	return $rows;
}
