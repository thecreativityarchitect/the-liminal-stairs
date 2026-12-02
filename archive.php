<?php
/**
 * The template for displaying Archive pages (Categories, Tags, Authors, Dates).
 *
 * @link https://wordpress.org
 *
 * @package The_Liminal_Stairs
 */

get_header();
?>

<div class="container py-5">
	<div class="row gy-5">

		<main id="primary" class="site-main site-content col-12 lg:col-8">
			<div id="content">

				<?php if ( have_posts() ) : ?>

					<header class="page-header mb-4 pb-3 border-bottom">
						<?php
						the_archive_title( '<h1 class="page-title display-5 fw-bold">', '</h1>' );
						the_archive_description( '<div class="archive-description taxonomy-description lead text-body-secondary mt-2">', '</div>' );
						?>
					</header><!-- .page-header -->

					<?php
					if ( is_author() ) {
						get_template_part( 'template-parts/author-bio' );
					}
					?>

					<div class="mb-4">
						<?php the_posts_navigation(); ?>
					</div>

					<div class="archive-posts d-flex flex-column gap-4">
						<?php
						while ( have_posts() ) :
							the_post();
							get_template_part( 'template-parts/content', get_post_type() );
						endwhile;
						?>
					</div><!-- .archive-posts -->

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
