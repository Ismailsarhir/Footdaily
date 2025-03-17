<?php

class Schole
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
        if(IS_LOCAL){
            add_action('init', [$this,'create_course_post_type']);
            add_action('init', [$this,'create_course_taxonomies']);
            add_action('init', [$this,'create_subject_taxonomy']);
            add_action('init', [$this,'create_exam_post_type']);
        }    
    }

    function create_exam_post_type() {
        register_post_type('exam',
            array(
                'labels' => array(
                    'name' => __('Exams'),
                    'singular_name' => __('Exam')
                ),
                'public' => true,
                'has_archive' => true,
                'rewrite' => array('slug' => 'exams'),
                'supports' => array('title', 'editor', 'thumbnail'),
                'show_in_rest' => true, // Enable Gutenberg editor
                'taxonomies' => array('educational_level', 'lessons', 'subject'), // Share taxonomies
            )
        );
    }

    function create_course_post_type() {
        $args = array(
            'labels' => array(
                'name' => __('Courses'),
                'singular_name' => __('Course')
            ),
            'public' => true,
            'has_archive' => true,
            'rewrite' => array('slug' => 'courses'),
            'supports' => array('title', 'editor', 'thumbnail'),
            'show_in_rest' => true, // Enable Gutenberg editor
        );
        register_post_type('course',$args);
    }

    function create_course_taxonomies() {
        // Taxonomy for Educational Levels
        register_taxonomy(
            'educational_level',
            'course',
            array(
                'label' => __('Educational Level'),
                'rewrite' => array('slug' => 'educational-level'),
                'hierarchical' => true,
                'show_in_rest' => true, // Enable Gutenberg editor
            )
        );
    
        // Taxonomy for Lessons
        register_taxonomy(
            'lessons',
            'course',
            array(
                'label' => __('Lessons'),
                'rewrite' => array('slug' => 'lessons'),
                'hierarchical' => true,
                'show_in_rest' => true, // Enable Gutenberg editor
            )
        );
    }

    function create_subject_taxonomy() {
        register_taxonomy(
            'subject',
            'course',
            array(
                'label' => __('Subject'),
                'rewrite' => array('slug' => 'subject'),
                'hierarchical' => false, // Set to true if you want categories instead of tags
                'show_in_rest' => true, // Enable Gutenberg editor
            )
        );
    }
    
}