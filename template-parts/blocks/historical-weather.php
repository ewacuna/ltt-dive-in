<?php
/**
 * Historical Weather block: average weather for a season or month at each weather location.
 *
 * @package LTT_Dive_In
 */

if ( ! defined( 'ABSPATH' ) || ! function_exists( 'get_field' ) ) {
	return;
}

$is_preview = ! empty( $is_preview );
$table      = function_exists( 'ltt_dive_in_get_historical_weather_table' ) ? ltt_dive_in_get_historical_weather_table( get_field( 'ltt_dive_in_historical_weather_period' ) ) : null;

if ( ! $table ) {
	if ( $is_preview ) {
		echo '<p class="ltt-historical-weather__notice">' . esc_html__( 'Choose a season or month. The table also needs weather locations on the Current Conditions Weather page.', 'ltt-dive-in' ) . '</p>';
	}
	return;
}

$id      = ! empty( $block['anchor'] ) ? sanitize_html_class( $block['anchor'] ) : wp_unique_id( 'historical-weather-' );
$heading = trim( (string) get_field( 'ltt_dive_in_historical_weather_heading' ) );
$intro   = trim( (string) get_field( 'ltt_dive_in_historical_weather_intro' ) );
$years   = max( 1, $table['years'] );
$ready   = array_filter(
	$table['rows'],
	static function ( $row ) {
		return ! $row['pending'];
	}
);

if ( '' === $heading ) {
	/* translators: %s: season or month, such as Winter or December. */
	$heading = sprintf( __( 'Historical %s Weather in North Lake Tahoe', 'ltt-dive-in' ), $table['period']['label'] );
}
if ( '' === $intro ) {
	$intro = sprintf(
		/* translators: %d: number of years in the averages. */
		_n( 'Check out historical weather data from the past year across places in North Lake Tahoe.', 'Check out historical weather data from the past %d years across places in North Lake Tahoe.', $years, 'ltt-dive-in' ),
		$years
	);
}

$columns = array(
	'high'          => __( 'Avg. High', 'ltt-dive-in' ),
	'low'           => __( 'Avg. Low', 'ltt-dive-in' ),
	'precipitation' => __( 'Avg. Precipitation', 'ltt-dive-in' ),
	'wind'          => __( 'Avg. Wind Speed', 'ltt-dive-in' ),
	'snow'          => __( 'Avg. Snowfall', 'ltt-dive-in' ),
);
$format  = static function ( $column, $value ) {
	if ( null === $value || ( 'snow' === $column && 0.0 === (float) $value ) ) {
		$label = 'snow' === $column && null !== $value ? __( 'No snowfall', 'ltt-dive-in' ) : __( 'Not available', 'ltt-dive-in' );
		return '<span aria-hidden="true">--</span><span class="screen-reader-text">' . esc_html( $label ) . '</span>';
	}
	if ( 'wind' === $column ) {
		/* translators: %d: wind speed in miles per hour. */
		return esc_html( sprintf( __( '%d mph', 'ltt-dive-in' ), $value ) );
	}
	if ( in_array( $column, array( 'precipitation', 'snow' ), true ) ) {
		if ( $value > 0 && $value < 0.05 ) {
			return esc_html__( '< 0.1 in', 'ltt-dive-in' );
		}
		/* translators: %s: amount in inches. */
		return esc_html( sprintf( __( '%s in', 'ltt-dive-in' ), number_format_i18n( $value, $value > 0 ? 1 : 0 ) ) );
	}
	return esc_html( $value . '°' );
};
?>
<section id="<?php echo esc_attr( $id ); ?>" class="ltt-historical-weather<?php echo isset( $block['align'] ) && 'full' === $block['align'] ? ' alignfull' : ''; ?>" aria-labelledby="<?php echo esc_attr( $id ); ?>-title">
	<div class="ltt-historical-weather__panel">
		<h3 id="<?php echo esc_attr( $id ); ?>-title" class="ltt-historical-weather__title"><?php echo esc_html( $heading ); ?></h3>
		<p id="<?php echo esc_attr( $id ); ?>-intro" class="ltt-historical-weather__intro"><?php echo esc_html( $intro ); ?></p>

		<?php if ( ! $ready ) : ?>
			<p class="ltt-historical-weather__pending"><?php esc_html_e( 'This information is still being collected. Please check back soon.', 'ltt-dive-in' ); ?></p>
		<?php else : ?>
			<div class="ltt-historical-weather__table-wrap" role="region" tabindex="0" aria-labelledby="<?php echo esc_attr( $id ); ?>-title">
				<table class="ltt-historical-weather__table" aria-labelledby="<?php echo esc_attr( $id ); ?>-title" aria-describedby="<?php echo esc_attr( $id ); ?>-intro">
					<thead>
						<tr>
							<th scope="col"><?php esc_html_e( 'Location', 'ltt-dive-in' ); ?></th>
							<?php foreach ( $columns as $label ) : ?>
								<th scope="col"><?php echo esc_html( $label ); ?></th>
							<?php endforeach; ?>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $table['rows'] as $row ) : ?>
							<tr>
								<th scope="row"><?php echo esc_html( $row['label'] ); ?></th>
								<?php if ( $row['pending'] ) : ?>
									<td colspan="<?php echo esc_attr( count( $columns ) ); ?>"><?php esc_html_e( 'Still being collected', 'ltt-dive-in' ); ?></td>
								<?php else : ?>
									<?php foreach ( array_keys( $columns ) as $column ) : ?>
										<td><?php echo $format( $column, $row[ $column ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in $format. ?></td>
									<?php endforeach; ?>
								<?php endif; ?>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
			<p class="ltt-historical-weather__note">
				<?php
				$span = $table['first_year'] === $table['last_year'] ? (string) $table['first_year'] : $table['first_year'] . '–' . $table['last_year'];
				echo esc_html(
					sprintf(
						/* translators: 1: years averaged, such as 2023–2025, 2: season or month. */
						__( 'Averages for %1$s. Precipitation and snowfall are average %2$s totals, measured as liquid water.', 'ltt-dive-in' ),
						$span,
						$table['period']['is_season'] ? __( 'season', 'ltt-dive-in' ) : __( 'month', 'ltt-dive-in' )
					)
				);
				?>
			</p>
		<?php endif; ?>
	</div>
</section>
