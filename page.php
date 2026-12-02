<?php
/**
 * The template for displaying all pages.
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

					<?php
					while ( have_posts() ) :
						the_post();

						get_template_part( 'template-parts/content', 'page' );

						// If comments are open or we have at least one comment, load up the comment template.
						if ( comments_open() || get_comments_number() ) :
							comments_template();
						endif;

					endwhile; // End of the loop.
					?>

				</div><!-- #content -->
			</main><!-- #primary -->

			<?php get_sidebar(); ?>

		</div><!-- .row -->
	</div><!-- .container -->

<?php
get_footer();
