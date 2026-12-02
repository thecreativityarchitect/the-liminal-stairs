<?php
/**
 * Functions which enhance the theme by hooking into WordPress
 *
 * @package The_Liminal_Stairs
 */

/**
 * Get theme asset URL.
 *
 * @param string $path Relative path inside /assets/.
 * @return string
 */
function theliminalstairs_asset( $path ) {
	return get_template_directory_uri() . '/assets/' . ltrim( $path, '/' );
}

/**
 * Display ACF flexible content sections if ACF is active.
 *
 * @param string $field_name Flexible content field name.
 */
function theliminalstairs_flexible_content( $field_name = 'flexible_content' ) {
	if ( function_exists( 'have_rows' ) && have_rows( $field_name ) ) {
		while ( have_rows( $field_name ) ) {
			the_row();
			get_template_part( 'template-parts/flexible/' . get_row_layout() );
		}
	}
}

/**
 * Output an inline SVG from bootstrap-icons.
 *
 * @param string $name  Icon filename without .svg extension.
 * @param string $class Optional wrapper CSS classes.
 */
function theliminalstairs_icon( $name, $class = '' ) {
	$icon_path = get_template_directory() . '/node_modules/bootstrap-icons/icons/' . sanitize_file_name( $name ) . '.svg';
	if ( file_exists( $icon_path ) ) {
		echo '<span class="icon ' . esc_attr( $class ) . '">';
		include $icon_path; // phpcs:ignore WordPressVIPMinimum.Files.IncludingFile.UsingVariable
		echo '</span>';
	}
}

/**
 * Adds custom classes to the array of body classes.
 *
 * @param array $classes Classes for the body element.
 * @return array
 */
function theliminalstairs_body_classes( $classes ) {
	if ( is_multi_author() ) {
		$classes[] = 'group-blog';
	}

	if ( ! is_singular() ) {
		$classes[] = 'hfeed';
	}

	if ( ! is_active_sidebar( 'sidebar-1' ) ) {
		$classes[] = 'no-sidebar';
	}

	return $classes;
}
add_filter( 'body_class', 'theliminalstairs_body_classes' );

/**
 * Add a pingback URL auto-discovery header for single posts, pages, or attachments.
 */
function theliminalstairs_pingback_header() {
	if ( is_singular() && pings_open() ) {
		printf( '<link rel="pingback" href="%s">', esc_url( get_bloginfo( 'pingback_url' ) ) );
	}
}
add_action( 'wp_head', 'theliminalstairs_pingback_header' );

/**
 * Jump directly to #main when navigating next/previous image attachments.
 *
 * @param string $url Attachment page URL.
 * @param int    $id  Attachment post ID.
 * @return string
 */
function theliminalstairs_enhanced_image_navigation( $url, $id ) {
	if ( ! is_attachment() && ! wp_attachment_is_image( $id ) ) {
		return $url;
	}

	$image = get_post( $id );
	if ( ! empty( $image->post_parent ) && $image->post_parent !== $id ) {
		$url .= '#main';
	}

	return $url;
}
add_filter( 'attachment_link', 'theliminalstairs_enhanced_image_navigation', 10, 2 );
