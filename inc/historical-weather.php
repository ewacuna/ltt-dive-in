<?php
/**
 * Historical Weather block data: season or month averages per weather location.
 *
 * Reads the archive kept for Current Conditions (inc/weather-history.php) and
 * the locations of its Weather tab, without changing either.
 *
 * @package LTT_Dive_In
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get the periods the block can show, grouped for the editor.
 *
 * @return array<string, array<string, string>> Labels keyed by period slug, grouped by Seasons and Months.
 */
function ltt_dive_in_get_historical_weather_periods() {
	$months = array();
	for ( $month = 1; $month <= 12; $month++ ) {
		$months[ 'month-' . $month ] = wp_date( 'F', gmmktime( 0, 0, 0, $month, 1, 2000 ), new DateTimeZone( 'UTC' ) );
	}

	return array(
		__( 'Seasons', 'ltt-dive-in' ) => array(
			'winter' => __( 'Winter', 'ltt-dive-in' ),
			'spring' => __( 'Spring', 'ltt-dive-in' ),
			'summer' => __( 'Summer', 'ltt-dive-in' ),
			'fall'   => __( 'Fall', 'ltt-dive-in' ),
		),
		__( 'Months', 'ltt-dive-in' )  => $months,
	);
}

/**
 * Get a period's label and months.
 *
 * @param string $period Period slug, such as winter or month-12.
 * @return array{label: string, months: int[], is_season: bool}|null
 */
function ltt_dive_in_get_historical_weather_period( $period ) {
	$period = is_string( $period ) ? $period : '';
	$labels = array_merge( ...array_values( ltt_dive_in_get_historical_weather_periods() ) );

	if ( ! isset( $labels[ $period ] ) ) {
		return null;
	}

	if ( 0 === strpos( $period, 'month-' ) ) {
		$months = array( absint( substr( $period, 6 ) ) );
	} else {
		$seasons = function_exists( 'ltt_dive_in_get_season_months' ) ? ltt_dive_in_get_season_months() : array();
		$months  = $seasons[ $period ] ?? array();
	}

	return $months ? array(
		'label'     => $labels[ $period ],
		'months'    => $months,
		'is_season' => 0 !== strpos( $period, 'month-' ),
	) : null;
}

/**
 * Build the table rows for a period.
 *
 * Each location uses the archive years whose days for the period are all
 * archived, so a new year that is still downloading does not hide the row.
 * Highs, lows, and wind are daily averages; precipitation and snowfall are
 * average totals for the period per year.
 *
 * @param string $period Period slug.
 * @return array{period: array, rows: array, first_year: int, last_year: int, years: int}|null Null when the period or locations are missing.
 */
function ltt_dive_in_get_historical_weather_table( $period ) {
	$definition = ltt_dive_in_get_historical_weather_period( $period );
	if ( ! $definition || ! function_exists( 'ltt_dive_in_get_weather_tab_page_id' ) || ! function_exists( 'ltt_dive_in_get_weather_history_window' ) ) {
		return null;
	}

	$locations = ltt_dive_in_get_weather_locations( ltt_dive_in_get_weather_tab_page_id() );
	if ( ! $locations ) {
		return null;
	}

	list( $start, $end ) = ltt_dive_in_get_weather_history_window();
	$by_year             = array();
	for ( $time = strtotime( $start . ' UTC' ); $time <= strtotime( $end . ' UTC' ); $time += DAY_IN_SECONDS ) {
		if ( in_array( (int) gmdate( 'n', $time ), $definition['months'], true ) ) {
			$by_year[ (int) gmdate( 'Y', $time ) ][] = gmdate( 'Y-m-d', $time );
		}
	}

	$rows      = array();
	$all_years = array();
	foreach ( $locations as $location ) {
		$days  = get_option( ltt_dive_in_get_weather_history_option( $location['latitude'], $location['longitude'] ), array() );
		$days  = is_array( $days ) ? $days : array();
		$used  = array();
		$years = array();

		foreach ( $by_year as $year => $dates ) {
			$members = array_flip( $dates );
			if ( ! array_diff_key( $members, $days ) ) {
				$used    += array_intersect_key( $days, $members );
				$years[]  = $year;
			}
		}

		$all_years = array_merge( $all_years, $years );
		$rows[]    = array_merge(
			array(
				'label'   => $location['name'],
				'pending' => ! $years,
			),
			$years ? ltt_dive_in_summarize_weather_history( $used, count( $years ) ) : array()
		);
	}

	return array(
		'period'     => $definition,
		'rows'       => $rows,
		'first_year' => $all_years ? min( $all_years ) : 0,
		'last_year'  => $all_years ? max( $all_years ) : 0,
		'years'      => $all_years ? count( array_unique( $all_years ) ) : 0,
	);
}

/**
 * Offer the periods in the block's Period field.
 *
 * @param array $field ACF field definition.
 * @return array
 */
function ltt_dive_in_historical_weather_period_choices( $field ) {
	$field['choices'] = ltt_dive_in_get_historical_weather_periods();

	return $field;
}
add_filter( 'acf/load_field/key=field_ltt_dive_in_historical_weather_period', 'ltt_dive_in_historical_weather_period_choices' );
