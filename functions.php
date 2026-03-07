<?php
if (!defined('ABSPATH')) {
    exit;
}

function neon_otaku_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);

    register_nav_menus([
        'primary' => __('Primary Menu', 'neon-otaku-pulse'),
        'footer' => __('Footer Menu', 'neon-otaku-pulse'),
    ]);
}
add_action('after_setup_theme', 'neon_otaku_setup');

function neon_otaku_assets() {
    wp_enqueue_style('neon-otaku-style', get_stylesheet_uri(), [], '1.0.0');
    wp_enqueue_script('neon-otaku-slider', get_template_directory_uri() . '/slider.js', [], '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'neon_otaku_assets');
