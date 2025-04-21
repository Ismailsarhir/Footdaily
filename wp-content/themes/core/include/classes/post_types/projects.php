<?php

class core_projects
{
    protected $slug = "projects";
    protected $tax_slug = "project-category"; // Taxonomy slug for projects

    public function __construct()
    {        
        add_action('init', [$this, 'custom_post_type_projects']);
        add_action('init', [$this, 'create_projects_taxonomies']);
    }

    function custom_post_type_projects() {
        $labels = array(
            'name'               => 'projects',
            'singular_name'      => 'projects',
            'menu_name'          => 'projects',
            'name_admin_bar'     => 'projects',
            'add_new'            => 'Add New',
            'add_new_item'       => 'Add New projects',
            'new_item'           => 'New projects',
            'edit_item'          => 'Edit project',
            'view_item'          => 'View project',
            'all_items'          => 'All projects',
            'search_items'       => 'Search projects',
            'not_found'          => 'No projects found',
            'not_found_in_trash' => 'No projects found in Trash'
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
            'taxonomies'         => array('projects_category', 'post_tag'),
            'menu_icon'          => 'dashicons-lightbulb',
        );

        register_post_type('projects', $args);
    }

    // Function to create taxonomy for projects
    function create_projects_taxonomies() {
        register_taxonomy(
            'projects_category',
            'projects',
            array(
                'label' => __('projects Categories'),
                'rewrite' => array('slug' => $this->tax_slug),
                'hierarchical' => true, // Like categories
                'show_in_rest' => true, // Enable Gutenberg editor
            )
        );
    }
}
