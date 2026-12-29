<?php
/**
 * When Are You Visiting block: a date selector that shows the events during the visit.
 *
 * @package LTT_Dive_In
 */

if ( ! defined( 'ABSPATH' ) || ! function_exists( 'get_field' ) ) {
	return;
}

$is_preview = ! empty( $is_preview );
$tag        = trim( (string) get_field( 'ltt_dive_in_visit_planner_tag' ) );
$heading    = trim( (string) get_field( 'ltt_dive_in_visit_planner_heading' ) );
$intro      = trim( (string) get_field( 'ltt_dive_in_visit_planner_intro' ) );

if ( '' === $heading ) {
	if ( $is_preview ) {
		echo '<p>' . esc_html__( 'Add a heading to preview When Are You Visiting.', 'ltt-dive-in' ) . '</p>';
	}
	return;
}

$id      = ! empty( $block['anchor'] ) ? sanitize_html_class( $block['anchor'] ) : 'visit-planner';
$page_id = get_queried_object_id();
$base    = $page_id ? get_permalink( $page_id ) : home_url( '/' );
// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Read-only GET filter.
$dates = $is_preview ? null : ltt_dive_in_get_visit_planner_dates( wp_unslash( $_GET['visit_from'] ?? '' ), wp_unslash( $_GET['visit_to'] ?? '' ) );
// phpcs:enable
$label = $dates ? ltt_dive_in_get_events_page_range_label( $dates ) : '';
$today = wp_date( 'Y-m-d' );
?>
<section id="<?php echo esc_attr( $id ); ?>" class="ltt-visit-planner<?php echo isset( $block['align'] ) && 'full' === $block['align'] ? ' alignfull' : ''; ?>" aria-labelledby="<?php echo esc_attr( $id ); ?>-title" data-visit-planner data-endpoint="<?php echo esc_url( rest_url( 'ltt-dive-in/v1/visit-planner' ) ); ?>" data-page="<?php echo esc_attr( (string) $page_id ); ?>" data-select-label="<?php esc_attr_e( 'Select Dates', 'ltt-dive-in' ); ?>" data-loading="<?php esc_attr_e( 'Finding events for your dates…', 'ltt-dive-in' ); ?>" data-error="<?php esc_attr_e( 'We could not load events for those dates. Please try again.', 'ltt-dive-in' ); ?>" data-cleared="<?php esc_attr_e( 'Dates cleared.', 'ltt-dive-in' ); ?>" data-shown="<?php /* translators: %s: visit dates. */ esc_attr_e( 'Showing events for %s.', 'ltt-dive-in' ); ?>">
	<div class="ltt-visit-planner__container">
		<div class="ltt-visit-planner__header">
			<div class="ltt-visit-planner__intro">
				<?php if ( $tag ) : ?>
					<p class="ltt-tag ltt-visit-planner__tag"><?php echo esc_html( $tag ); ?></p>
				<?php endif; ?>
				<h2 id="<?php echo esc_attr( $id ); ?>-title" class="ltt-visit-planner__title"><?php echo esc_html( $heading ); ?></h2>
				<?php if ( $intro ) : ?>
					<p class="ltt-visit-planner__text"><?php echo esc_html( $intro ); ?></p>
				<?php endif; ?>
			</div>

			<form class="ltt-visit-planner__form" method="get" action="<?php echo esc_url( $base . '#' . $id ); ?>" data-visit-planner-form>
				<button class="ltt-visit-planner__toggle" type="button" aria-expanded="false" aria-controls="<?php echo esc_attr( $id ); ?>-dates" data-visit-planner-toggle hidden>
					<img class="ltt-visit-planner__toggle-icon" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/icons/event-select-calendar.svg' ) ); ?>" alt="" width="31" height="31" />
					<span class="ltt-visit-planner__toggle-label" data-visit-planner-label><?php echo esc_html( $label ? $label : __( 'Select Dates', 'ltt-dive-in' ) ); ?></span>
					<span class="ltt-visit-planner__toggle-arrow" aria-hidden="true"></span>
				</button>
				<div id="<?php echo esc_attr( $id ); ?>-dates" class="ltt-visit-planner__dates" data-visit-planner-dates>
					<label class="ltt-visit-planner__date">
						<span><?php esc_html_e( 'From', 'ltt-dive-in' ); ?></span>
						<input type="date" name="visit_from" value="<?php echo esc_attr( $dates['from'] ?? '' ); ?>" min="<?php echo esc_attr( $today ); ?>" required data-visit-planner-from />
					</label>
					<label class="ltt-visit-planner__date">
						<span><?php esc_html_e( 'To', 'ltt-dive-in' ); ?></span>
						<input type="date" name="visit_to" value="<?php echo esc_attr( $dates['to'] ?? '' ); ?>" min="<?php echo esc_attr( $dates['from'] ?? $today ); ?>" data-visit-planner-to />
					</label>
					<div class="ltt-visit-planner__actions">
						<button class="ltt-button ltt-button--primary-fill ltt-visit-planner__submit" type="submit"><?php esc_html_e( 'Show ideas', 'ltt-dive-in' ); ?></button>
						<a class="ltt-visit-planner__clear" href="<?php echo esc_url( $base . '#' . $id ); ?>" data-visit-planner-clear<?php echo $dates ? '' : ' hidden'; ?>><?php esc_html_e( 'Clear dates', 'ltt-dive-in' ); ?></a>
					</div>
				</div>
			</form>
		</div>

		<div class="ltt-visit-planner__results" data-visit-planner-results<?php echo $dates ? '' : ' hidden'; ?>>
			<?php
			if ( $dates ) {
				echo ltt_dive_in_render_visit_planner_results( $dates, $id, $base ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the template part.
			}
			?>
		</div>
		<p class="screen-reader-text" role="status" aria-live="polite" data-visit-planner-status></p>
	</div>
</section>
