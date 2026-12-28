<?php
/**
 * Small reusable template helpers.
 *
 * @package LTT_Dive_In
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Read a page's optional card description without generating an excerpt.
 *
 * @param int $page_id Explicit page ID.
 * @return string Plain text, or an empty string when unavailable.
 */
function ltt_dive_in_get_page_card_description( $page_id ) {
	$page_id = absint( $page_id );

	if ( ! $page_id || 'page' !== get_post_type( $page_id ) || ! function_exists( 'get_field' ) ) {
		return '';
	}

	$description = get_field( 'ltt_dive_in_page_card_description', $page_id, false );

	return is_string( $description ) ? trim( wp_strip_all_tags( $description ) ) : '';
}

/**
 * Get the title a page shows on cards: its card title, or the page title.
 *
 * @param int $page_id Page ID.
 * @return string
 */
function ltt_dive_in_get_page_card_title( $page_id ) {
	$page_id = absint( $page_id );
	$title   = $page_id && 'page' === get_post_type( $page_id ) && function_exists( 'get_field' ) ? get_field( 'ltt_dive_in_page_card_title', $page_id, false ) : '';
	$title   = is_string( $title ) ? trim( wp_strip_all_tags( $title ) ) : '';

	return '' !== $title ? $title : get_the_title( $page_id );
}

/**
 * Get the button label a page sets for its cards.
 *
 * @param int $page_id Page ID.
 * @return string Empty when the page has none, so the block's label applies.
 */
function ltt_dive_in_get_page_card_button( $page_id ) {
	$page_id = absint( $page_id );

	if ( ! $page_id || 'page' !== get_post_type( $page_id ) || ! function_exists( 'get_field' ) ) {
		return '';
	}

	$label = get_field( 'ltt_dive_in_page_card_button', $page_id, false );

	return is_string( $label ) ? trim( wp_strip_all_tags( $label ) ) : '';
}

/**
 * Print the published date.
 */
function ltt_dive_in_posted_on() {
	$time_string = sprintf(
		'<time class="entry-date published%1$s" datetime="%2$s">%3$s</time>',
		get_the_time( 'U' ) !== get_the_modified_time( 'U' ) ? '' : ' updated',
		esc_attr( get_the_date( DATE_W3C ) ),
		esc_html( get_the_date() )
	);

	if ( get_the_time( 'U' ) !== get_the_modified_time( 'U' ) ) {
		$time_string .= sprintf(
			'<time class="updated" datetime="%1$s">%2$s</time>',
			esc_attr( get_the_modified_date( DATE_W3C ) ),
			esc_html( get_the_modified_date() )
		);
	}

	printf(
		'<span class="posted-on">%1$s <a href="%2$s" rel="bookmark">%3$s</a></span>',
		esc_html__( 'Posted on', 'ltt-dive-in' ),
		esc_url( get_permalink() ),
		wp_kses_post( $time_string )
	);
}

/**
 * Print the post author.
 */
function ltt_dive_in_posted_by() {
	printf(
		'<span class="byline">%1$s <a class="url fn n" href="%2$s">%3$s</a></span>',
		esc_html__( 'by', 'ltt-dive-in' ),
		esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ),
		esc_html( get_the_author() )
	);
}

/**
 * Print the published month and year, e.g. "Mar 2024".
 */
function ltt_dive_in_posted_month() {
	printf(
		'<time class="entry-date published" datetime="%1$s">%2$s</time>',
		esc_attr( get_the_date( DATE_W3C ) ),
		esc_html( get_the_date( _x( 'M Y', 'post month date format', 'ltt-dive-in' ) ) )
	);
}

/**
 * Get the reading time of a post in whole minutes.
 *
 * Posts store their estimate on save (see ltt_dive_in_store_reading_time());
 * posts saved before that existed are estimated on demand.
 *
 * @param int|WP_Post|null $post Optional. Post ID or object. Defaults to the current post.
 * @return int Minutes, at least 1.
 */
