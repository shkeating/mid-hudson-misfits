<?php
/**
 * Roller derby leagues, ours and those near us: who they are, their links and junior
 * programs. Used by the "League directory" block, which can be filtered by state
 * and ruleset.
 *
 * Logos are not kept in the repo, because they belong to the leagues. Upload one
 * to the Media Library and name it (its slug) "league-logo-" plus the league's
 * key below, such as league-logo-gotham. Until then the league's initials show.
 *
 * Leagues are listed under WFTDA rules unless marked otherwise (IORDA, formerly the Men's Roller Derby
 * Association, plays them too). Junior programs play JRDA rules. A junior program is
 * marked only where the league's own site (or, for New Jersey, Gotham and the Horrors,
 * a published page) names one, so no mark does not mean a league has none.
 *
 * @package mid-hudson-misfits
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Name, town, website, social links, junior program, and ruleset if not WFTDA
 * ('jrda' for a league that is juniors only). */
function mhm_leagues() {
	return array(
		'albany-all-stars' => array( 'Albany All Stars', 'Albany, NY', 'https://albanyallstars.com/', array( 'Instagram' => 'https://www.instagram.com/albanyallstars/', 'Facebook' => 'https://www.facebook.com/AlbanyAllStars', 'TikTok' => 'https://www.tiktok.com/@albanyallstars', 'YouTube' => 'https://www.youtube.com/@AASRD' ), '' ),
		'central-new-york' => array( 'Central New York Roller Derby', 'Utica, NY', 'https://cnyrollerderby.com/', array( 'Instagram' => 'https://www.instagram.com/cnyrollerderby/', 'Facebook' => 'https://www.facebook.com/centralnewyorkrollerderby' ), '' ),
		'mohawk-valley' => array( 'Mohawk Valley Roller Derby', 'Utica, NY', 'https://www.facebook.com/MVRDNY', array( 'Instagram' => 'https://www.instagram.com/mvrd_ny/', 'Facebook' => 'https://www.facebook.com/MVRDNY' ), '', 'iorda' ),
		'fire-storm' => array( 'Firestorm Roller Derby', 'Goshen, NY', 'https://firestormrollerderby.com/', array( 'Instagram' => 'https://www.instagram.com/firestormrollerderby/', 'Facebook' => 'https://www.facebook.com/FireStormRollerDerby', 'TikTok' => 'https://www.tiktok.com/@firestormrollerderby' ), '', 'usars' ),
		'gotham' => array( 'Gotham Roller Derby', 'New York, NY', 'https://www.gothamrollerderby.com/', array( 'Instagram' => 'https://www.instagram.com/gothamrollerderby/', 'Facebook' => 'https://www.facebook.com/gothamderby' ), 'Gotham Junior Roller Derby' ),
		'hellions-of-troy' => array( 'Hellions of Troy', 'Saratoga Springs, NY', 'https://www.gohellions.com/', array( 'Instagram' => 'https://www.instagram.com/hellionsoftroy/', 'Facebook' => 'https://www.facebook.com/HellionsofTroy' ), '' ),
		'hill-city' => array( 'Hill City Rollers', 'Oneonta, NY', 'https://hillcityrollers.org/', array( 'Instagram' => 'https://www.instagram.com/hillcityrollers/', 'Facebook' => 'https://www.facebook.com/hillcityrollers', 'TikTok' => 'https://www.tiktok.com/@hillcityrollers', 'YouTube' => 'https://www.youtube.com/@hillcityrollers' ), '' ),
		'hudson-valley-horrors' => array( 'Hudson Valley Horrors', 'Hyde Park, NY', 'https://www.horrorsrollerderby.com/', array( 'Facebook' => 'https://www.facebook.com/HVHRD' ), 'Frightmares Junior Roller Derby' ),
		'ithaca' => array( 'Ithaca Roller Derby', 'Ithaca, NY', 'https://www.ithacarollerderby.com/', array(), 'Ithaca League of Junior Rollers' ),
		'long-island-roller-rebels' => array( 'Long Island Roller Rebels', 'Massapequa, NY', 'https://longislandrollerrebels.org/', array( 'Instagram' => 'https://www.instagram.com/lirollerrebels/', 'Facebook' => 'https://www.facebook.com/LongIslandRollerRebels' ), '' ),
		'deathandderby' => array( 'Ladies’ Death and Derby Society', 'Oneida, NY', 'https://deathandderby.com/', array( 'Facebook' => 'https://www.facebook.com/deathandderby' ), '' ),
		'salt-city' => array( 'Salt City Roller Derby', 'Syracuse, NY', 'https://saltcityrollerderby.com/', array( 'Instagram' => 'https://www.instagram.com/saltcityrd/' ), '' ),
		'strong-island' => array( 'Strong Island Derby Revolution', 'St. James, NY', 'https://www.thederbyrevolution.com/', array(), '' ),
		'upskate' => array( 'Upskate NY Junior Roller Derby', 'Rome, NY', 'https://upskatenyjrd.org/', array( 'Instagram' => 'https://www.instagram.com/upskatenyjrd/', 'Facebook' => 'https://www.facebook.com/profile.php?id=61550829853335', 'TikTok' => 'https://www.tiktok.com/@teamupskateny' ), '', 'jrda' ),
		'mid-hudson-misfits' => array( 'Mid-Hudson Misfits', 'Accord, NY', 'https://midhudsonmisfits.com/', array( 'Instagram' => 'https://www.instagram.com/midhudsonmisfits/', 'Facebook' => 'https://www.facebook.com/midhudsonmisfits', 'YouTube' => 'https://www.youtube.com/@MidHudsonMisfits' ), 'Mid-Hudson Mischiefs' ),
		'parlor-city' => array( 'Parlor City Roller Derby', 'Binghamton, NY', 'https://parlorcityrollerderby.com/', array( 'Instagram' => 'https://www.instagram.com/parlorcityrollers/', 'Facebook' => 'https://www.facebook.com/parlorcityrollerderby' ), '' ),
		'connecticut' => array( 'Connecticut Roller Derby', 'Waterbury, CT', 'https://www.ctrollerderby.com/', array( 'Instagram' => 'https://www.instagram.com/ctrollerderby/', 'Facebook' => 'https://www.facebook.com/ctrollerderby', 'TikTok' => 'https://www.tiktok.com/@ctrollerderby' ), '' ),
		'hartford-area' => array( 'Hartford Area Roller Derby', 'Manchester, CT', 'https://www.hartfordarearollerderby.com/', array( 'Instagram' => 'https://www.instagram.com/hartfordarearollerderby/', 'Facebook' => 'https://www.facebook.com/HartfordAreaRollerDerby' ), '' ),
		'shoreline' => array( 'Shoreline Roller Derby', 'Groton, CT', 'https://www.shorelinerollerderbyct.com/', array( 'Instagram' => 'https://www.instagram.com/shorelinerollerderby/' ), '' ),
		'peoples-valley' => array( 'People’s Valley Roller Derby', 'Greenfield, MA', 'https://pioneervalleyrollerderby.com/', array( 'Facebook' => 'https://www.facebook.com/PioneerValleyRollerDerby' ), '' ),
		'western-mass' => array( 'Western Mass Roller Derby', 'Western Massachusetts', 'https://westernmarollerderby.com/', array( 'Instagram' => 'https://www.instagram.com/westernmassrollerderby/', 'Facebook' => 'https://www.facebook.com/westernmarollerderby', 'YouTube' => 'https://www.youtube.com/@WesternMassRollerDerby' ), '' ),
		'dirty-jersey' => array( 'Dirty Jersey Roller Derby', 'Hazlet, NJ', 'https://dirtyjerseyrollerderby.com/', array( 'Instagram' => 'https://www.instagram.com/dirtyjerseyrollerderby/', 'Facebook' => 'https://www.facebook.com/dirtyjerseyrollerderby', 'TikTok' => 'https://www.tiktok.com/@dirtyjerseyroller' ), '' ),
		'east-coast-gladiators' => array( 'East Coast Gladiators Roller Derby', 'Franklinville, NJ', 'https://ecgladiatorsrd.wixsite.com/ecgrd', array( 'Instagram' => 'https://www.instagram.com/eastcoast_gladiators/', 'Facebook' => 'https://www.facebook.com/people/East-Coast-Gladiators/61561990378395/' ), '', 'usars' ),
		'central-jersey' => array( 'Central Jersey Roller Vixens', 'Jackson, NJ', 'https://centraljerseyrollervixens.com/', array( 'Facebook' => 'https://www.facebook.com/cjrvrollerderby' ), '' ),
		'jersey-junior' => array( 'Jersey Junior Roller Derby', 'Jackson, NJ', 'https://sites.google.com/view/jerseyjrrollerderby', array(), '', 'jrda' ),
		'garden-state' => array( 'Garden State Roller Derby', 'North Arlington, NJ', 'https://www.gardenstaterollerderby.org/', array( 'Instagram' => 'https://www.instagram.com/gardenstateRD/', 'Facebook' => 'https://www.facebook.com/gardenstateRD', 'TikTok' => 'https://www.tiktok.com/@gardenstaterd' ), '' ),
		'jersey-shore' => array( 'Jersey Shore Roller Derby', 'Toms River, NJ', 'https://jerseyshorerollerderby.com/', array( 'Instagram' => 'https://www.instagram.com/jersey_shore_roller_derby/', 'Facebook' => 'https://www.facebook.com/jerseyshorerollergirls', 'TikTok' => 'https://www.tiktok.com/@jerseyshorerollerderby' ), '' ),
		'new-jersey' => array( 'New Jersey Roller Derby', 'Morristown, NJ', 'https://www.njderby.com/', array( 'Instagram' => 'https://www.instagram.com/newjerseyrollerderby/', 'Facebook' => 'https://www.facebook.com/NewJerseyRollerDerby' ), 'NJRD Small Stars' ),
		'penn-jersey' => array( 'Penn Jersey Roller Derby', 'Camden, NJ', 'https://pennjerseyrollerderby.com/', array(), '', 'iorda' ),
		'black-diamond' => array( 'Black Diamond Rollers (Dolls of Destruction)', 'Elmira, NY and Troy, PA', 'https://wftda.org/leagues/black-diamond', array( 'Facebook' => 'https://www.facebook.com/dollsofdestruction' ), '' ),
		'brandywine' => array( 'Brandywine Roller Derby', 'Pottstown, PA', 'https://brandywinerollerderby.com/', array( 'Instagram' => 'https://www.instagram.com/brandywinerollerderby/', 'Facebook' => 'https://www.facebook.com/brandywinerollerderby' ), '' ),
		'bux-mont' => array( 'Bux-Mont Roller Derby', 'Hatfield, PA', 'https://buxmontrollerderby.com/', array( 'Instagram' => 'https://www.instagram.com/buxmontrollerderby/', 'Facebook' => 'https://www.facebook.com/BuxMontRollerDerby', 'TikTok' => 'https://www.tiktok.com/@buxmont.roller.derby' ), '' ),
		'lehigh-valley' => array( 'Lehigh Valley Roller Derby', 'Bethlehem, PA', 'https://www.lehighvalleyrollerderby.com/', array( 'Instagram' => 'https://www.instagram.com/lv_roller_derby/', 'Facebook' => 'https://www.facebook.com/LehighValleyRollerDerby' ), '' ),
		'philly' => array( 'Philly Roller Derby', 'Philadelphia, PA', 'https://phillyrollerderby.com/', array( 'Instagram' => 'https://www.instagram.com/phillyrollerderby/', 'Facebook' => 'https://www.facebook.com/phillyrollerderby' ), 'Philly Roller Derby Juniors' ),
		'rockstar' => array( 'Rockstar Roller Derby', 'Pottstown, PA', 'https://rockstarrollerderby.com/', array( 'Instagram' => 'https://www.instagram.com/rockstarrollerderby/', 'Facebook' => 'https://www.facebook.com/rockstarrollerderby/' ), '' ),
		'wilkes-barre-scranton' => array( 'Wilkes-Barre Scranton Roller Derby', 'Wilkes-Barre, PA', 'https://wbsrollerderby.com/', array( 'Facebook' => 'https://www.facebook.com/rollerradicals' ), 'Anthracite Angels' ),
	);
}

