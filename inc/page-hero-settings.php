<?php
/**
 * Internal page hero settings.
 *
 * @package LTT_Dive_In
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the internal page hero title and button fields.
 */
function ltt_dive_in_register_page_hero_settings() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'         => 'group_ltt_dive_in_page_hero',
			'title'       => __( 'LTT Dive In — Page Hero', 'ltt-dive-in' ),
			'description' => __( 'Change the page hero title and add up to two buttons.', 'ltt-dive-in' ),
			'fields'      => array(
				array(
					'key'          => 'field_ltt_dive_in_page_hero_title',
					'label'        => __( 'Hero title', 'ltt-dive-in' ),
					'name'         => 'ltt_dive_in_page_hero_title',
					'type'         => 'text',
					'instructions' => __( 'Optional. The big title at the top of this page. Leave blank to use the page title. It does not change menus or cards.', 'ltt-dive-in' ),
					'maxlength'    => 80,
				),
				array(
					'key'           => 'field_ltt_dive_in_page_hero_primary_link',
					'label'         => __( 'Primary link', 'ltt-dive-in' ),
					'name'          => 'ltt_dive_in_page_hero_primary_link',
					'type'          => 'link',
					'instructions'  => __( 'Optional. Enter a descriptive label and choose a destination.', 'ltt-dive-in' ),
					'return_format' => 'array',
				),
				array(
					'key'           => 'field_ltt_dive_in_page_hero_secondary_link',
					'label'         => __( 'Secondary link', 'ltt-dive-in' ),
					'name'          => 'ltt_dive_in_page_hero_secondary_link',
					'type'          => 'link',
					'instructions'  => __( 'Optional. Enter a descriptive label and choose a destination.', 'ltt-dive-in' ),
					'return_format' => 'array',
				),
			),
			'location'    => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'page',
					),
					array(
						'param'    => 'page_type',
						'operator' => '!=',
						'value'    => 'front_page',
					),
					array(
						'param'    => 'page_template',
						'operator' => '!=',
						'value'    => 'templates/blank-canvas.php',
					),
					array(
						'param'    => 'page_template',
						'operator' => '!=',
						'value'    => 'templates/current-conditions.php',
					),
					array(
						'param'    => 'page_template',
						'operator' => '!=',
						'value'    => 'templates/events.php',
					),
					array(
						'param'    => 'page_template',
						'operator' => '!=',
						'value'    => 'templates/event-submission.php',
					),
				),
			),
			'position'    => 'acf_after_title',
			'style'       => 'default',
			'active'      => true,
		)
	);
}
add_action( 'acf/init', 'ltt_dive_in_register_page_hero_settings' );

/**
 * Get the hero title for a page: the Hero title field, or the page title when the field is blank.
 *
 * @param int $post_id Optional page ID. Defaults to the current post.
 * @return string
 */
function ltt_dive_in_get_page_hero_title( $post_id = 0 ) {
	$post_id = $post_id ? absint( $post_id ) : get_the_ID();
	$title   = function_exists( 'get_field' ) ? get_field( 'ltt_dive_in_page_hero_title', $post_id ) : '';

	return is_string( $title ) && '' !== trim( $title ) ? trim( $title ) : get_the_title( $post_id );
}

/**
 * Build the internal page hero arguments for the current post.
 *
 * @param string|null $scroll_target Fragment ID of the content following the hero. Defaults to the
 *                                   section navigation when present, otherwise the page content.
 * @return array
 */
function ltt_dive_in_get_page_hero_args( $scroll_target = null ) {
	if ( null === $scroll_target ) {
		$scroll_target = ltt_dive_in_get_section_navigation() ? 'section-navigation' : 'page-content';
	}

	$links = array();

	if ( function_exists( 'get_field' ) ) {
		$links = array(
			get_field( 'ltt_dive_in_page_hero_primary_link' ),
			get_field( 'ltt_dive_in_page_hero_secondary_link' ),
		);
	}

	return array(
		'title'         => ltt_dive_in_get_page_hero_title(),
		'heading_level' => 'h1',
		'text'          => has_excerpt() ? get_the_excerpt() : '',
		'image_id'      => get_post_thumbnail_id(),
		'links'         => $links,
		'scroll_target' => $scroll_target,
	);
}
