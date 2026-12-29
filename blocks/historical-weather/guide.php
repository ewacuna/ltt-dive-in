<?php
/**
 * Block Guide content for Historical Weather.
 *
 * @package LTT_Dive_In
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'updated'         => '2026-12-29',
	'summary'         => __( 'A navy panel with a table of average weather for one season or month: high, low, precipitation, wind speed, and snowfall for each weather location. The numbers come from the weather history the site collects for Current Conditions, so you never type them.', 'ltt-dive-in' ),
	'where'           => __( 'Season and month pages, usually right after the section that talks about the weather.', 'ltt-dive-in' ),
	'steps'           => array(
		__( 'Click the + button, open <strong>LTT Blocks</strong>, and add <strong>Historical Weather</strong>.', 'ltt-dive-in' ),
		__( 'Choose the <strong>Period</strong>: a season or a month.', 'ltt-dive-in' ),
		__( 'Leave the heading and introduction empty to use the standard text, or write your own.', 'ltt-dive-in' ),
	),
	'fields'          => array(
		array(
			'label'       => __( 'Period', 'ltt-dive-in' ),
			'required'    => true,
			'description' => __( 'The season or month to show. Winter is December to March, Spring is April and May, Summer is June to August, and Fall is September to November.', 'ltt-dive-in' ),
		),
		array(
			'label'       => __( 'Heading', 'ltt-dive-in' ),
			'description' => __( 'Optional. Up to 90 characters. Leave it empty for "Historical [Period] Weather in North Lake Tahoe", like "Historical Winter Weather in North Lake Tahoe".', 'ltt-dive-in' ),
		),
		array(
			'label'       => __( 'Introduction', 'ltt-dive-in' ),
			'description' => __( 'Optional. Up to 240 characters. Leave it empty for "Check out historical weather data from the past [number] years across places in North Lake Tahoe", with the number of years filled in for you.', 'ltt-dive-in' ),
		),
	),
	'tips'            => array(
		__( 'The rows are the weather locations set up on the Current Conditions Weather page. To add or rename a location, change it there.', 'ltt-dive-in' ),
		__( 'High, low, and wind speed are daily averages. Precipitation and snowfall are the average total for the whole season or month. Both are measured as liquid water, so snowfall reads much lower than the depth of snow on the ground.', 'ltt-dive-in' ),
		__( 'A note under the table says which years are averaged. The site collects the last three full years, and a new year is added each January.', 'ltt-dive-in' ),
	),
	'troubleshooting' => array(
		__( 'The editor says "Choose a season or month".', 'ltt-dive-in' ) => __( 'Pick a Period. If one is already picked, the Current Conditions Weather page has no weather locations yet, so there is nothing to show. The block stays hidden on the live page until there is.', 'ltt-dive-in' ),
		__( 'A row says "Still being collected".', 'ltt-dive-in' ) => __( 'The weather history for that location is still downloading, which happens for a new location or a new year. It fills in by itself within a day or two.', 'ltt-dive-in' ),
	),
);
