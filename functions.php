<?php

function mouse_theme_assets() {
    wp_enqueue_style('main-css', get_stylesheet_uri());
    wp_enqueue_style('custom-css', get_template_directory_uri() . '/assets/css/style.css');
}

add_action('wp_enqueue_scripts', 'mouse_theme_assets');