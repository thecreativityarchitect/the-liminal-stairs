<?php
/**
 * The template for displaying the footer.
 *
 * @package The_Liminal_Stairs
 * @since THELIMINALSTAIRS 1.0
 */

?>
</div> <!--main id="main" class="flex-grow-1" -->

<footer id="colophon" class="site-footer border-top py-4 mt-auto bg-body-tertiary">
	<div class="container">
		<div class="d-flex flex-col align-items-center gap-2 text-body-secondary small">
			<div class="automattic-credit">
				<?php
				$theliminalstairs_words = array( 
					'Production',
					'Joint',
					'Medley', 
					'Experiment',
					'Invention',
					'Creation',
					'Thingamajig',
					'Opus', 
					'Brainchild',
					'Contraption' );
				$theliminalstairs_random_word = $theliminalstairs_words[
					array_rand( 
						$theliminalstairs_words ) ];
					printf(
						esc_html__( 'An %1$s %2$s', 'theliminalstairs' ),
						'<a class="link-secondary link-underline-opacity-0link-underline-opacity-100-hover" href="https://automattic.com"
						id="automattic-credit-logo">Automattic</a>', esc_html( $theliminalstairs_random_word ) ); ?>
					</div><!-- .automattic-credit -->
					<div class="site-info">
						<?php do_action( 'theliminalstairs_credits' ); ?>
						<a class="link-secondary link-underline-opacity-0 link-underline-opacity-100-hover" href="<?php echo esc_url( __(
							'https://wordpress.org', 'theliminalstairs' ) ); ?>" title="<?php esc_attr_e( 'A Semantic Personal Publishing Platform', 'theliminalstairs' ); ?>" rel="generator">
							<?php printf( esc_html__( 'Proudly powered by %s', 'theliminalstairs' ), 'WordPress' );
						?>
					</a>
				</div><!-- .site-info -->

			</div>
		</div><!-- .container -->
	</footer><!-- #colophon .site-footer -->
</div><!-- #page .hfeed .site -->

<?php wp_footer(); ?>

</body>
</html>
