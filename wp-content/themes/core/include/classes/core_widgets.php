<?php

class core_widgets
{

    protected array $args_widgets = [];
    protected array $allowed_shortcodes = ['ads_placeholder'];

    public function __construct()
    {
        add_action('widgets_init', array($this, 'core_register_widgets'));
        add_filter('widget_title', array($this, 'hide_widget_title'));
        add_filter('widget_text', array($this, 'process_widget_shortcodes'));
    }

    function core_register_widgets()
    {
        if (function_exists('register_sidebar')) {
            $args_list = $this->args_widgets;
            if (!empty($args_list)) {
                foreach ($args_list as $args) {
                    register_sidebar($args);
                }
            }
        }
    }

    function hide_widget_title($title)
    {
        return !empty($title) ? '' : $title;
    }

    function process_widget_shortcodes($content)
    {
        foreach($this->allowed_shortcodes as $shortcode){
            if(has_shortcode($content,$shortcode)){
                return do_shortcode($content);
            }
        }
        return $content;
    }
}
