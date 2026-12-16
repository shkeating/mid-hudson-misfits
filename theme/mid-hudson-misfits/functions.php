<?php
/**
 * Mid-Hudson Misfits block theme setup.
 *
 * Kept small on purpose: layout CSS for the home page compositions, a font
 * preload, and AI-training opt-out signals (see ADR-0001 in the repo wiki).
 *
 * @package mid-hudson-misfits
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_theme_file_path( 'inc/home-events.php' );
require_once get_theme_file_path( 'inc/events-list.php' );
require_once get_theme_file_path( 'inc/components.php' );
require_once get_theme_file_path( 'inc/calendar.php' );
require_once get_theme_file_path( 'inc/leagues.php' );

/**
 * Load the layout stylesheet on the front end and in the editor.
 */
function mhm_enqueue_assets() {
	wp_enqueue_style(
		'mhm-layout',
		get_theme_file_uri( 'assets/css/layout.css' ),
		array(),
		// Use the file's modified time so a new deploy busts server and browser caches.
		(string) filemtime( get_theme_file_path( 'assets/css/layout.css' ) )
	);
}
add_action( 'wp_enqueue_scripts', 'mhm_enqueue_assets' );
add_action( 'enqueue_block_editor_assets', 'mhm_enqueue_assets' );

/**
 * Comic strips and home page styling. Loads after the layout stylesheet, which it builds on.
 */
function mhm_enqueue_comic() {
	wp_enqueue_style(
		'mhm-comic',
		get_theme_file_uri( 'assets/css/comic.css' ),
		array( 'mhm-layout' ),
		(string) filemtime( get_theme_file_path( 'assets/css/comic.css' ) )
	);
}
add_action( 'wp_enqueue_scripts', 'mhm_enqueue_comic' );
add_action( 'enqueue_block_editor_assets', 'mhm_enqueue_comic' );

/**
 * Component styles, on the front end and inside the editor canvas.
 */
function mhm_enqueue_components() {
	wp_enqueue_style(
		'mhm-components',
		get_theme_file_uri( 'assets/css/components.css' ),
		array(),
		(string) filemtime( get_theme_file_path( 'assets/css/components.css' ) )
	);
}
add_action( 'wp_enqueue_scripts', 'mhm_enqueue_components' );

/**
 * Icon and new-tab behaviour for links that leave the site. Front end only.
 */
function mhm_enqueue_external_links() {
	wp_enqueue_script(
		'mhm-external-links',
		get_theme_file_uri( 'assets/js/external-links.js' ),
		array(),
		(string) filemtime( get_theme_file_path( 'assets/js/external-links.js' ) ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'mhm_enqueue_external_links' );

function mhm_editor_styles() {
	add_editor_style( 'assets/css/components.css' );
}
add_action( 'after_setup_theme', 'mhm_editor_styles' );

/**
 * Preload the two self-hosted fonts used above the fold.
 */
function mhm_preload_fonts() {
	$fonts = array(
		'assets/fonts/houndcats-pb.woff'                => 'font/woff',
		'assets/fonts/dm-sans-latin-opsz-normal.woff2' => 'font/woff2',
	);
	foreach ( $fonts as $path => $type ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="%s" crossorigin>' . "\n",
			esc_url( get_theme_file_uri( $path ) ),
			esc_attr( $type )
		);
	}
}
add_action( 'wp_head', 'mhm_preload_fonts', 1 );

/**
 * Ask crawlers not to use pages or images for AI training. These are
 * requests, not enforcement; the Cloudflare rules do the enforcing.
 *
 * @param array $robots Robots directives.
 * @return array
 */
function mhm_ai_optout_meta( $robots ) {
	$robots['noai']      = true;
	$robots['noimageai'] = true;
	return $robots;
}
add_filter( 'wp_robots', 'mhm_ai_optout_meta' );

/**
 * Same signal as an HTTP header, which also covers image requests.
 *
 * @param array $headers Response headers.
 * @return array
 */
function mhm_ai_optout_header( $headers ) {
	$headers['X-Robots-Tag'] = 'noai, noimageai';
	return $headers;
}
add_filter( 'wp_headers', 'mhm_ai_optout_header' );

/**
 * Address of a published page, or an empty string while it is missing or a draft.
 *
 * @param string $slug Page slug.
 * @return string
 */
function mhm_page_url( $slug ) {
	// Matches the slug wherever the page sits, so moving it under a parent keeps the link.
	$pages = get_posts(
		array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'post_name__in'  => array( $slug ),
			'posts_per_page' => 1,
		)
	);
	return $pages ? get_permalink( $pages[0] ) : '';
}

