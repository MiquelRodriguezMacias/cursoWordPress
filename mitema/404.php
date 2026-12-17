<?php get_header(); ?>

<main>

    <h1>Página no encontrada</h1>

    <p>La página que estás buscando no existe.</p>

    <p>Utiliza el buscador para encontrar contenido.</p>

    <?php get_search_form(); ?>

    <a href="<?php echo esc_url(home_url('/')); ?>">
        Volver al inicio
    </a>

</main>

<?php get_footer(); ?>
