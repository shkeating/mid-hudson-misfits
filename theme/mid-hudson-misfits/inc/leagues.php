<?php
/**
 * Roller derby leagues, ours and those near us: who they are, their links, junior
 * programs and association membership. Used by the "League directory" block,
 * which can be filtered by state, association and juniors.
 *
 * Logos are not kept in the repo, because they belong to the leagues. Upload one
 * to the Media Library and name it (its slug) "league-logo-" plus the league's
 * key below, such as league-logo-gotham. Until then the league's initials show.
 *
 * Membership was checked against wftda.org/leagues and iorda.org/leagues in
 * December 2026. IORDA (International Open Roller Derby Association) was the
 * Men's Roller Derby Association. WFTDA members play WFTDA rules and junior
 * programs play JRDA rules. A junior program is marked only where the league's own site
 * (or, for New Jersey, Gotham and the Horrors, a published page) names one, so
 * no mark does not mean a league has none.
 *
 * @package mid-hudson-misfits
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Name, town, website, social links, junior program, associations. */
function mhm_leagues() {
	return array(
		'albany-all-stars' => array( 'Albany All Stars', 'Albany, NY', 'https://albanyallstars.com/', array( 'Instagram' => 'https://www.instagram.com/albanyallstars/', 'Facebook' => 'https://www.facebook.com/AlbanyAllStars', 'TikTok' => 'https://www.tiktok.com/@albanyallstars', 'YouTube' => 'https://www.youtube.com/@AASRD' ), '', array( 'WFTDA' ) ),
		'central-new-york' => array( 'Central New York Roller Derby', 'Utica, NY', 'https://cnyrollerderby.com/', array( 'Instagram' => 'https://www.instagram.com/cnyrollerderby/', 'Facebook' => 'https://www.facebook.com/centralnewyorkrollerderby' ), '', array( 'WFTDA' ) ),
		'fire-storm' => array( 'Fire Storm Roller Derby', 'Goshen, NY', 'https://firestormrollerderby.com/', array( 'Instagram' => 'https://www.instagram.com/firestormrollerderby/', 'Facebook' => 'https://www.facebook.com/FireStormRollerDerby', 'TikTok' => 'https://www.tiktok.com/@firestormrollerderby' ), '', array() ),
		'gotham' => array( 'Gotham Roller Derby', 'New York, NY', 'https://www.gothamrollerderby.com/', array( 'Instagram' => 'https://www.instagram.com/gothamrollerderby/', 'Facebook' => 'https://www.facebook.com/gothamderby' ), 'Gotham Junior Roller Derby', array( 'WFTDA' ) ),
		'hellions-of-troy' => array( 'Hellions of Troy', 'Saratoga Springs, NY', 'https://www.gohellions.com/', array( 'Instagram' => 'https://www.instagram.com/hellionsoftroy/', 'Facebook' => 'https://www.facebook.com/HellionsofTroy' ), '', array( 'WFTDA' ) ),
		'hudson-valley-horrors' => array( 'Hudson Valley Horrors', 'Kingston and Hyde Park, NY', 'https://www.horrorsrollerderby.com/', array( 'Facebook' => 'https://www.facebook.com/HVHRD' ), 'Frightmares', array( 'WFTDA' ) ),
		'ithaca' => array( 'Ithaca Roller Derby', 'Ithaca, NY', 'https://www.ithacarollerderby.com/', array(), 'Ithaca League of Junior Rollers', array( 'WFTDA' ) ),
		'long-island-roller-rebels' => array( 'Long Island Roller Rebels', 'Massapequa, NY', 'https://longislandrollerrebels.org/', array( 'Instagram' => 'https://www.instagram.com/lirollerrebels/', 'Facebook' => 'https://www.facebook.com/LongIslandRollerRebels' ), '', array( 'WFTDA' ) ),
		'shock-exchange' => array( 'New York Shock Exchange', 'New York, NY', 'https://www.facebook.com/nyshockexchange/', array( 'Instagram' => 'https://www.instagram.com/nyshockexchange_rollerderby/' ), '', array() ),
		'mid-hudson-misfits' => array( 'Mid-Hudson Misfits', 'Accord, NY', 'https://midhudsonmisfits.com/', array( 'Instagram' => 'https://www.instagram.com/midhudsonmisfits/', 'Facebook' => 'https://www.facebook.com/midhudsonmisfits', 'YouTube' => 'https://www.youtube.com/@MidHudsonMisfits' ), 'Mid-Hudson Mischiefs', array() ),
		'parlor-city' => array( 'Parlor City Roller Derby', 'Binghamton, NY', 'https://parlorcityrollerderby.com/', array( 'Instagram' => 'https://www.instagram.com/parlorcityrollers/', 'Facebook' => 'https://www.facebook.com/parlorcityrollerderby' ), '', array() ),
		'connecticut' => array( 'Connecticut Roller Derby', 'Waterbury, CT', 'https://www.ctrollerderby.com/', array( 'Instagram' => 'https://www.instagram.com/ctrollerderby/', 'Facebook' => 'https://www.facebook.com/ctrollerderby', 'TikTok' => 'https://www.tiktok.com/@ctrollerderby' ), '', array( 'WFTDA' ) ),
		'hartford-area' => array( 'Hartford Area Roller Derby', 'Manchester, CT', 'https://www.hartfordarearollerderby.com/', array( 'Instagram' => 'https://www.instagram.com/hartfordarearollerderby/', 'Facebook' => 'https://www.facebook.com/HartfordAreaRollerDerby' ), '', array( 'WFTDA' ) ),
		'peoples-valley' => array( 'People’s Valley Roller Derby', 'Greenfield, MA', 'https://pioneervalleyrollerderby.com/', array( 'Facebook' => 'https://www.facebook.com/PioneerValleyRollerDerby' ), '', array() ),
		'western-mass' => array( 'Western Mass Roller Derby', 'Western Massachusetts', 'https://westernmarollerderby.com/', array( 'Instagram' => 'https://www.instagram.com/westernmassrollerderby/', 'Facebook' => 'https://www.facebook.com/westernmarollerderby', 'YouTube' => 'https://www.youtube.com/@WesternMassRollerDerby' ), '', array() ),
		'dirty-jersey' => array( 'Dirty Jersey Roller Derby', 'Hazlet, NJ', 'https://dirtyjerseyrollerderby.com/', array( 'Instagram' => 'https://www.instagram.com/dirtyjerseyrollerderby/', 'Facebook' => 'https://www.facebook.com/dirtyjerseyrollerderby', 'TikTok' => 'https://www.tiktok.com/@dirtyjerseyroller' ), '', array( 'WFTDA' ) ),
		'garden-state' => array( 'Garden State Roller Derby', 'North Arlington, NJ', 'https://www.gardenstaterollerderby.org/', array( 'Instagram' => 'https://www.instagram.com/gardenstateRD/', 'Facebook' => 'https://www.facebook.com/gardenstateRD', 'TikTok' => 'https://www.tiktok.com/@gardenstaterd' ), '', array( 'WFTDA' ) ),
		'jersey-shore' => array( 'Jersey Shore Roller Derby', 'Toms River, NJ', 'https://jerseyshorerollerderby.com/', array( 'Instagram' => 'https://www.instagram.com/jersey_shore_roller_derby/', 'Facebook' => 'https://www.facebook.com/jerseyshorerollergirls', 'TikTok' => 'https://www.tiktok.com/@jerseyshorerollerderby' ), '', array( 'WFTDA' ) ),
		'new-jersey' => array( 'New Jersey Roller Derby', 'Morristown, NJ', 'https://www.njderby.com/', array( 'Instagram' => 'https://www.instagram.com/newjerseyrollerderby/', 'Facebook' => 'https://www.facebook.com/NewJerseyRollerDerby' ), 'Juniors team', array( 'WFTDA' ) ),
		'penn-jersey' => array( 'Penn Jersey Roller Derby', 'Camden, NJ', 'https://pennjerseyrollerderby.com/', array(), '', array( 'WFTDA', 'IORDA' ) ),
		'black-diamond' => array( 'Black Diamond Rollers (Dolls of Destruction)', 'Elmira, NY and Troy, PA', 'https://wftda.org/leagues/black-diamond', array( 'Facebook' => 'https://www.facebook.com/dollsofdestruction' ), '', array( 'WFTDA' ) ),
		'bux-mont' => array( 'Bux-Mont Roller Derby', 'Hatfield, PA', 'https://buxmontrollerderby.com/', array( 'Instagram' => 'https://www.instagram.com/buxmontrollerderby/', 'Facebook' => 'https://www.facebook.com/BuxMontRollerDerby', 'TikTok' => 'https://www.tiktok.com/@buxmont.roller.derby' ), '', array( 'WFTDA' ) ),
		'lehigh-valley' => array( 'Lehigh Valley Roller Derby', 'Bethlehem, PA', 'https://www.lehighvalleyrollerderby.com/', array( 'Instagram' => 'https://www.instagram.com/lv_roller_derby/', 'Facebook' => 'https://www.facebook.com/LehighValleyRollerDerby' ), '', array( 'WFTDA' ) ),
		'philly' => array( 'Philly Roller Derby', 'Philadelphia, PA', 'https://phillyrollerderby.com/', array( 'Instagram' => 'https://www.instagram.com/phillyrollerderby/', 'Facebook' => 'https://www.facebook.com/phillyrollerderby' ), 'PRD Juniors', array( 'WFTDA' ) ),
		'wilkes-barre-scranton' => array( 'Wilkes-Barre Scranton Roller Derby', 'Wilkes-Barre, PA', 'https://wbsrollerderby.com/', array( 'Facebook' => 'https://www.facebook.com/rollerradicals' ), '', array( 'WFTDA' ) ),
	);
}

