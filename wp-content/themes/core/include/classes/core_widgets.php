<?php

class core_widgets
{

    protected array $args_widgets = [];
    
    public function __construct()
    {
        add_action('widgets_init', array($this, 'core_register_widgets'));
        add_filter('widget_title', array($this, 'hide_widget_title'), 10, 3);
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

    function hide_widget_title($title, $instance, $widget_id)
    {
        if (!empty($title)) {
            return '';
        } else {
            return $title;
        }
    }
}
