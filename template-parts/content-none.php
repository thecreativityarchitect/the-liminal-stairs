<?php
/**
 * Template part for displaying a message that posts cannot be found
 *
 * @package The_Liminal_Stairs
 */

?>

<section class="no-results not-found">
<header class="page-header mb-4 pb-3 border-bottom">
<h1 class="page-title display-5 fw-bold"><?php esc_html_e( 'Nothing
Found', 'theliminalstairs' ); ?></h1>
</header><!-- .page-header -->

<div class="page-content">
<?php
if ( is_home() && current_user_can( 'publish_posts' ) ) :

	printf(
		'<div class="alert alert-info" role="alert">' . wp_kses(
			/* translators: 1: link to WP admin new post page. */
			__( 'Ready to publish your first post? <a class="alert-link"
			href="%1$s">Get started here</a>.', 'theliminalstairs' ),
			array(
				'a' => array(
					'href'  => array(),
							 'class' => array(),
				),
			)
		) . '</div>',
		esc_url( admin_url( 'post-new.php' ) )
	);

	elseif ( is_search() ) :
		?>

		<p class="lead mb-4"><?php esc_html_e( 'Sorry, but nothing matched
		your search terms. Please try again with some different keywords.',
		'theliminalstairs' ); ?></p>
		<?php
		get_search_form();

	else :
		?>

		<p class="lead mb-4"><?php esc_html_e( 'It seems we can&rsquo;t find
		what you&rsquo;re looking for. Perhaps searching can help.',
		'theliminalstairs' ); ?></p>
		<?php
		get_search_form();

		endif;
		?>
	</div><!-- .page-content -->
</section><!-- .no-results -->
