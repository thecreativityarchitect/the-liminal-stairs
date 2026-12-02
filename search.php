<?php
/**
 * The template for displaying Search Results pages.
 *
 * @package The_Liminal_Stairs
 * @since THELIMINALSTAIRS 1.0
 */

get_header();
?>

	<div class="container py-5">
		<div class="row gy-5">

			<main id="primary" class="site-main site-content col-12 lg:col-8">
				<div id="content">

					<?php if ( have_posts() ) : ?>

						<header class="page-header mb-4 pb-3 border-bottom">
							<h1 class="page-title display-5 fw-bold">
								<?php
								/* translators: %s: search query. */
								printf(
									esc_html__( 'Search Results for: %s', 'theliminalstairs' ),
									'<span class="text-body-secondary">' . get_search_query() . '</span>'
								);
								?>
							</h1>
						</header><!-- .page-header -->

						<div class="mb-4">
							<?php the_posts_navigation(); ?>
						</div>

						<div class="search-results-stream d-flex flex-column gap-4">
							<?php
							/* Start the Loop */
							while ( have_posts() ) :
								the_post();

								get_template_part( 'template-parts/content' );
							endwhile;
							?>
						</div><!-- .search-results-stream -->
						<div class="mt-5 pt-3 border-top">
							<?php the_posts_navigation(); ?>
						</div>
						<?php
					else :
						get_template_part( 'template-parts/content', 'none' );
					endif;
					?>
				</div><!-- #content -->
			</main><!-- #primary -->
			<?php get_sidebar(); ?>
		</div><!-- .row -->
	</div><!-- .container -->

<?php
get_footer();
