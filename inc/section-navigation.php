<?php
/**
 * Optional, page-specific navigation using native WordPress menus.
 *
 * @package LTT_Dive_In
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the code-driven selector; its choices depend on existing menus.
 */
function ltt_dive_in_register_section_navigation() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'      => 'group_ltt_dive_in_section_navigation',
			'title'    => __( 'LTT Dive In — Page Header', 'ltt-dive-in' ),
			'fields'   => array(
				array(
					'key'           => 'field_ltt_dive_in_page_header_hero_variant',
					'name'          => 'ltt_dive_in_page_header_hero_variant',
					'label'         => __( 'Page hero design', 'ltt-dive-in' ),
					'type'          => 'select',
					'instructions'  => __( 'Choose the hero layout. Standard is the default.', 'ltt-dive-in' ),
					'choices'       => array(
						'standard' => __( 'Standard', 'ltt-dive-in' ),
						'meetings' => __( 'Immersive Hero', 'ltt-dive-in' ),
					),
					'default_value' => 'standard',
					'return_format' => 'value',
				),
				array(
					'key'                => 'field_ltt_dive_in_meetings_hero_title',
					'name'               => 'ltt_dive_in_meetings_hero_title',
					'label'              => __( 'Immersive Hero title', 'ltt-dive-in' ),
					'type'               => 'textarea',
					'instructions'       => __( 'Leave blank to use the Hero title from the Page Hero box, or the page title when that is blank too. Add line breaks to guide how the title wraps.', 'ltt-dive-in' ),
					'rows'               => 3,
					'new_lines'          => '',
					'required'           => 0,
					'conditional_logic'  => array(
						array(
							array(
								'field'    => 'field_ltt_dive_in_page_header_hero_variant',
								'operator' => '==',
								'value'    => 'meetings',
							),
						),
					),
				),
				array(
					'key'                => 'field_ltt_dive_in_meetings_hero_text',
					'name'               => 'ltt_dive_in_meetings_hero_text',
					'label'              => __( 'Immersive Hero description', 'ltt-dive-in' ),
					'type'               => 'textarea',
					'instructions'       => __( 'Optional. Leave blank to use the page excerpt.', 'ltt-dive-in' ),
					'rows'               => 4,
					'new_lines'          => '',
					'required'           => 0,
					'conditional_logic'  => array(
						array(
							array(
								'field'    => 'field_ltt_dive_in_page_header_hero_variant',
								'operator' => '==',
								'value'    => 'meetings',
							),
						),
					),
				),
				array(
					'key'                => 'field_ltt_dive_in_meetings_hero_icon',
					'name'               => 'ltt_dive_in_meetings_hero_icon',
					'label'              => __( 'Immersive Hero icon (SVG)', 'ltt-dive-in' ),
					'type'               => 'file',
					'instructions'       => __( 'Choose a transparent SVG or leave blank to use the default icon.', 'ltt-dive-in' ),
					'required'           => 0,
					'return_format'      => 'id',
					'library'            => 'all',
					'mime_types'         => 'svg',
					'conditional_logic'  => array(
						array(
							array(
								'field'    => 'field_ltt_dive_in_page_header_hero_variant',
								'operator' => '==',
								'value'    => 'meetings',
							),
						),
					),
				),
				array(
					'key'                => 'field_ltt_dive_in_meetings_hero_video',
					'name'               => 'ltt_dive_in_meetings_hero_video',
					'label'              => __( 'Immersive Hero video (MP4)', 'ltt-dive-in' ),
					'type'               => 'file',
					'instructions'       => __( 'Optional. A short, silent MP4 that plays in a loop behind the title. The featured image shows while it loads and for visitors who prefer reduced motion. Leave blank to show only the featured image.', 'ltt-dive-in' ),
					'required'           => 0,
					'return_format'      => 'id',
					'library'            => 'all',
					'mime_types'         => 'mp4',
					'conditional_logic'  => array(
						array(
							array(
								'field'    => 'field_ltt_dive_in_page_header_hero_variant',
								'operator' => '==',
								'value'    => 'meetings',
							),
						),
					),
				),
				array(
					'key'           => 'field_ltt_dive_in_page_header_background',
					'name'          => 'ltt_dive_in_page_header_background',
					'label'         => __( 'Header background', 'ltt-dive-in' ),
					'type'          => 'select',
					'instructions'  => __( 'Choose how the header appears on this page. Use Hero overlay to place it over the hero image.', 'ltt-dive-in' ),
					'choices'       => array(
						'solid'    => __( 'Solid navy', 'ltt-dive-in' ),
						'gradient' => __( 'Navy gradient', 'ltt-dive-in' ),
						'overlay'  => __( 'Hero overlay', 'ltt-dive-in' ),
					),
					'default_value' => 'solid',
					'return_format' => 'value',
				),
				array(
					'key'           => 'field_ltt_dive_in_section_navigation_menu',
					'name'          => 'ltt_dive_in_section_navigation_menu',
					'label'         => __( 'Section menu', 'ltt-dive-in' ),
					'type'          => 'select',
					'instructions'  => __( 'Choose a menu with a descriptive name to show its top-level links below the hero. Create menus in Appearance → Menus, then reload the editor.', 'ltt-dive-in' ),
					'choices'       => array(),
					'allow_null'    => 1,
					'placeholder'   => __( 'None', 'ltt-dive-in' ),
					'default_value' => '',
					'return_format' => 'value',
					'ui'            => 1,
				),
			),
			'location' => array(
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
						'param'    => 'page_type',
						'operator' => '!=',
						'value'    => 'posts_page',
					),
					array(
						'param'    => 'page_template',
						'operator' => '!=',
						'value'    => 'templates/blank-canvas.php',
					),
				),
			),
			'position' => 'side',
		)
	);
}
add_action( 'acf/init', 'ltt_dive_in_register_section_navigation' );

