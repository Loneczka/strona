<?php
/**
 * Single Post Template for Blog
 */

get_header();

while ( have_posts() ) :
    the_post();
    ?>
    <div class="container" style="margin-top: 40px; margin-bottom: 40px; max-width: 800px;">
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <header class="entry-header" style="margin-bottom: 20px;">
                <?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
                <div class="entry-meta" style="color: #666; font-size: 14px; margin-bottom: 20px;">
                    Opublikowano: <?php echo get_the_date(); ?> przez <?php the_author(); ?>
                </div>
                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="post-thumbnail" style="margin-bottom: 20px;">
                        <?php the_post_thumbnail( 'large', array( 'style' => 'width:100%; height:auto; border-radius:8px;' ) ); ?>
                    </div>
                <?php endif; ?>
            </header>

            <div class="entry-content" style="line-height: 1.6; font-size: 16px;">
                <?php the_content(); ?>
            </div>
        </article>
    </div>
    <?php
endwhile;

get_footer();
