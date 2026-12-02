<?php
/**
 * WooCommerce Compatibility File
 *
 * @link https://woocommerce.com/
 *
 * @package The_Liminal_Stairs
 */

/**
 * WooCommerce setup function.
 *
 * @link
 * https://docs.woocommerce.com/document/third-party-custom-theme-compatibility/
 * @link
 * https://github.com/woocommerce/woocommerce/wiki/Enabling-product-gallery-
 * features-(zoom,-swipe,-lightbox)
 * @link https://github.com/woocommerce/woocommerce/wiki/Declaring-WooCommerce-support-in-themes
 *
 * @return void
 */
function theliminalstairs_woocommerce_setup() {
	add_theme_support(
		'woocommerce',
		array(
			'thumbnail_image_width' => 300,
			'single_image_width'    => 600,
			'product_grid'          => array(
				'default_rows'    => 3,
				'min_rows'        => 1,
				'default_columns' => 3,
				'min_columns'     => 1,
				'max_columns'     => 6,
			),
		)
	);
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'theliminalstairs_woocommerce_setup' );

/**
 * WooCommerce specific scripts & stylesheets.
 *
 * @return void
 */
function theliminalstairs_woocommerce_scripts() {
	wp_enqueue_style(
		'theliminalstairs-woocommerce-style',
		get_template_directory_uri() . '/woocommerce.css',
		array( 'theliminalstairs-style' ), THELIMINALSTAIRS
	);

	$font_path   = WC()->plugin_url() . '/assets/fonts/';
	$inline_font = '@font-face {
			font-family: "star";
			src: url("' . $font_path . 'star.eot");
			src: url("' . $font_path . 'star.eot?#iefix")
format("embedded-opentype"),
				url("' . $font_path . 'star.woff") format("woff"),
				url("' . $font_path . 'star.ttf") format("truetype"),
				url("' . $font_path . 'star.svg#star") format("svg");
			font-weight: normal;
			font-style: normal;
		}';

	wp_add_inline_style( 'theliminalstairs-woocommerce-style', $inline_font );
}
add_action( 'wp_enqueue_scripts', 'theliminalstairs_woocommerce_scripts' );

/**
 * Disable the default WooCommerce stylesheet.
 *
 * @link https://docs.woocommerce.com/document/disable-the-default-stylesheet/
 */
add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );

/**
 * Add 'woocommerce-active' class to the body tag.
 *
 * @param  array $classes CSS classes applied to the body tag.
 * @return array $classes modified to include 'woocommerce-active' class.
 */
function theliminalstairs_woocommerce_active_body_class( $classes ) {
	$classes[] = 'woocommerce-active';

	return $classes;
}
add_filter( 'body_class', 'theliminalstairs_woocommerce_active_body_class' );

/**
 * Related Products Args.
 *
 * @param array $args related products args.
 * @return array $args related products args.
 */
function theliminalstairs_woocommerce_related_products_args( $args ) {
	$defaults = array(
		'posts_per_page' => 3,
		'columns'        => 3,
	);

	$args = wp_parse_args( $defaults, $args );

	return $args;
}
add_filter( 'woocommerce_output_related_products_args',
'theliminalstairs_woocommerce_related_products_args' );

/**
 * Remove default WooCommerce wrapper.
 */
remove_action( 'woocommerce_before_main_content',
'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content',
'woocommerce_output_content_wrapper_end', 10 );

if ( ! function_exists( 'theliminalstairs_woocommerce_wrapper_before' ) ) {
	/**
	 * Before Content.
	 *
	 * Wraps all WooCommerce content in Bootstrap 6 wrappers matching the theme
markup.
	 *
	 * @return void
	 */
	function theliminalstairs_woocommerce_wrapper_before() {
		?>
		<div class="container py-5">
			<div class="row gy-5">
				<main id="primary" class="site-main col-12 lg:col-8">
		<?php
	}
}
add_action( 'woocommerce_before_main_content',
'theliminalstairs_woocommerce_wrapper_before' );