/**
 * Resolve the selected page hero variant for an internal page.
 *
 * @param int $post_id Page ID. Defaults to the current queried page.
 * @return string Whitelisted page hero variant.
 */
function ltt_dive_in_get_page_header_hero_variant( $post_id = 0 ) {
	if ( ! function_exists( 'get_field' ) ) {
		return 'standard';
	}

	$post_id = $post_id ? absint( $post_id ) : get_queried_object_id();

	if ( ltt_dive_in_is_current_conditions_page( $post_id ) ) {
		return 'standard';
	}

	return 'meetings' === get_field( 'ltt_dive_in_page_header_hero_variant', $post_id ) ? 'meetings' : 'standard';
}

/**
 * Resolve the approved background variant for an internal page header.
 *
 * @return string Whitelisted CSS modifier suffix; existing pages default to solid.
 */
function ltt_dive_in_get_page_header_background() {
	// The search page has no page to edit; its header is set on Settings → Search Page.
	if ( is_search() && function_exists( 'ltt_dive_in_get_search_header_background' ) ) {
		return ltt_dive_in_get_search_header_background();
	}

	if ( ! is_page() || is_front_page() || is_page_template( 'templates/blank-canvas.php' ) || ! function_exists( 'get_field' ) ) {
		return 'solid';
	}

	$background = get_field( 'ltt_dive_in_page_header_background', get_queried_object_id() );

	// The Events and Event Submission templates have no hero image to overlay.
	if ( 'overlay' === $background && is_page_template( array( 'templates/events.php', 'templates/event-submission.php' ) ) ) {
		return 'solid';
	}

	return in_array( $background, array( 'gradient', 'overlay' ), true ) ? $background : 'solid';
}

/**
 * Populate the selector without copying menu content into ACF.
 *
 * @param array $field ACF field definition.
 * @return array
 */
function ltt_dive_in_section_navigation_choices( $field ) {
	$field['choices'] = array();
	foreach ( wp_get_nav_menus() as $menu ) {
		$field['choices'][ $menu->term_id ] = $menu->name;
	}
	return $field;
}
add_filter( 'acf/load_field/key=field_ltt_dive_in_section_navigation_menu', 'ltt_dive_in_section_navigation_choices' );

/**
 * Resolve and render once so asset loading and the header share an empty state.
 *
 * @return array Navigation label and core-generated HTML, or an empty array.
 */
function ltt_dive_in_get_section_navigation() {
	static $navigation = null;

	if ( null !== $navigation ) {
		return $navigation;
	}

	$navigation = array();
	if ( ! is_page() || is_front_page() || is_page_template( 'templates/blank-canvas.php' ) || ! function_exists( 'get_field' ) ) {
		return $navigation;
	}

	$menu_id = get_field( 'ltt_dive_in_section_navigation_menu', get_queried_object_id() );
	if ( ! is_scalar( $menu_id ) || ! ctype_digit( (string) $menu_id ) || 0 === (int) $menu_id ) {
		return $navigation;
	}

	$menu = wp_get_nav_menu_object( (int) $menu_id );
	if ( ! $menu || is_wp_error( $menu ) || ! wp_get_nav_menu_items( $menu->term_id ) ) {
		return $navigation;
	}

	$html = wp_nav_menu(
		array(
			'menu'        => $menu->term_id,
			'menu_id'     => 'ltt-section-navigation-menu',
			'menu_class'  => 'ltt-section-navigation__menu',
			'container'   => false,
			'fallback_cb' => false,
			'depth'       => 1,
			'echo'        => false,
		)
	);

	if ( is_string( $html ) && '' !== trim( $html ) ) {
		$navigation = array(
			'label'   => $menu->name,
			'html'    => $html,
			'menu_id' => (int) $menu->term_id,
		);
	}

	return $navigation;
}

/**
 * Avoid duplicate item IDs when the selected menu is also used elsewhere.
 *
 * @param string   $id    Menu item element ID.
 * @param WP_Post  $item  Menu item.
 * @param stdClass $args  Menu rendering arguments.
 * @return string
 */
function ltt_dive_in_section_navigation_item_id( $id, $item, $args ) {
	return isset( $args->menu_id ) && 'ltt-section-navigation-menu' === $args->menu_id ? 'ltt-section-menu-item-' . $item->ID : $id;
}
add_filter( 'nav_menu_item_id', 'ltt_dive_in_section_navigation_item_id', 10, 3 );

/**
 * Keep section jump links from being marked as the current page.
 *
 * @param WP_Post[] $items Menu items.
 * @param stdClass  $args  Menu rendering arguments.
 * @return WP_Post[]
 */
function ltt_dive_in_section_navigation_jump_links( $items, $args ) {
	if ( ! isset( $args->menu_id ) || 'ltt-section-navigation-menu' !== $args->menu_id ) {
		return $items;
	}

	foreach ( $items as $item ) {
		if ( ! empty( $item->current ) && is_string( $item->url ) && false !== strpos( $item->url, '#' ) ) {
			$item->current = false;
			$item->classes = array_diff( (array) $item->classes, array( 'current-menu-item', 'current_page_item' ) );
		}
	}

	return $items;
}
add_filter( 'wp_nav_menu_objects', 'ltt_dive_in_section_navigation_jump_links', 10, 2 );
