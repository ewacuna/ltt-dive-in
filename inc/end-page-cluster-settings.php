<?php
/**
 * Editor behavior for the End Page Cluster Content Trail event picker, and
 * the Page Driver cards that follow today's season or month.
 *
 * The field group itself is versioned in acf-json/. These hooks reuse the
 * Event Driver's Seeker search so editors pick events the same way in both
 * blocks.
 *
 * @package LTT_Dive_In
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( function_exists( 'ltt_dive_in_query_event_driver_hero_events' ) ) {
	add_filter( 'acf/fields/select/query/key=field_ltt_dive_in_end_page_cluster_trail_event', 'ltt_dive_in_query_event_driver_hero_events', 10, 2 );
}

if ( function_exists( 'ltt_dive_in_prepare_event_driver_hero_events' ) ) {
	add_filter( 'acf/prepare_field/key=field_ltt_dive_in_end_page_cluster_trail_event', 'ltt_dive_in_prepare_event_driver_hero_events' );
}

/**
 * Store only a valid Seeker UUID for a Content Trail event.
 *
 * @param mixed $value Submitted value.
 * @return string
 */
function ltt_dive_in_update_end_page_cluster_trail_event( $value ) {
	return is_scalar( $value ) ? ltt_dive_in_sanitize_seeker_uuid( (string) $value ) : '';
}
add_filter( 'acf/update_value/key=field_ltt_dive_in_end_page_cluster_trail_event', 'ltt_dive_in_update_end_page_cluster_trail_event' );

/**
 * Get the months of each season, as the site defines them.
 *
 * @return array<string, int[]> Month numbers keyed by winter, spring, summer, and fall.
 */
function ltt_dive_in_get_season_months() {
	$seasons = apply_filters(
		'ltt_dive_in_season_months',
		array(
			'winter' => array( 12, 1, 2, 3 ),
			'spring' => array( 4, 5 ),
			'summer' => array( 6, 7, 8 ),
			'fall'   => array( 9, 10, 11 ),
		)
	);

	return array_map(
		static function ( $months ) {
			return array_map( 'absint', (array) $months );
		},
		(array) $seasons
	);
}

/**
 * Get the season for a month.
 *
 * @param int $month Month number, 1 to 12. Defaults to the current month in the site timezone.
 * @return string Season slug: winter, spring, summer, or fall.
 */
function ltt_dive_in_get_season( $month = 0 ) {
	$month = $month ? absint( $month ) : (int) wp_date( 'n' );

	foreach ( ltt_dive_in_get_season_months() as $season => $months ) {
		if ( in_array( $month, array_map( 'absint', (array) $months ), true ) ) {
			return $season;
		}
	}

	return 'winter';
}

/**
 * Find the published page classified with a When term, such as Winter or December.
 *
 * @param string $slug When term slug.
 * @return WP_Post|null
 */
function ltt_dive_in_get_when_page( $slug ) {
	static $pages = array();

	$slug = sanitize_title( $slug );
	if ( array_key_exists( $slug, $pages ) ) {
		return $pages[ $slug ];
	}

	$pages[ $slug ] = null;
	if ( ! taxonomy_exists( 'ltt_when' ) || ! term_exists( $slug, 'ltt_when' ) ) {
		return null;
	}

	$candidates = get_posts(
		array(
			'post_type'        => 'page',
			'post_status'      => 'publish',
			'numberposts'      => 10,
			'orderby'          => array(
				'menu_order' => 'ASC',
				'ID'         => 'ASC',
			),
			'suppress_filters' => false,
			'tax_query'        => array(
				array(
					'taxonomy' => 'ltt_when',
					'field'    => 'slug',
					'terms'    => $slug,
				),
			),
		)
	);

	foreach ( $candidates as $candidate ) {
		if ( $slug === $candidate->post_name ) {
			$pages[ $slug ] = $candidate;
			return $candidate;
		}
	}

	$pages[ $slug ] = $candidates ? $candidates[0] : null;

	return $pages[ $slug ];
}

/**
 * Build a Page Driver card from today's season or month page.
 *
 * @param string $source current_season or current_month.
 * @return array|null Card with image, title, copy, and cta, or null when the page is missing.
 */
function ltt_dive_in_end_page_cluster_dynamic_card( $source ) {
	if ( 'current_season' === $source ) {
		$page = ltt_dive_in_get_when_page( ltt_dive_in_get_season() );
	} elseif ( 'current_month' === $source ) {
		$page = ltt_dive_in_get_when_page( strtolower( gmdate( 'F', mktime( 0, 0, 0, (int) wp_date( 'n' ), 1 ) ) ) );
	} else {
		return null;
	}

	if ( ! $page ) {
		return null;
	}

	$title  = ltt_dive_in_get_page_card_title( $page->ID );
	$button = ltt_dive_in_get_page_card_button( $page->ID );

	return array(
		'image' => get_post_thumbnail_id( $page ),
		'title' => $title,
		'copy'  => ltt_dive_in_get_page_card_description( $page->ID ),
		'cta'   => array(
			/* translators: %s: season or month page title, such as Winter or December. */
			'title'  => '' !== $button ? $button : sprintf( __( 'Explore %s', 'ltt-dive-in' ), wp_strip_all_tags( $title ) ),
			'url'    => get_permalink( $page ),
			'target' => '',
		),
	);
}
