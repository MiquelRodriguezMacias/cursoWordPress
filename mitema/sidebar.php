<aside class="barra-lateral">

    <?php if (is_active_sidebar('sidebar-1')) : ?>

        <?php dynamic_sidebar('sidebar-1'); ?>

    <?php endif; ?>

    <?php get_template_part('template-parts/ultimos-libros'); ?>

</aside>
