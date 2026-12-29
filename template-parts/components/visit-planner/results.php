<?php
/**
 * When Are You Visiting results: events for the dates.
 *
 * @package LTT_Dive_In
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$id     = isset( $args['id'] ) ? sanitize_html_class( $args['id'] ) : 'visit-planner';
$label  = isset( $args['label'] ) ? (string) $args['label'] : '';
$events = isset( $args['events'] ) && is_array( $args['events'] ) ? $args['events'] : array( 'events' => array(), 'error' => false, 'url' => '' );
?>
<div class="ltt-visit-planner__results-inner">
	<div class="ltt-visit-planner__results-head">
		<p id="<?php echo esc_attr( $id ); ?>-results-title" class="ltt-visit-planner__results-title">
			<?php
			/* translators: %s: visit dates, such as Jul 10th - Jul 15th. */
			echo esc_html( sprintf( __( 'Your visit: %s', 'ltt-dive-in' ), $label ) );
			?>
		</p>
	</div>

	<div class="ltt-visit-planner__group">
		<h3 class="ltt-visit-planner__group-title"><?php esc_html_e( 'Events during your visit', 'ltt-dive-in' ); ?></h3>
		<?php if ( $events['events'] ) : ?>
			<ul class="ltt-visit-planner__events" role="list">
				<?php foreach ( $events['events'] as $event ) : ?>
					<li class="ltt-visit-planner__event">
						<?php
						get_template_part(
							'template-parts/components/event-card',
							null,
							array(
								'event' => $event,
								'style' => 'card',
								'sizes' => '(max-width: 767.98px) 100vw, (max-width: 1199.98px) 50vw, 400px',
							)
						);
						?>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php elseif ( $events['error'] ) : ?>
			<p class="ltt-visit-planner__empty"><?php esc_html_e( 'We could not load events right now. See the events calendar for these dates.', 'ltt-dive-in' ); ?></p>
		<?php else : ?>
			<p class="ltt-visit-planner__empty"><?php esc_html_e( 'There are no events listed for these dates yet. New events are added often, so check back or browse the events calendar.', 'ltt-dive-in' ); ?></p>
		<?php endif; ?>
		<?php if ( $events['url'] ) : ?>
			<a class="ltt-button ltt-button--primary-outline ltt-visit-planner__cta" href="<?php echo esc_url( $events['url'] ); ?>"><?php esc_html_e( 'See all events for these dates', 'ltt-dive-in' ); ?></a>
		<?php endif; ?>
	</div>
</div>
