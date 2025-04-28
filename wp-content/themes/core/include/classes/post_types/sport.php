<?php

class core_sport
{
    protected $slug = "sport";
    protected $tax_slug = "sport-category"; // Taxonomy slug for sport

    public function __construct()
    {        
        add_action('init', [$this, 'custom_post_type_sport']);
        add_action('init', [$this, 'create_sport_taxonomies']);
    }

    function custom_post_type_sport() {
        $labels = array(
            'name'               => 'sport',
            'singular_name'      => 'sport',
            'menu_name'          => 'sport',
            'name_admin_bar'     => 'sport',
            'add_new'            => 'Add New',
            'add_new_item'       => 'Add New sport',
            'new_item'           => 'New sport',
            'edit_item'          => 'Edit sport',
            'view_item'          => 'View sport',
            'all_items'          => 'All sports',
            'search_items'       => 'Search sport',
            'not_found'          => 'No sport found',
            'not_found_in_trash' => 'No sport found in Trash'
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
            'taxonomies'         => array('sport_category', 'post_tag'),
            'menu_icon'          => 'dashicons-buddicons-activity',
        );

        register_post_type('sport', $args);
    }

    // Function to create taxonomy for sport
    function create_sport_taxonomies() {
        register_taxonomy(
            'sport_category',
            'sport',
            array(
                'label' => __('sport Categories'),
                'rewrite' => array('slug' => $this->tax_slug),
                'hierarchical' => true, // Like categories
                'show_in_rest' => true, // Enable Gutenberg editor
            )
        );
    }
}
