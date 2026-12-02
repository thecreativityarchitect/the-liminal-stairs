<?php
/**
 * Template part for displaying posts
 *
 * @link https://wordpress.org
 *
 * @package The_Liminal_Stairs
 * @since THELIMINALSTAIRS 1.0
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'card' ); ?>>
    <div class="card-body">
        <?php theliminalstairs_post_thumbnail(); ?>
        <header class="entry-header mb-3">
            <?php the_title( '<h2 class="entry-title h4 card-title"><a class="text-decoration-none text-reset" href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' ); ?>
            <?php if ( 'post' === get_post_type() ) : ?> 
                <div class="entry-meta d-flex flex-wrap align-items-center gap-2 mt-2"> 
                    <?php
                    theliminalstairs_posted_on();
                    theliminalstairs_posted_by(); ?>
                </div><!-- .entry-meta -->
            <?php endif; ?>
            </header><!-- .entry-header -->
            <?php if ( is_search() ) : // Only display Excerpts for Search. ?>
                <div class="entry-summary card-text text-body-secondary">
                    <?php the_excerpt(); ?>
                </div><!-- .entry-summary -->
            <?php else : ?>
                <div class="entry-content card-text">
                    <?php the_content( 
                        sprintf( wp_kses(
                        __( 'Continue reading<span class="visually-hidden"> "%s"</span>', 'theliminalstairs' ), array( 
                            'span' => array( 
                                'class' => array(),),
                        ) ), wp_kses_post( get_the_title() )
                        ) ); wp_link_pages( array( 'before' => '<div class="page-links mt-3 pt-3 border-top">' . esc_html__( 'Pages:', 'theliminalstairs' ), 'after' => '</div>' ) );

                </div><!-- .entry-content -->
            <?php endif; ?>
            <?php if ( 'post' === get_post_type() || get_edit_post_link() ) : ?>
            <footer class="entry-footer entry-meta mt-4 pt-3 border-top">
                <?php theliminalstairs_entry_footer(); ?>
            </footer><!-- .entry-footer -->
        <?php endif; ?>
    </div><!-- .card-body -->
</article><!-- #post-<?php the_ID(); ?> -->
