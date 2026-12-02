<?php
/**
 * The Liminal Stairs functions and definitions
 *
 * @link https://wordpress.org
 *
 * @package The_Liminal_Stairs
 */

if ( ! defined( 'THELIMINALSTAIRS' ) ) {
	define( 'THELIMINALSTAIRS', '1.0.0' );
}

require_once __DIR__ . '/inc/template-functions.php';
require_once __DIR__ . '/inc/template-tags.php';

/**
 * Sets up theme defaults and registers support for various WordPress features.
 */
function theliminalstairs_setup() {
	load_theme_textdomain( 'theliminalstairs', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );

	register_nav_menus(
		array(
			'primary' => esc_html__( 'Primary Menu', 'theliminalstairs' ),
			'footer'  => esc_html__( 'Footer Menu', 'theliminalstairs' ),
		)
	);

	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	add_theme_support(
		'custom-background',
		apply_filters(
			'theliminalstairs_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	add_theme_support( 'customize-selective-refresh-widgets' );

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);

	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor.css' );
}
add_action( 'after_setup_theme', 'theliminalstairs_setup' );

/**
 * Set the content width in pixels, aligned to Bootstrap 6's `lg:col-8` column.
 */
function theliminalstairs_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'theliminalstairs_content_width', 856 );
}
add_action( 'after_setup_theme', 'theliminalstairs_content_width', 0 );

/**
 * Register widget area with Bootstrap 6 card wrappers.
 */
function theliminalstairs_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'theliminalstairs' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'theliminalstairs' ),
			'before_widget' => '<section id="%1$s" class="widget card %2$s"><div class="card-body">',
			'after_widget'  => '</div></section>',
			'before_title'  => '<h2 class="widget-title h5 card-title mb-3">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'theliminalstairs_widgets_init' );

