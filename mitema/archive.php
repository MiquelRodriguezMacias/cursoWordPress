<?php get_header(); ?>

<main>

    <?php the_archive_title('<h1>', '</h1>'); ?>

    <?php the_archive_description(); ?>

    <?php if (have_posts()) : ?>

        <?php while (have_posts()) : the_post(); ?>

            <?php get_template_part('template-parts/content'); ?>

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
