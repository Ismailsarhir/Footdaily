<?php

class Tutorial
{
	private static $instance;

	public static function get_instance()
	{
		if (is_null(self::$instance)) {
			self::$instance = new self();
		}
		return self::$instance;
	}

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
                'rewrite' => array('slug' => 'tutorials'),
                'supports' => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'),
                'show_in_rest' => true,
                'taxonomies' => array( 'tutorial_category', 'post_tag'),
            )
        );
    }

    function create_tutorial_taxonomies() {
        register_taxonomy(
            'tutorial_category', // Taxonomy slug
            'tutorial', // Post type
            array(
                'label' => __('Tutorial Categories'),
                'rewrite' => array('slug' => 'tutorial-category'),
                'hierarchical' => true, // Like categories
                'show_in_rest' => true, // Enable Gutenberg editor
            )
        );
    }

}