/** The logo uploaded for a league, or nothing. */
function mhm_league_logo_url( $key ) {
	static $found = array();
	if ( ! isset( $found[ $key ] ) ) {
		$ids           = get_posts(
			array(
				'post_type'   => 'attachment',
				'post_status' => 'inherit',
				'name'        => 'league-logo-' . $key,
				'numberposts' => 1,
				'fields'      => 'ids',
			)
		);
		$found[ $key ] = $ids ? (string) wp_get_attachment_image_url( $ids[0], 'medium' ) : '';
		// Our own badge is already the site icon.
		if ( '' === $found[ $key ] && 'mid-hudson-misfits' === $key ) {
			$found[ $key ] = (string) get_site_icon_url( 192 );
		}
	}
	return $found[ $key ];
}

/**
 * A league's logo, or its initials. The name is always written
 * beside it, so the picture is hidden from screen readers.
 */
function mhm_league_logo( $key, $name ) {
	$url = mhm_league_logo_url( $key );
	if ( $url ) {
		return '<img class="mhm-league-logo" src="' . esc_url( $url ) . '" alt="" loading="lazy">';
	}
	$initials = '';
	foreach ( array_slice( preg_split( '/[\s-]+/', preg_replace( '/\b(Roller|Derby|of)\b/', '', $name ), -1, PREG_SPLIT_NO_EMPTY ), 0, 3 ) as $word ) {
		$initials .= substr( $word, 0, 1 );
	}
	return '<span class="mhm-league-logo mhm-league-logo--initials" style="' . esc_attr( mhm_source_style( 'silver' ) ) . '" aria-hidden="true">' . esc_html( $initials ) . '</span>';
}

