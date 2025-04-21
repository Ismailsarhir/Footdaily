<?php

class core_quiz
{
    protected $slug = "quiz";
    protected $tax_slug = "quiz-category"; // Taxonomy slug for quiz

    public function __construct()
    {        
        add_action('init', [$this, 'custom_post_type_quiz']);
        add_action('init', [$this, 'create_quiz_taxonomies']);
    }

    function custom_post_type_quiz() {
        $labels = array(
            'name'               => 'Quizzes',
            'singular_name'      => 'Quiz',
            'menu_name'          => 'Quizzes',
            'name_admin_bar'     => 'Quiz',
            'add_new'            => 'Add New',
            'add_new_item'       => 'Add New Quiz',
            'new_item'           => 'New Quiz',
            'edit_item'          => 'Edit Quiz',
            'view_item'          => 'View Quiz',
            'all_items'          => 'All Quizzes',
            'search_items'       => 'Search Quizzes',
            'not_found'          => 'No quizzes found',
            'not_found_in_trash' => 'No quizzes found in Trash'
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
            'taxonomies'         => array('quiz_category', 'post_tag'),
            'menu_icon'          => 'dashicons-lightbulb',
        );

        register_post_type('quiz', $args);
    }

    // Function to create taxonomy for Quiz
    function create_quiz_taxonomies() {
        register_taxonomy(
            'quiz_category',
            'quiz',
            array(
                'label' => __('Quiz Categories'),
                'rewrite' => array('slug' => $this->tax_slug),
                'hierarchical' => true, // Like categories
                'show_in_rest' => true, // Enable Gutenberg editor
            )
        );
    }
}