/** A junior team's own page, where we know it. Otherwise its card links to the league's site. */
function mhm_junior_pages() {
	return array(
		'gotham'                => 'https://www.gothamrollerderby.com/junior-derby',
		'hudson-valley-horrors' => 'https://horrorsrollerderby.com/join-roller-derby/junior-league',
		'wilkes-barre-scranton' => 'https://www.facebook.com/p/Anthracite-Angels-61578032297297/',
	);
}

/**
 * Teams not on the member list of a governing body, by card key (a junior team's key
 * ends in "-juniors"). Checked against the WFTDA, IORDA and JRDA lists in December 2026.
 * Remove a key here when a team joins one.
 */
function mhm_independent_teams() {
	return array(
		'black-diamond',
		'central-jersey',
		'central-new-york',
		'deathandderby',
		'gotham-juniors',
		'hill-city',
		'jersey-junior',
		'mid-hudson-misfits',
		'mid-hudson-misfits-juniors',
		'new-jersey',
		'new-jersey-juniors',
		'parlor-city',
		'peoples-valley',
		'rockstar',
		'shoreline',
		'strong-island',
		'western-mass',
	);
}

/**
 * Every card in the directory: each league, plus its junior team as an entry of its own.
 * A junior team's key is its league's key plus "-juniors".
 */
