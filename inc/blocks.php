<?php
/**
 * Theme-owned block registration.
 *
 * @package LTT_Dive_In
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register assets referenced by dynamic block metadata.
 *
 * The public enqueue callback may enqueue these same handles. Registering them
 * on init makes them available when WordPress resolves conditional block assets.
 */
function ltt_dive_in_register_block_assets() {
	$style_path            = LTT_DIVE_IN_DIR . '/assets/css/main.css';
	$buttons_style_path    = LTT_DIVE_IN_DIR . '/assets/css/components/buttons.css';
	$tags_style_path       = LTT_DIVE_IN_DIR . '/assets/css/components/tags.css';
	$select_style_path     = LTT_DIVE_IN_DIR . '/assets/css/components/select.css';
	$category_selection_style_path = LTT_DIVE_IN_DIR . '/assets/css/components/category-selection.css';
	$activities_style_path = LTT_DIVE_IN_DIR . '/assets/css/components/home-activities.css';
	$accordion_style_path  = LTT_DIVE_IN_DIR . '/assets/css/components/accordions.css';
	$accordion_script_path = LTT_DIVE_IN_DIR . '/assets/js/components/accordion.js';

	// In admin, main.css is supplied as a scoped editor style, not a global
	// dependency: its element selectors must not reach media dialogs or admin UI.
	$foundation_dependencies = is_admin() ? array() : array( 'ltt-dive-in-style' );

	if ( ! wp_style_is( 'ltt-dive-in-style', 'registered' ) ) {
		wp_register_style(
			'ltt-dive-in-style',
			LTT_DIVE_IN_URI . '/assets/css/main.css',
			array(),
			file_exists( $style_path ) ? (string) filemtime( $style_path ) : LTT_DIVE_IN_VERSION
		);
	}

	if ( ! wp_style_is( 'ltt-dive-in-buttons', 'registered' ) ) {
		wp_register_style(
			'ltt-dive-in-buttons',
			LTT_DIVE_IN_URI . '/assets/css/components/buttons.css',
			$foundation_dependencies,
			file_exists( $buttons_style_path ) ? (string) filemtime( $buttons_style_path ) : LTT_DIVE_IN_VERSION
		);
	}

	if ( ! wp_style_is( 'ltt-dive-in-tags', 'registered' ) ) {
		wp_register_style(
			'ltt-dive-in-tags',
			LTT_DIVE_IN_URI . '/assets/css/components/tags.css',
			$foundation_dependencies,
			file_exists( $tags_style_path ) ? (string) filemtime( $tags_style_path ) : LTT_DIVE_IN_VERSION
		);
	}

	if ( ! wp_style_is( 'ltt-dive-in-select', 'registered' ) ) {
		wp_register_style(
			'ltt-dive-in-select',
			LTT_DIVE_IN_URI . '/assets/css/components/select.css',
			$foundation_dependencies,
			file_exists( $select_style_path ) ? (string) filemtime( $select_style_path ) : LTT_DIVE_IN_VERSION
		);
	}

	if ( ! wp_style_is( 'ltt-dive-in-checkbox-bubble', 'registered' ) ) {
		$checkbox_style_path = LTT_DIVE_IN_DIR . '/assets/css/components/checkbox-bubble.css';
		wp_register_style(
			'ltt-dive-in-checkbox-bubble',
			LTT_DIVE_IN_URI . '/assets/css/components/checkbox-bubble.css',
			$foundation_dependencies,
			file_exists( $checkbox_style_path ) ? (string) filemtime( $checkbox_style_path ) : LTT_DIVE_IN_VERSION
		);
	}

	if ( ! wp_style_is( 'ltt-dive-in-category-selection', 'registered' ) ) {
		wp_register_style(
			'ltt-dive-in-category-selection',
			LTT_DIVE_IN_URI . '/assets/css/components/category-selection.css',
			$foundation_dependencies,
			file_exists( $category_selection_style_path ) ? (string) filemtime( $category_selection_style_path ) : LTT_DIVE_IN_VERSION
		);
	}

	if ( ! wp_style_is( 'ltt-dive-in-accordions', 'registered' ) ) {
		wp_register_style(
			'ltt-dive-in-accordions',
			LTT_DIVE_IN_URI . '/assets/css/components/accordions.css',
			array_merge( $foundation_dependencies, array( 'ltt-dive-in-buttons' ) ),
			file_exists( $accordion_style_path ) ? (string) filemtime( $accordion_style_path ) : LTT_DIVE_IN_VERSION
		);
	}

	if ( ! wp_script_is( 'ltt-dive-in-accordion', 'registered' ) ) {
		wp_register_script(
			'ltt-dive-in-accordion',
			LTT_DIVE_IN_URI . '/assets/js/components/accordion.js',
			array(),
			file_exists( $accordion_script_path ) ? (string) filemtime( $accordion_script_path ) : LTT_DIVE_IN_VERSION,
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
	}
}
add_action( 'init', 'ltt_dive_in_register_block_assets', 5 );

/**
 * Add a dedicated category for theme blocks in the editor inserter.
 *
 * @param array[] $categories Existing block categories.
 * @return array[]
 */
function ltt_dive_in_block_categories( $categories ) {
	array_unshift(
		$categories,
		array(
			'slug'  => 'ltt-blocks',
			'title' => __( 'LTT Blocks', 'ltt-dive-in' ),
		)
	);

	return $categories;
}
add_filter( 'block_categories_all', 'ltt_dive_in_block_categories' );

/**
 * Register theme-owned ACF blocks and their assets.
 */
function ltt_dive_in_register_blocks() {
	$style_path                        = LTT_DIVE_IN_DIR . '/assets/css/components/page-drivers.css';
	$feature_image_style_path          = LTT_DIVE_IN_DIR . '/assets/css/components/feature-image-driver.css';
	$static_image_cluster_style_path   = LTT_DIVE_IN_DIR . '/assets/css/components/static-image-cluster.css';
	$static_image_cluster_script_path  = LTT_DIVE_IN_DIR . '/assets/js/components/static-image-cluster.js';
	$photoswipe_style_path             = LTT_DIVE_IN_DIR . '/assets/vendor/photoswipe/photoswipe.css';
	$photoswipe_lightbox_style_path    = LTT_DIVE_IN_DIR . '/assets/css/components/photoswipe-lightbox.css';
	$photoswipe_lightbox_script_path   = LTT_DIVE_IN_DIR . '/assets/js/components/photoswipe-lightbox.js';
	$activities_style_path             = LTT_DIVE_IN_DIR . '/assets/css/components/home-activities.css';
	$script_path                       = LTT_DIVE_IN_DIR . '/assets/js/components/page-drivers.js';
	$carousel_style_path               = LTT_DIVE_IN_DIR . '/assets/css/vendor/swiper-bundle.min.css';
	$carousel_script_path              = LTT_DIVE_IN_DIR . '/assets/js/vendor/swiper-bundle.min.js';
	$carousel_init_path                = LTT_DIVE_IN_DIR . '/assets/js/components/page-drivers-carousel.js';
	$feature_image_carousel_init_path = LTT_DIVE_IN_DIR . '/assets/js/components/feature-image-driver-carousel.js';
	$slider_navigation_style_path      = LTT_DIVE_IN_DIR . '/assets/css/components/slider-navigation.css';
	$carousel_indicators_style_path    = LTT_DIVE_IN_DIR . '/assets/css/components/carousel-indicators.css';
	$page_driver_path                  = LTT_DIVE_IN_DIR . '/blocks/page-drivers';
	$feature_image_driver_path         = LTT_DIVE_IN_DIR . '/blocks/feature-image-driver';
	$static_image_cluster_path          = LTT_DIVE_IN_DIR . '/blocks/static-image-cluster';
	$activities_path                   = LTT_DIVE_IN_DIR . '/blocks/activities';
	$accordion_path                    = LTT_DIVE_IN_DIR . '/blocks/faq';
	$team_style_path                   = LTT_DIVE_IN_DIR . '/assets/css/components/meet-the-team.css';
	$team_path                         = LTT_DIVE_IN_DIR . '/blocks/team';
	$content_module_style_path         = LTT_DIVE_IN_DIR . '/assets/css/components/content-module.css';
	$content_module_script_path        = LTT_DIVE_IN_DIR . '/assets/js/components/content-module.js';
	$content_module_path               = LTT_DIVE_IN_DIR . '/blocks/content-module';
	$video_module_style_path           = LTT_DIVE_IN_DIR . '/assets/css/components/video-module.css';
	$video_module_script_path          = LTT_DIVE_IN_DIR . '/assets/js/components/video-module.js';
	$video_module_path                 = LTT_DIVE_IN_DIR . '/blocks/video-module';

	ltt_dive_in_register_block_assets();

	$page_cluster_style = LTT_DIVE_IN_DIR . '/assets/css/components/page-cluster.css';
	$page_cluster_script = LTT_DIVE_IN_DIR . '/assets/js/components/page-cluster.js';
	wp_register_style( 'ltt-dive-in-page-cluster', LTT_DIVE_IN_URI . '/assets/css/components/page-cluster.css', array( 'ltt-dive-in-buttons', 'ltt-dive-in-slider-navigation', 'ltt-dive-in-carousel-indicators' ), (string) filemtime( $page_cluster_style ) );
	wp_register_script( 'ltt-dive-in-page-cluster', LTT_DIVE_IN_URI . '/assets/js/components/page-cluster.js', array( 'ltt-dive-in-swiper' ), (string) filemtime( $page_cluster_script ), array( 'strategy' => 'defer', 'in_footer' => true ) );
	wp_localize_script(
		'ltt-dive-in-page-cluster',
		'ltt_dive_in_page_cluster',
		array(
			'goToFeature' => __( 'Go to feature %d', 'ltt-dive-in' ),
			'previous'    => __( 'Previous feature', 'ltt-dive-in' ),
			'next'        => __( 'Next feature', 'ltt-dive-in' ),
		)
	);
	register_block_type( LTT_DIVE_IN_DIR . '/blocks/page-cluster' );

	wp_register_style( 'ltt-dive-in-page-drivers', LTT_DIVE_IN_URI . '/assets/css/components/page-drivers.css', array( 'ltt-dive-in-buttons', 'ltt-dive-in-select', 'ltt-dive-in-tags' ), file_exists( $style_path ) ? (string) filemtime( $style_path ) : LTT_DIVE_IN_VERSION );
	wp_register_script( 'ltt-dive-in-page-drivers', LTT_DIVE_IN_URI . '/assets/js/components/page-drivers.js', array(), file_exists( $script_path ) ? (string) filemtime( $script_path ) : LTT_DIVE_IN_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
	wp_register_style( 'ltt-dive-in-swiper', LTT_DIVE_IN_URI . '/assets/css/vendor/swiper-bundle.min.css', array(), file_exists( $carousel_style_path ) ? (string) filemtime( $carousel_style_path ) : LTT_DIVE_IN_VERSION );
	wp_register_style( 'ltt-dive-in-slider-navigation', LTT_DIVE_IN_URI . '/assets/css/components/slider-navigation.css', array(), file_exists( $slider_navigation_style_path ) ? (string) filemtime( $slider_navigation_style_path ) : LTT_DIVE_IN_VERSION );
	wp_register_style( 'ltt-dive-in-carousel-indicators', LTT_DIVE_IN_URI . '/assets/css/components/carousel-indicators.css', array(), file_exists( $carousel_indicators_style_path ) ? (string) filemtime( $carousel_indicators_style_path ) : LTT_DIVE_IN_VERSION );
	wp_register_script( 'ltt-dive-in-swiper', LTT_DIVE_IN_URI . '/assets/js/vendor/swiper-bundle.min.js', array(), file_exists( $carousel_script_path ) ? (string) filemtime( $carousel_script_path ) : LTT_DIVE_IN_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
	wp_register_script( 'ltt-dive-in-page-drivers-carousel', LTT_DIVE_IN_URI . '/assets/js/components/page-drivers-carousel.js', array( 'ltt-dive-in-swiper' ), file_exists( $carousel_init_path ) ? (string) filemtime( $carousel_init_path ) : LTT_DIVE_IN_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
	wp_register_style( 'ltt-dive-in-photoswipe', LTT_DIVE_IN_URI . '/assets/vendor/photoswipe/photoswipe.css', array(), file_exists( $photoswipe_style_path ) ? (string) filemtime( $photoswipe_style_path ) : LTT_DIVE_IN_VERSION );
	wp_register_style( 'ltt-dive-in-photoswipe-lightbox', LTT_DIVE_IN_URI . '/assets/css/components/photoswipe-lightbox.css', array( 'ltt-dive-in-photoswipe' ), file_exists( $photoswipe_lightbox_style_path ) ? (string) filemtime( $photoswipe_lightbox_style_path ) : LTT_DIVE_IN_VERSION );
	wp_register_script( 'ltt-dive-in-photoswipe-lightbox', LTT_DIVE_IN_URI . '/assets/js/components/photoswipe-lightbox.js', array(), file_exists( $photoswipe_lightbox_script_path ) ? (string) filemtime( $photoswipe_lightbox_script_path ) : LTT_DIVE_IN_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
	wp_register_style(
		'ltt-dive-in-feature-image-driver',
		LTT_DIVE_IN_URI . '/assets/css/components/feature-image-driver.css',
		array( 'ltt-dive-in-buttons', 'ltt-dive-in-tags' ),
		file_exists( $feature_image_style_path ) ? (string) filemtime( $feature_image_style_path ) : LTT_DIVE_IN_VERSION
	);
	wp_register_script( 'ltt-dive-in-feature-image-driver-carousel', LTT_DIVE_IN_URI . '/assets/js/components/feature-image-driver-carousel.js', array( 'ltt-dive-in-swiper' ), file_exists( $feature_image_carousel_init_path ) ? (string) filemtime( $feature_image_carousel_init_path ) : LTT_DIVE_IN_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
	wp_register_style(
		'ltt-dive-in-static-image-cluster',
		LTT_DIVE_IN_URI . '/assets/css/components/static-image-cluster.css',
		array( 'ltt-dive-in-buttons', 'ltt-dive-in-swiper', 'ltt-dive-in-slider-navigation', 'ltt-dive-in-carousel-indicators', 'ltt-dive-in-photoswipe-lightbox' ),
		file_exists( $static_image_cluster_style_path ) ? (string) filemtime( $static_image_cluster_style_path ) : LTT_DIVE_IN_VERSION
	);
	wp_register_script(
		'ltt-dive-in-static-image-cluster',
		LTT_DIVE_IN_URI . '/assets/js/components/static-image-cluster.js',
		array( 'ltt-dive-in-swiper', 'ltt-dive-in-photoswipe-lightbox' ),
		file_exists( $static_image_cluster_script_path ) ? (string) filemtime( $static_image_cluster_script_path ) : LTT_DIVE_IN_VERSION,
		array( 'strategy' => 'defer', 'in_footer' => true )
	);
	wp_localize_script(
		'ltt-dive-in-static-image-cluster',
		'ltt_dive_in_static_image_cluster',
		array(
			'loadMoreEndpoint' => rest_url( 'ltt-dive-in/v1/static-image-cluster-images' ),
			'previousImages' => __( 'Previous images', 'ltt-dive-in' ),
			'nextImages'     => __( 'Next images', 'ltt-dive-in' ),
			'loading'        => __( 'Loading…', 'ltt-dive-in' ),
			'readMore'       => __( 'Read more', 'ltt-dive-in' ),
			'readLess'       => __( 'Read less', 'ltt-dive-in' ),
			'imageError'     => __( 'This image could not be loaded. Select it again to retry.', 'ltt-dive-in' ),
			/* translators: 1: image position; 2: image title or alternative text. */
			'selectedImage'  => __( 'Image %1$d selected: %2$s', 'ltt-dive-in' ),
			/* translators: %d: gallery position. */
			'goToPosition'   => __( 'Go to gallery position %d', 'ltt-dive-in' ),
		)
	);
	wp_localize_script(
		'ltt-dive-in-feature-image-driver-carousel',
		'ltt_dive_in_feature_image_driver',
		array(
			'previousSlide' => __( 'Previous feature', 'ltt-dive-in' ),
			'nextSlide'     => __( 'Next feature', 'ltt-dive-in' ),
			'goToSlide'     => __( 'Go to feature %d', 'ltt-dive-in' ),
		)
	);
	wp_localize_script( 'ltt-dive-in-page-drivers', 'ltt_dive_in_page_drivers', array( 'destinationSingular' => __( 'destination shown.', 'ltt-dive-in' ), 'destinationPlural' => __( 'destinations shown.', 'ltt-dive-in' ) ) );
	wp_localize_script(
		'ltt-dive-in-page-drivers-carousel',
		'ltt_dive_in_page_driver_carousel',
		array(
			/* translators: %s: month name. */
			'goToMonth'       => __( 'Go to %s', 'ltt-dive-in' ),
			/* translators: %d: destination position. */
			'goToDestination' => __( 'Go to destination %d', 'ltt-dive-in' ),
			/* translators: %s: month name. */
			'monthShown'      => __( '%s shown.', 'ltt-dive-in' ),
			'previous'        => __( 'Previous destinations', 'ltt-dive-in' ),
			'next'            => __( 'Next destinations', 'ltt-dive-in' ),
			'previousMonth'   => __( 'Previous month', 'ltt-dive-in' ),
			'nextMonth'       => __( 'Next month', 'ltt-dive-in' ),
		)
	);

	if ( file_exists( $page_driver_path . '/block.json' ) ) {
		register_block_type( $page_driver_path );
	}

	if ( file_exists( $feature_image_driver_path . '/block.json' ) ) {
		register_block_type( $feature_image_driver_path );
	}

	if ( file_exists( $static_image_cluster_path . '/block.json' ) ) {
		register_block_type( $static_image_cluster_path );
	}

	if ( ! wp_style_is( 'ltt-dive-in-home-activities', 'registered' ) ) {
		wp_register_style(
			'ltt-dive-in-home-activities',
			LTT_DIVE_IN_URI . '/assets/css/components/home-activities.css',
			array( 'ltt-dive-in-buttons', 'ltt-dive-in-tags' ),
			file_exists( $activities_style_path ) ? (string) filemtime( $activities_style_path ) : LTT_DIVE_IN_VERSION
		);
	}

	if ( file_exists( $activities_path . '/block.json' ) ) {
		register_block_type( $activities_path );
	}

	if ( file_exists( $accordion_path . '/block.json' ) ) {
		register_block_type( $accordion_path );
	}

	if ( ! wp_style_is( 'ltt-dive-in-team', 'registered' ) ) {
		wp_register_style(
			'ltt-dive-in-team',
			LTT_DIVE_IN_URI . '/assets/css/components/meet-the-team.css',
			array( 'ltt-dive-in-buttons', 'ltt-dive-in-tags' ),
			file_exists( $team_style_path ) ? (string) filemtime( $team_style_path ) : LTT_DIVE_IN_VERSION
		);
	}

	if ( file_exists( $team_path . '/block.json' ) ) {
		register_block_type( $team_path );
	}

	wp_register_style(
		'ltt-dive-in-content-module',
		LTT_DIVE_IN_URI . '/assets/css/components/content-module.css',
		array( 'ltt-dive-in-buttons', 'ltt-dive-in-tags' ),
		file_exists( $content_module_style_path ) ? (string) filemtime( $content_module_style_path ) : LTT_DIVE_IN_VERSION
	);
	wp_register_script(
		'ltt-dive-in-content-module',
		LTT_DIVE_IN_URI . '/assets/js/components/content-module.js',
		array(),
		file_exists( $content_module_script_path ) ? (string) filemtime( $content_module_script_path ) : LTT_DIVE_IN_VERSION,
		array( 'in_footer' => true )
	);

	if ( file_exists( $content_module_path . '/block.json' ) ) {
		register_block_type( $content_module_path );
	}

	$testimonials_style_path  = LTT_DIVE_IN_DIR . '/assets/css/components/testimonials.css';
	$testimonials_script_path = LTT_DIVE_IN_DIR . '/assets/js/components/testimonials.js';
	$testimonials_path        = LTT_DIVE_IN_DIR . '/blocks/testimonials';

	// Carousel styles are not dependencies here so a single-testimonial block
	// does not load Swiper; they are enqueued only for multi-testimonial blocks.
	wp_register_style( 'ltt-dive-in-testimonials', LTT_DIVE_IN_URI . '/assets/css/components/testimonials.css', array(), file_exists( $testimonials_style_path ) ? (string) filemtime( $testimonials_style_path ) : LTT_DIVE_IN_VERSION );
	wp_register_script( 'ltt-dive-in-testimonials', LTT_DIVE_IN_URI . '/assets/js/components/testimonials.js', array( 'ltt-dive-in-swiper' ), file_exists( $testimonials_script_path ) ? (string) filemtime( $testimonials_script_path ) : LTT_DIVE_IN_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
	wp_localize_script(
		'ltt-dive-in-testimonials',
		'ltt_dive_in_testimonials',
		array(
			'carousel'   => __( 'carousel', 'ltt-dive-in' ),
			'slide'      => __( 'slide', 'ltt-dive-in' ),
			/* translators: Swiper replaces {{index}} and {{slidesLength}}; keep both placeholders. */
			'slideLabel' => __( '{{index}} of {{slidesLength}}', 'ltt-dive-in' ),
			'previous'   => __( 'Previous testimonial', 'ltt-dive-in' ),
			'next'       => __( 'Next testimonial', 'ltt-dive-in' ),
			/* translators: Swiper replaces {{index}}; keep the placeholder. */
			'goTo'       => __( 'Go to testimonial {{index}}', 'ltt-dive-in' ),
		)
	);

	if ( file_exists( $testimonials_path . '/block.json' ) ) {
		register_block_type( $testimonials_path );
	}

	wp_register_style(
		'ltt-dive-in-video-module',
		LTT_DIVE_IN_URI . '/assets/css/components/video-module.css',
		array( 'ltt-dive-in-buttons', 'ltt-dive-in-category-selection', 'ltt-dive-in-slider-navigation', 'ltt-dive-in-tags' ),
		file_exists( $video_module_style_path ) ? (string) filemtime( $video_module_style_path ) : LTT_DIVE_IN_VERSION
	);
	wp_register_script(
		'ltt-dive-in-video-module',
		LTT_DIVE_IN_URI . '/assets/js/components/video-module.js',
		array(),
		file_exists( $video_module_script_path ) ? (string) filemtime( $video_module_script_path ) : LTT_DIVE_IN_VERSION,
		array( 'strategy' => 'defer', 'in_footer' => true )
	);
	wp_localize_script(
		'ltt-dive-in-video-module',
		'ltt_dive_in_video_module',
		array(
			'carousel'   => __( 'video carousel', 'ltt-dive-in' ),
			'slide'      => __( 'video', 'ltt-dive-in' ),
			'slideLabel' => __( '{{index}} of {{slidesLength}}', 'ltt-dive-in' ),
			'previous'   => __( 'Previous video', 'ltt-dive-in' ),
			'next'       => __( 'Next video', 'ltt-dive-in' ),
			'goTo'       => __( 'Go to video {{index}}', 'ltt-dive-in' ),
			'playerTitle' => __( 'Video player', 'ltt-dive-in' ),
		)
	);

	if ( file_exists( $video_module_path . '/block.json' ) ) {
		register_block_type( $video_module_path );
	}

	$event_card_style_path    = LTT_DIVE_IN_DIR . '/assets/css/components/event-card.css';
	$event_driver_style_path  = LTT_DIVE_IN_DIR . '/assets/css/components/event-driver.css';
	$event_driver_script_path = LTT_DIVE_IN_DIR . '/assets/js/components/event-driver.js';
	$event_driver_path        = LTT_DIVE_IN_DIR . '/blocks/event-driver';

	if ( ! wp_style_is( 'ltt-dive-in-search-bar', 'registered' ) ) {
		$search_bar_style_path = LTT_DIVE_IN_DIR . '/assets/css/components/search-bar.css';

		// Matches the public registration in inc/enqueue.php; main.css is not a dependency in admin.
		wp_register_style( 'ltt-dive-in-search-bar', LTT_DIVE_IN_URI . '/assets/css/components/search-bar.css', is_admin() ? array() : array( 'ltt-dive-in-style' ), file_exists( $search_bar_style_path ) ? (string) filemtime( $search_bar_style_path ) : LTT_DIVE_IN_VERSION );
	}

	wp_register_style( 'ltt-dive-in-event-card', LTT_DIVE_IN_URI . '/assets/css/components/event-card.css', array( 'ltt-dive-in-tags' ), file_exists( $event_card_style_path ) ? (string) filemtime( $event_card_style_path ) : LTT_DIVE_IN_VERSION );
	// Every variant is a Swiper carousel at some breakpoint, so Swiper is a direct dependency.
	wp_register_style(
		'ltt-dive-in-event-driver',
		LTT_DIVE_IN_URI . '/assets/css/components/event-driver.css',
		array( 'ltt-dive-in-swiper', 'ltt-dive-in-slider-navigation', 'ltt-dive-in-carousel-indicators', 'ltt-dive-in-buttons', 'ltt-dive-in-select', 'ltt-dive-in-search-bar', 'ltt-dive-in-event-card', 'ltt-dive-in-checkbox-bubble' ),
		file_exists( $event_driver_style_path ) ? (string) filemtime( $event_driver_style_path ) : LTT_DIVE_IN_VERSION
	);
	wp_register_script(
		'ltt-dive-in-event-driver',
		LTT_DIVE_IN_URI . '/assets/js/components/event-driver.js',
		array( 'ltt-dive-in-swiper', 'ltt-dive-in-select' ),
		file_exists( $event_driver_script_path ) ? (string) filemtime( $event_driver_script_path ) : LTT_DIVE_IN_VERSION,
		array( 'strategy' => 'defer', 'in_footer' => true )
	);
	wp_localize_script(
		'ltt-dive-in-event-driver',
		'ltt_dive_in_event_driver',
		array(
			'endpoint'     => rest_url( 'ltt-dive-in/v1/event-driver-events' ),
			'carousel'     => __( 'carousel', 'ltt-dive-in' ),
			'slide'        => __( 'slide', 'ltt-dive-in' ),
			/* translators: Swiper replaces {{index}} and {{slidesLength}}; keep both placeholders. */
			'slideLabel'   => __( '{{index}} of {{slidesLength}}', 'ltt-dive-in' ),
			/* translators: Swiper replaces {{index}}; keep the placeholder. */
			'goToEvent'    => __( 'Go to event {{index}}', 'ltt-dive-in' ),
			/* translators: Swiper replaces {{index}}; keep the placeholder. */
			'goToFeatured' => __( 'Go to featured event {{index}}', 'ltt-dive-in' ),
			'loading'      => __( 'Loading events…', 'ltt-dive-in' ),
			'loadingMore'  => __( 'Loading more events…', 'ltt-dive-in' ),
			/* translators: 1: number of events shown, 2: total matching events. */
			'showing'      => __( 'Showing %1$d of %2$d events.', 'ltt-dive-in' ),
			/* translators: %d: number of events added. */
			'loaded'       => __( '%d more events loaded.', 'ltt-dive-in' ),
			'noResults'    => __( 'No events match your filters.', 'ltt-dive-in' ),
			'error'        => __( 'Events could not be loaded. Please try again.', 'ltt-dive-in' ),
		)
	);

	if ( file_exists( $event_driver_path . '/block.json' ) ) {
		register_block_type( $event_driver_path );
	}

	$story_card_style_path       = LTT_DIVE_IN_DIR . '/assets/css/components/story-card.css';
	$story_drivers_style_path    = LTT_DIVE_IN_DIR . '/assets/css/components/story-drivers.css';
	$story_drivers_script_path   = LTT_DIVE_IN_DIR . '/assets/js/components/story-drivers.js';
	$story_drivers_carousel_path = LTT_DIVE_IN_DIR . '/assets/js/components/story-drivers-carousel.js';
	$story_drivers_path          = LTT_DIVE_IN_DIR . '/blocks/story-drivers';

	wp_register_style( 'ltt-dive-in-story-card', LTT_DIVE_IN_URI . '/assets/css/components/story-card.css', array( 'ltt-dive-in-tags' ), file_exists( $story_card_style_path ) ? (string) filemtime( $story_card_style_path ) : LTT_DIVE_IN_VERSION );
	// Swiper styles are enqueued separately, only for the slideshow and carousel layouts.
	wp_register_style(
		'ltt-dive-in-story-drivers',
		LTT_DIVE_IN_URI . '/assets/css/components/story-drivers.css',
		array( 'ltt-dive-in-story-card', 'ltt-dive-in-buttons', 'ltt-dive-in-tags', 'ltt-dive-in-select', 'ltt-dive-in-search-bar', 'ltt-dive-in-category-selection', 'ltt-dive-in-slider-navigation', 'ltt-dive-in-carousel-indicators' ),
		file_exists( $story_drivers_style_path ) ? (string) filemtime( $story_drivers_style_path ) : LTT_DIVE_IN_VERSION
	);
	wp_register_script( 'ltt-dive-in-story-drivers', LTT_DIVE_IN_URI . '/assets/js/components/story-drivers.js', array(), file_exists( $story_drivers_script_path ) ? (string) filemtime( $story_drivers_script_path ) : LTT_DIVE_IN_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
	wp_localize_script(
		'ltt-dive-in-story-drivers',
		'ltt_dive_in_story_drivers',
		array(
			'endpoint'  => rest_url( 'ltt-dive-in/v1/story-driver-stories' ),
			'loading'   => __( 'Loading stories…', 'ltt-dive-in' ),
			/* translators: 1: number of stories shown, 2: total matching stories. */
			'showing'   => __( 'Showing %1$d of %2$d stories.', 'ltt-dive-in' ),
			/* translators: %d: number of stories added. */
			'loaded'    => __( '%d more stories loaded.', 'ltt-dive-in' ),
			'noResults' => __( 'No stories match your filters.', 'ltt-dive-in' ),
			'error'     => __( 'Stories could not be loaded. Please try again.', 'ltt-dive-in' ),
		)
	);
	wp_register_script( 'ltt-dive-in-story-drivers-carousel', LTT_DIVE_IN_URI . '/assets/js/components/story-drivers-carousel.js', array( 'ltt-dive-in-swiper' ), file_exists( $story_drivers_carousel_path ) ? (string) filemtime( $story_drivers_carousel_path ) : LTT_DIVE_IN_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
	wp_localize_script(
		'ltt-dive-in-story-drivers-carousel',
		'ltt_dive_in_story_drivers_carousel',
		array(
			'previousStory'   => __( 'Previous story', 'ltt-dive-in' ),
			'nextStory'       => __( 'Next story', 'ltt-dive-in' ),
			/* translators: %d: story position in the slideshow. */
			'goToStory'       => __( 'Go to story %d', 'ltt-dive-in' ),
			'previousStories' => __( 'Previous stories', 'ltt-dive-in' ),
			'nextStories'     => __( 'Next stories', 'ltt-dive-in' ),
			/* translators: %d: number of stories shown (always 1). */
			'storyShown'      => __( '%d story shown.', 'ltt-dive-in' ),
			/* translators: %d: number of stories shown. */
			'storiesShown'    => __( '%d stories shown.', 'ltt-dive-in' ),
		)
	);

	if ( file_exists( $story_drivers_path . '/block.json' ) ) {
		register_block_type( $story_drivers_path );
	}

	$map_style_path  = LTT_DIVE_IN_DIR . '/assets/css/components/map.css';
	$map_script_path = LTT_DIVE_IN_DIR . '/assets/js/components/map.js';
	$map_path        = LTT_DIVE_IN_DIR . '/blocks/map';
	$mapbox_gl_url   = 'https://api.mapbox.com/mapbox-gl-js/v' . LTT_DIVE_IN_MAPBOX_GL_VERSION;

	// Mapbox GL JS and its stylesheet are loaded from Mapbox's CDN, and only on pages with a Map block.
	// map.js fetches both when a map nears the viewport, so they stay off the initial load.
	wp_register_style( 'ltt-dive-in-map', LTT_DIVE_IN_URI . '/assets/css/components/map.css', array( 'ltt-dive-in-buttons' ), file_exists( $map_style_path ) ? (string) filemtime( $map_style_path ) : LTT_DIVE_IN_VERSION );
	wp_register_script( 'ltt-dive-in-map', LTT_DIVE_IN_URI . '/assets/js/components/map.js', array(), file_exists( $map_script_path ) ? (string) filemtime( $map_script_path ) : LTT_DIVE_IN_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
	wp_localize_script(
		'ltt-dive-in-map',
		'ltt_dive_in_map',
		array(
			'mapboxScript' => $mapbox_gl_url . '/mapbox-gl.js',
			'mapboxStyle'  => $mapbox_gl_url . '/mapbox-gl.css',
			'canvas'       => __( 'Lake Tahoe map. Use the arrow keys to pan and plus or minus to zoom.', 'ltt-dive-in' ),
			/* translators: %s: destination name. */
			'opened'       => __( '%s details opened.', 'ltt-dive-in' ),
			'close'        => __( 'Close destination details', 'ltt-dive-in' ),
			'newTab'       => __( '(opens in a new tab)', 'ltt-dive-in' ),
		)
	);

	if ( file_exists( $map_path . '/block.json' ) ) {
		register_block_type( $map_path );
	}

	$listing_module_style_path  = LTT_DIVE_IN_DIR . '/assets/css/components/listing-module.css';
	$listing_module_script_path = LTT_DIVE_IN_DIR . '/assets/js/components/listing-module.js';
	$listing_module_path        = LTT_DIVE_IN_DIR . '/blocks/listing-module';

	wp_register_style(
		'ltt-dive-in-listing-module',
		LTT_DIVE_IN_URI . '/assets/css/components/listing-module.css',
		array( 'ltt-dive-in-buttons', 'ltt-dive-in-tags', 'ltt-dive-in-select', 'ltt-dive-in-search-bar', 'ltt-dive-in-slider-navigation', 'ltt-dive-in-checkbox-bubble' ),
		file_exists( $listing_module_style_path ) ? (string) filemtime( $listing_module_style_path ) : LTT_DIVE_IN_VERSION
	);
	wp_register_script(
		'ltt-dive-in-listing-module',
		LTT_DIVE_IN_URI . '/assets/js/components/listing-module.js',
		array( 'ltt-dive-in-select' ),
		file_exists( $listing_module_script_path ) ? (string) filemtime( $listing_module_script_path ) : LTT_DIVE_IN_VERSION,
		array( 'strategy' => 'defer', 'in_footer' => true )
	);

	if ( file_exists( $listing_module_path . '/block.json' ) ) {
		register_block_type( $listing_module_path );
	}

	$end_page_cluster_style_path  = LTT_DIVE_IN_DIR . '/assets/css/components/end-page-cluster.css';
	$end_page_cluster_script_path = LTT_DIVE_IN_DIR . '/assets/js/components/end-page-cluster.js';
	$end_page_cluster_path        = LTT_DIVE_IN_DIR . '/blocks/end-page-cluster';

	// Card and slider styles are small; Swiper loads only for the Content Trail variant.
	wp_register_style(
		'ltt-dive-in-end-page-cluster',
		LTT_DIVE_IN_URI . '/assets/css/components/end-page-cluster.css',
		array( 'ltt-dive-in-buttons', 'ltt-dive-in-tags', 'ltt-dive-in-story-card', 'ltt-dive-in-event-card', 'ltt-dive-in-slider-navigation', 'ltt-dive-in-carousel-indicators' ),
		file_exists( $end_page_cluster_style_path ) ? (string) filemtime( $end_page_cluster_style_path ) : LTT_DIVE_IN_VERSION
	);
	wp_register_script( 'ltt-dive-in-end-page-cluster', LTT_DIVE_IN_URI . '/assets/js/components/end-page-cluster.js', array( 'ltt-dive-in-swiper' ), file_exists( $end_page_cluster_script_path ) ? (string) filemtime( $end_page_cluster_script_path ) : LTT_DIVE_IN_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
	wp_localize_script(
		'ltt-dive-in-end-page-cluster',
		'ltt_dive_in_end_page_cluster',
		array(
			'previous' => __( 'Previous items', 'ltt-dive-in' ),
			'next'     => __( 'Next items', 'ltt-dive-in' ),
			/* translators: %d: item position in the Content Trail. */
			'goTo'     => __( 'Go to item %d', 'ltt-dive-in' ),
		)
	);

	if ( file_exists( $end_page_cluster_path . '/block.json' ) ) {
		register_block_type( $end_page_cluster_path );
	}

	$historical_weather_style_path = LTT_DIVE_IN_DIR . '/assets/css/components/historical-weather.css';
	$historical_weather_path       = LTT_DIVE_IN_DIR . '/blocks/historical-weather';

	wp_register_style(
		'ltt-dive-in-historical-weather',
		LTT_DIVE_IN_URI . '/assets/css/components/historical-weather.css',
		is_admin() ? array() : array( 'ltt-dive-in-style' ),
		file_exists( $historical_weather_style_path ) ? (string) filemtime( $historical_weather_style_path ) : LTT_DIVE_IN_VERSION
	);

	if ( file_exists( $historical_weather_path . '/block.json' ) ) {
		register_block_type( $historical_weather_path );
	}

	$visit_planner_style_path  = LTT_DIVE_IN_DIR . '/assets/css/components/visit-planner.css';
	$visit_planner_script_path = LTT_DIVE_IN_DIR . '/assets/js/components/visit-planner.js';
	$visit_planner_path        = LTT_DIVE_IN_DIR . '/blocks/visit-planner';

	wp_register_style(
		'ltt-dive-in-visit-planner',
		LTT_DIVE_IN_URI . '/assets/css/components/visit-planner.css',
		array( 'ltt-dive-in-buttons', 'ltt-dive-in-tags', 'ltt-dive-in-event-card' ),
		file_exists( $visit_planner_style_path ) ? (string) filemtime( $visit_planner_style_path ) : LTT_DIVE_IN_VERSION
	);
	wp_register_script( 'ltt-dive-in-visit-planner', LTT_DIVE_IN_URI . '/assets/js/components/visit-planner.js', array(), file_exists( $visit_planner_script_path ) ? (string) filemtime( $visit_planner_script_path ) : LTT_DIVE_IN_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );

	if ( file_exists( $visit_planner_path . '/block.json' ) ) {
		register_block_type( $visit_planner_path );
	}
}
add_action( 'init', 'ltt_dive_in_register_blocks' );

/**
 * Load carousel assets for Testimonials blocks with two or more testimonials.
 *
 * @return void
 */
function ltt_dive_in_enqueue_testimonials_carousel_assets() {
	wp_enqueue_style( 'ltt-dive-in-swiper' );
	wp_enqueue_style( 'ltt-dive-in-slider-navigation' );
	wp_enqueue_style( 'ltt-dive-in-carousel-indicators' );
	wp_enqueue_script( 'ltt-dive-in-testimonials' );
}

/**
 * Determine whether a Content Module block uses the Testimonials variant.
 *
 * @param array $block Parsed block.
 * @return bool
 */
function ltt_dive_in_content_module_uses_testimonials( $block ) {
	return is_array( $block )
		&& 'ltt-dive-in/content-module' === ( $block['blockName'] ?? '' )
		&& 'testimonial_block' === ( $block['attrs']['data']['ltt_dive_in_content_module_variant'] ?? '' );
}

/**
 * Determine whether a parsed Testimonials or Content Module block has a carousel.
 *
 * ACF stores the repeater row count under the field name, so rows skipped at
 * render time for missing content can make this a harmless over-match.
 *
 * @param array $block Parsed block.
 * @return bool
 */
function ltt_dive_in_testimonials_uses_carousel( $block ) {
	if ( ! is_array( $block ) ) {
		return false;
	}

	if ( ltt_dive_in_content_module_uses_testimonials( $block ) ) {
		$count = $block['attrs']['data']['ltt_dive_in_content_module_testimonials'] ?? 0;
	} elseif ( 'ltt-dive-in/testimonials' === ( $block['blockName'] ?? '' ) ) {
		$count = $block['attrs']['data']['ltt_dive_in_testimonials_items'] ?? 0;
	} else {
		return false;
	}

	return is_numeric( $count ) && (int) $count > 1;
}

/**
 * Enqueue Content Module testimonial styles and carousel assets before the head.
 *
 * @return void
 */
function ltt_dive_in_maybe_enqueue_testimonials_assets() {
	if ( ! is_singular() ) {
		return;
	}

	$post = get_queried_object();

	if ( ! $post instanceof WP_Post || ( ! has_block( 'ltt-dive-in/testimonials', $post ) && ! has_block( 'ltt-dive-in/content-module', $post ) ) ) {
		return;
	}

	$blocks = parse_blocks( $post->post_content );

	if ( ltt_dive_in_block_tree_contains( $blocks, 'ltt_dive_in_content_module_uses_testimonials' ) ) {
		wp_enqueue_style( 'ltt-dive-in-testimonials' );
	}

	if ( ltt_dive_in_block_tree_contains( $blocks, 'ltt_dive_in_testimonials_uses_carousel' ) ) {
		ltt_dive_in_enqueue_testimonials_carousel_assets();
	}
}
add_action( 'wp_enqueue_scripts', 'ltt_dive_in_maybe_enqueue_testimonials_assets', 20 );

/**
 * Load carousel assets only on pages that render a carousel Up Driver.
 *
 * WordPress de-duplicates registered handles, so multiple carousel blocks still
 * produce one copy of Swiper and one initializer.
 *
 * @return void
 */
function ltt_dive_in_enqueue_page_driver_carousel_assets() {
	wp_enqueue_style( 'ltt-dive-in-swiper' );
	wp_enqueue_style( 'ltt-dive-in-slider-navigation' );
	wp_enqueue_style( 'ltt-dive-in-carousel-indicators' );
	wp_enqueue_script( 'ltt-dive-in-page-drivers-carousel' );
}

/**
 * Load assets used only by the Feature Image Driver carousel variant.
 *
 * @return void
 */
function ltt_dive_in_enqueue_feature_image_driver_carousel_assets() {
	wp_enqueue_style( 'ltt-dive-in-swiper' );
	wp_enqueue_style( 'ltt-dive-in-slider-navigation' );
	wp_enqueue_style( 'ltt-dive-in-carousel-indicators' );
	wp_enqueue_script( 'ltt-dive-in-feature-image-driver-carousel' );
}

/**
 * Load shared carousel assets used by the Video Carousel variant.
 *
 * @return void
 */
function ltt_dive_in_enqueue_video_module_carousel_assets() {
	wp_enqueue_style( 'ltt-dive-in-swiper' );
	wp_enqueue_style( 'ltt-dive-in-slider-navigation' );
	wp_enqueue_style( 'ltt-dive-in-carousel-indicators' );
	wp_enqueue_script( 'ltt-dive-in-swiper' );
}

/**
 * Load Swiper for the Story Drivers slideshow and carousel layouts.
 *
 * @return void
 */
function ltt_dive_in_enqueue_story_driver_carousel_assets() {
	wp_enqueue_style( 'ltt-dive-in-swiper' );
	wp_enqueue_script( 'ltt-dive-in-story-drivers-carousel' );
}

/**
 * Load Swiper only for the Features List Grid variant of Page Cluster.
 *
 * @return void
 */
function ltt_dive_in_enqueue_page_cluster_carousel_assets() {
	wp_enqueue_style( 'ltt-dive-in-swiper' );
	wp_enqueue_script( 'ltt-dive-in-page-cluster' );
}

/**
 * Determine whether a block tree contains a block matching a callback.
 *
 * @param array[] $blocks Parsed blocks.
 * @param callable $matcher Callback that receives one parsed block.
 * @return bool
 */
function ltt_dive_in_block_tree_contains( $blocks, $matcher ) {
	if ( ! is_array( $blocks ) || ! is_callable( $matcher ) ) {
		return false;
	}

	foreach ( $blocks as $block ) {
		if ( is_array( $block ) && call_user_func( $matcher, $block ) ) {
			return true;
		}

		if ( ! empty( $block['innerBlocks'] ) && ltt_dive_in_block_tree_contains( $block['innerBlocks'], $matcher ) ) {
			return true;
		}
	}

	return false;
}

/**
 * Determine whether a parsed Page Driver block uses a carousel layout.
 *
 * Other blocks can supply their own predicate to ltt_dive_in_block_tree_contains()
 * when they need to conditionally enqueue an asset.
 *
 * @param array $block Parsed block.
 * @return bool
 */
function ltt_dive_in_page_driver_uses_carousel( $block ) {
	if ( ! is_array( $block ) || 'ltt-dive-in/page-drivers' !== ( $block['blockName'] ?? '' ) ) {
		return false;
	}

	$layout           = isset( $block['attrs']['data']['ltt_dive_in_page_driver_layout'] ) ? $block['attrs']['data']['ltt_dive_in_page_driver_layout'] : '';
	$carousel_layouts = apply_filters( 'ltt_dive_in_page_driver_carousel_layouts', array( 'six_plus_up', 'monthly' ) );

	if ( ! is_array( $carousel_layouts ) ) {
		return false;
	}

	return is_string( $layout ) && in_array( $layout, $carousel_layouts, true );
}

/**
 * Determine whether a parsed Feature Image Driver block uses a carousel.
 *
 * @param array $block Parsed block.
 * @return bool
 */
function ltt_dive_in_feature_image_driver_uses_carousel( $block ) {
	if ( ! is_array( $block ) || 'ltt-dive-in/feature-image-driver' !== ( $block['blockName'] ?? '' ) ) {
		return false;
	}

	$variant = isset( $block['attrs']['data']['ltt_dive_in_feature_image_driver_variant'] ) ? $block['attrs']['data']['ltt_dive_in_feature_image_driver_variant'] : '';

	return 'carousel' === $variant;
}

/**
 * Determine whether a parsed Video Module block uses the carousel variant.
 *
 * @param array $block Parsed block.
 * @return bool
 */
function ltt_dive_in_video_module_uses_carousel( $block ) {
	if ( ! is_array( $block ) || 'ltt-dive-in/video-module' !== ( $block['blockName'] ?? '' ) ) {
		return false;
	}

	$variant = isset( $block['attrs']['data']['ltt_dive_in_video_module_variant'] ) ? $block['attrs']['data']['ltt_dive_in_video_module_variant'] : '';

	return 'carousel' === $variant;
}

/**
 * Determine whether a parsed Page Cluster block uses the mobile carousel.
 *
 * @param array $block Parsed block.
 * @return bool
 */
function ltt_dive_in_page_cluster_uses_carousel( $block ) {
	if ( ! is_array( $block ) || 'ltt-dive-in/page-cluster' !== ( $block['blockName'] ?? '' ) ) {
		return false;
	}

	$variant = $block['attrs']['data']['ltt_dive_in_page_cluster_variant'] ?? '';

	return 'features' === $variant;
}

/**
 * Determine whether a parsed Story Drivers block uses Swiper.
 *
 * @param array $block Parsed block.
 * @return bool
 */
function ltt_dive_in_story_driver_uses_carousel( $block ) {
	if ( ! is_array( $block ) || 'ltt-dive-in/story-drivers' !== ( $block['blockName'] ?? '' ) ) {
		return false;
	}

	$layout = $block['attrs']['data']['ltt_dive_in_story_driver_layout'] ?? '';

	return in_array( $layout, array( 'one_up', 'carousel', 'hero_grid' ), true );
}

/**
 * Enqueue Story Drivers Swiper assets before the document head.
 *
 * Blocks that cannot be found in the queried post still receive the assets
 * from the render-time fallback in the block template.
 *
 * @return void
 */
function ltt_dive_in_maybe_enqueue_story_driver_carousel_assets() {
	if ( ! is_singular() ) {
		return;
	}

	$post = get_queried_object();

	if ( ! $post instanceof WP_Post || ! has_block( 'ltt-dive-in/story-drivers', $post ) ) {
		return;
	}

	if ( ltt_dive_in_block_tree_contains( parse_blocks( $post->post_content ), 'ltt_dive_in_story_driver_uses_carousel' ) ) {
		ltt_dive_in_enqueue_story_driver_carousel_assets();
	}
}
// Match the other carousel components so Swiper precedes story-drivers.css.
add_action( 'wp_enqueue_scripts', 'ltt_dive_in_maybe_enqueue_story_driver_carousel_assets', 5 );

/**
 * Enqueue carousel assets before the document head is printed when possible.
 *
 * @return void
 */
function ltt_dive_in_maybe_enqueue_page_driver_carousel_assets() {
	if ( ! is_singular() ) {
		return;
	}

	$post = get_queried_object();

	if ( ! $post instanceof WP_Post || ! has_blocks( $post->post_content ) ) {
		return;
	}

	if ( ltt_dive_in_block_tree_contains( parse_blocks( $post->post_content ), 'ltt_dive_in_page_driver_uses_carousel' ) ) {
		ltt_dive_in_enqueue_page_driver_carousel_assets();
	}
}
// Run before Core collects and hoists on-demand block styles. This keeps the
// vendor foundation before page-drivers.css in the final document cascade.
add_action( 'wp_enqueue_scripts', 'ltt_dive_in_maybe_enqueue_page_driver_carousel_assets', 5 );

/**
 * Enqueue Feature Image Driver carousel assets before the document head.
 *
 * @return void
 */
function ltt_dive_in_maybe_enqueue_feature_image_driver_carousel_assets() {
	if ( ! is_singular() ) {
		return;
	}

	$post = get_queried_object();

	if ( ! $post instanceof WP_Post || ! has_blocks( $post->post_content ) ) {
		return;
	}

	if ( ltt_dive_in_block_tree_contains( parse_blocks( $post->post_content ), 'ltt_dive_in_feature_image_driver_uses_carousel' ) ) {
		ltt_dive_in_enqueue_feature_image_driver_carousel_assets();
	}
}
// Match the Page Driver priority so Swiper precedes every carousel component.
add_action( 'wp_enqueue_scripts', 'ltt_dive_in_maybe_enqueue_feature_image_driver_carousel_assets', 5 );

/**
 * Enqueue Video Module carousel foundations before the document head.
 *
 * @return void
 */
function ltt_dive_in_maybe_enqueue_video_module_carousel_assets() {
	if ( ! is_singular() ) {
		return;
	}

	$post = get_queried_object();

	if ( ! $post instanceof WP_Post || ! has_blocks( $post->post_content ) ) {
		return;
	}

	if ( ltt_dive_in_block_tree_contains( parse_blocks( $post->post_content ), 'ltt_dive_in_video_module_uses_carousel' ) ) {
		ltt_dive_in_enqueue_video_module_carousel_assets();
	}
}
add_action( 'wp_enqueue_scripts', 'ltt_dive_in_maybe_enqueue_video_module_carousel_assets', 5 );

/**
 * Enqueue Event Driver assets before the document head is printed.
 *
 * Styles enqueued while a block renders are hoisted by Core above the theme
 * foundations, which would let Swiper's defaults override event-driver.css.
 * Enqueueing here keeps the registered dependency order. Blocks that cannot be
 * found in the queried post still receive their assets from block.json.
 *
 * @return void
 */
function ltt_dive_in_maybe_enqueue_event_driver_assets() {
	if ( ! is_singular() ) {
		return;
	}

	$post = get_queried_object();

	if ( $post instanceof WP_Post && has_block( 'ltt-dive-in/event-driver', $post ) ) {
		wp_enqueue_style( 'ltt-dive-in-event-driver' );
		wp_enqueue_script( 'ltt-dive-in-event-driver' );
	}
}
add_action( 'wp_enqueue_scripts', 'ltt_dive_in_maybe_enqueue_event_driver_assets', 20 );

/**
 * Enqueue Map block styles before the document head is printed.
 *
 * Keeps the Mapbox and theme styles in the head, in dependency order, for Map
 * blocks found in the queried post. Other blocks still receive their assets
 * from block.json and the render template.
 *
 * @return void
 */
function ltt_dive_in_maybe_enqueue_map_assets() {
	if ( ! is_singular() ) {
		return;
	}

	$post = get_queried_object();

	if ( $post instanceof WP_Post && has_block( 'ltt-dive-in/map', $post ) ) {
		wp_enqueue_style( 'ltt-dive-in-map' );
	}
}
add_action( 'wp_enqueue_scripts', 'ltt_dive_in_maybe_enqueue_map_assets', 20 );

/**
 * Load Features List Grid carousel assets before the document head.
 *
 * @return void
 */
function ltt_dive_in_maybe_enqueue_page_cluster_carousel_assets() {
	if ( ! is_singular() ) {
		return;
	}

	$post = get_queried_object();

	if ( ! $post instanceof WP_Post || ! has_blocks( $post->post_content ) ) {
		return;
	}

	if ( ltt_dive_in_block_tree_contains( parse_blocks( $post->post_content ), 'ltt_dive_in_page_cluster_uses_carousel' ) ) {
		ltt_dive_in_enqueue_page_cluster_carousel_assets();
	}
}
add_action( 'wp_enqueue_scripts', 'ltt_dive_in_maybe_enqueue_page_cluster_carousel_assets', 5 );

/**
 * Load the Content Trail carousel assets.
 *
 * @return void
 */
function ltt_dive_in_enqueue_end_page_cluster_carousel_assets() {
	wp_enqueue_style( 'ltt-dive-in-swiper' );
	wp_enqueue_script( 'ltt-dive-in-end-page-cluster' );
}

/**
 * Determine whether a parsed End Page Cluster block uses the Content Trail carousel.
 *
 * @param array $block Parsed block.
 * @return bool
 */
function ltt_dive_in_end_page_cluster_uses_carousel( $block ) {
	return is_array( $block )
		&& 'ltt-dive-in/end-page-cluster' === ( $block['blockName'] ?? '' )
		&& 'content_trail' === ( $block['attrs']['data']['ltt_dive_in_end_page_cluster_variant'] ?? '' );
}

/**
 * Load Content Trail carousel assets before the document head.
 *
 * The block template keeps a render-time fallback for content that cannot be
 * discovered from the queried post.
 *
 * @return void
 */
function ltt_dive_in_maybe_enqueue_end_page_cluster_carousel_assets() {
	if ( ! is_singular() ) {
		return;
	}

	$post = get_queried_object();

	if ( ! $post instanceof WP_Post || ! has_block( 'ltt-dive-in/end-page-cluster', $post ) ) {
		return;
	}

	if ( ltt_dive_in_block_tree_contains( parse_blocks( $post->post_content ), 'ltt_dive_in_end_page_cluster_uses_carousel' ) ) {
		ltt_dive_in_enqueue_end_page_cluster_carousel_assets();
	}
}
add_action( 'wp_enqueue_scripts', 'ltt_dive_in_maybe_enqueue_end_page_cluster_carousel_assets', 5 );

/**
 * Load shared carousel assets before block previews inside the editor canvas.
 *
 * All carousel variants can be previewed in the editor, so the shared visual
 * foundations and Page Drivers initializer are loaded into its canvas.
 *
 * @return void
 */
function ltt_dive_in_enqueue_carousel_editor_assets() {
	if ( ! is_admin() ) {
		return;
	}
	$select_script_path = LTT_DIVE_IN_DIR . '/assets/js/components/select.js';

	// ACF block previews run in the editor canvas iframe. Enqueue the same select
	// enhancement there so its x-cloak fallback is replaced by the styled control.
	wp_enqueue_script(
		'ltt-dive-in-select',
		LTT_DIVE_IN_URI . '/assets/js/components/select.js',
		array(),
		file_exists( $select_script_path ) ? (string) filemtime( $select_script_path ) : LTT_DIVE_IN_VERSION,
		array(
			'strategy'  => 'defer',
			'in_footer' => false,
		)
	);
	wp_enqueue_script(
		'ltt-dive-in-alpine',
		LTT_DIVE_IN_URI . '/assets/js/vendor/alpine.min.js',
		array( 'ltt-dive-in-select' ),
		'3.17.2',
		array(
			'strategy'  => 'defer',
			'in_footer' => false,
		)
	);

	wp_enqueue_style( 'ltt-dive-in-swiper' );
	wp_enqueue_style( 'ltt-dive-in-slider-navigation' );
	wp_enqueue_style( 'ltt-dive-in-carousel-indicators' );
	wp_enqueue_script( 'ltt-dive-in-page-drivers-carousel' );
}
add_action( 'enqueue_block_assets', 'ltt_dive_in_enqueue_carousel_editor_assets', 5 );

function ltt_dive_in_enqueue_page_driver_editor_assets() {
	$script_path = LTT_DIVE_IN_DIR . '/assets/js/admin/page-driver-fields.js';

	wp_enqueue_script( 'ltt-dive-in-page-driver-editor', LTT_DIVE_IN_URI . '/assets/js/admin/page-driver-fields.js', array( 'acf-input', 'jquery', 'wp-data' ), file_exists( $script_path ) ? (string) filemtime( $script_path ) : LTT_DIVE_IN_VERSION, true );
	wp_localize_script(
		'ltt-dive-in-page-driver-editor',
		'ltt_dive_in_page_driver_editor',
		array(
			'ajaxUrl'         => admin_url( 'admin-ajax.php' ),
			'nonce'           => wp_create_nonce( 'ltt_dive_in_page_driver_terms' ),
			'selectPages'     => __( 'Select ', 'ltt-dive-in' ),
			'currentlySelected' => __( 'Selected: ', 'ltt-dive-in' ),
			'filtersWithoutPages' => __( 'Choose a page for each of these filters: ', 'ltt-dive-in' ),
			'filterValueCount' => __( 'Choose 2–5 filters.', 'ltt-dive-in' ),
			'groupStrings' => array(
				'chooseFilter' => __( 'Choose a filter', 'ltt-dive-in' ),
				/* translators: {count}: filter position. */
				'filterPosition' => __( 'Filter {count}', 'ltt-dive-in' ),
				'unavailable' => __( 'Filter no longer available', 'ltt-dive-in' ),
				/* translators: {count}: selected cards, {limit}: layout maximum. */
				'counter' => __( '{count} of {limit} selected.', 'ltt-dive-in' ),
				'limitReached' => __( 'Remove a card to choose another.', 'ltt-dive-in' ),
				'loadError' => __( 'We couldn’t load the pages. Please try again.', 'ltt-dive-in' ),
				'retry' => __( 'Try again', 'ltt-dive-in' ),
				'up' => __( 'Move up', 'ltt-dive-in' ),
				'down' => __( 'Move down', 'ltt-dive-in' ),
				/* translators: {name}: filter or page title. */
				'upLabel' => __( 'Move “{name}” up', 'ltt-dive-in' ),
				/* translators: {name}: filter or page title. */
				'downLabel' => __( 'Move “{name}” down', 'ltt-dive-in' ),
			),
			'tileLimits'      => array(
				'one_up'      => array( 'min' => 1, 'max' => 1, 'label' => __( 'exactly 1 page', 'ltt-dive-in' ) ),
				'two_up'      => array( 'min' => 2, 'max' => 2, 'label' => __( 'exactly 2 pages', 'ltt-dive-in' ) ),
				'three_up'    => array( 'min' => 3, 'max' => 3, 'label' => __( 'exactly 3 pages', 'ltt-dive-in' ) ),
				'four_up'     => array( 'min' => 4, 'max' => 4, 'label' => __( 'exactly 4 pages', 'ltt-dive-in' ) ),
				'five_up'     => array( 'min' => 5, 'max' => 5, 'label' => __( 'exactly 5 pages', 'ltt-dive-in' ) ),
				'six_plus_up' => array( 'min' => 6, 'max' => 12, 'label' => __( 'between 6 and 12 pages', 'ltt-dive-in' ) ),
				'monthly'     => array( 'min' => 12, 'max' => 12, 'label' => __( 'exactly 12 pages', 'ltt-dive-in' ) ),
			),
		)
	);
	$groups_script = LTT_DIVE_IN_DIR . '/assets/js/admin/page-driver-filter-groups.js';
	wp_enqueue_script( 'ltt-dive-in-page-driver-filter-groups', LTT_DIVE_IN_URI . '/assets/js/admin/page-driver-filter-groups.js', array( 'ltt-dive-in-page-driver-editor' ), (string) filemtime( $groups_script ), true );
}
add_action( 'enqueue_block_editor_assets', 'ltt_dive_in_enqueue_page_driver_editor_assets' );

/**
 * Load Feature Image Driver item-limit feedback in the block editor.
 *
 * @return void
 */
function ltt_dive_in_enqueue_feature_image_driver_editor_assets() {
	$script_path = LTT_DIVE_IN_DIR . '/assets/js/admin/feature-image-driver-fields.js';

	wp_enqueue_script( 'ltt-dive-in-feature-image-driver-editor', LTT_DIVE_IN_URI . '/assets/js/admin/feature-image-driver-fields.js', array( 'acf-input', 'jquery', 'wp-data' ), file_exists( $script_path ) ? (string) filemtime( $script_path ) : LTT_DIVE_IN_VERSION, true );
	wp_localize_script(
		'ltt-dive-in-feature-image-driver-editor',
		'ltt_dive_in_feature_image_driver_editor',
		array(
			'requirementPrefix' => __( 'This variant requires ', 'ltt-dive-in' ),
			'currentlyActive'   => __( 'Currently active: ', 'ltt-dive-in' ),
			'removeItem'        => __( 'Remove feature item', 'ltt-dive-in' ),
			'minimumItem'       => __( 'At least one feature item is required.', 'ltt-dive-in' ),
			'itemLimits'        => array(
				'single'   => array( 'min' => 1, 'max' => 1, 'label' => __( 'exactly 1 active item', 'ltt-dive-in' ) ),
				'short'    => array( 'min' => 1, 'max' => 1, 'label' => __( 'exactly 1 active item', 'ltt-dive-in' ) ),
				'carousel' => array( 'min' => 2, 'max' => 3, 'label' => __( 'between 2 and 3 active items', 'ltt-dive-in' ) ),
				'stacked'  => array( 'min' => 2, 'max' => 5, 'label' => __( 'between 2 and 5 active items', 'ltt-dive-in' ) ),
			),
		)
	);
}
add_action( 'enqueue_block_editor_assets', 'ltt_dive_in_enqueue_feature_image_driver_editor_assets' );

/**
 * Load Static Image Cluster count feedback in the block editor.
 *
 * @return void
 */
function ltt_dive_in_enqueue_static_image_cluster_editor_assets() {
	$script_path = LTT_DIVE_IN_DIR . '/assets/js/admin/static-image-cluster-fields.js';
	$limits      = function_exists( 'ltt_dive_in_get_static_image_cluster_image_limits' ) ? ltt_dive_in_get_static_image_cluster_image_limits() : array();
	$labels      = array(
		'hero_caption'   => __( 'at least 1 image; displays the first image', 'ltt-dive-in' ),
		'one_up'         => __( 'at least 1 image; displays the first image', 'ltt-dive-in' ),
		'two_up'         => __( 'at least 2 images; displays the first 2 images', 'ltt-dive-in' ),
		'three_up'       => __( 'at least 3 images; displays the first 3 images', 'ltt-dive-in' ),
		'inline_four_up' => __( 'at least 4 images; displays the first 4 images', 'ltt-dive-in' ),
		'staggered_four' => __( 'at least 4 images; displays the first 4 images', 'ltt-dive-in' ),
		'five_plus'      => __( 'at least 5 images', 'ltt-dive-in' ),
		'side_by_side'   => __( 'at least 1 image; displays the first image', 'ltt-dive-in' ),
		'inspired'       => __( 'at least 6 images', 'ltt-dive-in' ),
	);

	foreach ( $limits as $variant => &$limit ) {
		$limit['label'] = $labels[ $variant ] ?? '';
	}
	unset( $limit );

	wp_enqueue_script( 'ltt-dive-in-static-image-cluster-editor', LTT_DIVE_IN_URI . '/assets/js/admin/static-image-cluster-fields.js', array( 'acf-input', 'jquery', 'wp-data' ), file_exists( $script_path ) ? (string) filemtime( $script_path ) : LTT_DIVE_IN_VERSION, true );
	wp_localize_script(
		'ltt-dive-in-static-image-cluster-editor',
		'ltt_dive_in_static_image_cluster_editor',
		array(
			'requirementPrefix' => __( 'This variant requires ', 'ltt-dive-in' ),
			'currentlySelected' => __( 'Currently selected: ', 'ltt-dive-in' ),
			'introductionRequired' => __( 'Introduction is required for Hero With Caption.', 'ltt-dive-in' ),
			'imageLimits'       => $limits,
		)
	);
}
add_action( 'enqueue_block_editor_assets', 'ltt_dive_in_enqueue_static_image_cluster_editor_assets' );

function ltt_dive_in_enqueue_activities_editor_assets() {
	$script_path = LTT_DIVE_IN_DIR . '/assets/js/admin/activities-fields.js';

	wp_enqueue_script( 'ltt-dive-in-activities-editor', LTT_DIVE_IN_URI . '/assets/js/admin/activities-fields.js', array( 'acf-input', 'jquery', 'wp-data' ), file_exists( $script_path ) ? (string) filemtime( $script_path ) : LTT_DIVE_IN_VERSION, true );
}
add_action( 'enqueue_block_editor_assets', 'ltt_dive_in_enqueue_activities_editor_assets' );
