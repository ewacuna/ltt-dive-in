<?php
/**
 * Content accordion: expandable sections with a title, text, button, and a row of icons or numbers.
 *
 * @package LTT_Dive_In
 */

$section_id = ! empty( $args['id'] ) ? sanitize_html_class( $args['id'] ) : wp_unique_id( 'content-accordion-' );
$sections   = isset( $args['sections'] ) && is_array( $args['sections'] ) ? $args['sections'] : array();

if ( ! $section_id ) {
	$section_id = wp_unique_id( 'content-accordion-' );
}

if ( ! $sections ) {
	return;
}

$assets_uri = LTT_DIVE_IN_URI . '/assets/images/accordions';
?>
<div id="<?php echo esc_attr( $section_id ); ?>" class="content-accordion">
	<div class="content-accordion__list" data-accordion>
		<?php foreach ( $sections as $index => $section ) : ?>
			<?php
			$trigger_id = $section_id . '-trigger-' . ( $index + 1 );
			$panel_id   = $section_id . '-panel-' . ( $index + 1 );
			$is_open    = 0 === $index;
			$cta        = $section['cta'];
			?>
			<div class="content-accordion__item<?php echo $is_open ? ' is-expanded' : ''; ?>" data-accordion-item>
				<h2 class="content-accordion__heading">
					<button
						id="<?php echo esc_attr( $trigger_id ); ?>"
						class="content-accordion__trigger content-accordion__trigger--<?php echo esc_attr( $section['color'] ); ?>"
						type="button"
						aria-expanded="<?php echo $is_open ? 'true' : 'false'; ?>"
						aria-controls="<?php echo esc_attr( $panel_id ); ?>"
						data-accordion-trigger
					>
						<span class="content-accordion__label"><?php echo esc_html( $section['label'] ); ?></span>
						<span class="global-accordion__icon" aria-hidden="true">
							<img class="global-accordion__icon-collapsed" src="<?php echo esc_url( $assets_uri . '/expand-collapsed.svg' ); ?>" alt="" width="21" height="40">
							<img class="global-accordion__icon-expanded" src="<?php echo esc_url( $assets_uri . '/expand-expanded.svg' ); ?>" alt="" width="21" height="40">
						</span>
					</button>
				</h2>

				<div
					id="<?php echo esc_attr( $panel_id ); ?>"
					class="content-accordion__panel"
					role="region"
					aria-labelledby="<?php echo esc_attr( $trigger_id ); ?>"
					data-accordion-panel
					<?php echo $is_open ? '' : 'hidden'; ?>
				>
					<div class="content-accordion__body<?php echo $section['stats'] && ! $section['icons'] ? ' content-accordion__body--stats' : ''; ?>">
						<div class="content-accordion__intro<?php echo $section['title'] ? '' : ' content-accordion__intro--no-title'; ?>">
							<?php if ( $section['title'] ) : ?>
								<h3 class="content-accordion__title"><?php echo esc_html( $section['title'] ); ?></h3>
							<?php endif; ?>

							<?php if ( $section['text'] || ( ! empty( $cta['url'] ) && ! empty( $cta['title'] ) ) ) : ?>
								<div class="content-accordion__copy">
									<?php if ( $section['text'] ) : ?>
										<p class="content-accordion__text"><?php echo esc_html( $section['text'] ); ?></p>
									<?php endif; ?>

									<?php if ( ! empty( $cta['url'] ) && ! empty( $cta['title'] ) ) : ?>
										<a class="content-accordion__cta ltt-button ltt-button--primary-outline" href="<?php echo esc_url( $cta['url'] ); ?>"<?php echo ! empty( $cta['target'] ) ? ' target="' . esc_attr( $cta['target'] ) . '" rel="noopener noreferrer"' : ''; ?>><?php echo esc_html( $cta['title'] ); ?></a>
									<?php endif; ?>
								</div>
							<?php endif; ?>
						</div>

						<?php if ( $section['icons'] ) : ?>
							<ul class="content-accordion__icons" role="list">
								<?php foreach ( $section['icons'] as $icon ) : ?>
									<li class="content-accordion__icon-item">
										<?php if ( $icon['url'] ) : ?>
											<img class="content-accordion__icon" src="<?php echo esc_url( $icon['url'] ); ?>" alt="" width="93" height="93" loading="lazy">
										<?php endif; ?>
										<h4 class="content-accordion__icon-title"><?php echo esc_html( $icon['title'] ); ?></h4>
										<p class="content-accordion__icon-copy"><?php echo esc_html( $icon['copy'] ); ?></p>
									</li>
								<?php endforeach; ?>
							</ul>
						<?php elseif ( $section['stats'] ) : ?>
							<ul class="content-accordion__stats" role="list">
								<?php foreach ( $section['stats'] as $stat ) : ?>
									<li class="content-accordion__stat">
										<span class="content-accordion__stat-number"><?php echo esc_html( $stat['number'] ); ?></span>
										<span class="content-accordion__stat-label"><?php echo esc_html( $stat['label'] ); ?></span>
									</li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
					</div>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</div>
