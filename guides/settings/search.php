<?php
/**
 * Site Guide: Search Page settings.
 *
 * @package LTT_Dive_In
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return array(
	'updated'         => '2026-12-08',
	'title'           => __( 'Search Page', 'ltt-dive-in' ),
	'group'           => 'settings',
	'icon'            => 'search',
	'menu'            => __( 'Settings → Search Page', 'ltt-dive-in' ),
	'screen'          => array(
		'parent'     => 'options-general.php',
		'slug'       => 'ltt-dive-in-search-settings',
		'capability' => 'manage_options',
	),
	'short'           => __( 'The header, photo, no-results message, and "See More" cards of the search page.', 'ltt-dive-in' ),
	'summary'         => __( 'The search page is built by the site, so it has no page to edit. Its top section shows the "Search" title and the search box over a photo. When a search finds nothing, an icon and a short message take the place of the results. The bottom section shows three photo cards that point visitors to other parts of the site. This screen sets all three. It has three tabs: <strong>Hero</strong>, <strong>No results</strong>, and <strong>See More</strong>.', 'ltt-dive-in' ),
	'shows'           => array(
		__( 'The search results page, after a visitor searches the site.', 'ltt-dive-in' ),
	),
	'fields'          => array(
		array(
			'label'       => __( 'Background image (Hero tab)', 'ltt-dive-in' ),
			'description' => __( 'The photo behind the search box. Use a wide landscape photo at least 1920 pixels wide. The site darkens it so the white text stays readable. Leave it empty to use the default lake photo.', 'ltt-dive-in' ),
		),
		array(
			'label'       => __( 'Header background (Hero tab)', 'ltt-dive-in' ),
			'description' => __( 'How the menu bar at the top looks on the search page: Navy gradient, as in the design, or Solid navy.', 'ltt-dive-in' ),
		),
		array(
			'label'       => __( 'Icon (No results tab)', 'ltt-dive-in' ),
			'description' => __( 'The small picture shown when a search finds nothing. Use an SVG or PNG with a transparent background; it shows 60 pixels tall. Leave it empty to use the default lake icon.', 'ltt-dive-in' ),
		),
		array(
			'label'       => __( 'Message (No results tab)', 'ltt-dive-in' ),
			'description' => __( 'The text under the icon. Up to 150 characters. Leave it empty to use the default: "No results yet, curious for something else? Try searching again."', 'ltt-dive-in' ),
		),
		array(
			'label'       => __( 'Category tag', 'ltt-dive-in' ),
			'description' => __( 'A small label above the "See More" title. It starts as "Related". Up to 40 characters.', 'ltt-dive-in' ),
		),
		array(
			'label'       => __( 'Title', 'ltt-dive-in' ),
			'description' => __( 'The section title. It starts as "See More". If you clear it, the section disappears. Up to 120 characters.', 'ltt-dive-in' ),
		),
		array(
			'label'       => __( 'Body copy', 'ltt-dive-in' ),
			'description' => __( 'An optional sentence under the title. Up to 300 characters.', 'ltt-dive-in' ),
		),
		array(
			'label'       => __( 'Background', 'ltt-dive-in' ),
			'description' => __( 'White or Navy behind the cards. It starts as Navy.', 'ltt-dive-in' ),
		),
		array(
			'label'       => __( 'Cards', 'ltt-dive-in' ),
			'description' => __( 'Optional, up to three. Leave this empty and the section shows the three newest blog posts that have a featured image, each with a "Read More" button. If you add cards, each one needs a <strong>Background image</strong> and a <strong>Title</strong> (up to 50 characters). <strong>Short copy</strong> (up to 150 characters) and a <strong>Button</strong> are optional.', 'ltt-dive-in' ),
		),
	),
	'status'          => array(
		array(
			'label' => __( 'Hero photo', 'ltt-dive-in' ),
			'check' => static function () {
				$image = function_exists( 'get_field' ) ? get_field( 'field_ltt_dive_in_search_hero_image', 'option', false ) : '';

				return $image
					? array(
						'state' => 'ok',
						'text'  => __( 'Custom photo set', 'ltt-dive-in' ),
					)
					: array(
						'state' => 'off',
						'text'  => __( 'Using the default lake photo', 'ltt-dive-in' ),
					);
			},
		),
		array(
			'label' => __( '"See More" section', 'ltt-dive-in' ),
			'check' => static function () {
				return function_exists( 'ltt_dive_in_get_search_page_driver' ) && ltt_dive_in_get_search_page_driver()
					? array(
						'state' => 'ok',
						'text'  => __( 'Showing on the search page', 'ltt-dive-in' ),
					)
					: array(
						'state' => 'off',
						'text'  => __( 'Hidden because the title is empty or there are no posts with featured images', 'ltt-dive-in' ),
					);
			},
		),
	),
	'tips'            => array(
		__( 'Write button labels that say where they go, like "Explore North Shore", instead of "Learn more".', 'ltt-dive-in' ),
		__( 'Use photos without text in them. The card titles are written on top of the photo.', 'ltt-dive-in' ),
	),
	'troubleshooting' => array(),
);
