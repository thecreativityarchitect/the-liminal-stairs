<?php
/**
 * The template for displaying image attachments.
 *
 * @package The_Liminal_Stairs
 * @since THELIMINALSTAIRS 1.0
 */

get_header();
?>

	<main id="primary" class="site-main site-content image-attachment container py-5">
		<div id="content" class="row justify-content-center">
			<div class="col-12 lg:col-10">

				<?php
				while ( have_posts() ) :
					the_post();
					?>

					<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
						<header class="entry-header page-header mb-4 pb-3 border-bottom">
							<?php the_title( '<h1 class="entry-title page-title display-5 fw-bold">', '</h1>' ); ?>

							<div class="entry-meta d-flex flex-wrap align-items-center gap-2 mt-2 small text-body-secondary">
								<?php
								$theliminalstairs_metadata   = wp_get_attachment_metadata();
								$theliminalstairs_width      = isset( $theliminalstairs_metadata['width'] ) ? $theliminalstairs_metadata['width'] : '';
								$theliminalstairs_height     = isset( $theliminalstairs_metadata['height'] ) ? $theliminalstairs_metadata['height'] : '';
								$theliminalstairs_parent_id  = wp_get_post_parent_id( get_the_ID() );

								if ( $theliminalstairs_parent_id ) {
									printf(
										/* translators: 1: date datetime, 2: formatted date, 3: full image URL, 4: width, 5: height, 6: parent URL, 7: parent title. */
										wp_kses_post( __( 'Published <span class="entry-date"><time class="entry-date" datetime="%1$s">%2$s</time></span> at <a class="link-secondary" href="%3$s" title="Link to full-size image">%4$s &times; %5$s</a> in <a class="link-secondary" href="%6$s" title="Return to %7$s" rel="gallery">%7$s</a>', 'theliminalstairs' ) ),
										esc_attr( get_the_date( DATE_W3C ) ),
										esc_html( get_the_date() ),
										esc_url( wp_get_attachment_url() ),
										esc_html( $theliminalstairs_width ),
										esc_html( $theliminalstairs_height ),
										esc_url( get_permalink( $theliminalstairs_parent_id ) ),
										esc_html( get_the_title( $theliminalstairs_parent_id ) )
									);
								} else {
									printf(
										/* translators: 1: date datetime, 2: formatted date, 3: full image URL, 4: width, 5: height. */
										wp_kses_post( __( 'Published <span class="entry-date"><time class="entry-date" datetime="%1$s">%2$s</time></span> at <a class="link-secondary" href="%3$s" title="Link to full-size image">%4$s &times; %5$s</a>', 'theliminalstairs' ) ),
										esc_attr( get_the_date( DATE_W3C ) ),
										esc_html( get_the_date() ),
										esc_url( wp_get_attachment_url() ),
										esc_html( $theliminalstairs_width ),
										esc_html( $theliminalstairs_height )
									);
								}

								edit_post_link(
									esc_html__( 'Edit', 'theliminalstairs' ),
									'<span class="edit-link ms-auto">',
									'</span>'
								);
								?>
							</div><!-- .entry-meta -->

							<nav id="image-navigation" class="d-flex justify-content-between align-items-center gap-2 mt-3" aria-label="<?php esc_attr_e( 'Image navigation', 'theliminalstairs' ); ?>">
								<span class="previous-image"><?php previous_image_link( false, esc_html__( '&larr; Previous', 'theliminalstairs' ) ); ?></span>
								<span class="next-image"><?php next_image_link( false, esc_html__( 'Next &rarr;', 'theliminalstairs' ) ); ?></span>
							</nav><!-- #image-navigation -->
						</header><!-- .entry-header -->

						<div class="entry-content">

							<figure class="entry-attachment figure d-block text-center my-4">
								<div class="attachment">
									<?php
									$theliminalstairs_attachments = array_values(
										get_children(
											array(
												'post_parent'    => $theliminalstairs_parent_id,
												'post_status'    => 'inherit',
												'post_type'      => 'attachment',
												'post_mime_type' => 'image',
												'order'          => 'ASC',
												'orderby'        => 'menu_order ID',
											)
										)
									);
									foreach ( $theliminalstairs_attachments as $k => $attachment ) {
										if ( $attachment->ID === get_the_ID() ) {
											break;
										}
									}
									$k++;

									if ( count( $theliminalstairs_attachments ) > 1 ) {
										if ( isset( $theliminalstairs_attachments[ $k ] ) ) {
											$theliminalstairs_next_attachment_url = get_attachment_link( $theliminalstairs_attachments[ $k ]->ID );
										} else {
											$theliminalstairs_next_attachment_url = get_attachment_link( $theliminalstairs_attachments[0]->ID );
										}
									} else {
										$theliminalstairs_next_attachment_url = wp_get_attachment_url();
									}

									$theliminalstairs_attachment_size = apply_filters( 'theliminalstairs_attachment_size', array( 1200, 1200 ) );
									?>

									<a href="<?php echo esc_url( $theliminalstairs_next_attachment_url ); ?>" title="<?php the_title_attribute(); ?>" rel="attachment">
										<?php
										echo wp_get_attachment_image(
											get_the_ID(),
											$theliminalstairs_attachment_size,
											false,
											array(
												'class' => 'img-fluid rounded shadow-sm',
											)
										);
										?>
									</a>
								</div><!-- .attachment -->

								<?php if ( has_excerpt() ) : ?>
									<figcaption class="entry-caption figure-caption mt-2">
										<?php the_excerpt(); ?>
									</figcaption><!-- .entry-caption -->
								<?php endif; ?>
							</figure><!-- .entry-attachment -->

							<?php
							the_content();

							wp_link_pages(
								array(
									'before' => '<div class="page-links mt-4 pt-3 border-top">' . esc_html__( 'Pages:', 'theliminalstairs' ),
									'after'  => '</div>',
								)
							);
							?>

						</div><!-- .entry-content -->

						<footer class="entry-footer entry-meta mt-4 pt-3 border-top d-flex flex-wrap align-items-center gap-2 small text-body-secondary">
							<?php if ( comments_open() && pings_open() ) : ?>
								<span>
									<?php
									printf(
										wp_kses_post( __( '<a class="comment-link" href="#respond" title="Post a comment">Post a comment</a> or leave a trackback: <a class="trackback-link" href="%s" title="Trackback URL for your post" rel="trackback">Trackback URL</a>.', 'theliminalstairs' ) ),
										esc_url( get_trackback_url() )
									);
									?>
								</span>
							<?php elseif ( ! comments_open() && pings_open() ) : ?>
								<span>
									<?php
									printf(
										wp_kses_post( __( 'Comments are closed, but you can leave a trackback: <a class="trackback-link" href="%s" title="Trackback URL for your post" rel="trackback">Trackback URL</a>.', 'theliminalstairs' ) ),
										esc_url( get_trackback_url() )
									);
									?>
								</span>
							<?php elseif ( comments_open() && ! pings_open() ) : ?>
								<span>
									<?php echo wp_kses_post( __( 'Trackbacks are closed, but you can <a class="comment-link" href="#respond" title="Post a comment">post a comment</a>.', 'theliminalstairs' ) ); ?>
								</span>
							<?php elseif ( ! comments_open() && ! pings_open() ) : ?>
								<span>
									<?php esc_html_e( 'Both comments and trackbacks are currently closed.', 'theliminalstairs' ); ?>
								</span>
							<?php endif; ?>

							<?php
							edit_post_link(
								esc_html__( 'Edit', 'theliminalstairs' ),
								'<span class="edit-link ms-auto">',
								'</span>'
							);
							?>
						</footer><!-- .entry-meta -->
					</article><!-- #post-<?php the_ID(); ?> -->

					<?php
					if ( comments_open() || get_comments_number() ) :
						comments_template();
					endif;
					?>

				<?php endwhile; ?>

			</div><!-- .col -->
		</div><!-- #content -->
	</main><!-- #primary -->

<?php
get_footer();