function ltt_dive_in_get_reading_time( $post = null ) {
	$post = get_post( $post );

	if ( ! $post ) {
		return 1;
	}

	$stored = absint( get_post_meta( $post->ID, '_ltt_dive_in_reading_time', true ) );

	return $stored ? $stored : ltt_dive_in_calculate_reading_time( $post );
}

/**
 * Estimate the reading time of a post in whole minutes from its content.
 *
 * @param int|WP_Post|null $post Optional. Post ID or object. Defaults to the current post.
 * @return int Minutes, at least 1.
 */
function ltt_dive_in_calculate_reading_time( $post = null ) {
	$post = get_post( $post );

	if ( ! $post ) {
		return 1;
	}

	/**
	 * Filter the reading speed used for read-time estimates.
	 *
	 * @param int $words_per_minute Average words read per minute.
	 */
	$words_per_minute = max( 1, (int) apply_filters( 'ltt_dive_in_reading_words_per_minute', 200 ) );
	$text             = has_blocks( $post->post_content )
		? ltt_dive_in_blocks_reading_text( parse_blocks( $post->post_content ) )
		: $post->post_content;
	$text             = wp_strip_all_tags( strip_shortcodes( preg_replace( '/>\s*</', '> <', $text ) ) );
	$words            = preg_split( '/\s+/u', trim( $text ), -1, PREG_SPLIT_NO_EMPTY );

	return max( 1, (int) ceil( count( $words ) / $words_per_minute ) );
}

/**
 * Collect the readable text of parsed blocks, including ACF block fields.
 *
 * @param array[] $blocks Parsed blocks.
 * @return string
 */
function ltt_dive_in_blocks_reading_text( $blocks ) {
	$text = '';

	foreach ( (array) $blocks as $block ) {
		if ( ! is_array( $block ) ) {
			continue;
		}

		if ( ! empty( $block['innerBlocks'] ) ) {
			$text .= ' ' . ltt_dive_in_blocks_reading_text( $block['innerBlocks'] );
		} else {
			$text .= ' ' . ( $block['innerHTML'] ?? '' );
		}

		if ( isset( $block['attrs']['data'] ) && is_array( $block['attrs']['data'] ) ) {
			$text .= ' ' . ltt_dive_in_acf_block_reading_text( $block['attrs']['data'] );
		}
	}

	return $text;
}

/**
 * Collect the readable text stored in an ACF block's field values.
 *
 * Field-key references, IDs, URLs, and short option values are skipped.
 *
 * @param array $data ACF block data.
 * @return string
 */
function ltt_dive_in_acf_block_reading_text( array $data ) {
	$text = '';

	foreach ( $data as $name => $value ) {
		if ( 0 === strpos( (string) $name, '_' ) ) {
			continue;
		}

		if ( is_array( $value ) ) {
			$text .= isset( $value['title'] ) && is_string( $value['title'] ) ? ' ' . $value['title'] : '';
			continue;
		}

		if ( ! is_string( $value ) || is_numeric( $value ) || 0 === strpos( $value, 'field_' ) || wp_http_validate_url( $value ) ) {
			continue;
		}

		// Single-word option values such as variant names are not prose.
		if ( ! preg_match( '/\s/u', trim( $value ) ) && preg_match( '/^[a-z0-9_-]+$/', $value ) ) {
			continue;
		}

		$text .= ' ' . $value;
	}

	return $text;
}

/**
 * Print the estimated reading time, e.g. "5 min read".
 */
function ltt_dive_in_reading_time() {
	$minutes = ltt_dive_in_get_reading_time();

	printf(
		'<span class="reading-time"><img src="%1$s" alt="" width="17" height="17"> %2$s</span>',
		esc_url( LTT_DIVE_IN_URI . '/assets/images/icons/read-time.svg' ),
		/* translators: %s: Estimated reading time in minutes. */
		esc_html( sprintf( _n( '%s min read', '%s min read', $minutes, 'ltt-dive-in' ), number_format_i18n( $minutes ) ) )
	);
}

/**
 * Print category and tag links.
 */
