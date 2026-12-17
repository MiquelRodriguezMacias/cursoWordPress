<?php get_header(); ?>

<main>

    <h1>
        Resultados de búsqueda:
        <?php echo esc_html(get_search_query()); ?>
    </h1>

    <?php if (have_posts()) : ?>

        <?php while (have_posts()) : the_post(); ?>

            <?php get_template_part('template-parts/content', 'search'); ?>

        <?php endwhile; ?>
<?php
the_posts_pagination(array(
    'mid_size' => 2,
    'prev_text' => 'Anterior',
    'next_text' => 'Siguiente'
));
?>
    <?php else : ?>

        <?php get_template_part('template-parts/content', 'none'); ?>

    <?php endif; ?>

</main>

<?php get_footer(); ?>
