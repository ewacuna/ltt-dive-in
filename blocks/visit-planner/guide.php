<?php
/**
 * Block Guide content for When Are You Visiting.
 *
 * @package LTT_Dive_In
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'updated'         => '2026-12-29',
	'summary'         => __( 'A heading, a short text, and a "Select Dates" button. Visitors pick the first and last day of their trip, and the block opens below with the events happening during those days. Nothing in the results is typed by hand: the events come from the event calendar.', 'ltt-dive-in' ),
	'where'           => __( 'The When to Visit page. Use it once per page.', 'ltt-dive-in' ),
	'steps'           => array(
		__( 'Click the + button, open <strong>LTT Blocks</strong>, and add <strong>When Are You Visiting</strong>.', 'ltt-dive-in' ),
		__( 'Write the heading and, if you like, a category tag and a short introduction.', 'ltt-dive-in' ),
		__( 'Update the page and try it on the live page: pick some dates and check the results.', 'ltt-dive-in' ),
	),
	'fields'          => array(
		array(
			'label'       => __( 'Category tag', 'ltt-dive-in' ),
			'description' => __( 'Optional. A small label above the heading. Up to 40 characters.', 'ltt-dive-in' ),
		),
		array(
			'label'       => __( 'Heading', 'ltt-dive-in' ),
			'required'    => true,
			'description' => __( 'Up to 90 characters, like "When do you want to visit Lake Tahoe?".', 'ltt-dive-in' ),
		),
		array(
			'label'       => __( 'Introduction', 'ltt-dive-in' ),
			'description' => __( 'Optional. One or two sentences inviting visitors to pick their dates. Up to 300 characters.', 'ltt-dive-in' ),
		),
	),
	'tips'            => array(
		__( 'Events: up to six events from the calendar that take place during the chosen days, soonest first, with a button that opens the full events calendar for those same dates.', 'ltt-dive-in' ),
		__( 'Visitors can pick dates from today up to a year ahead. The chosen dates stay in the page address, so the link can be shared, and a "Clear dates" link inside the date panel removes them and closes the results.', 'ltt-dive-in' ),
		__( 'The results only work on the live page. The editor shows the heading and the closed date button.', 'ltt-dive-in' ),
	),
	'troubleshooting' => array(
		__( 'The editor says "Add a heading to preview When Are You Visiting".', 'ltt-dive-in' ) => __( 'The heading is required. Fill it in and the preview appears.', 'ltt-dive-in' ),
		__( 'The results say there are no events.', 'ltt-dive-in' ) => __( 'No events in the calendar fall on those dates yet. The button below still opens the events calendar, and new events show up here as soon as they are published.', 'ltt-dive-in' ),
	),
);
