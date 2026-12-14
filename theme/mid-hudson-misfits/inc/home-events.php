<?php
/**
 * Home page "next bout" and "last bout" blocks, fed by Zeffy.
 *
 * The Zeffy and YouTube logic lives in the "Zeffy latest campaign shortcode"
 * snippet (Code Snippets plugin), and the API key stays in wp-config.php. These
 * blocks only call the snippet's functions and lay the results out, so a change
 * to which event is picked, or how recordings are matched, is made in one place.
 *
 * With no upcoming event (or without the snippet) the whole next bout section is
 * hidden. With no past event the last bout block shows "Our last game!" and the
 * theme photo.
 *
 * @package mid-hudson-misfits
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The next event and the most recent past one, in the Zeffy "event" category.
 *
 * @return array{next: array|null, last: array|null}
 */
function mhm_home_events() {
	$events = array(
		'next' => null,
		'last' => null,
	);
	if ( ! function_exists( 'mhm_zeffy_pick_campaigns' ) ) {
		return $events;
	}
	foreach ( (array) mhm_zeffy_pick_campaigns( 'event' ) as $event ) {
		if ( empty( $event['url'] ) || 0 !== strpos( $event['url'], 'https://' ) ) {
			continue;
		}
		// Checked again here because a cached "next" event may have ended since.
		$slot = (int) $event['end'] >= time() ? 'next' : 'last';
		if ( ! $events[ $slot ] ) {
			$events[ $slot ] = $event;
		}
	}
	return $events;
}

/**
 * Format an event time in the league's time zone, whatever the site setting is.
 *
 * @param string $format Date format.
 * @param int    $time   Unix timestamp.
 * @return string
 */
function mhm_home_date( $format, $time ) {
	return wp_date( $format, $time, new DateTimeZone( 'America/New_York' ) );
}

/**
 * One button, with extra wording for screen readers.
 *
 * @param string $url    Link address.
 * @param string $label  Visible label.
 * @param string $hidden Text read after the label.
 * @return string
 */
function mhm_home_button( $url, $label, $hidden = '' ) {
	return sprintf(
		'<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="%s" target="_blank" rel="noopener">%s%s</a></div>',
		esc_url( $url ),
		esc_html( $label ),
		$hidden ? '<span class="mhm-sr">' . esc_html( $hidden ) . '</span>' : ''
	);
}

/**
 * Date card for the next bout.
 *
 * @return string
 */
function mhm_render_next_bout() {
	$event = mhm_home_events()['next'];
	if ( ! $event || empty( $event['start_date'] ) ) {
		// Visitors see nothing; the editor shows why the card is missing.
		return wp_is_serving_rest_request()
			? '<div class="mhm-abs mhm-a-score mhm-score"><p class="mhm-score__meta">' . esc_html__( 'No upcoming Zeffy event', 'mid-hudson-misfits' ) . '</p></div>'
			: '';
	}
	$start = (int) $event['start_date'];

	return '<div class="mhm-abs mhm-a-score mhm-score">'
		. '<p class="mhm-score__day">' . esc_html( mhm_home_date( 'l', $start ) ) . '</p>'
		. '<p class="mhm-score__num">' . esc_html( mhm_home_date( 'j', $start ) ) . '</p>'
		. '<p class="mhm-score__month">' . esc_html( mhm_home_date( 'M', $start ) ) . '</p>'
		. '<figure class="wp-block-image size-full mhm-score__stars"><img src="' . esc_url( get_theme_file_uri( 'assets/images/star-row.svg' ) ) . '" alt=""/></figure>'
		. '<p class="mhm-score__meta">' . esc_html( $event['title'] ) . '</p>'
		. '<div class="wp-block-buttons">'
		. mhm_home_button( $event['url'], __( 'Get tickets', 'mid-hudson-misfits' ), ' for ' . $event['title'] )
		. '</div></div>';
}

/**
 * Leave out the whole next bout section when there is no upcoming event: the
 * group with the class "mhm-next-bout", including its photos and sticker.
 *
 * @param string $content Rendered group.
 * @param array  $block   Parsed block.
 * @return string
 */
function mhm_hide_next_bout_section( $content, $block ) {
	$classes = explode( ' ', $block['attrs']['className'] ?? '' );
	if ( ! in_array( 'mhm-next-bout', $classes, true ) ) {
		return $content;
	}
	$event = mhm_home_events()['next'];
	return $event && ! empty( $event['start_date'] ) ? $content : '';
}
add_filter( 'render_block_core/group', 'mhm_hide_next_bout_section', 10, 2 );

/**
 * Heading for the pink box. Zeffy has no field for the kind of event, so it is
 * read from the title: "scrimmage" or the name of one of the annual scrimmages
 * means a scrimmage, anything else is a bout.
 *
 * @param array $event      Event from Zeffy.
 * @param bool  $has_replay Whether a recording was found.
 * @return string
 */
