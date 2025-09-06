
<?php

class Web_ads
{
    public static $_instance;
    public static $smartlink = '';
    static function get_instance(){
        if(is_null(self::$_instance)){
            self::$_instance = new self();
        }
        return self::$_instance;
    }

    public function __construct() {
        $this->init();
    }

    function init(){
        add_action('admin_init', [$this , 'smartlink_fields'],11);
        add_action("home_after_each_bloc",[$this ,"home_insert_ads_after_each_bloc"]);
        add_action("sub_archive_after_each_post",[$this ,"sub_archive_insert_ads_after_each_post"]);
        add_action("archive_after_each_bloc",[$this ,"archive_insert_ads_after_each_bloc"]);
        add_filter('the_content', [$this ,'insert_ads_in_post_content']);
        add_filter('the_content_each_link', [$this ,'change_ext_link_to_smartlink']);


    }

    public function insert_ads_in_post_content($content)
    {
        global $is_live_content;
        if(empty($is_live_content)){
            return $content;
        }

        if(core_wp_is_mobile()){
            if (is_active_sidebar('after-each-paragraph-or-990-characters-m')) {
                ob_start();
                dynamic_sidebar('after-each-paragraph-or-990-characters-m');
                $ads_code = ob_get_clean();
                $characters_threshold = 990;
                $content = self::insert_ads_by_characters_or_990_characters($content,$ads_code,$characters_threshold);
            }

            if (is_active_sidebar('below-mobile-content')) {
                ob_start();
                dynamic_sidebar('below-mobile-content');
                $ads_code = ob_get_clean();
                $content .= $ads_code;
            }

        }else{
            if (is_active_sidebar('after-each-paragraph-or-990-characters-d')) {
                ob_start();
                dynamic_sidebar('after-each-paragraph-or-990-characters-d');
                $ads_code = ob_get_clean();
                $characters_threshold = 990;
                $content = self::insert_ads_by_characters_or_990_characters($content,$ads_code,$characters_threshold);
            }

            if (is_active_sidebar('below-content')) {
                ob_start();
                dynamic_sidebar('below-content');
                $ads_code = ob_get_clean();
                $content .= $ads_code;
            }

        }

        return $content;
    }


    public static function insert_ads_by_characters_or_990_characters($content, $ads_code, $characters_threshold = 990)
    {
        $paragraphs = preg_split('/<\/p>/', $content, -1, PREG_SPLIT_NO_EMPTY);
        $char_count = 0;
        $content_with_ads = '';
        $total_paragraphs = count($paragraphs);

        foreach ($paragraphs as $index => $paragraph) {
            $content_with_ads .= $paragraph . '</p>';
            $is_last_paragraph = ($index === $total_paragraphs - 1);

            if (!$is_last_paragraph) {
                $char_count += strlen(strip_tags($paragraph));
                if ($char_count >= $characters_threshold) {
                    $content_with_ads .= $ads_code;
                    $char_count = 0;
                }
            }
        }

        return $content_with_ads;
    }

    public static function get_sidebar_ad_code($sidebar_id, $interval, $index)
    {
        if (!is_active_sidebar($sidebar_id)) {
            return '';
        }
        if ($index % intval($interval) !== 0) {
            return '';
        }

        ob_start();
        dynamic_sidebar($sidebar_id);
        $ads_code = ob_get_clean();
        return !empty($ads_code) ? do_shortcode($ads_code) : '';
    }

    function smartlink_fields()
    {
        add_settings_section('ads_smartlink', 'ADS ( Smartlink )', null, 'general');

        add_settings_field('smartlink', 'Smartlink', [$this,'smartlink_textbox_callback'], 'general', 'ads_smartlink', array('smartlink'));

        register_setting('general', 'smartlink', 'esc_attr');
    }

    public static function get_smartlink(){
        if(!empty(self::$smartlink)){
            return self::$smartlink;
        }
        self::$smartlink = get_option('smartlink','');
        return self::$smartlink;
    }

    public function smartlink_textbox_callback($args)
    {
        $value = self::get_smartlink();

        echo '<input type="URL" id="' . $args[0] . '" name="' . $args[0] . '" value="' . $value . '" class="regular-text ltr" placeholder="' . $args[0] . ' URL" />';
    }

    public function change_ext_link_to_smartlink($tag_a)
    {
        global $is_live_content;
        if(empty($is_live_content)){
            return $tag_a;
        }

        if(strpos($tag_a, DOMAIN_NAME) === false){
            $smartlink = self::get_smartlink();
            $tag_a = str_replace("<a", "<a data-smartlink='$smartlink' ", $tag_a);
        }

        return $tag_a;
    }

    public function home_insert_ads_after_each_bloc($index){
        $sidebar_id = core_wp_is_mobile() ? 'after-each-bloc-home-m' : 'after-each-bloc-home-d';
        if (is_active_sidebar($sidebar_id)) {
            ob_start();
            dynamic_sidebar($sidebar_id);
            $ads_code = ob_get_clean();
            if(!empty($ads_code)){
            echo do_shortcode($ads_code);
            }
        }

        $sidebar_id = core_wp_is_mobile() ? 'after-each-2-bloc-home-m' : 'after-each-2-bloc-home-d';
        echo self::get_sidebar_ad_code($sidebar_id,2,$index);

        }

        function sub_archive_insert_ads_after_each_post($index){
        $sidebar_id = core_wp_is_mobile() ? 'after-each-4-posts-archive-m' : 'after-each-4-posts-archive-d';
        echo self::get_sidebar_ad_code($sidebar_id,4,$index);

        $sidebar_id = core_wp_is_mobile() ? 'after-each-2-posts-archive-m' : 'after-each-2-posts-archive-d';
        echo self::get_sidebar_ad_code($sidebar_id,2,$index);

    }

    public function archive_insert_ads_after_each_bloc($index){
        
        $sidebar_id = core_wp_is_mobile() ? 'after-each-bloc-archive-m' : 'after-each-bloc-archive-d';
        if (is_active_sidebar($sidebar_id)) {
                ob_start();
                dynamic_sidebar($sidebar_id);
                $ads_code = ob_get_clean();
                if(!empty($ads_code)){
                echo do_shortcode($ads_code);
            }
        }

        $sidebar_id = core_wp_is_mobile() ? 'after-each-2-bloc-archive-m' : 'after-each-2-bloc-archive-d';
        echo self::get_sidebar_ad_code($sidebar_id,2,$index);

    }

    
}

Web_ads::get_instance();