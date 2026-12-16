<?php
/**
 * Small pieces shared by the event lists: the date block of an event row, and
 * the coloured tag that names where an event comes from ("Source tag" block).
 *
 * @package mid-hudson-misfits
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** CSS colour keywords the tags can use. Any six-digit hex colour works too. */
const MHM_COLOR_KEYWORDS = array(
	'aquamarine'    => '#7fffd4',
	'chartreuse'    => '#7fff00',
	'crimson'       => '#dc143c',
	'deepskyblue'   => '#00bfff',
	'gold'          => '#ffd700',
	'goldenrod'     => '#daa520',
	'khaki'         => '#f0e68c',
	'lavender'      => '#e6e6fa',
	'lightseagreen' => '#20b2aa',
	'limegreen'     => '#32cd32',
	'mediumpurple'  => '#9370db',
	'orange'        => '#ffa500',
	'peru'          => '#cd853f',
	'plum'          => '#dda0dd',
	'royalblue'     => '#4169e1',
	'salmon'        => '#fa8072',
	'sandybrown'    => '#f4a460',
	'silver'        => '#c0c0c0',
	'tomato'        => '#ff6347',
	'turquoise'     => '#40e0d0',
	'white'         => '#ffffff',
	'yellowgreen'   => '#9acd32',
);

/**
 * Black or white, whichever contrasts more with a background. The better of the
 * two is always above 4.5:1 (WCAG AA for text), whatever the background.
 *
 * @param string $color Keyword from the list above, or #rrggbb.
 * @return array Background and text colour. Unknown values become silver.
 */
function mhm_tag_colors( $color ) {
	$color = strtolower( trim( (string) $color ) );
	$hex   = MHM_COLOR_KEYWORDS[ $color ] ?? $color;
	if ( ! preg_match( '/^#[0-9a-f]{6}$/', $hex ) ) {
		$color = 'silver';
		$hex   = MHM_COLOR_KEYWORDS['silver'];
	}
	$luminance = 0;
	foreach ( array( 0.2126, 0.7152, 0.0722 ) as $i => $weight ) {
		$channel    = hexdec( substr( $hex, 1 + 2 * $i, 2 ) ) / 255;
		$luminance += $weight * ( $channel <= 0.04045 ? $channel / 12.92 : pow( ( $channel + 0.055 ) / 1.055, 2.4 ) );
	}
	$on_black = ( $luminance + 0.05 ) / 0.05;
	$on_white = 1.05 / ( $luminance + 0.05 );
	return array( $color, $on_black >= $on_white ? '#000000' : '#ffffff' );
}

/** The CSS variables a tag, row or checkbox takes its colour from. */
function mhm_source_style( $color ) {
	list( $background, $text ) = mhm_tag_colors( $color );
	return '--mhm-source:' . $background . ';--mhm-source-text:' . $text;
}

/** A coloured tag. The name is always written out, so colour is never the only cue. */
function mhm_source_tag( $label, $color ) {
	return '<p class="mhm-source-tag" style="' . esc_attr( mhm_source_style( $color ) ) . '">' . esc_html( $label ) . '</p>';
}

/** Date block of an event row: big day over short month. */
function mhm_event_date( $start, DateTimeZone $tz, $all_day = false ) {
	return '<p class="mhm-event-row__date"><time datetime="' . esc_attr( wp_date( $all_day ? 'Y-m-d' : 'c', $start, $tz ) ) . '">'
		. '<span class="mhm-event-row__day">' . esc_html( wp_date( 'j', $start, $tz ) ) . '</span>'
		. '<span class="mhm-event-row__month">' . esc_html( wp_date( 'M', $start, $tz ) ) . '</span>'
		. '<span class="mhm-sr"> ' . esc_html( wp_date( 'Y, l', $start, $tz ) ) . '</span>'
		. '</time></p>';
}

/**
 * A button that shows a short explanation when pressed ("Toggletip" block).
 *
 * @param string $label Accessible name of the button, such as "About rulesets".
 * @param string $text  The explanation. Plain text.
 */
function mhm_toggletip( $label, $text ) {
	if ( '' === trim( (string) $text ) ) {
		return '';
	}
	wp_enqueue_script(
		'mhm-toggletip',
		get_theme_file_uri( 'assets/js/toggletip.js' ),
		array(),
		(string) filemtime( get_theme_file_path( 'assets/js/toggletip.js' ) ),
		true
	);
	// The button stays hidden until the script runs, and the text shows meanwhile.
	return '<div class="mhm-toggletip"><button type="button" class="mhm-toggletip__button" aria-label="' . esc_attr( $label ) . '" aria-expanded="false" hidden><span aria-hidden="true">i</span></button>'
		. '<div class="mhm-toggletip__bubble" role="status">' . esc_html( $text ) . '</div></div>';
}

function mhm_register_toggletip_block() {
	register_block_type(
		'mid-hudson-misfits/toggletip',
		array(
			'api_version'     => 3,
			'title'           => __( 'Toggletip', 'mid-hudson-misfits' ),
			'description'     => __( 'An info button that shows a short explanation when pressed.', 'mid-hudson-misfits' ),
			'category'        => 'theme',
			'icon'            => 'info-outline',
			'render_callback' => static function ( $attrs ) {
				return mhm_toggletip( $attrs['label'] ?? '', $attrs['text'] ?? '' );
			},
			'attributes'      => array(
				'label' => array(
					'type'    => 'string',
					'default' => 'More information',
				),
				'text'  => array(
					'type'    => 'string',
					'default' => 'Add your explanation here.',
				),
			),
			'supports'        => array(
				'autoRegister' => true,
				'html'         => false,
			),
		)
	);
}
add_action( 'init', 'mhm_register_toggletip_block' );

/** Register the tag as a block, so it can be placed on any page. */
function mhm_register_source_tag_block() {
	register_block_type(
		'mid-hudson-misfits/source-tag',
		array(
			'api_version'     => 3,
			'title'           => __( 'Source tag', 'mid-hudson-misfits' ),
			'description'     => __( 'A coloured tag naming a team or calendar. The text colour adjusts to stay readable.', 'mid-hudson-misfits' ),
			'category'        => 'theme',
			'icon'            => 'tag',
			'render_callback' => static function ( $attrs ) {
				return mhm_source_tag( $attrs['label'] ?? '', $attrs['color'] ?? '' );
			},
			'attributes'      => array(
				'label' => array(
					'type'    => 'string',
					'default' => 'Misfits',
				),
				'color' => array(
					'type'    => 'string',
					'default' => '#df0882',
				),
			),
			'supports'        => array(
				'autoRegister' => true,
				'html'         => false,
			),
		)
	);
}
add_action( 'init', 'mhm_register_source_tag_block' );
