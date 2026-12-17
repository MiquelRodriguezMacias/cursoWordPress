<article <?php post_class(); ?>>

    <?php if (has_post_thumbnail()) : ?>

        <a href="<?php the_permalink(); ?>">
            <?php the_post_thumbnail('large'); ?>
        </a>

    <?php endif; ?>
<?php if (is_sticky()) : ?>

    <p class="destacada">Destacada</p>

<?php endif; ?>
    <h2>
        <a href="<?php the_permalink(); ?>">
            <?php the_title(); ?>
        </a>
    </h2>

    <p>
        Fecha: <?php echo esc_html(get_the_date()); ?>
        |
        Autor: <?php the_author(); ?>
    </p>

    <p>
        Categorías: <?php the_category(', '); ?>
    </p>

    <?php the_excerpt(); ?>

    <a href="<?php the_permalink(); ?>">
        Leer más
    </a>

</article>