function mhm_directory_teams() {
	$teams = array();
	foreach ( mhm_leagues() as $key => $league ) {
		list( $name, $town, $website, $social, $juniors ) = $league;
		$teams[ $key ] = array(
			'name'    => $name,
			'town'    => $town,
			'website' => $website,
			'social'  => $social,
			'rules'   => $league[5] ?? 'wftda',
			'logo'    => $key,
		);
		if ( '' === $juniors ) {
			continue;
		}
		$teams[ $key . '-juniors' ] = array(
			'name'    => $juniors,
			'town'    => $town,
			'website' => mhm_junior_pages()[ $key ] ?? $website,
			'social'  => array(),
			'rules'   => 'jrda',
			// Its own logo if one has been uploaded, or else the league's.
			'logo'    => mhm_league_logo_url( $key . '-juniors' ) ? $key . '-juniors' : $key,
			'parent'  => array( $name, $website ),
		);
	}
	return $teams;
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

/** One set of filter checkboxes. Each option is a value, its label, how many leagues match and, optionally, a toggletip. */
function mhm_league_filter( $name, $legend, array $options ) {
	$boxes = '';
	foreach ( $options as $option ) {
		list( $value, $label, $count ) = $option;
		// The toggletip sits outside the label, so pressing it never ticks the box.
		$boxes .= '<div class="mhm-filter-option"><label><input type="checkbox" name="' . esc_attr( $name ) . '" value="' . esc_attr( $value ) . '"> <span>' . esc_html( $label ) . ' (' . (int) $count . ')</span></label>'
			. ( $option[3] ?? '' ) . '</div>';
	}
	// The summary opens and closes the set; the hidden legend still names the group of checkboxes.
	return '<details class="mhm-filter-group" open><summary>' . esc_html( $legend ) . '</summary>'
		. '<fieldset class="mhm-calendar__filters"><legend class="mhm-sr">' . esc_html( $legend ) . '</legend>' . $boxes . '</fieldset></details>';
}

/** A ruleset or "Independent" badge: the theme's colour tag, with a fixed colour for each. */
function mhm_league_badge( $kind ) {
	$badges = array(
		'wftda'       => array( 'WFTDA', '#ffc4dd' ),
		'iorda'       => array( 'IORDA', '#aecbfa' ),
		'usars'       => array( 'USARS', '#c8102e' ),
		'jrda'        => array( 'Juniors', 'gold' ),
		'independent' => array( 'Independent', 'mediumpurple' ),
	);
	if ( ! isset( $badges[ $kind ] ) ) {
		return '';
	}
	list( $label, $color ) = $badges[ $kind ];
	return '<span class="mhm-source-tag" style="' . esc_attr( mhm_source_style( $color ) ) . '">' . esc_html( $label ) . '</span>';
}

/** Every league and junior team, by state, with logo and links, and filters beside them. */
function mhm_render_league_directory() {
	$states = array_fill_keys( array( 'New York', 'Connecticut', 'Massachusetts', 'New Jersey', 'Pennsylvania' ), array() );
	foreach ( mhm_directory_teams() as $key => $team ) {
		$states[ mhm_league_state( $team['town'] ) ][ $key ] = $team;
	}
	$states = array_filter( $states );

	$html          = '';
	$state_options = array();
	$total         = 0;
	$rule_counts   = array(
		'wftda' => 0,
		'iorda' => 0,
		'usars' => 0,
		'jrda'  => 0,
	);
	foreach ( $states as $state => $teams ) {
		uasort(
			$teams,
			static function ( $a, $b ) {
				return strcasecmp( $a['name'], $b['name'] );
			}
		);
		$state_options[] = array( $state, $state, count( $teams ) );
		$html           .= '<section class="mhm-league-state"><h2>' . esc_html( $state ) . '</h2><ul class="mhm-leagues">';
		foreach ( $teams as $key => $team ) {
			++$total;
			++$rule_counts[ $team['rules'] ];
			$rulesets = $team['rules'];
			// IORDA leagues play by the WFTDA rules, so they match both boxes.
			if ( 'iorda' === $rulesets ) {
				++$rule_counts['wftda'];
				$rulesets = 'wftda iorda';
			}
			// The ruleset the team plays, then whether a governing body lists it.
			$badge = mhm_league_badge( $team['rules'] );
			if ( in_array( $key, mhm_independent_teams(), true ) ) {
				$badge .= mhm_league_badge( 'independent' );
			}
			$links = '';
			foreach ( $team['social'] as $site => $url ) {
				$links .= '<li><a href="' . esc_url( $url ) . '">' . esc_html( $site ) . '<span class="mhm-sr">: ' . esc_html( $team['name'] ) . '</span></a></li>';
			}
			$html .= '<li class="mhm-league" data-state="' . esc_attr( $state ) . '" data-ruleset="' . esc_attr( $rulesets ) . '">'
				. mhm_league_logo( $team['logo'], $team['name'] )
				. '<h3><a href="' . esc_url( $team['website'] ) . '">' . esc_html( $team['name'] ) . '</a></h3>'
				. '<p>' . esc_html( $team['town'] ) . '</p>'
				. ( isset( $team['parent'] ) ? '<p class="mhm-league__affiliation">Affiliated with ' . esc_html( $team['parent'][0] ) . '</p>' : '' )
				. ( $badge ? '<p class="mhm-badges">' . $badge . '</p>' : '' )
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
			'ruleset',
			__( 'Ruleset', 'mid-hudson-misfits' ),
			array(
				array( 'wftda', __( 'WFTDA', 'mid-hudson-misfits' ), $rule_counts['wftda'] ),
				array(
					'iorda',
					__( 'IORDA', 'mid-hudson-misfits' ),
					$rule_counts['iorda'],
					mhm_toggletip(
						__( 'About IORDA', 'mid-hudson-misfits' ),
						__( 'Formerly MRDA. Open gender, plays WFTDA rules, so the WFTDA filter includes these teams.', 'mid-hudson-misfits' )
					),
				),
				array( 'usars', __( 'USARS', 'mid-hudson-misfits' ), $rule_counts['usars'] ),
				array(
					'jrda',
					__( 'JRDA', 'mid-hudson-misfits' ),
					$rule_counts['jrda'],
					mhm_toggletip(
						__( 'About JRDA', 'mid-hudson-misfits' ),
						__( 'Juniors play JRDA rules. Only junior programs we could confirm are listed, so ask a league if you don’t see one.', 'mid-hudson-misfits' )
					),
				),
			)
		);

	// The sidebar is hidden until the script runs, so there are never checkboxes that do nothing.
	return '<div class="mhm-calendar-wrap mhm-league-directory"><div class="mhm-calendar-layout">'
		. '<aside class="mhm-calendar-sidebar" aria-labelledby="' . esc_attr( $id ) . '" hidden>'
		. '<h2 class="mhm-league-filters__title" id="' . esc_attr( $id ) . '">' . esc_html__( 'Filter leagues', 'mid-hudson-misfits' ) . '</h2>'
		. '<form>' . $filters
		. '<div class="mhm-league-actions">'
		. '<div class="wp-block-button"><button type="submit" class="wp-block-button__link wp-element-button">' . esc_html__( 'Apply filters', 'mid-hudson-misfits' ) . '</button></div>'
		. '<div class="wp-block-button mhm-league-clear"><button type="reset" class="wp-block-button__link wp-element-button">' . esc_html__( 'Clear filters', 'mid-hudson-misfits' ) . '</button></div>'
		. '</div></form></aside>'
		. '<div class="mhm-calendar-main"><p class="mhm-league-count" role="status">' . (int) $total . ' teams</p>'
		. $html
		. '<p class="mhm-league-none" hidden>' . esc_html__( 'No teams match these filters. Try clearing one.', 'mid-hudson-misfits' ) . '</p>'
		. '<div class="mhm-league-footnote">'
		. '<p>' . esc_html__( 'This list is a community resource, last updated December 2026.', 'mid-hudson-misfits' ) . '</p>'
		. '<p>' . esc_html__( 'We used team websites, social profiles and sanctioning bodies’ websites to tell which teams are sanctioned or affiliated and which are independent. Independent means we did not find the team listed by a governing body (WFTDA, IORDA, USARS or JRDA). Being independent doesn’t mean playing without rules. Independent teams, like us, typically follow the WFTDA/IORDA ruleset and even rely on the same officials. Some also play more than one ruleset, to create more opportunities for their skaters to play derby.', 'mid-hudson-misfits' ) . '</p>'
		. '<p>' . esc_html__( 'Spot a mistake, or know a team within about 3 hours of our rink in Accord, NY? The page is maintained by', 'mid-hudson-misfits' )
		. ' <a href="https://www.instagram.com/shkatin/">@shkatin</a> ' . esc_html__( 'on Instagram. Send a DM.', 'mid-hudson-misfits' ) . '</p></div>'
		. '</div></div></div>';
}

function mhm_register_league_directory_block() {
	register_block_type(
		'mid-hudson-misfits/league-directory',
		array(
			'api_version'     => 3,
			'title'           => __( 'League directory', 'mid-hudson-misfits' ),
			'description'     => __( 'Nearby roller derby leagues with logos and links, filtered by state and ruleset.', 'mid-hudson-misfits' ),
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