function theliminalstairs_scripts() {
	$asset_path = get_template_directory() . '/assets/js/dist/main.bundle.asset.php';
	$asset_file = file_exists( $asset_path )
		? include $asset_path
		: array(
			'dependencies' => array(),
			'version'      => THELIMINALSTAIRS,
		);

	wp_enqueue_style(
		'theliminalstairs-style',
		get_stylesheet_uri(),
		array(),
		filemtime( get_stylesheet_directory() . '/style.css' )
	);

	wp_enqueue_script(
		'theliminalstairs-main',
		get_template_directory_uri() . '/assets/js/dist/main.bundle.js',
		$asset_file['dependencies'],
		$asset_file['version'],
		true
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'theliminalstairs_scripts' );


/**
 * Add Bootstrap `.nav-item` and `.dropdown` classes to primary menu <li> elements.
 */
function theliminalstairs_nav_menu_css_class( $classes, $item, $args ) {
	if ( isset( $args->theme_location ) && 'primary' === $args->theme_location ) {
		$classes[] = 'nav-item';

		if ( in_array( 'menu-item-has-children', $classes, true ) ) {
			$classes[] = 'dropdown';
		}
	}
	return $classes;
}
add_filter( 'nav_menu_css_class', 'theliminalstairs_nav_menu_css_class', 10, 3 );

/**
 * Add Bootstrap `.nav-link`, `.active`, and dropdown attributes to primary menu <a> elements.
 */
function theliminalstairs_nav_menu_link_attributes( $atts, $item, $args ) {
	if ( isset( $args->theme_location ) && 'primary' === $args->theme_location ) {
		$existing_class = isset( $atts['class'] ) ? $atts['class'] . ' ' : '';
		$active_class   = in_array( 'current-menu-item', $item->classes, true ) ? ' active' : '';
		$is_dropdown    = in_array( 'menu-item-has-children', $item->classes, true );

		$atts['class'] = trim( $existing_class . 'nav-link' . $active_class . ( $is_dropdown ? ' dropdown-toggle' : '' ) );

		if ( $active_class ) {
			$atts['aria-current'] = 'page';
		}

		if ( $is_dropdown ) {
			$atts['data-bs-toggle'] = 'dropdown';
			$atts['aria-expanded']  = 'false';
			$atts['role']           = 'button';
		}
	}
	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'theliminalstairs_nav_menu_link_attributes', 10, 3 );

/**
 * Add Bootstrap `.dropdown-menu` class to submenu <ul> elements.
 */
function theliminalstairs_nav_menu_submenu_css_class( $classes, $args ) {
	if ( isset( $args->theme_location ) && 'primary' === $args->theme_location ) {
		$classes[] = 'dropdown-menu';
	}
	return $classes;
}
add_filter( 'nav_menu_submenu_css_class', 'theliminalstairs_nav_menu_submenu_css_class', 10, 2 );

/**
 * Render all WordPress search forms as Bootstrap 6 input groups.
 */
function theliminalstairs_search_form() {
	$unique_id = wp_unique_id( 'search-form-' );

	return sprintf(
		'<form role="search" method="get" class="search-form" action="%1$s">
		<label class="visually-hidden" for="%2$s">%3$s</label>
		<div class="input-group">
		<input type="search" id="%2$s" class="search-field form-control" placeholder="%4$s" value="%5$s" name="s">
		<button type="submit" class="search-submit btn btn-primary">%6$s</button>
		</div>
		</form>',
		esc_url( home_url( '/' ) ),
		esc_attr( $unique_id ),
		esc_html_x( 'Search for:', 'label', 'theliminalstairs' ),
		esc_attr_x( 'Search &hellip;', 'placeholder', 'theliminalstairs' ),
		get_search_query(),
		esc_html_x( 'Search', 'submit button', 'theliminalstairs' )
	);
}
add_filter( 'get_search_form', 'theliminalstairs_search_form' );

/**
 * Style posts, post, and comments navigation wrappers with Bootstrap 6 flex utilities.
 */
function theliminalstairs_navigation_markup_template() {
	return '
	<nav class="navigation %1$s" aria-label="%4$s">
	<h2 class="visually-hidden">%2$s</h2>
	<div class="nav-links d-flex flex-wrap justify-content-between gap-2">%3$s</div>
	</nav>';
}
add_filter( 'navigation_markup_template', 'theliminalstairs_navigation_markup_template', 10, 2 );

/**
 * Add Bootstrap button classes to archive and comment pagination links.
 */
function theliminalstairs_nav_link_attributes() {
	return 'class="btn btn-outline-secondary"';
}
add_filter( 'next_posts_link_attributes', 'theliminalstairs_nav_link_attributes' );
add_filter( 'previous_posts_link_attributes', 'theliminalstairs_nav_link_attributes' );
add_filter( 'next_comments_link_attributes', 'theliminalstairs_nav_link_attributes' );
add_filter( 'previous_comments_link_attributes', 'theliminalstairs_nav_link_attributes' );

/**
 * Style default WordPress comment form inputs for Bootstrap 6.
 */
function theliminalstairs_comment_form_fields( $fields ) {
	$commenter = wp_get_current_commenter();
	$req       = get_option( 'require_name_email' );
	$html_req  = $req ? ' required' : '';

	$fields['author'] = sprintf(
		'<div class="mb-3"><label for="author" class="form-label">%s%s</label>
		<input id="author" name="author" type="text" class="form-control" value="%s" size="30" maxlength="245" autocomplete="name"%s>
		</div>',
		esc_html__( 'Name', 'theliminalstairs' ),
		$req ? ' <span class="text-danger">*</span>' : '',
		esc_attr( $commenter['comment_author'] ),
		$html_req
	);

	$fields['email'] = sprintf(
		'<div class="mb-3"><label for="email" class="form-label">%s%s</label>
		<input id="email" name="email" type="email" class="form-control" value="%s" size="30" maxlength="100" aria-describedby="email-notes" autocomplete="email"%s></div>',
		esc_html__( 'Email', 'theliminalstairs' ),
		$req ? ' <span class="text-danger">*</span>' : '',
		esc_attr( $commenter['comment_author_email'] ),
		$html_req
	);

	$fields['url'] = sprintf(
		'<div class="mb-3"><label for="url" class="form-label">%s</label>
		<input id="url" name="url" type="url" class="form-control" value="%s" size="30" maxlength="200" autocomplete="url"></div>',
		esc_html__( 'Website', 'theliminalstairs' ),
		esc_attr( $commenter['comment_author_url'] )
	);

	if ( isset( $fields['cookies'] ) ) {
		$consent           = empty( $commenter['comment_author_email'] ) ? '' : ' checked';
		$fields['cookies'] = sprintf(
			'<div class="form-check mb-3"><input id="wp-comment-cookies-consent" name="wp-comment-cookies-consent" type="checkbox" class="form-check-input" value="yes"%s>
			<label for="wp-comment-cookies-consent" class="form-check-label">%s</label></div>',
			$consent,
			esc_html__( 'Save my name, email, and website in this browser for the next time I comment.', 'theliminalstairs' )
		);
	}

	return $fields;
}
add_filter( 'comment_form_default_fields', 'theliminalstairs_comment_form_fields' );

/**
 * Load WooCommerce compatibility file.
 */
if ( class_exists( 'WooCommerce' ) ) {
	require get_template_directory() . '/inc/woocommerce.php';
}
