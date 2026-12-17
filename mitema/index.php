<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php bloginfo('name'); ?></title>
</head>
<body>

    <h1><?php bloginfo('name'); ?></h1>

    <?php if (have_posts()) : ?>

        <?php while (have_posts()) : the_post(); ?>

            <h2><?php the_title(); ?></h2>

            <?php the_content(); ?>

        <?php endwhile; ?>

    <?php else : ?>

        <p>No hay entradas.</p>

    <?php endif; ?>

</body>
</html>
