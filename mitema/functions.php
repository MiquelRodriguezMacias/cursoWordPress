<?php

function mitema_setup() {

    add_theme_support('title-tag');

    add_theme_support('post-thumbnails');

    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script'
    ));

    add_theme_support('custom-logo');
}

add_action('after_setup_theme', 'mitema_setup');


function mitema_scripts() {

    wp_enqueue_style(
        'mitema-style',
        get_stylesheet_uri(),
        array(),
        '1.0'
    );

    wp_enqueue_script(
        'mitema-main',
        get_template_directory_uri() . '/js/main.js',
        array(),
        '1.0',
        true
    );
}

add_action('wp_enqueue_scripts', 'mitema_scripts');
