<?php

class core_movies
{
    protected $slug = "movies";
    public function __construct()
    {        
        add_action('init', [$this, 'custom_post_type_movies']);
    }

    function custom_post_type_movies() {
        $labels = array(
            'name'               => 'movies',
            'singular_name'      => 'movies',
            'menu_name'          => 'movies',
            'name_admin_bar'     => 'movies',
            'add_new'            => 'Add New',
            'add_new_item'       => 'Add New movies',
            'new_item'           => 'New movies',
            'edit_item'          => 'Edit movie',
            'view_item'          => 'View movie',
            'all_items'          => 'All movies',
            'search_items'       => 'Search movies',
            'not_found'          => 'No movies found',
            'not_found_in_trash' => 'No movies found in Trash'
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
            'menu_position'      => 12,
            'supports'           => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'),
            'show_in_rest'       => true,
            'taxonomies'         => array('category', 'post_tag'),
            'menu_icon'          => 'dashicons-media-video',
        );

        register_post_type('movies', $args);
    }

}
