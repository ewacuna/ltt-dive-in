<?php
/**
 * Block Guide samples for Historical Weather.
 *
 * Uses this site's weather locations, the same check the block uses, and
 * returns no sample when there are none.
 *
 * @package LTT_Dive_In
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'ltt_dive_in_get_historical_weather_table' ) || ! ltt_dive_in_get_historical_weather_table( 'winter' ) ) {
	return array();
}

return array(
	'default' => array(
		'ltt_dive_in_historical_weather_period' => 'winter',
	),
);
