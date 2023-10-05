<?php 

function register_my_custom_block() {
    register_block_type( 'my-blocks/register-link', array(
        'editor_script' => 'my-custom-block',
        'render_callback' => 'my_custom_block_render',
    ) );
}
add_action( 'init', 'register_my_custom_block' );


function my_custom_block_scripts() {
    wp_enqueue_script(
        'register-link-block',
        plugin_dir_url( __FILE__ ) . 'js/custom-block.js',
        array( 'wp-blocks', 'wp-element' ),
        filemtime( plugin_dir_path( __FILE__ ) . 'js/custom-block.js' )
    );
}
add_action( 'enqueue_block_editor_assets', 'my_custom_block_scripts' );

function my_custom_block_styles() {
    wp_enqueue_style(
        'register-link-block',
        plugin_dir_url( __FILE__ ) . 'css/custom-block.css',
        array( 'wp-editor' ),
        filemtime( plugin_dir_path( __FILE__ ) . 'css/custom-block.css' )
    );
}
add_action( 'enqueue_block_assets', 'my_custom_block_styles' );


function my_custom_block_render( $attributes ) {
    // return HTML markup for the block
}

function my_custom_block_edit( $attributes ) {
    // return HTML markup for the block editor
}