function ltt_dive_in_entry_footer() {
	$categories = get_the_category_list( esc_html__( ', ', 'ltt-dive-in' ) );
	$tags       = get_the_tag_list( '', esc_html_x( ', ', 'list item separator', 'ltt-dive-in' ) );

	if ( $categories ) {
		printf( '<span class="cat-links">%1$s %2$s</span>', esc_html__( 'Filed under:', 'ltt-dive-in' ), wp_kses_post( $categories ) );
	}

	if ( $tags ) {
		printf( '<span class="tags-links">%1$s %2$s</span>', esc_html__( 'Tagged:', 'ltt-dive-in' ), wp_kses_post( $tags ) );
	}

	edit_post_link(
		esc_html__( 'Edit', 'ltt-dive-in' ),
		'<span class="edit-link">',
		'</span>'
	);
}

/**
 * Render the custom logo or a text site title.
 */
function ltt_dive_in_branding() {
	if ( has_custom_logo() ) {
		the_custom_logo();
	} else {
		printf(
			'<a class="site-title" href="%1$s" rel="home">%2$s</a>',
			esc_url( home_url( '/' ) ),
			esc_html( get_bloginfo( 'name' ) )
		);
	}
}

/**
 * Prepare valid accordion items for a component template.
 *
 * @param mixed $rows Raw ACF repeater value.
 * @return array[]
 */
function ltt_dive_in_prepare_accordion_items( $rows ) {
	$items = array();

	if ( ! is_array( $rows ) ) {
		return $items;
	}

	foreach ( $rows as $row ) {
		$question = isset( $row['question'] ) && is_string( $row['question'] ) ? trim( $row['question'] ) : '';
		$answer   = isset( $row['answer'] ) && is_string( $row['answer'] ) ? trim( $row['answer'] ) : '';

		if ( ! $question || ! trim( wp_strip_all_tags( $answer ) ) ) {
			continue;
		}

		$items[] = array(
			'question' => $question,
			'answer'   => $answer,
			'link'     => isset( $row['link'] ) && is_array( $row['link'] ) ? $row['link'] : array(),
		);
	}

	return $items;
}

/**
 * Prepare topic groups for the toggle accordion variant.
 *
 * @param mixed $rows Raw ACF topic repeater value.
 * @return array[]
 */
function ltt_dive_in_prepare_accordion_topics( $rows ) {
	$topics = array();

	if ( ! is_array( $rows ) ) {
		return $topics;
	}

	foreach ( array_slice( $rows, 0, 4 ) as $row ) {
		$label = isset( $row['label'] ) && is_string( $row['label'] ) ? trim( $row['label'] ) : '';
		$items = ltt_dive_in_prepare_accordion_items( isset( $row['items'] ) ? $row['items'] : array() );

		if ( ! $label || ! $items ) {
			continue;
		}

		$topics[] = array(
			'label' => $label,
			'items' => $items,
		);
	}

	return $topics;
}

/**
 * Prepare sections for the content accordion variant.
 *
 * @param mixed $rows Raw ACF content sections repeater value.
 * @return array[]
 */
