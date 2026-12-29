<?php
/**
 * When Are You Visiting block: events for a visitor's dates.
 *
 * @package LTT_Dive_In
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sanitize the visitor's dates with the Events page rules: from today on, up to a year.
 *
 * @param mixed $from First date, `Y-m-d`.
 * @param mixed $to   Last date, `Y-m-d`.
 * @return array{from: string, to: string}|null Null when there is no valid first date.
 */
function ltt_dive_in_get_visit_planner_dates( $from, $to ) {
	if ( ! function_exists( 'ltt_dive_in_get_events_page_filters' ) ) {
		return null;
	}

	$filters = ltt_dive_in_get_events_page_filters(
		array(
			'event_from' => is_scalar( $from ) ? (string) $from : '',
			'event_to'   => is_scalar( $to ) ? (string) $to : '',
		)
	);

	if ( ! $filters['from'] ) {
		return null;
	}

	return array(
		'from' => $filters['from'],
		'to'   => $filters['to'] ? $filters['to'] : $filters['from'],
	);
}

/**
 * Get up to six events for the dates and a link to all of them on the Events page.
 *
 * @param string $from First date.
 * @param string $to   Last date.
 * @return array{events: array[], error: bool, url: string}
 */
function ltt_dive_in_get_visit_planner_events( $from, $to ) {
	$url = '';
	if ( function_exists( 'ltt_dive_in_get_events_pages' ) ) {
		$pages = ltt_dive_in_get_events_pages();
		if ( $pages ) {
			$url = add_query_arg(
				array(
					'event_from' => $from,
					'event_to'   => $to,
				),
				get_permalink( (int) array_key_first( $pages ) )
			);
		}
	}

	if ( ! function_exists( 'ltt_dive_in_query_events_page' ) ) {
		return array( 'events' => array(), 'error' => true, 'url' => $url );
	}

	$filters = ltt_dive_in_get_events_page_filters(
		array(
			'event_from' => $from,
			'event_to'   => $to,
			'event_sort' => 'soonest',
		)
	);
	$result  = ltt_dive_in_query_events_page( $filters, 0, 6 );

	return array(
		'events' => is_wp_error( $result ) ? array() : array_slice( $result['events'], 0, 6 ),
		'error'  => is_wp_error( $result ),
		'url'    => $url,
	);
}

/**
 * Render the results for the dates.
 *
 * @param array  $dates Sanitized dates.
 * @param string $id    Block ID, for unique heading IDs.
 * @param string $base  URL of the page with the block.
 * @return string
 */
function ltt_dive_in_render_visit_planner_results( $dates, $id, $base ) {
	ob_start();
	get_template_part(
		'template-parts/components/visit-planner/results',
		null,
		array(
			'id'     => $id,
			'base'   => $base,
			'dates'  => $dates,
			'label'  => function_exists( 'ltt_dive_in_get_events_page_range_label' ) ? ltt_dive_in_get_events_page_range_label( $dates ) : $dates['from'] . ' – ' . $dates['to'],
			'events' => ltt_dive_in_get_visit_planner_events( $dates['from'], $dates['to'] ),
		)
	);

	return (string) ob_get_clean();
}

/**
 * Return the results HTML for the visitor's dates.
 *
 * @param WP_REST_Request $request REST request.
 * @return WP_REST_Response|WP_Error
 */
function ltt_dive_in_get_visit_planner_rest( WP_REST_Request $request ) {
	$dates = ltt_dive_in_get_visit_planner_dates( $request->get_param( 'visit_from' ), $request->get_param( 'visit_to' ) );
	if ( ! $dates ) {
		return new WP_Error( 'ltt_dive_in_visit_planner_dates', __( 'Choose the first day of your visit.', 'ltt-dive-in' ), array( 'status' => 400 ) );
	}

	$id   = sanitize_html_class( (string) $request->get_param( 'id' ) );
	$page = absint( $request->get_param( 'page' ) );
	$base = $page && 'publish' === get_post_status( $page ) ? get_permalink( $page ) : home_url( '/' );

	return rest_ensure_response(
		array(
			'html'  => ltt_dive_in_render_visit_planner_results( $dates, $id ? $id : 'visit-planner', $base ),
			'label' => ltt_dive_in_get_events_page_range_label( $dates ),
			'from'  => $dates['from'],
			'to'    => $dates['to'],
		)
	);
}

/**
 * Register the results route.
 */
function ltt_dive_in_register_visit_planner_route() {
	register_rest_route(
		'ltt-dive-in/v1',
		'/visit-planner',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'ltt_dive_in_get_visit_planner_rest',
			'permission_callback' => '__return_true',
			'args'                => array(
				'visit_from' => array( 'type' => 'string' ),
				'visit_to'   => array( 'type' => 'string' ),
				'id'         => array( 'type' => 'string' ),
				'page'       => array( 'type' => 'integer' ),
			),
		)
	);
}
add_action( 'rest_api_init', 'ltt_dive_in_register_visit_planner_route' );
