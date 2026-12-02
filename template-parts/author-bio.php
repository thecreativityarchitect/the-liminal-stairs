<?php
/**
 * Author bio box displayed on author archives and single posts.
 *
 * @package The_Liminal_Stairs
 */

if ( ! get_the_author_meta( 'description' ) ) {
	return;
}
?>

<div class="author-info card bg-body-tertiary border-0 mb-4">
	<div class="card-body d-flex flex-column sm:flex-row align-items-start gap-3">
		<div class="flex-shrink-0">
			<?php echo get_avatar( get_the_author_meta( 'user_email' ), apply_filters( 'theliminalstairs_author_bio_avatar_size', 64 ), '', '', array( 'class' => 'rounded-circle' ) ); ?>
		</div>

		<div class="flex-grow-1">
			<h2 class="h5 card-title fw-bold mb-2">
				<?php
				/* translators: %s: author display name. */
				printf( esc_html__( 'About %s', 'theliminalstairs' ), esc_html( get_the_author() ) );
				?>
			</h2>

			<p class="author-description card-text text-body-secondary mb-3">
				<?php echo wp_kses_post( get_the_author_meta( 'description' ) ); ?>
			</p>

			<div class="author-links d-flex flex-wrap gap-2">
				<?php
				$theliminalstairs_author_url = get_the_author_meta( 'user_url' );
				if ( ! empty( $theliminalstairs_author_url ) ) {
					printf(
						'<a href="%s" class="btn btn-outline-secondary btn-sm" rel="noopener noreferrer">%s</a>',
						esc_url( $theliminalstairs_author_url ),
						esc_html__( 'Website', 'theliminalstairs' )
					);
				}

				$theliminalstairs_social_fields = array(
					'facebook_profile' => 'Facebook',
					'twitter_profile'  => 'Twitter',
					'linkedin_profile' => 'LinkedIn',
					'github_profile'   => 'GitHub',
				);

				foreach ( $theliminalstairs_social_fields as $meta_key => $label ) {
					$profile_url = get_the_author_meta( $meta_key );
					if ( ! empty( $profile_url ) ) {
						printf(
							'<a href="%s" class="btn btn-outline-secondary btn-sm" rel="noopener noreferrer">%s</a>',
							esc_url( $profile_url ),
							esc_html( $label )
						);
					}
				}
				?>
			</div>
		</div>
	</div>
</div><!-- .author-info -->
