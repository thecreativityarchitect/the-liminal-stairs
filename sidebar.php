<?php
/**
 * The Sidebar containing the main widget areas.
 *
 * @link https://wordpress.org
 *
 * @package The_Liminal_Stairs
 * @since THELIMINALSTAIRS 1.0
 */

?>

<aside id="secondary" class="widget-area col-12 lg:col-4" role="complementary">
	<div class="d-flex flex-column gap-4">
		<?php do_action( 'before_sidebar' ); ?>
		<?php if ( ! dynamic_sidebar( 'sidebar-1' ) ) : ?>

			<section id="search" class="widget widget_search card">
				<div class="card-body">
					<?php get_search_form(); ?>
				</div>
			</section>

			<section id="archives" class="widget widget_archive card">
				<div class="card-body">
					<h2 class="widget-title h5 card-title mb-3"><?php esc_html_e( 'Archives', 'theliminalstairs' ); ?></h2>
					<ul class="list-unstyled mb-0">
						<?php wp_get_archives( array( 'type' => 'monthly' ) ); ?>
					</ul>
				</div>
			</section>

			<section id="meta" class="widget widget_meta card">
				<div class="card-body">
					<h2 class="widget-title h5 card-title mb-3"><?php esc_html_e( 'Meta', 'theliminalstairs' ); ?></h2>
					<ul class="list-unstyled mb-0">
						<?php wp_register(); ?>
						<li><?php wp_loginout(); ?></li>
						<?php wp_meta(); ?>
					</ul>
				</div>
			</section>

		<?php endif; // end sidebar widget area. ?>
	</div>
</aside><!-- #secondary .widget-area -->