function mhm_home_last_label( $event, $has_replay ) {
	if ( preg_match( '/scrimmage|jingle jam|cupid scuffle|spring fling|monster smash/i', $event['title'] ?? '' ) ) {
		return $has_replay ? __( 'Latest scrimmage replay', 'mid-hudson-misfits' ) : __( 'Latest scrimmage', 'mid-hudson-misfits' );
	}
	return $has_replay ? __( 'Latest bout replay', 'mid-hudson-misfits' ) : __( 'Latest bout', 'mid-hudson-misfits' );
}

/**
 * Recap of the most recent bout or scrimmage, labelled in the pink box, then the
 * recording if there is one, otherwise the banner.
 *
 * @return string
 */
function mhm_render_last_bout() {
	$event = mhm_home_events()['last'];
	if ( ! $event ) {
		return '<p class="mhm-abs mhm-c-sticker mhm-sticker">' . esc_html__( 'Latest bout', 'mid-hudson-misfits' ) . '</p>'
			. '<figure class="wp-block-image size-full mhm-abs mhm-c-image"><img src="'
			. esc_url( get_theme_file_uri( 'assets/images/last-game.webp' ) ) . '" alt="'
			. esc_attr__( 'Wide shot of the Misfits and their opponents lined up after the last bout', 'mid-hudson-misfits' )
			. '"/></figure>';
	}
	$start  = (int) $event['start_date'];
	$videos = function_exists( 'mhm_zeffy_recordings' ) ? mhm_zeffy_recordings( $start ) : array();

	$html = '<h2 class="wp-block-heading mhm-abs mhm-c-sticker mhm-sticker mhm-sticker--title">' . esc_html( mhm_home_last_label( $event, (bool) $videos ) ) . '</h2>'
		. '<div class="mhm-recap"><div class="mhm-recap__text">'
		. '<p><strong>' . esc_html( $event['title'] ) . '</strong></p>';
	if ( $start ) {
		$html .= '<p>' . esc_html( mhm_home_date( 'F j, Y', $start ) ) . '</p>';
	}
	if ( ! empty( $event['description'] ) ) {
		$html .= '<p>' . esc_html( wp_trim_words( $event['description'], 40 ) ) . '</p>';
	}

	$html .= '<div class="wp-block-buttons">';
	if ( count( $videos ) > 1 ) {
		// Double-header: one button per recording.
		foreach ( $videos as $video ) {
			$html .= mhm_home_button( $video['url'], 'Watch: ' . $video['title'] );
		}
	} elseif ( $videos ) {
		$html .= mhm_home_button( $videos[0]['url'], __( 'Watch on YouTube', 'mid-hudson-misfits' ), ': ' . $videos[0]['title'] );
	} else {
		$html .= mhm_home_button( $event['url'], __( 'View event details', 'mid-hudson-misfits' ), ' for ' . $event['title'] );
	}
	$html .= '</div>';

	if ( ! $videos ) {
		$html .= '<p><a href="https://www.youtube.com/@MidHudsonMisfits/streams" target="_blank" rel="noopener">' . esc_html__( 'Browse past streams on YouTube', 'mid-hudson-misfits' ) . '</a></p>';
	}
	$html .= '</div>';

	if ( $videos ) {
		$html .= '<div class="mhm-recap__media mhm-recap__media--video"><iframe src="https://www.youtube-nocookie.com/embed/' . esc_attr( $videos[0]['id'] )
			. '" title="' . esc_attr( 'Recording: ' . $videos[0]['title'] )
			. '" loading="lazy" allow="encrypted-media; picture-in-picture; fullscreen" allowfullscreen></iframe></div>';
	} elseif ( ! empty( $event['banner_url'] ) && 0 === strpos( $event['banner_url'], 'https://' ) ) {
		// Zeffy banners repeat the title and date, so they are marked decorative.
		$html .= '<div class="mhm-recap__media"><img src="' . esc_url( $event['banner_url'] ) . '" alt=""/></div>';
	}

	return $html . '</div>';
}

/**
 * Register both blocks. autoRegister gives them a live preview in the editor.
 */
function mhm_register_event_blocks() {
	$blocks = array(
		'next-bout' => array( __( 'Next bout (Zeffy)', 'mid-hudson-misfits' ), 'mhm_render_next_bout' ),
		'last-bout' => array( __( 'Last bout recap (Zeffy)', 'mid-hudson-misfits' ), 'mhm_render_last_bout' ),
	);
	foreach ( $blocks as $name => list( $title, $callback ) ) {
		register_block_type(
			'mid-hudson-misfits/' . $name,
			array(
				'api_version'     => 3,
				'title'           => $title,
				'category'        => 'theme',
				'icon'            => 'calendar-alt',
				'render_callback' => $callback,
				'supports'        => array(
					'autoRegister' => true,
					'html'         => false,
				),
			)
		);
	}
}
add_action( 'init', 'mhm_register_event_blocks' );
