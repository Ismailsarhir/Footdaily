<?php

class core_stories
{
    protected $slug = "stories";
    protected $tax_slug = "story-category";

    public function __construct()
    {        
        add_action('init', [$this, 'custom_post_type_stories']);
        add_action('init', [$this, 'create_story_taxonomies']);

    }

    function custom_post_type_stories() {
        $labels = array(
            'name'               => 'Stories',
            'singular_name'      => 'Story',
            'menu_name'          => 'Stories',
            'name_admin_bar'     => 'Story',
            'add_new'            => 'Add New',
            'add_new_item'       => 'Add New Story',
            'new_item'           => 'New Story',
            'edit_item'          => 'Edit Story',
            'view_item'          => 'View Story',
            'all_items'          => 'All Stories',
            'search_items'       => 'Search Stories',
            'not_found'          => 'No stories found',
            'not_found_in_trash' => 'No stories found in Trash'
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
            'menu_position'      => 9,
            'supports'           => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'),
            'show_in_rest'       => true,
            'taxonomies'         => array('story_category', 'post_tag'),
            'menu_icon'          => 'dashicons-format-status',
        );

        register_post_type('stories', $args);
    }

    function create_story_taxonomies() {
        register_taxonomy(
            'story_category',
            'stories',
            array(
                'label' => __('Story Categories'),
                'rewrite' => array('slug' => $this->tax_slug),
                'hierarchical' => true, // Like categories
                'show_in_rest' => true, // Enable Gutenberg editor
            )
        );
    }
}
