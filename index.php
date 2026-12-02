<?php
/**
 * The main template file.
 *
 * @package The_Liminal_Stairs
 * @since THELIMINALSTAIRS 1.0
 */

get_header(); ?>
<div class="container py-5">
	<div class="row gy-5">
		<main id="primary" class="site-main site-content col-12 lg:col-8">
			<div id="content">
				<?php if ( is_home() && ! is_front_page() ) : ?>
				<header class="page-header mb-4 pb-3 border-bottom">
					<?php liminalstairs_content_nav( 'nav-above' ); ?>
					<h1 class="page-title display-5 fw-bold"><?php single_post_title(); ?></h1>
				</header>
				<?php endif; ?>
				
				<div class="posts-stream d-flex flex-column gap-4">
				<?php /* Start the Loop */ 
				while ( have_posts() ) : 
					the_post(); 
/* Include the Post-Format-specific template for the content.
* If you want to overload this in a child theme then include a file
* called content-___.php (where ___ is the Post Format name) and that will be used instead. */
					get_template_part( 'template-parts/content', get_post_type() );
					endwhile;
					?>
				</div>

			<?php 
			else:
				get_template_part( 'content', 'none' ); 
			endif; 
			?>
		</div><!-- content -->
	</main>
	<?php get_sidebar(); ?>
</div>
<?php wp_posts_navigation(); ?>
</div>


<?php get_footer();
