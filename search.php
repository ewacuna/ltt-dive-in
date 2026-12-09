<?php
/**
 * Search results template.
 *
 * The hero and the "See More" section follow the search page design. The
 * results list is still the generic post grid until its design is built.
 *
 * @package LTT_Dive_In
 */

get_header();

$search_has_results = have_posts();
$search_page_driver = ltt_dive_in_get_search_page_driver();
?>
<main id="primary" class="site-main search-main">
	<?php get_template_part( 'template-parts/sections/search-hero', null, array( 'has_results' => $search_has_results ) ); ?>

	<section class="search-page__results<?php echo $search_has_results ? ' container' : ' search-page__results--empty'; ?>" aria-labelledby="search-results-title">
		<h2 id="search-results-title" class="screen-reader-text">
			<?php
			printf(
				/* translators: %s: search term. */
				esc_html__( 'Search results for: %s', 'ltt-dive-in' ),
				esc_html( get_search_query() )
			);
			?>
		</h2>

		<?php if ( $search_has_results ) : ?>
			<div class="post-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/content/content', 'search' );
				endwhile;
				?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<div class="search-page__empty">
				<?php echo ltt_dive_in_get_search_empty_icon(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built from WordPress image APIs and escaped values. ?>
				<p class="search-page__empty-message"><?php echo esc_html( ltt_dive_in_get_search_empty_message() ); ?></p>
			</div>
		<?php endif; ?>
	</section>

	<?php
	if ( $search_page_driver ) {
		get_template_part( 'template-parts/components/page-driver-cluster', null, $search_page_driver );
	}
	?>
</main>
<?php
get_footer();
