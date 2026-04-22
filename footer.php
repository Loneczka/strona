</main><!-- #main -->

<footer class="site-footer">
    <div class="container">
        <div class="footer-navigation">
            <?php
            wp_nav_menu( array(
                'theme_location' => 'footer',
                'menu_id'        => 'footer-menu',
                'fallback_cb'    => false,
            ) );
            ?>
        </div>
        <div class="site-info">
            &copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. Wszelkie prawa zastrzeżone.
        </div><!-- .site-info -->
    </div>
</footer><!-- #colophon -->

<?php wp_footer(); ?>
</body>
</html>
