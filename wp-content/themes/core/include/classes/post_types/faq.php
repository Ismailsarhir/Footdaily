<?php

class core_faq
{
    protected $slug = "faq";
    protected $tax_slug = "faq-category";

    public function __construct()
    {        
        add_action('init', [$this, 'custom_post_type_faq']);
        add_action('init', [$this, 'create_faq_taxonomies']);

    }

    function custom_post_type_faq() {
        $labels = array(
            'name'               => 'FAQs',
            'singular_name'      => 'FAQ',
            'menu_name'          => 'FAQs',
            'name_admin_bar'     => 'FAQ',
            'add_new'            => 'Add New',
            'add_new_item'       => 'Add New FAQ',
            'new_item'           => 'New FAQ',
            'edit_item'          => 'Edit FAQ',
            'view_item'          => 'View FAQ',
            'all_items'          => 'All FAQs',
            'search_items'       => 'Search FAQs',
            'not_found'          => 'No FAQs found',
            'not_found_in_trash' => 'No FAQs found in Trash'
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
            'menu_position'      => 10,
            'supports'           => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'),
            'show_in_rest'       => true,
            'taxonomies'         => array('faq_category', 'post_tag'),
            'menu_icon'          => 'dashicons-format-chat',
        );

        register_post_type('faq', $args);
    }

    function create_faq_taxonomies() {
        register_taxonomy(
            'faq_category',
            'faq',            // Post type (FAQ)
            array(
                'label' => __('FAQ Categories'),
                'rewrite' => array('slug' => $this->tax_slug),
                'hierarchical' => true, // Like categories
                'show_in_rest' => true, // Enable Gutenberg editor
            )
        );
    }
}
