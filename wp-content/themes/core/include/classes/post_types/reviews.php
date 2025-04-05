<?php

class core_reviews
{
    protected $slug = "reviews";
    protected $tax_slug = "review-category";

    public function __construct()
    {        
        add_action('init', [$this, 'custom_post_type_reviews']);
        add_action('init', [$this, 'create_review_taxonomies']);

    }

    function custom_post_type_reviews() {
        $labels = array(
            'name'               => 'Reviews',
            'singular_name'      => 'Review',
            'menu_name'          => 'Reviews',
            'name_admin_bar'     => 'Review',
            'add_new'            => 'Add New',
            'add_new_item'       => 'Add New Review',
            'new_item'           => 'New Review',
            'edit_item'          => 'Edit Review',
            'view_item'          => 'View Review',
            'all_items'          => 'All Reviews',
            'search_items'       => 'Search Reviews',
            'not_found'          => 'No reviews found',
            'not_found_in_trash' => 'No reviews found in Trash'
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
            'menu_position'      => 6,
            'supports'           => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'),
            'show_in_rest'       => true,
            'taxonomies'         => array('review_category', 'post_tag'),
            'menu_icon'          => 'dashicons-star-filled',
        );

        register_post_type('reviews', $args);
    }

    function create_review_taxonomies() {
        register_taxonomy(
            'review_category',
            'reviews',       // Post type (Reviews)
            array(
                'label' => __('Review Categories'),
                'rewrite' => array('slug' => $this->tax_slug),
                'hierarchical' => true, // Like categories
                'show_in_rest' => true, // Enable Gutenberg editor
            )
        );
    }
}
