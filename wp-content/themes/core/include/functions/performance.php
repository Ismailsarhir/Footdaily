<?php

add_action( 'wp_enqueue_scripts', function() {
    // Gutenberg core CSS
    wp_dequeue_style( 'wp-block-library' );
    wp_dequeue_style( 'wp-block-library-theme' );

    // WooCommerce block CSS
    wp_dequeue_style( 'wc-blocks-style' );

    // Classic theme styles (inline CSS)
    wp_dequeue_style( 'classic-theme-styles' );


}, 100 );

// Global styles (inline CSS)
remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );
remove_action( 'wp_footer', 'wp_enqueue_global_styles', 1 );