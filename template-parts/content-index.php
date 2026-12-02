<?php
/**
 * Template part for displaying single posts
 *
 * @package The_Liminal_Stairs
 * @since THELIMINALSTAIRS 1.0
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
    <header class="entry-header mb-4 pb-3 border-bottom">
        <?php the_title( '<h1 class="entry-title display-5 fw-bold">', '</h1>' ); ?>
        <div class="entry-meta d-flex flex-wrap align-items-center gap-2 mt-2">
            <?php
            theliminalstairs_posted_on();
            theliminalstairs_posted_by(); 
            ?>
        </div><!-- .entry-meta -->
    </header><!-- .entry-header -->
    <?php theliminalstairs_post_thumbnail(); ?>
    <div id="<?php the_ID(); ?>" class="entry-content">
        <?php the_content();
        wp_link_pages( 
            array(
                'before' => '<div class="page-links mt-4 pt-3 border-top">' . esc_html__( 'Pages:', 'theliminalstairs' ),
                'after'  => '</div>', ) 
        ); ?>
    </div><!-- .entry-content -->
    <footer class="entry-footer entry-meta mt-4 pt-3 border-top">
        <?php theliminalstairs_entry_footer(); ?>
    </footer><!-- .entry-footer -->
</article><!-- #post -->

