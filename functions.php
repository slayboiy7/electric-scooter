<?php

// Подключение стилей и скриптов
function easyride_assets() {

    // Твой CSS
    wp_enqueue_style(
        'easyride-main-style',
        get_template_directory_uri() . '/assets/css/styles.css'
    );

    // Bootstrap CSS
    wp_enqueue_style(
        'bootstrap',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css'
    );

    // Шрифт Inter
    wp_enqueue_style(
        'inter-font',
        'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap'
    );

    // Твой JS
    wp_enqueue_script(
        'easyride-main-js',
        get_template_directory_uri() . '/assets/js/main.js',
        [],
        null,
        true
    );

    // Bootstrap JS
    wp_enqueue_script(
        'bootstrap-js',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js',
        [],
        null,
        true
    );
}
add_action('wp_enqueue_scripts', 'easyride_assets');


function easyride_theme_setup() {
    register_nav_menus([
        'header_main' => 'Меню в шапке',
    ]);
}
add_action('after_setup_theme', 'easyride_theme_setup');

add_filter('nav_menu_link_attributes', 'add_menu_link_class', 10, 3);
function add_menu_link_class($atts, $item, $args) {
    if (isset($args->link_class)) {
        $atts['class'] = $args->link_class;
    }
    return $atts;
}





