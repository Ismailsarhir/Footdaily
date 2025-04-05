<?php

class core_tips
{
    protected $slug = "tips";
    protected $tax_slug = "tips-category";

    public function __construct()
    {        
        add_action('init', [$this, 'custom_post_type_tips']);
        add_action('init', [$this,'create_tips_taxonomies']);
        
    }

    function custom_post_type_tips() {
        $labels = array(
            'name'               => 'Tips & Tricks',
            'singular_name'      => 'Tip',
            'menu_name'          => 'Tips & Tricks',
            'name_admin_bar'     => 'Tip',
            'add_new'            => 'Add New',
            'add_new_item'       => 'Add New Tip',
            'new_item'           => 'New Tip',
            'edit_item'          => 'Edit Tip',
            'view_item'          => 'View Tip',
            'all_items'          => 'All Tips & Tricks',
            'search_items'       => 'Search Tips',
            'not_found'          => 'No tips found',
            'not_found_in_trash' => 'No tips found in Trash'
        );

        $args = array(
            'labels'             => $labels,
            'public'             => true,
            'publicly_queryable' => true,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'query_var'          => true,
            'rewrite'            => array('slug' => $this->slug),
            'capability_type'    => 'post',
            'has_archive'        => true,
            'hierarchical'       => false,
            'menu_position'      => 7,
            'supports'           => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'),
            'show_in_rest'       => true,
            'taxonomies'         => array('tips_category', 'post_tag'),
            'menu_icon'          => 'dashicons-lightbulb',
        );

        register_post_type('tips', $args);
    }

    function create_tips_taxonomies() {
        register_taxonomy(
            'tips_category',
            'tips',
            array(
                'label' => __('Tips Categories'),
                'rewrite' => array('slug' => $this->tax_slug),
                'hierarchical' => true, // Like categories
                'show_in_rest' => true, // Enable Gutenberg editor
            )
        );
    }
}
