<?php
/**
 * Block Guide samples for Map.
 *
 * Destinations and attractions placed as in the client's map prototype.
 *
 * @package LTT_Dive_In
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$place = static function ( $name, $region, $description, $latitude, $longitude, $photo, $map_label = '' ) {
	return array(
		'name'        => $name,
		'map_label'   => $map_label,
		'image'       => ltt_dive_in_block_guide_photo( $photo ),
		'region'      => $region,
		'description' => $description,
		'latitude'    => $latitude,
		'longitude'   => $longitude,
		/* translators: %s: place name. */
		'link'        => ltt_dive_in_block_guide_link( sprintf( __( 'Explore %s', 'ltt-dive-in' ), $name ) ),
	);
};

$attraction = static function ( $name, $icon, $latitude, $longitude ) {
	return array(
		'name'      => $name,
		'icon'      => $icon,
		'latitude'  => $latitude,
		'longitude' => $longitude,
	);
};

return array(
	'default' => array(
		'ltt_dive_in_map_heading'     => __( 'Let the Adventure Begin', 'ltt-dive-in' ),
		'ltt_dive_in_map_intro'       => __( 'Explore the interactive map or select a place name to get to know each area of North Lake Tahoe.', 'ltt-dive-in' ),
		'ltt_dive_in_map_button'      => ltt_dive_in_block_guide_link( __( 'See All Places', 'ltt-dive-in' ) ),
		'ltt_dive_in_map_places'      => array(
			$place( __( 'Tahoe City', 'ltt-dive-in' ), __( 'West Shore', 'ltt-dive-in' ), __( 'A walkable lakeside town with shops, restaurants, and the start of the Truckee River.', 'ltt-dive-in' ), 39.128, -120.205, 0, __( "Tahoe City &\nThe West Shore", 'ltt-dive-in' ) ),
			$place( __( 'Kings Beach', 'ltt-dive-in' ), __( 'North Shore', 'ltt-dive-in' ), __( 'A wide sandy beach with calm, shallow water, popular with families.', 'ltt-dive-in' ), 39.252, -120.055, 1 ),
			$place( __( 'Incline Village', 'ltt-dive-in' ), __( 'East Shore', 'ltt-dive-in' ), __( 'Beaches, golf, and ski resorts, close to Sand Harbor and the East Shore Trail.', 'ltt-dive-in' ), 39.237, -119.89, 2, __( "Incline Village &\nThe East Shore", 'ltt-dive-in' ) ),
			$place( __( 'Crystal Bay', 'ltt-dive-in' ), __( 'North Shore', 'ltt-dive-in' ), __( 'A small community with historic casinos, live music, and big lake views.', 'ltt-dive-in' ), 39.219644, -119.995, 3 ),
			$place( __( 'Northstar', 'ltt-dive-in' ), __( 'North of the lake', 'ltt-dive-in' ), __( 'Skiing and snowboarding in winter, mountain biking and golf in summer.', 'ltt-dive-in' ), 39.29, -120.151, 4 ),
			$place( __( 'Olympic Valley', 'ltt-dive-in' ), __( 'West of the lake', 'ltt-dive-in' ), __( 'A mountain valley with an Olympic past, home to Palisades Tahoe.', 'ltt-dive-in' ), 39.220433, -120.24, 5 ),
		),
		'ltt_dive_in_map_attractions' => array(
			$attraction( __( 'Thunderbird Lodge', 'ltt-dive-in' ), 'thunderbird', 39.174584, -119.922 ),
			$attraction( __( 'Hellman-Ehrman Mansion', 'ltt-dive-in' ), 'mansion', 39.051, -120.113563 ),
			$attraction( __( 'Rubicon Point Lighthouse', 'ltt-dive-in' ), 'rubicon', 38.996437, -120.095174 ),
			$attraction( __( 'Vikingsholm Castle', 'ltt-dive-in' ), 'vikingsholm', 38.945, -120.108998 ),
			$attraction( __( 'Sand Harbor State Park', 'ltt-dive-in' ), 'boulder', 39.198585, -119.933 ),
			$attraction( __( 'D.L. Bliss State Park', 'ltt-dive-in' ), 'tree', 38.979307, -120.100154 ),
			$attraction( __( 'Truckee River Bike Trail', 'ltt-dive-in' ), 'trail', 39.177413, -120.141086 ),
			$attraction( __( 'East Shore Trail', 'ltt-dive-in' ), 'trail', 39.22, -119.921839 ),
			$attraction( __( 'Truckee Tahoe Airport', 'ltt-dive-in' ), 'airport', 39.313423, -120.134776 ),
			$attraction( __( 'Spooner Lake', 'ltt-dive-in' ), 'lake', 39.1049, -119.905 ),
			$attraction( __( 'Truckee River', 'ltt-dive-in' ), 'water', 39.24741, -120.209839 ),
			$attraction( __( 'Mt. Rose Ski Tahoe', 'ltt-dive-in' ), 'mountain', 39.312, -119.883 ),
			$attraction( __( 'Palisades Tahoe', 'ltt-dive-in' ), 'mountain', 39.198146, -120.233654 ),
			$attraction( __( 'Northstar California', 'ltt-dive-in' ), 'mountain', 39.267121, -120.127651 ),
			$attraction( __( 'Granlibakken Ski & Sled Hill', 'ltt-dive-in' ), 'mountain', 39.148, -120.156605 ),
			$attraction( __( 'Homewood Mountain Resort', 'ltt-dive-in' ), 'mountain', 39.09, -120.175 ),
			$attraction( __( 'Diamond Peak Ski Resort', 'ltt-dive-in' ), 'mountain', 39.254265, -119.920824 ),
			$attraction( __( 'Sugar Bowl Resort', 'ltt-dive-in' ), 'mountain', 39.305574, -120.328714 ),
		),
		'ltt_dive_in_map_snow'        => 0,
	),
);
