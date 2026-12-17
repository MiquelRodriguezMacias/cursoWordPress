<article <?php post_class(); ?>>

    <h1><?php the_title(); ?></h1>

    <p>
        Fecha: <?php echo esc_html(get_the_date()); ?>
        |
        Autor: <?php the_author(); ?>
    </p>

    <p>Categorías: <?php the_category(', '); ?></p>

    <?php if (has_post_thumbnail()) : ?>

        <?php the_post_thumbnail('large'); ?>

    <?php endif; ?>

    <?php the_content(); ?>

    <?php wp_link_pages(); ?>

</article>
