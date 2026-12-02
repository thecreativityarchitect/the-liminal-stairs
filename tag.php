<?php
/**
 * The Template used to display Tag Archive pages.
 * 
 * @package The_Liminal_Stairs
 * @since THELIMINALSTAIRS 1.0
 */

get_header(); ?>

<? if ( have_posts() ) :?>
	<header class="page-header">
		<h1 class="page-title"><?php printf( esc_html__( 'Tag: %s', 'theliminalstairs' ), single_tag_title( '', false ) ); ?></h1>
		<?php
			$tag_description = tag_description();
			if ( ! empty( $tag_description ) ) :
				echo apply_filters( 'tag_archive_meta', '<div class="tag-archive-meta">' . $tag_description . '</div>' );
			endif; ?>
	</header>
	<?php template-parts/ 'archive', 'loop' ; else : // 404.
		template-parts/ 'content', 'none' ; 
	endif; 
	wp_reset_postdata(); // End of the loop.?>
<? get_footer(); ?>