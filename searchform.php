<?php
/**
 * The template for displaying search forms in The Liminal Stairs
 *
 * @package The_Liminal_Stairs
 * @since THELIMINALSTAIRS 1.0
 */

$theliminalstairs_unique_id = wp_unique_id( 'search-form-' );
?>
<form method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>" role="search">
	<label for="<?php echo esc_attr( $theliminalstairs_unique_id ); ?>" class="visually-hidden">
		<?php esc_html_e( 'Search for:', 'theliminalstairs' ); ?>
	</label>
	<div class="input-group">
		<input
			type="search"
			class="search-field form-control"
			name="s"
			id="<?php echo esc_attr( $theliminalstairs_unique_id ); ?>"
			value="<?php echo get_search_query(); ?>"
			placeholder="<?php esc_attr_e( 'Search &hellip;', 'theliminalstairs' ); ?>"
		>
		<button type="submit" class="search-submit btn btn-primary">
			<?php esc_html_e( 'Search', 'theliminalstairs' ); ?>
		</button>
	</div>
</form>
