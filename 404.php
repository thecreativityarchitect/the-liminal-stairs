<?php
/**
 * The template for displaying 404 pages (Not Found).
 *
 * @package THE LIMINAL STAIRS
 * @since THELIMINALSTAIRS 1.0
 */

get_header();
?>

<main id="primary" class="site-main container py-5">
<div id="content" class="row justify-content-center">
<div class="col-12 lg:col-10">

<section id="post-0" class="error404 not-found">
<header class="entry-header page-header mb-4 pb-3
border-bottom">
<h1 class="entry-title page-title display-5 fw-bold">
<?php esc_html_e( 'Oops! That page can&rsquo;t be
found.', 'theliminalstairs' ); ?>
</h1>
</header><!-- .entry-header -->

<div class="entry-content page-content">
<p class="lead mb-4">
<?php esc_html_e( 'It looks like nothing was found
at this location. Maybe try one of the links below or a search?',
'theliminalstairs' ); ?>
</p>

<div class="mb-5">
<?php get_search_form(); ?>
</div>

<div class="row gy-4">
<div class="col-12 md:col-6">
<?php
the_widget(
  'WP_Widget_Recent_Posts',
  array(),
           array(
             'before_widget' => '<div class="widget
             widget_recent_entries card h-100"><div class="card-body">',
             'after_widget'  => '</div></div>',
             'before_title'  => '<h2
             class="widgettitle widget-title h5 card-title mb-3">',
             'after_title'   => '</h2>',
           )
);
?>
</div>

<div class="col-12 md:col-6">
<div class="widget widget_categories card
h-100">
<div class="card-body">
<h2 class="widgettitle widget-title h5
card-title mb-3">
<?php esc_html_e( 'Most Used
Categories', 'theliminalstairs' ); ?>
</h2>
<ul class="list-unstyled mb-0">
<?php
wp_list_categories(
  array(
    'orderby'    => 'count',
    'order'      => 'DESC',
    'show_count' => 1,
    'title_li'   => '',
    'number'     => 10,
  )
);
?>
</ul>
</div>
</div><!-- .widget -->
</div>

<div class="col-12 md:col-6">
<?php
/* translators: %1$s: smilie */
$archive_content = '<p class="card-text
text-body-secondary">' . sprintf( esc_html__( 'Try looking in the monthly
archives. %1$s', 'theliminalstairs' ), convert_smilies( ':)' ) ) . '</p>';
the_widget(
  'WP_Widget_Archives',
  'dropdown=1',
  array(
    'before_widget' => '<div class="widget
    widget_archive card h-100"><div class="card-body">',
    'after_widget'  => '</div></div>',
    'before_title'  => '<h2
    class="widgettitle widget-title h5 card-title mb-3">',
    'after_title'   => '</h2>' .
    $archive_content,
  )
);
?>
</div>

<div class="col-12 md:col-6">
<?php
the_widget(
  'WP_Widget_Tag_Cloud',
  array(),
           array(
             'before_widget' => '<div class="widget
             widget_tag_cloud card h-100"><div class="card-body">',
             'after_widget'  => '</div></div>',
             'before_title'  => '<h2
             class="widgettitle widget-title h5 card-title mb-3">',
             'after_title'   => '</h2>',
									)
								);
								?>
							</div>
						</div><!-- .row -->

					</div><!-- .entry-content -->
				</section><!-- #post-0 .error404 .not-found -->

			</div><!-- .col -->
		</div><!-- #content -->
	</main><!-- #primary -->

<?php
get_footer();
