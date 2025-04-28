<?php

class core_biographies
{
    protected $slug = "biographies";
    protected $tax_slug = "biography-category";

    public function __construct()
    {        
        add_action('init', [$this, 'custom_post_type_biographies']);
        add_action('init', [$this, 'create_biography_taxonomies']);

    }

    function custom_post_type_biographies() {
        $labels = array(
            'name'               => 'Biographies',
            'singular_name'      => 'Biography',
            'menu_name'          => 'Biographies',
            'name_admin_bar'     => 'Biography',
            'add_new'            => 'Add New',
            'add_new_item'       => 'Add New Biography',
            'new_item'           => 'New Biography',
            'edit_item'          => 'Edit Biography',
            'view_item'          => 'View Biography',
            'all_items'          => 'All Biographies',
            'search_items'       => 'Search Biographies',
            'not_found'          => 'No biographies found',
            'not_found_in_trash' => 'No biographies found in Trash'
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
            'menu_position'      => 5,
            'supports'           => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'),
            'show_in_rest'       => true,
            'taxonomies'         => array('biography_category', 'post_tag'),
            'menu_icon'          => 'dashicons-universal-access',
        );

        register_post_type('biographies', $args);
    }

    function create_biography_taxonomies() {
        register_taxonomy(
            'biography_category',
            'biographies',   // Post type (Biographies)
            array(
                'label' => __('Biography Categories'),
                'rewrite' => array('slug' => $this->tax_slug),
                'hierarchical' => true, // Like categories
                'show_in_rest' => true, // Enable Gutenberg editor
            )
        );
    }
}
