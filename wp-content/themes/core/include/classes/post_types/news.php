<?php

class core_news
{
    protected $slug = "news";

    public function __construct()
    {        
        add_action('init', [$this,'custom_post_type_news']);
    }

    function custom_post_type_news() {
        $labels = array(
            'name'               => 'News',
            'singular_name'      => 'New',
            'menu_name'          => 'News',
            'name_admin_bar'     => 'New',
            'add_new'            => 'Add New',
            'add_new_item'       => 'Add New New',
            'new_item'           => 'New New',
            'edit_item'          => 'Edit New',
            'view_item'          => 'View New',
            'all_items'          => 'All News',
            'search_items'       => 'Search News',
            'not_found'          => 'No news found',
            'not_found_in_trash' => 'No news found in Trash'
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
            'taxonomies'         => array( 'category', 'post_tag'),
            'menu_icon' => 'dashicons-megaphone',
        );
    
        register_post_type('news', $args);
    }
}
