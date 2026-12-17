<?php get_header(); ?>

<main>

    <?php if (have_posts()) : ?>

        <?php while (have_posts()) : the_post(); ?>

            <article <?php post_class(); ?>>

                <h2><?php the_title(); ?></h2>

                <p>Autor: <?php the_author(); ?></p>

                <?php the_content(); ?>

            </article>

        <?php endwhile; ?>

    <?php else : ?>

        <p>No hay entradas.</p>

    <?php endif; ?>

</main>

<?php get_footer(); ?>