/**
 * Site menu as navigation block markup. A page appears once it is published,
 * so the menu never links to a missing or unfinished page.
 *
 * @return string
 */
function mhm_menu_blocks() {
	$menu = array(
		array(
			'About',
			'about-us',
			array(
				'about-us'           => 'About Mid-Hudson Misfits',
				'in-the-news'        => 'News articles',
				'art-of-the-misfits' => 'Art of the Misfits',
			),
		),
		array(
			'Our teams',
			'skaters',
			array(
				'mid-hudson-mischiefs'       => 'Mid-Hudson Mischiefs',
				'skaters'                    => 'Mid-Hudson Misfits',
				'skaters-of-previous-seasons' => 'Hall of Misfits',
				'the-backbone'               => 'The Backbone',
			),
		),
		array(
			'Get in the pack',
			'get-involved',
			array(
				'join-us'         => 'Adult skaters',
				'youth-skaters'   => 'Youth skaters',
				'refnsovolunteer' => 'Referees & NSOs',
			),
		),
		array(
			'Member Resources',
			'member-resources',
			array(
				'member-resources' => 'Member Resources',
				'new'              => 'New Adults',
			),
		),
		array( 'Contact us', 'contact-us', array() ),
		array( 'Events & tickets', 'home-games-2026', array() ),
	);

	$link = static function ( $label, $url ) {
		return '<!-- wp:navigation-link ' . wp_json_encode(
			array(
				'label' => $label,
				'url'   => $url,
				'kind'  => 'custom',
			),
			JSON_HEX_TAG | JSON_HEX_AMP
		) . ' /-->';
	};

	$out = '';
	foreach ( $menu as list( $label, $slug, $children ) ) {
		$items = '';
		foreach ( $children as $child_slug => $child_label ) {
			$url    = mhm_page_url( $child_slug );
			$items .= $url ? $link( $child_label, $url ) : '';
		}
		$url = mhm_page_url( $slug );
		if ( $items ) {
			$attrs = wp_json_encode(
				array(
					'label' => $label,
					'url'   => $url ? $url : '#',
					'kind'  => 'custom',
				),
				JSON_HEX_TAG | JSON_HEX_AMP
			);
			$out  .= '<!-- wp:navigation-submenu ' . $attrs . ' -->' . $items . '<!-- /wp:navigation-submenu -->';
		} elseif ( $url ) {
			$out .= $link( $label, $url );
		}
	}
	return $out;
}

/**
 * Pattern categories for the home page sections and shared components.
 */
function mhm_register_pattern_category() {
	register_block_pattern_category(
		'mhm-home',
		array( 'label' => __( 'Misfits home page', 'mid-hudson-misfits' ) )
	);
	register_block_pattern_category(
		'mhm-components',
		array( 'label' => __( 'Misfits components', 'mid-hudson-misfits' ) )
	);
}
add_action( 'init', 'mhm_register_pattern_category' );

/**
 * The header is pink, so it gets the wordmark with the black star. Done at render
 * time so it also applies to a header that has been saved in the Site Editor.
 *
 * @param string $html  Rendered template part.
 * @param array  $block Parsed block.
 * @return string
 */
function mhm_header_wordmark( $html, $block ) {
	if ( 'header' !== ( $block['attrs']['slug'] ?? '' ) ) {
		return $html;
	}
	return str_replace( 'assets/images/wordmark.webp', 'assets/images/wordmark-on-pink.webp', $html );
}
add_filter( 'render_block_core/template-part', 'mhm_header_wordmark', 10, 2 );
