<?php
/**
 * Search Page settings: the search hero image and the "See More" section.
 *
 * The search results page has no post to hold its content, so both live on
 * Settings → Search Page, with the header background and the no-results icon and message. The group is PHP-registered because it reuses the
 * shared Page Driver header fields from inc/blog-settings.php.
 *
 * @package LTT_Dive_In
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the Search Page settings screen and its fields.
 */
function ltt_dive_in_register_search_settings() {
	if ( ! function_exists( 'acf_add_options_sub_page' ) || ! function_exists( 'acf_add_local_field_group' ) || ! function_exists( 'ltt_dive_in_blog_page_driver_header_fields' ) ) {
		return;
	}

	acf_add_options_sub_page(
		array(
			'page_title'  => __( 'Search Page', 'ltt-dive-in' ),
			'menu_title'  => __( 'Search Page', 'ltt-dive-in' ),
			'menu_slug'   => 'ltt-dive-in-search-settings',
			'parent_slug' => 'options-general.php',
			'capability'  => 'manage_options',
			'redirect'    => false,
		)
	);

	$driver_fields = ltt_dive_in_blog_page_driver_header_fields( 'ltt_dive_in_search_driver' );
	foreach ( $driver_fields as $index => $field ) {
		// The search page design uses the "Related" tag on a Navy section.
		if ( 'ltt_dive_in_search_driver_tag' === $field['name'] ) {
			$driver_fields[ $index ]['default_value'] = __( 'Related', 'ltt-dive-in' );
		}
		if ( 'ltt_dive_in_search_driver_background' === $field['name'] ) {
			$driver_fields[ $index ]['default_value'] = 'navy';
		}
	}

	acf_add_local_field_group(
		array(
			'key'                   => 'group_ltt_dive_in_search_settings',
			'title'                 => __( 'LTT Dive In — Search Page', 'ltt-dive-in' ),
			'fields'                => array_merge(
				array(
					array(
						'key'   => 'field_ltt_dive_in_search_hero_tab',
						'label' => __( 'Hero', 'ltt-dive-in' ),
						'name'  => '',
						'type'  => 'tab',
					),
					array(
						'key'           => 'field_ltt_dive_in_search_hero_image',
						'label'         => __( 'Background image', 'ltt-dive-in' ),
						'name'          => 'ltt_dive_in_search_hero_image',
						'type'          => 'image',
						'instructions'  => __( 'Optional. A wide landscape photo behind the search box, at least 1920 pixels wide. It is decorative and darkened so the white text stays readable. Leave empty to use the default lake photo.', 'ltt-dive-in' ),
						'return_format' => 'id',
						'preview_size'  => 'medium',
						'library'       => 'all',
						'mime_types'    => 'jpg,jpeg,png,webp',
					),
					array(
						'key'           => 'field_ltt_dive_in_search_header_background',
						'label'         => __( 'Header background', 'ltt-dive-in' ),
						'name'          => 'ltt_dive_in_search_header_background',
						'type'          => 'select',
						'instructions'  => __( 'Choose how the header appears on the search page.', 'ltt-dive-in' ),
						'choices'       => array(
							'gradient' => __( 'Navy gradient', 'ltt-dive-in' ),
							'solid'    => __( 'Solid navy', 'ltt-dive-in' ),
						),
						'default_value' => 'gradient',
						'return_format' => 'value',
					),
					array(
						'key'   => 'field_ltt_dive_in_search_empty_tab',
						'label' => __( 'No results', 'ltt-dive-in' ),
						'name'  => '',
						'type'  => 'tab',
					),
					array(
						'key'           => 'field_ltt_dive_in_search_empty_icon',
						'label'         => __( 'Icon', 'ltt-dive-in' ),
						'name'          => 'ltt_dive_in_search_empty_icon',
						'type'          => 'image',
						'instructions'  => __( 'Optional. A small decorative icon above the message when a search finds nothing. An SVG or PNG works best; it shows 60 pixels tall. Leave empty to use the default lake icon.', 'ltt-dive-in' ),
						'return_format' => 'id',
						'preview_size'  => 'thumbnail',
						'library'       => 'all',
						'mime_types'    => 'svg,png,webp',
					),
					array(
						'key'           => 'field_ltt_dive_in_search_empty_message',
						'label'         => __( 'Message', 'ltt-dive-in' ),
						'name'          => 'ltt_dive_in_search_empty_message',
						'type'          => 'textarea',
						'instructions'  => __( 'Shown when a search finds nothing. Leave empty to use the default message.', 'ltt-dive-in' ),
						'rows'          => 2,
						'maxlength'     => 150,
						'new_lines'     => '',
						'default_value' => __( 'No results yet, curious for something else? Try searching again.', 'ltt-dive-in' ),
					),
					array(
						'key'   => 'field_ltt_dive_in_search_driver_tab',
						'label' => __( 'See More', 'ltt-dive-in' ),
						'name'  => '',
						'type'  => 'tab',
					),
					array(
						'key'     => 'field_ltt_dive_in_search_driver_message',
						'label'   => '',
						'name'    => '',
						'type'    => 'message',
						'message' => __( 'The section of three photo cards at the bottom of the search page. Without custom cards it shows the three newest blog posts with featured images. Clear the title to hide it.', 'ltt-dive-in' ),
					),
				),
				$driver_fields,
				array(
					array(
						'key'          => 'field_ltt_dive_in_search_driver_cards',
						'label'        => __( 'Cards', 'ltt-dive-in' ),
						'name'         => 'ltt_dive_in_search_driver_cards',
						'type'         => 'repeater',
						'instructions' => __( 'Optional. Add up to three cards. Leave empty to show the three newest blog posts with featured images.', 'ltt-dive-in' ),
						'min'          => 0,
						'max'          => 3,
						'layout'       => 'block',
						'button_label' => __( 'Add card', 'ltt-dive-in' ),
						'collapsed'    => 'field_ltt_dive_in_search_driver_card_title',
						'sub_fields'   => array(
							array(
								'key'           => 'field_ltt_dive_in_search_driver_card_image',
								'label'         => __( 'Background image', 'ltt-dive-in' ),
								'name'          => 'image',
								'type'          => 'image',
								'instructions'  => __( 'Choose a decorative image to accompany the card title.', 'ltt-dive-in' ),
								'required'      => 1,
								'return_format' => 'id',
								'preview_size'  => 'medium',
								'library'       => 'all',
								'mime_types'    => 'jpg,jpeg,png,webp',
							),
							array(
								'key'       => 'field_ltt_dive_in_search_driver_card_title',
								'label'     => __( 'Title', 'ltt-dive-in' ),
								'name'      => 'title',
								'type'      => 'text',
								'required'  => 1,
								'maxlength' => 50,
							),
							array(
								'key'       => 'field_ltt_dive_in_search_driver_card_copy',
								'label'     => __( 'Short copy', 'ltt-dive-in' ),
								'name'      => 'copy',
								'type'      => 'textarea',
								'rows'      => 3,
								'maxlength' => 150,
								'new_lines' => '',
							),
							array(
								'key'           => 'field_ltt_dive_in_search_driver_card_cta',
								'label'         => __( 'Button', 'ltt-dive-in' ),
								'name'          => 'cta',
								'type'          => 'link',
								'instructions'  => __( 'Optional. Choose a descriptive label and destination.', 'ltt-dive-in' ),
								'return_format' => 'array',
							),
						),
					),
				)
			),
			'location'              => array(
				array(
					array(
						'param'    => 'options_page',
						'operator' => '==',
						'value'    => 'ltt-dive-in-search-settings',
					),
				),
			),
			'position'              => 'normal',
			'style'                 => 'default',
			'label_placement'       => 'top',
			'instruction_placement' => 'label',
			'active'                => true,
		)
	);
}
add_action( 'acf/init', 'ltt_dive_in_register_search_settings' );