/** Junior program and association badges, or nothing. */
function mhm_league_badges( $juniors, array $associations ) {
	$badges = '';
	$names = array(
		'WFTDA' => 'Women’s Flat Track Derby Association',
		'IORDA' => 'International Open Roller Derby Association',
	);
	foreach ( $associations as $short ) {
		$badges .= '<li class="mhm-badge"><abbr title="' . esc_attr( $names[ $short ] ) . '">' . esc_html( $short ) . '</abbr> member</li>';
	}
	if ( '' !== $juniors ) {
		$badges .= '<li class="mhm-badge mhm-badge--juniors">' . esc_html( 'Juniors team' === $juniors ? 'Has a juniors team' : 'Juniors: ' . $juniors ) . ' (<abbr title="Junior Roller Derby Association">JRDA</abbr> rules)</li>';
	}
	return $badges ? '<ul class="mhm-badges">' . $badges . '</ul>' : '';
}

/** The state a league is listed under, from the first ", XX" in its town. */
function mhm_league_state( $town ) {
	$names = array(
		'NY' => 'New York',
		'CT' => 'Connecticut',
		'MA' => 'Massachusetts',
		'NJ' => 'New Jersey',
		'PA' => 'Pennsylvania',
	);
	if ( 'Western Massachusetts' === $town ) {
		return 'Massachusetts';
	}
	return preg_match( '/, ([A-Z]{2})\b/', $town, $found ) ? ( $names[ $found[1] ] ?? $found[1] ) : 'Elsewhere';
}

