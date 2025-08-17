<?php
// Theme setup
function aquila_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    register_nav_menus([
        'primary' => __('Primary Menu', 'aquila'),
    ]);
}
add_action('after_setup_theme', 'aquila_theme_setup');

// Enqueue styles
function aquila_enqueue_styles() {
    wp_enqueue_style('aquila-style', get_stylesheet_uri());
}
add_action('wp_enqueue_scripts', 'aquila_enqueue_styles');

// Enqueue custom JS for hamburger menu
function aquila_enqueue_scripts() {
    wp_enqueue_script('aquila-header-js', get_template_directory_uri() . '/assets/header.js', array(), null, true);
}
add_action('wp_enqueue_scripts', 'aquila_enqueue_scripts');
