<?php
/**
 * Template Name: Cars Archive
 */

get_header(); ?>

<div class="container">
    <header class="page-header" style="margin: 40px 0;">
        <h1 class="page-title">Nasze samochody</h1>
    </header>

    <?php echo do_shortcode('[samochody_lista]'); ?>
</div>

<?php get_footer(); ?>