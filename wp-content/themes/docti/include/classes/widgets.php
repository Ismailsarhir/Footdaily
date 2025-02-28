<?php

class Docti_widgets extends core_widgets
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
        $this->args_widgets = array(
            array(
                'name' => __('In header', 'Docti'),
                'id' => 'in-header',
                'description' => __('This section makes you display widgets in the header.', 'Docti'),
                'before_widget' => '',
                'after_widget' => '',
                'before_title' => '',
                'after_title' => '',
            ),
            array(
                'name' => __('Desktop sidebar', 'Docti'),
                'id' => 'desktop-sidebar',
                'description' => __('This section makes you display widgets in a desktop sidebar.', 'Docti'),
                'before_widget' => '<div class="desktop-sidebar-widget">',
                'after_widget' => '</div>',
            ),
            array(
                'name' => __('Mobile sidebar', 'Docti'),
                'id' => 'mobile-sidebar',
                'description' => __('This section makes you display widgets in a mobile sidebar.', 'Docti'),
                'before_widget' => '<div class="mobile-sidebar-widget">',
                'after_widget' => '</div>',
                'before_title' => '<h2 class="widgettitle">',
                'after_title' => '</h2>',
            ),
            array(
                'name' => __('After page header', 'Docti'),
                'id' => 'after-page-header',
                'description' => __('This section makes you display widgets after page header.', 'Docti'),
                'before_widget' => '<div class="after-home-page-header-widget" style="margin-top: 18px;text-align: center;">',
                'after_widget' => '</div>',
                'before_title' => '<h2 class="widgettitle">',
                'after_title' => '</h2>',
            ),
            array(
                'name' => __('After Mobile page header', 'Docti'),
                'id' => 'after-mobile-page-header',
                'description' => __('This section makes you display widgets after mobile page header.', 'Docti'),
                'before_widget' => '<div class="after-mobile-home-page-header-widget" style="margin-top: 75px;text-align: center;">',
                'after_widget' => '</div>',
                'before_title' => '<h2 class="widgettitle">',
                'after_title' => '</h2>',
            ),
            array(
                'name' => __('After post thumbnail', 'Docti'),
                'id' => 'after-post-thumbnail',
                'description' => __('This section makes you display widgets after post thumbnail.', 'Docti'),
                'before_widget' => '<div class="after-post-thumbnail-widget" style="margin: 15px auto;text-align: center;">',
                'after_widget' => '</div>',
                'before_title' => '<h2 class="widgettitle">',
                'after_title' => '</h2>',
            ),
            array(
                'name' => __('After mobile post thumbnail', 'Docti'),
                'id' => 'after-mobile-post-thumbnail',
                'description' => __('This section makes you display widgets after post thumbnail.', 'Docti'),
                'before_widget' => '<div class="after-mobile-post-thumbnail-widget" style="margin: 15px auto;text-align: center;">',
                'after_widget' => '</div>',
                'before_title' => '<h2 class="widgettitle">',
                'after_title' => '</h2>',
            ),
            array(
                'name' => __('In Home page content', 'Docti'),
                'id' => 'in-home-page-content',
                'description' => __('This section makes you display widgets in Home page content.', 'Docti'),
                'before_widget' => '<div class="in-home-page-content-widget">',
                'after_widget' => '</div>',
                'before_title' => '<h2 class="widgettitle">',
                'after_title' => '</h2>',
            ),
            array(
                'name' => __('After each paragraph or 990 characters', 'Docti'),
                'id' => 'after-each-paragraph-or-990-characters',
                'description' => __('This section makes you display widgets after each paragraph or 990 characters.', 'Docti'),
                'before_widget' => '<div class="after-each-paragraph-or-990-characters" style="margin: 15px auto;text-align: center;">',
                'after_widget' => '</div>',
                'before_title' => '<h2 class="widgettitle">',
                'after_title' => '</h2>',
            ),
            array(
                'name' => __('Below the content', 'Docti'),
                'id' => 'below-content',
                'description' => __('This section makes you display widgets below the content', 'Docti'),
                'before_widget' => '<div class="below-content" style="margin: 15px auto;text-align: center;">',
                'after_widget' => '</div>',
                'before_title' => '<h2 class="widgettitle">',
                'after_title' => '</h2>',
            ),
            array(
                'name' => __('Below the mobile content', 'Docti'),
                'id' => 'below-mobile-content',
                'description' => __('This section makes you display widgets below the mobile content', 'Docti'),
                'before_widget' => '<div class="below-mobile-content" style="margin: 15px auto;text-align: center;">',
                'after_widget' => '</div>',
                'before_title' => '<h2 class="widgettitle">',
                'after_title' => '</h2>',
            ),
        );
        parent::__construct();
    }

}
