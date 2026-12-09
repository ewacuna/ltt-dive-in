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

	<section class="search-page__results container" aria-labelledby="search-results-title">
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
			<p class="search-page__empty"><?php esc_html_e( 'No results matched your search. Try different keywords.', 'ltt-dive-in' ); ?></p>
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
