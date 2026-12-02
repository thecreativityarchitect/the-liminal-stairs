<?php
/**
 * The Template for displaying all single posts.
 *
 * @link https://wordpress.org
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
						?>

						<div class="mb-4">
							<?php
							the_post_navigation(
								array(
									'prev_text' => '<span class="nav-subtitle d-block small text-body-secondary">' . esc_html__( 'Previous:', 'theliminalstairs' ) . '</span> <span class="nav-title fw-semibold">%title</span>',
									'next_text' => '<span class="nav-subtitle d-block small text-body-secondary">' . esc_html__( 'Next:', 'theliminalstairs' ) . '</span> <span class="nav-title fw-semibold">%title</span>',
								)
							);
							?>
						</div>

						<?php get_template_part( 'template-parts/content', 'single' ); ?>

						<div class="my-5 pt-4 border-top">
							<?php
							the_post_navigation(
								array(
									'prev_text' => '<span class="nav-subtitle d-block small text-body-secondary">' . esc_html__( 'Previous:', 'theliminalstairs' ) . '</span> <span class="nav-title fw-semibold">%title</span>',
									'next_text' => '<span class="nav-subtitle d-block small text-body-secondary">' . esc_html__( 'Next:', 'theliminalstairs' ) . '</span> <span class="nav-title fw-semibold">%title</span>',
								)
							);
							?>
						</div>

						<?php
						// If comments are open or we have at least one comment, load up the comment template.
						if ( comments_open() || get_comments_number() ) :
							comments_template();
						endif;

					endwhile; // end of the loop.
					?>

				</div><!-- #content -->
			</main><!-- #primary -->

			<?php get_sidebar(); ?>

		</div><!-- .row -->
	</div><!-- .container -->

<?php
get_footer();
