<?php
/**
 * The main template file
 */

get_header();

if ( have_posts() ) :

    while ( have_posts() ) :
        the_post();
        ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <header class="entry-header">
                <?php
                if ( is_singular() ) :
                    the_title( '<h1 class="entry-title">', '</h1>' );
                else :
                    the_title( '<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' );
                endif;
                ?>
            </header>

            <div class="entry-content">
                <?php
                if ( is_singular() ) {
                    the_content();
                } else {
                    the_excerpt();
                }
                ?>
            </div>
        </article>
        <?php
    endwhile;

    the_posts_navigation();

else :
    echo '<p>Brak postów do wyświetlenia.</p>';
endif;

get_footer();