function ltt_dive_in_prepare_content_accordion_items( $rows ) {
	$sections = array();

	if ( ! is_array( $rows ) ) {
		return $sections;
	}

	foreach ( array_slice( $rows, 0, 6 ) as $row ) {
		$label = isset( $row['label'] ) && is_string( $row['label'] ) ? trim( $row['label'] ) : '';
		$title = isset( $row['title'] ) && is_string( $row['title'] ) ? trim( $row['title'] ) : '';

		if ( ! $label ) {
			continue;
		}

		$type  = isset( $row['content_type'] ) && in_array( $row['content_type'], array( 'icons', 'stats', 'none' ), true ) ? $row['content_type'] : 'icons';
		$icons = array();
		$stats = array();

		if ( 'icons' === $type && ! empty( $row['icons'] ) && is_array( $row['icons'] ) ) {
			foreach ( array_slice( $row['icons'], 0, 3 ) as $icon ) {
				$icon_id    = isset( $icon['icon'] ) ? absint( $icon['icon'] ) : 0;
				$icon_title = isset( $icon['title'] ) && is_string( $icon['title'] ) ? trim( $icon['title'] ) : '';
				$icon_copy  = isset( $icon['copy'] ) && is_string( $icon['copy'] ) ? trim( $icon['copy'] ) : '';

				if ( ! $icon_title || ! $icon_copy ) {
					continue;
				}

				$icons[] = array(
					'url'   => $icon_id && 'image/svg+xml' === get_post_mime_type( $icon_id ) ? wp_get_attachment_url( $icon_id ) : '',
					'title' => $icon_title,
					'copy'  => $icon_copy,
				);
			}
		} elseif ( 'stats' === $type && ! empty( $row['stats'] ) && is_array( $row['stats'] ) ) {
			foreach ( array_slice( $row['stats'], 0, 3 ) as $stat ) {
				$number = isset( $stat['number'] ) && is_string( $stat['number'] ) ? trim( $stat['number'] ) : '';
				$text   = isset( $stat['label'] ) && is_string( $stat['label'] ) ? trim( $stat['label'] ) : '';

				if ( '' !== $number && $text ) {
					$stats[] = array(
						'number' => $number,
						'label'  => $text,
					);
				}
			}
		}

		$text = isset( $row['text'] ) && is_string( $row['text'] ) ? trim( $row['text'] ) : '';
		$cta  = isset( $row['cta'] ) && is_array( $row['cta'] ) && ! empty( $row['cta']['url'] ) && ! empty( $row['cta']['title'] ) ? $row['cta'] : array();

		if ( ! $title && ! $text && ! $cta && ! $icons && ! $stats ) {
			continue;
		}

		$sections[] = array(
			'label' => $label,
			'color' => isset( $row['label_color'] ) && 'navy' === $row['label_color'] ? 'navy' : 'teal',
			'title' => $title,
			'text'  => $text,
			'cta'   => $cta,
			'icons' => $icons,
			'stats' => $stats,
		);
	}

	return $sections;
}

/**
 * Format an event's date and time for display.
 *
 * Dates are shown in the event's own timezone, which Seeker supplies.
 *
 * @param array $event Normalized Seeker event.
 * @return string
 */
function ltt_dive_in_format_event_date( $event ) {
	if ( empty( $event['start'] ) || ! $event['start'] instanceof DateTimeImmutable ) {
		return '';
	}

	$start    = $event['start'];
	$end      = isset( $event['end'] ) && $event['end'] instanceof DateTimeImmutable ? $event['end'] : null;
	$timezone = $start->getTimezone();
	$format   = static function ( $format, $date ) use ( $timezone ) {
		return wp_date( $format, $date->getTimestamp(), $timezone );
	};

	if ( $end && $end->format( 'Y-m-d' ) !== $start->format( 'Y-m-d' ) ) {
		$start_format = $end->format( 'Y' ) === $start->format( 'Y' ) ? __( 'M j', 'ltt-dive-in' ) : __( 'M j, Y', 'ltt-dive-in' );

		/* translators: 1: start date, 2: end date. */
		return sprintf( __( '%1$s – %2$s', 'ltt-dive-in' ), $format( $start_format, $start ), $format( __( 'M j, Y', 'ltt-dive-in' ), $end ) );
	}

	if ( ! empty( $event['all_day'] ) ) {
		return $format( __( 'D, M j, Y', 'ltt-dive-in' ), $start );
	}

	/* translators: 1: event date, 2: event start time. */
	return sprintf( __( '%1$s · %2$s', 'ltt-dive-in' ), $format( __( 'D, M j, Y', 'ltt-dive-in' ), $start ), $format( __( 'g:i A', 'ltt-dive-in' ), $start ) );
}

/**
 * Return an event's dates and times as separate labels.
 *
 * An event that ends less than a day after it starts, such as a late show
 * ending after midnight, keeps a single date.
 *
 * @param array $event Normalized Seeker event.
 * @return array{dates: string, time: string}
 */
