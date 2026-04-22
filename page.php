<?php
/**
 * Page Template
 */

get_header();

while ( have_posts() ) :
    the_post();
    ?>
    <div class="container" style="margin-top: 40px; margin-bottom: 40px;">
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <header class="entry-header" style="margin-bottom: 30px; text-align: center;">
                <?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
            </header>

            <div class="entry-content">
                <?php the_content(); ?>
            </div>
        </article>
    </div>
    <?php
endwhile;

get_footer();