/**
 * Get the header background chosen for the search page.
 *
 * @return string `gradient` (the design default) or `solid`.
 */
function ltt_dive_in_get_search_header_background() {
	// Read by field key so an unsaved screen still uses the default.
	$background = function_exists( 'get_field' ) ? get_field( 'field_ltt_dive_in_search_header_background', 'option' ) : '';

	return 'solid' === $background ? 'solid' : 'gradient';
}

/**
 * Get the search hero background image markup.
 *
 * Uses the image chosen on Settings → Search Page, or the bundled lake photo.
 * The image is decorative: the hero's heading and search field carry meaning.
 *
 * @return string Image HTML.
 */
function ltt_dive_in_get_search_hero_image() {
	$attributes = array(
		'class'         => 'search-hero__image',
		'alt'           => '',
		'loading'       => 'eager',
		'decoding'      => 'async',
		'fetchpriority' => 'high',
		'sizes'         => '100vw',
	);

	$id = function_exists( 'get_field' ) ? absint( get_field( 'field_ltt_dive_in_search_hero_image', 'option', false ) ) : 0;
	if ( $id && wp_attachment_is_image( $id ) ) {
		$html = wp_get_attachment_image( $id, 'full', false, $attributes );
		if ( $html ) {
			return $html;
		}
	}

	return sprintf(
		'<img class="%1$s" src="%2$s" srcset="%3$s 960w, %2$s 1920w" sizes="100vw" width="1920" height="1280" alt="" loading="eager" decoding="async" fetchpriority="high">',
		esc_attr( $attributes['class'] ),
		esc_url( get_theme_file_uri( 'assets/images/search/search-hero.webp' ) ),
		esc_url( get_theme_file_uri( 'assets/images/search/search-hero-960.webp' ) )
	);
}

