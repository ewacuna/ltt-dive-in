<?php
/**
 * LTT Dive In theme bootstrap.
 *
 * @package LTT_Dive_In
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'LTT_DIVE_IN_VERSION', '1.0.0' );
define( 'LTT_DIVE_IN_DIR', get_template_directory() );
define( 'LTT_DIVE_IN_URI', get_template_directory_uri() );

require_once LTT_DIVE_IN_DIR . '/inc/setup.php';
require_once LTT_DIVE_IN_DIR . '/inc/enqueue.php';
require_once LTT_DIVE_IN_DIR . '/inc/template-tags.php';
require_once LTT_DIVE_IN_DIR . '/inc/error-pages.php';
require_once LTT_DIVE_IN_DIR . '/inc/class-ltt-dive-in-navigation-walker.php';
require_once LTT_DIVE_IN_DIR . '/inc/template-functions.php';
require_once LTT_DIVE_IN_DIR . '/inc/customizer.php';
require_once LTT_DIVE_IN_DIR . '/inc/header-settings.php';
require_once LTT_DIVE_IN_DIR . '/inc/site-alert.php';
require_once LTT_DIVE_IN_DIR . '/inc/page-hero-settings.php';
require_once LTT_DIVE_IN_DIR . '/inc/meetings-hero-settings.php';
require_once LTT_DIVE_IN_DIR . '/inc/section-navigation.php';
require_once LTT_DIVE_IN_DIR . '/inc/current-conditions.php';
require_once LTT_DIVE_IN_DIR . '/inc/weather-settings.php';
require_once LTT_DIVE_IN_DIR . '/inc/weather.php';
require_once LTT_DIVE_IN_DIR . '/inc/weather-report.php';
require_once LTT_DIVE_IN_DIR . '/inc/weather-history.php';
require_once LTT_DIVE_IN_DIR . '/inc/road-conditions-settings.php';
require_once LTT_DIVE_IN_DIR . '/inc/road-conditions.php';
require_once LTT_DIVE_IN_DIR . '/inc/road-conditions-view.php';
require_once LTT_DIVE_IN_DIR . '/inc/live-cams.php';
require_once LTT_DIVE_IN_DIR . '/inc/footer-settings.php';
require_once LTT_DIVE_IN_DIR . '/inc/page-driver-settings.php';
require_once LTT_DIVE_IN_DIR . '/inc/page-driver-filter-groups.php';
require_once LTT_DIVE_IN_DIR . '/inc/page-classification.php';
require_once LTT_DIVE_IN_DIR . '/inc/page-cluster-settings.php';
require_once LTT_DIVE_IN_DIR . '/inc/feature-image-driver-settings.php';
require_once LTT_DIVE_IN_DIR . '/inc/static-image-cluster-settings.php';
require_once LTT_DIVE_IN_DIR . '/inc/static-image-cluster-load-more.php';
require_once LTT_DIVE_IN_DIR . '/inc/activity-settings.php';
require_once LTT_DIVE_IN_DIR . '/inc/team-settings.php';
require_once LTT_DIVE_IN_DIR . '/inc/testimonial-settings.php';
require_once LTT_DIVE_IN_DIR . '/inc/video-module-settings.php';
require_once LTT_DIVE_IN_DIR . '/inc/content-module-settings.php';
require_once LTT_DIVE_IN_DIR . '/inc/media-tags.php';
require_once LTT_DIVE_IN_DIR . '/inc/seeker-events.php';
require_once LTT_DIVE_IN_DIR . '/inc/event-driver-settings.php';
require_once LTT_DIVE_IN_DIR . '/inc/event-driver.php';
require_once LTT_DIVE_IN_DIR . '/inc/events-page-settings.php';
require_once LTT_DIVE_IN_DIR . '/inc/events-page.php';
require_once LTT_DIVE_IN_DIR . '/inc/events-detail.php';
require_once LTT_DIVE_IN_DIR . '/inc/event-submission.php';
require_once LTT_DIVE_IN_DIR . '/inc/end-page-cluster-settings.php';
require_once LTT_DIVE_IN_DIR . '/inc/historical-weather.php';
require_once LTT_DIVE_IN_DIR . '/inc/visit-planner.php';
require_once LTT_DIVE_IN_DIR . '/inc/ai-summary.php';
require_once LTT_DIVE_IN_DIR . '/inc/ai-summary-settings.php';
require_once LTT_DIVE_IN_DIR . '/inc/blog-settings.php';
require_once LTT_DIVE_IN_DIR . '/inc/search-settings.php';
require_once LTT_DIVE_IN_DIR . '/inc/story-module.php';
require_once LTT_DIVE_IN_DIR . '/inc/story-drivers.php';
require_once LTT_DIVE_IN_DIR . '/inc/story-driver-settings.php';
require_once LTT_DIVE_IN_DIR . '/inc/map-settings.php';
require_once LTT_DIVE_IN_DIR . '/inc/listing-module-settings.php';
require_once LTT_DIVE_IN_DIR . '/inc/listing-module-facetwp.php';
require_once LTT_DIVE_IN_DIR . '/inc/blocks.php';
require_once LTT_DIVE_IN_DIR . '/inc/block-inserter.php';
require_once LTT_DIVE_IN_DIR . '/inc/block-guide.php';
require_once LTT_DIVE_IN_DIR . '/inc/block-guide-samples.php';
require_once LTT_DIVE_IN_DIR . '/inc/block-guide-preview.php';
require_once LTT_DIVE_IN_DIR . '/inc/site-guide-settings.php';
require_once LTT_DIVE_IN_DIR . '/inc/site-guide-page-options.php';