function ltt_dive_in_get_event_schedule_labels( $event ) {
	if ( empty( $event['start'] ) || ! $event['start'] instanceof DateTimeImmutable ) {
		return array(
			'dates' => '',
			'time'  => '',
		);
	}

	$start    = $event['start'];
	$end      = isset( $event['end'] ) && $event['end'] instanceof DateTimeImmutable ? $event['end'] : null;
	$timezone = $start->getTimezone();
	$format   = static function ( $format, $date ) use ( $timezone ) {
		return wp_date( $format, $date->getTimestamp(), $timezone );
	};
	$all_day  = ! empty( $event['all_day'] );
	$multiday = $end && $end->format( 'Y-m-d' ) !== $start->format( 'Y-m-d' ) && ( $all_day || $end->getTimestamp() - $start->getTimestamp() >= DAY_IN_SECONDS );

	if ( $multiday ) {
		$start_format = $end->format( 'Y' ) === $start->format( 'Y' ) ? __( 'F j', 'ltt-dive-in' ) : __( 'F j, Y', 'ltt-dive-in' );
		/* translators: 1: start date, 2: end date. */
		$dates = sprintf( __( '%1$s – %2$s', 'ltt-dive-in' ), $format( $start_format, $start ), $format( __( 'F j, Y', 'ltt-dive-in' ), $end ) );
	} else {
		$dates = $format( __( 'F j, Y', 'ltt-dive-in' ), $start );
	}

	if ( $all_day ) {
		$time = __( 'All day', 'ltt-dive-in' );
	} elseif ( $end && $end > $start ) {
		/* translators: 1: start time, 2: end time. */
		$time = sprintf( __( '%1$s to %2$s', 'ltt-dive-in' ), $format( __( 'g:i A', 'ltt-dive-in' ), $start ), $format( __( 'g:i A', 'ltt-dive-in' ), $end ) );
	} else {
		$time = $format( __( 'g:i A', 'ltt-dive-in' ), $start );
	}

	return array(
		'dates' => $dates,
		'time'  => $time,
	);
}

/**
 * Return the machine-readable start value for an event's `time` element.
 *
 * @param array $event Normalized Seeker event.
 * @return string
 */
function ltt_dive_in_get_event_datetime_attribute( $event ) {
	if ( empty( $event['start'] ) || ! $event['start'] instanceof DateTimeImmutable ) {
		return '';
	}

	return ! empty( $event['all_day'] ) ? $event['start']->format( 'Y-m-d' ) : $event['start']->format( DATE_W3C );
}

/**
 * Return decorative image markup for an event.
 *
 * Seeker images are remote, so the responsive attributes are built from the
 * renditions Seeker supplies instead of from the Media Library. The event title
 * is always visible next to the image, so the image is decorative.
 *
 * @param array  $event   Normalized Seeker event.
 * @param string $sizes   `sizes` attribute.
 * @param string $loading `lazy` or `eager`.
 * @return string
 */
function ltt_dive_in_get_event_image( $event, $sizes, $loading = 'lazy' ) {
	$image = isset( $event['image'] ) && is_array( $event['image'] ) ? $event['image'] : array();

	if ( empty( $image['src'] ) ) {
		return '';
	}

	return sprintf(
		'<img src="%1$s"%2$s sizes="%3$s"%4$s alt="" loading="%5$s" decoding="async"%6$s />',
		esc_url( $image['src'] ),
		! empty( $image['srcset'] ) ? ' srcset="' . esc_attr( $image['srcset'] ) . '"' : '',
		esc_attr( $sizes ),
		! empty( $image['width'] ) && ! empty( $image['height'] ) ? ' width="' . absint( $image['width'] ) . '" height="' . absint( $image['height'] ) . '"' : '',
		'eager' === $loading ? 'eager' : 'lazy',
		'eager' === $loading ? ' fetchpriority="high"' : ''
	);
}

/**
 * Return a Seeker event description shortened for cards and heroes.
 *
 * @param array $event Normalized Seeker event.
 * @param int   $words Maximum words.
 * @return string
 */
function ltt_dive_in_get_event_excerpt( $event, $words = 18 ) {
	return isset( $event['description'] ) && is_string( $event['description'] ) ? wp_trim_words( $event['description'], $words, '…' ) : '';
}
