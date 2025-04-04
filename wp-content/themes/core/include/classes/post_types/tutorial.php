<?php

class core_tutorial
{

    protected $post_slug = "tutorials";
    protected $tax_slug = "tutorial-category";

    public function __construct()
    {   
        add_action('init', [$this,'create_tutorials_post_type']);
        add_action('init', [$this,'create_tutorial_taxonomies']);
    }

    function create_tutorials_post_type() {
        register_post_type('tutorial',
            array(
                'labels' => array(
                    'name' => __('Tutorials'),
                    'singular_name' => __('Tutorial')
                ),
                'public' => true,
                'has_archive' => true,
                'rewrite' => array('slug' =>  $this->post_slug),
                'supports' => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'),
                'show_in_rest' => true,
                'taxonomies' => array( 'tutorial_category', 'post_tag'),
                'menu_icon' => 'dashicons-welcome-learn-more',

            )
        );
    }

    function create_tutorial_taxonomies() {
        register_taxonomy(
            'tutorial_category', // Taxonomy slug
            'tutorial', // Post type
            array(
                'label' => __('Tutorial Categories'),
                'rewrite' => array('slug' => $this->tax_slug),
                'hierarchical' => true, // Like categories
                'show_in_rest' => true, // Enable Gutenberg editor
            )
        );
    }

}
