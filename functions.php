<?php
if (!defined('ABSPATH')) {
    exit;
}

function akira_pulse_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);

    register_nav_menus([
        'primary' => __('Primary Menu', 'akira-pulse'),
        'footer_explore' => __('Footer Explore Menu', 'akira-pulse'),
        'footer_community' => __('Footer Community Menu', 'akira-pulse'),
        'footer_about' => __('Footer About Menu', 'akira-pulse'),
    ]);
}
add_action('after_setup_theme', 'akira_pulse_setup');

function akira_pulse_assets() {
    wp_enqueue_style(
        'akira-pulse-fonts',
        'https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Black+Han+Sans&family=Rajdhani:wght@400;500;600;700&family=Orbitron:wght@700;900&display=swap',
        [],
        null
    );

    $theme = wp_get_theme();
    $version = $theme ? $theme->get('Version') : '2.0.1';

    wp_enqueue_style('akira-pulse-style', get_stylesheet_uri(), ['akira-pulse-fonts'], $version);
    wp_enqueue_script('akira-pulse-theme', get_template_directory_uri() . '/slider.js', [], $version, true);
}
add_action('wp_enqueue_scripts', 'akira_pulse_assets');
