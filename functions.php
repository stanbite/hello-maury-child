<?php
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'wp_enqueue_scripts', function () {

    // 1. Load parent Hello Elementor styles first
    wp_enqueue_style(
        'hello-elementor-theme-style',
        get_template_directory_uri() . '/style.css'
    );

    // 2. Google Fonts — Montserrat + Inter + DM Sans + DM Mono
    wp_enqueue_style(
        'mcmo-fonts',
        'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Inter:wght@400;500;600&family=DM+Sans:ital,wght@0,400;0,500;1,400&family=DM+Mono:wght@400;500&display=swap',
        [],
        null
    );

    // 3. Brand CSS (design tokens + button styles + utilities)
    wp_enqueue_style(
        'mcmo-brand',
        get_stylesheet_directory_uri() . '/assets/brand.css',
        [ 'hello-elementor-theme-style', 'mcmo-fonts' ],
        '1.0.0'
    );

}, 20 );