if ( ! function_exists( 'theliminalstairs_woocommerce_wrapper_after' ) ) {
	/**
	 * After Content.
	 *
	 * Closes the wrapping divs. Note: WooCommerce calls `woocommerce_sidebar`
	 * (`get_sidebar()`) immediately after `woocommerce_after_main_content`,
	 * so `.row` and `.container` are closed via `woocommerce_sidebar` priority
20.
	 *
	 * @return void
	 */
	function theliminalstairs_woocommerce_wrapper_after() {
		?>
				</main><!-- #main -->
		<?php
	}
}
add_action( 'woocommerce_after_main_content',
'theliminalstairs_woocommerce_wrapper_after' );

if ( ! function_exists( 'theliminalstairs_woocommerce_close_grid' ) ) {
	/**
	 * Close the Bootstrap 6 grid container after WooCommerce renders
`get_sidebar()`.
	 *
	 * @return void
	 */
	function theliminalstairs_woocommerce_close_grid() {
		?>
			</div><!-- .row -->
		</div><!-- .container -->
		<?php
	}
}
add_action( 'woocommerce_sidebar', 'theliminalstairs_woocommerce_close_grid', 20
);

/**
 * Sample implementation of the WooCommerce Mini Cart.
 *
 * You can add the WooCommerce Mini Cart to header.php like so:
 *
 * <?php
 * if ( function_exists( 'theliminalstairs_woocommerce_header_cart' ) ) {
 *     theliminalstairs_woocommerce_header_cart();
 * }
 * ?>
 */

if ( ! function_exists( 'theliminalstairs_woocommerce_cart_link_fragment' ) ) {
	/**
	 * Cart Fragments.
	 *
	 * Ensure cart contents update when products are added to the cart via AJAX.
	 *
	 * @param array $fragments Fragments to refresh via AJAX.
	 * @return array Fragments to refresh via AJAX.
	 */
	function theliminalstairs_woocommerce_cart_link_fragment( $fragments ) {
		ob_start();
		theliminalstairs_woocommerce_cart_link();
		$fragments['a.cart-contents'] = ob_get_clean();

		return $fragments;
	}
}
add_filter( 'woocommerce_add_to_cart_fragments',
'theliminalstairs_woocommerce_cart_link_fragment' );

if ( ! function_exists( 'theliminalstairs_woocommerce_cart_link' ) ) {
	/**
	 * Cart Link.
	 *
	 * Displayed a link to the cart including the number of items present and
the cart total.
	 *
	 * @return void
	 */
	function theliminalstairs_woocommerce_cart_link() {
		?>
		<a class="cart-contents nav-link d-inline-flex align-items-center gap-2"
href="<?php echo esc_url( wc_get_cart_url() ); ?>" title="<?php esc_attr_e(
'View your shopping cart', 'theliminalstairs' ); ?>">
			<?php
			$item_count_text = sprintf(
				/* translators: number of items in the mini cart. */
				_n( '%d item', '%d items',
WC()->cart->get_cart_contents_count(), 'theliminalstairs' ),
				WC()->cart->get_cart_contents_count()
			);
			?>
			<span class="amount fw-semibold"><?php echo wp_kses_data(
WC()->cart->get_cart_subtotal() ); ?></span>
			<span class="count badge text-bg-secondary rounded-pill"><?php echo
esc_html( $item_count_text ); ?></span>
		</a>
		<?php
	}
}

if ( ! function_exists( 'theliminalstairs_woocommerce_header_cart' ) ) {
	/**
	 * Display Header Cart.
	 *
	 * @return void
	 */
	function theliminalstairs_woocommerce_header_cart() {
		if ( is_cart() ) {
			$class = 'current-menu-item nav-item';
		} else {
			$class = 'nav-item';
		}
		?>
		<ul id="site-header-cart" class="site-header-cart navbar-nav">
			<li class="<?php echo esc_attr( $class ); ?>">
				<?php theliminalstairs_woocommerce_cart_link(); ?>
			</li>
			<li class="position-relative">
				<?php
				$instance = array(
					'title' => '',
				);

				the_widget(
					'WC_Widget_Cart',
					$instance,
					array(
						'before_widget' => '<div class="widget woocommerce
widget_shopping_cart card shadow-sm position-absolute end-0 mt-2 z-3"
style="min-width: 18rem;"><div class="card-body">',
						'after_widget'  => '</div></div>',
					)
				);
				?>
			</li>
		</ul>
		<?php
	}
}
