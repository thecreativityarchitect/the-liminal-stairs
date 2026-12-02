<?php
/**
 * The Header for our theme.
 *
 * @package The_Liminal_Stairs
 * @since THELIMINALSTAIRS 1.0
 */

?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content= "width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org">

	<?php wp_head(); ?>
</head>

<body class="<?php body_class(); ?>">
	<?php wp_body_open(); ?>
	<div id="page" class="hfeed site d-flex flex-column min-vh-100">
		<a class="skip-link visually-hidden-focusable position-absolute top-0 start-0 p-2 bg-body text-body z-3" href="#content">
			<?php esc_html_e( 'Skip to content', 'theliminalstairs' ); ?>
		</a>
		
<header id="masthead" class="site-header border-bottom bg-body">
	<nav id="site-navigation" class="site-navigation main-navigation navbar navbar-expand-lg" aria-label="<?php esc_attr_e( 'Primary Navigation', 'theliminalstairs' ); ?>">
		<div class="container">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a class="navbar-brand fw-bold" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<?php bloginfo( 'name' ); ?>
				</a>
			<?php endif; ?>

			<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#primaryNavbar" aria-controls="primaryNavbar" aria-expanded="false" aria-label="<?php esc_attr_e( 'Toggle navigation', 'theliminalstairs' ); ?>">
				<span class="navbar-toggler-icon"></span>
			</button>

			<div class="collapse navbar-collapse" id="primaryNavbar">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'navbar-nav ms-auto mb-2 mb-lg-0',
						'fallback_cb'    => false,
						'depth'          => 2,
					)
				);
				?>
			</div>
		</div>
	</nav>
</header><!-- #masthead .site-header -->

		<div id="main" class="flex-grow-1">
