<?php
/**
 * Blog Index Template
 */

get_header(); ?>

<div class="container" style="margin-top: 40px; margin-bottom: 40px;">
    <header class="page-header" style="margin-bottom: 30px; text-align: center;">
        <h1 class="page-title">Aktualności i Blog</h1>
    </header>

    <div class="blog-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 30px;">
        <?php if ( have_posts() ) : ?>
            <?php while ( have_posts() ) : the_post(); ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class('blog-card'); ?> style="background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                    <?php if ( has_post_thumbnail() ) : ?>
                        <a href="<?php the_permalink(); ?>">
                            <?php the_post_thumbnail( 'medium', array( 'style' => 'width:100%; height:200px; object-fit:cover; display:block;' ) ); ?>
                        </a>
                    <?php endif; ?>
                    <div style="padding: 20px;">
                        <h2 style="margin-top:0; font-size:20px;"><a href="<?php the_permalink(); ?>" style="text-decoration:none; color:#222;"><?php the_title(); ?></a></h2>
                        <div style="color:#666; font-size:12px; margin-bottom:15px;"><?php echo get_the_date(); ?></div>
                        <div style="font-size:14px; color:#555;">
                            <?php the_excerpt(); ?>
                        </div>
                        <a href="<?php the_permalink(); ?>" class="btn" style="margin-top:10px; display:inline-block;">Czytaj więcej</a>
                    </div>
                </article>
            <?php endwhile; ?>
        <?php else : ?>
            <p>Brak wpisów do wyświetlenia.</p>
        <?php endif; ?>
    </div>

    <div class="pagination" style="margin-top: 40px; text-align: center;">
        <?php
        the_posts_pagination( array(
            'prev_text' => 'Poprzednia',
            'next_text' => 'Następna',
        ) );
        ?>
    </div>
</div>

<?php get_footer(); ?>