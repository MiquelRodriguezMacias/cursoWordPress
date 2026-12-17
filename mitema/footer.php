<?php get_sidebar(); ?>

<footer class="pie">

    <nav class="menu-pie">

        <?php
        wp_nav_menu(array(
            'theme_location' => 'pie',
            'container' => false,
            'depth' => 1,
            'fallback_cb' => false
        ));
        ?>

    </nav>

    <p>
        &copy; <?php echo date('Y'); ?>
        <?php bloginfo('name'); ?>
    </p>

</footer>

</div>

<?php wp_footer(); ?>

</body>
</html>
