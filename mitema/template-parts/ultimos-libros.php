<?php

$libros = new WP_Query(array(
    'post_type' => 'libro',
    'posts_per_page' => 3
));

?>

<?php if ($libros->have_posts()) : ?>

    <section class="widget">

        <h2>Últimos libros</h2>

        <ul>

            <?php while ($libros->have_posts()) : $libros->the_post(); ?>

                <li>
                    <a href="<?php the_permalink(); ?>">
                        <?php the_title(); ?>
                    </a>
                </li>

            <?php endwhile; ?>

        </ul>

    </section>

<?php endif; ?>

<?php wp_reset_postdata(); ?>