/**
 * Get the no-results icon markup.
 *
 * Uses the icon chosen on Settings → Search Page, or the bundled lake icon.
 * The icon is decorative: the message below it carries the meaning.
 *
 * @return string Image HTML.
 */
function ltt_dive_in_get_search_empty_icon() {
	$id = function_exists( 'get_field' ) ? absint( get_field( 'field_ltt_dive_in_search_empty_icon', 'option', false ) ) : 0;
	if ( $id && 'attachment' === get_post_type( $id ) && in_array( get_post_mime_type( $id ), array( 'image/svg+xml', 'image/png', 'image/webp' ), true ) ) {
		$html = wp_get_attachment_image(
			$id,
			'medium',
			false,
			array(
				'class'   => 'search-page__empty-icon',
				'alt'     => '',
				'loading' => 'lazy',
			)
		);
		if ( $html ) {
			return $html;
		}
	}

	return sprintf(
		'<img class="search-page__empty-icon" src="%s" width="77" height="60" alt="" loading="lazy">',
		esc_url( get_theme_file_uri( 'assets/images/search/no-results-icon.svg' ) )
	);
}

/**
 * Get the no-results message.
 *
 * @return string Plain text.
 */
function ltt_dive_in_get_search_empty_message() {
	// Read by field key so an unsaved screen still uses the default.
	$message = function_exists( 'get_field' ) ? trim( (string) get_field( 'field_ltt_dive_in_search_empty_message', 'option' ) ) : '';

	return '' !== $message ? $message : __( 'No results yet, curious for something else? Try searching again.', 'ltt-dive-in' );
}

/**
 * Get the search page "See More" Page Driver.
 *
 * @return array|null Template-part arguments for page-driver-cluster, or null when nothing renders.
 */
function ltt_dive_in_get_search_page_driver() {
	static $driver = false;

	if ( false !== $driver ) {
		return $driver;
	}

	$driver = null;
	if ( ! function_exists( 'get_field' ) ) {
		return $driver;
	}

	// Read by field key so unsaved settings still use their default values.
	$prefix = 'field_ltt_dive_in_search_driver';
	$title  = trim( (string) get_field( $prefix . '_title', 'option' ) );
	$cards  = get_field( $prefix . '_cards', 'option' );
	$cards  = is_array( $cards ) ? array_slice( array_values( array_filter( $cards, static function ( $card ) {
		return is_array( $card ) && '' !== trim( (string) ( $card['title'] ?? '' ) );
	} ) ), 0, 3 ) : array();

	// Without custom cards, show the three newest posts with featured images.
	if ( ! $cards && function_exists( 'ltt_dive_in_post_driver_cards_from_posts' ) ) {
		$cards = ltt_dive_in_post_driver_cards_from_posts(
			get_posts(
				array(
					'post_type'           => 'post',
					'post_status'         => 'publish',
					'posts_per_page'      => 3,
					'ignore_sticky_posts' => true,
					'no_found_rows'       => true,
					'fields'              => 'ids',
					'meta_query'          => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Small, bounded query; cards need a featured image.
						array(
							'key'     => '_thumbnail_id',
							'compare' => 'EXISTS',
						),
					),
				)
			)
		);
	}

	if ( '' === $title || ! $cards ) {
		return $driver;
	}

	$driver = array(
		'id'    => 'search-page-driver',
		'tag'   => (string) get_field( $prefix . '_tag', 'option' ),
		'title' => $title,
		'body'  => (string) get_field( $prefix . '_body', 'option' ),
		'cards' => $cards,
		'navy'  => 'navy' === get_field( $prefix . '_background', 'option' ),
		'full'  => true,
	);

	return $driver;
}