/** One set of filter checkboxes. Each option is a value, its label and how many leagues match. */
function mhm_league_filter( $name, $legend, array $options, $note = '' ) {
	$boxes = '';
	foreach ( $options as list( $value, $label, $count ) ) {
		$boxes .= '<label><input type="checkbox" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '"> <span>' . esc_html( $label ) . ' (' . (int) $count . ')</span></label>';
	}
	return '<fieldset class="mhm-calendar__filters"><legend>' . esc_html( $legend ) . '</legend>' . $boxes
		. ( $note ? '<p class="mhm-calendar__note">' . esc_html( $note ) . '</p>' : '' ) . '</fieldset>';
}

/** Every league, by state, with its logo, links and badges, and filters beside them. */
function mhm_render_league_directory() {
	$states = array_fill_keys( array( 'New York', 'Connecticut', 'Massachusetts', 'New Jersey', 'Pennsylvania' ), array() );
	foreach ( mhm_leagues() as $key => $league ) {
		$states[ mhm_league_state( $league[1] ) ][ $key ] = $league;
	}
	$states = array_filter( $states );

	$html          = '';
	$state_options = array();
	$total         = 0;
	$members       = array(
		'wftda' => 0,
		'iorda' => 0,
		'none'  => 0,
	);
	$with_juniors  = 0;
	foreach ( $states as $state => $leagues ) {
		uasort(
			$leagues,
			static function ( $a, $b ) {
				return strcasecmp( $a[0], $b[0] );
			}
		);
		$state_options[] = array( $state, $state, count( $leagues ) );
		$html           .= '<section class="mhm-league-state"><h3>' . esc_html( $state ) . '</h3><ul class="mhm-leagues">';
		foreach ( $leagues as $key => list( $name, $town, $website, $social, $juniors, $associations ) ) {
			++$total;
			$listed        = $associations ? array_map( 'strtolower', $associations ) : array( 'none' );
			foreach ( $listed as $short ) {
				++$members[ $short ];
			}
			$with_juniors += '' !== $juniors ? 1 : 0;
			$links         = '';
			foreach ( $social as $site => $url ) {
				$links .= '<li><a href="' . esc_url( $url ) . '">' . esc_html( $site ) . '<span class="mhm-sr">: ' . esc_html( $name ) . '</span></a></li>';
			}
			$html .= '<li class="mhm-league" data-state="' . esc_attr( $state ) . '" data-association="' . esc_attr( implode( ' ', $listed ) ) . '" data-juniors="' . ( '' !== $juniors ? 'yes' : 'no' ) . '">'
				. mhm_league_logo( $key, $name )
				. '<h4><a href="' . esc_url( $website ) . '">' . esc_html( $name ) . '</a></h4>'
				. '<p>' . esc_html( $town ) . '</p>'
				. mhm_league_badges( $juniors, $associations )
				. ( $links ? '<ul class="mhm-league__social">' . $links . '</ul>' : '' )
				. '</li>';
		}
		$html .= '</ul></section>';
	}

	wp_enqueue_script(
		'mhm-leagues',
		get_theme_file_uri( 'assets/js/leagues.js' ),
		array(),
		(string) filemtime( get_theme_file_path( 'assets/js/leagues.js' ) ),
		true
	);
	wp_enqueue_style( 'wp-block-button' );

	$id      = wp_unique_id( 'mhm-league-filters-' );
	$filters = mhm_league_filter( 'state', __( 'State', 'mid-hudson-misfits' ), $state_options )
		. mhm_league_filter(
			'association',
			__( 'Association', 'mid-hudson-misfits' ),
			array(
				array( 'wftda', __( 'WFTDA member', 'mid-hudson-misfits' ), $members['wftda'] ),
				array( 'iorda', __( 'IORDA member', 'mid-hudson-misfits' ), $members['iorda'] ),
				array( 'none', __( 'Not a listed member', 'mid-hudson-misfits' ), $members['none'] ),
			),
			__( 'WFTDA (Women’s Flat Track Derby Association) members play by WFTDA rules. IORDA is the International Open Roller Derby Association.', 'mid-hudson-misfits' )
		)
		. mhm_league_filter(
			'juniors',
			__( 'Juniors (JRDA rules)', 'mid-hudson-misfits' ),
			array( array( 'yes', __( 'Has a juniors program', 'mid-hudson-misfits' ), $with_juniors ) ),
			__( 'Only programs we could confirm. Ask a league if you don’t see one.', 'mid-hudson-misfits' )
		);

	// The sidebar is hidden until the script runs, so there are never checkboxes that do nothing.
	return '<div class="mhm-calendar-wrap mhm-league-directory"><div class="mhm-calendar-layout">'
		. '<aside class="mhm-calendar-sidebar" aria-labelledby="' . esc_attr( $id ) . '" hidden><details open>'
		. '<summary id="' . esc_attr( $id ) . '">' . esc_html__( 'Filter leagues', 'mid-hudson-misfits' ) . '</summary>'
		. '<form>' . $filters
		. '<div class="wp-block-button mhm-league-clear"><button type="reset" class="wp-block-button__link wp-element-button">' . esc_html__( 'Clear filters', 'mid-hudson-misfits' ) . '</button></div>'
		. '</form></details></aside>'
		. '<div class="mhm-calendar-main"><p class="mhm-league-count" role="status">' . (int) $total . ' leagues</p>'
		. $html
		. '<p class="mhm-league-none" hidden>' . esc_html__( 'No leagues match these filters. Try clearing one.', 'mid-hudson-misfits' ) . '</p>'
		. '</div></div></div>';
}

function mhm_register_league_directory_block() {
	register_block_type(
		'mid-hudson-misfits/league-directory',
		array(
			'api_version'     => 3,
			'title'           => __( 'League directory', 'mid-hudson-misfits' ),
			'description'     => __( 'Nearby roller derby leagues with logos and links, filtered by state, association and juniors.', 'mid-hudson-misfits' ),
			'category'        => 'theme',
			'icon'            => 'groups',
			'render_callback' => 'mhm_render_league_directory',
			'supports'        => array(
				'autoRegister' => true,
				'html'         => false,
			),
		)
	);
}
add_action( 'init', 'mhm_register_league_directory_block' );
