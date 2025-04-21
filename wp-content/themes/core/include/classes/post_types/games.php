<?php

class core_games
{
    protected $slug = "games";
    protected $tax_slug = "game-category"; // Taxonomy slug for games

    public function __construct()
    {        
        add_action('init', [$this, 'custom_post_type_games']);
        add_action('init', [$this, 'create_games_taxonomies']);
    }

    function custom_post_type_games() {
        $labels = array(
            'name'               => 'games',
            'singular_name'      => 'games',
            'menu_name'          => 'games',
            'name_admin_bar'     => 'games',
            'add_new'            => 'Add New',
            'add_new_item'       => 'Add New games',
            'new_item'           => 'New games',
            'edit_item'          => 'Edit game',
            'view_item'          => 'View game',
            'all_items'          => 'All games',
            'search_items'       => 'Search games',
            'not_found'          => 'No games found',
            'not_found_in_trash' => 'No games found in Trash'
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
            'taxonomies'         => array('games_category', 'post_tag'),
            'menu_icon'          => 'dashicons-lightbulb',
        );

        register_post_type('games', $args);
    }

    // Function to create taxonomy for games
    function create_games_taxonomies() {
        register_taxonomy(
            'games_category',
            'games',
            array(
                'label' => __('games Categories'),
                'rewrite' => array('slug' => $this->tax_slug),
                'hierarchical' => true, // Like categories
                'show_in_rest' => true, // Enable Gutenberg editor
            )
        );
    }
}
