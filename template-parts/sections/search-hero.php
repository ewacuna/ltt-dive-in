<?php
/**
 * Search hero: the page title and the search form over a darkened photo.
 *
 * Styles live in assets/css/templates/search.css and the shared
 * ltt-search-bar--hero variant in assets/css/components/search-bar.css.
 *
 * @package LTT_Dive_In
 *
 * @var array $args {
 *     @type bool $has_results Show the "See Results Below" note.
 * }
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$has_results = ! empty( $args['has_results'] );
?>
<section class="search-hero" aria-labelledby="search-hero-title">
	<div class="search-hero__media" aria-hidden="true">
		<?php echo ltt_dive_in_get_search_hero_image(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built from WordPress image APIs and escaped values. ?>
	</div>
	<div class="search-hero__content">
		<h1 id="search-hero-title" class="search-hero__title"><?php esc_html_e( 'Search', 'ltt-dive-in' ); ?></h1>
		<form class="search-hero__form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="screen-reader-text" for="search-hero-input"><?php esc_html_e( 'Search the site', 'ltt-dive-in' ); ?></label>
			<span class="ltt-search-bar ltt-search-bar--hero">
				<input id="search-hero-input" class="ltt-search-bar__input" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Type here to begin search...', 'ltt-dive-in' ); ?>">
				<button class="ltt-search-bar__submit" type="submit" aria-label="<?php esc_attr_e( 'Submit search', 'ltt-dive-in' ); ?>">
					<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/search/search-icon-large.svg' ) ); ?>" alt="" width="44" height="39">
				</button>
			</span>
		</form>
		<?php if ( $has_results ) : ?>
			<p class="search-hero__note"><?php esc_html_e( 'See Results Below', 'ltt-dive-in' ); ?></p>
		<?php endif; ?>
	</div>
</section>
