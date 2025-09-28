<?php

class Adsense {
    public static $_instance;
    public static $client_id = null;
    

    public static function get_client_id(){
        if(is_null(self::$client_id)){
            global $web_config;
            self::$client_id = !empty($web_config['partners']['google_ads']['client_id']) ? $web_config['partners']['google_ads']['client_id'] : false;
        }
        return self::$client_id;
    }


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

		add_action('wp_head', array($this,'preconnect_dfp'));
		add_action('wp_head', array($this,'adsense_implementation'));
        add_shortcode('adsense_html', array($this,'adsense_shortcode'));

    }


    public function adsense_shortcode($atts){

        if(!empty($atts['enable']) && $atts['enable'] == 'off' || empty(self::get_client_id())){
            return '';
        }

        $atts = shortcode_atts(array(
            'slot'       => '',    // required: ad slot id
            'width'      => '',    // px (optional when responsive)
            'height'     => '',    // px (optional when responsive)
            'responsive' => 'true',// 'true' or 'false'
            'class'      => '',    // extra classes for <ins>
            'style'      => '',    // extra inline styles
        ), $atts, 'adsense');

        // sanitize
        $slot = trim(sanitize_text_field($atts['slot']));
        $width = $atts['width'] !== '' ? intval($atts['width']) : null;
        $height = $atts['height'] !== '' ? intval($atts['height']) : null;
        $responsive = filter_var($atts['responsive'], FILTER_VALIDATE_BOOLEAN);
        $extra_class = sanitize_html_class($atts['class']);
        $extra_style = esc_attr($atts['style']);

        if (empty($slot)) {
            return ''; // no slot => nothing to render
        }

        // Build options array expected by your method
        $options = array(
            'fixed_width'  => $width,
            'fixed_height' => $height,
            'responsive'   => $responsive,
            'class'        => $extra_class,
            'style'        => $extra_style,
        );

        return self::html_ads_by_adsense($slot, $options);
        
    }


    /**
     * Outputs AdSense HTML code for an ad slot.
     *
     * @param string|int $slot_id   The AdSense slot/unit ID.
     * @param array $options        Options array. Supported keys:
     *                              - 'fixed_width' => width in px or null for responsive
     *                              - 'fixed_height' => height in px or null for responsive
     *                              - 'responsive' => bool (true => responsive)
     *                              - 'class' => extra CSS class(es) for <ins>
     *                              - 'style' => extra inline styles
     *                              - 'breakpoints' => array of (min_width => [width, height]) for media queries
     *
     * @return string  The HTML for the ad unit.
     */
    public static function html_ads_by_adsense($slot_id, $options = array())
    {
        $client_id = self::get_client_id();
        if (empty($client_id) || empty($slot_id)) {
            return '';
        }

        $defaults = array(
            'fixed_width'    => null,
            'fixed_height'   => null,
            'responsive'     => false,
            'class'          => '',
            'style'          => '',
            'breakpoints'    => array()  // e.g. array( 0 => [320, 50], 600 => [468, 60], 1000 => [728, 90] )
        );
        $opts = array_merge($defaults, $options);

        $ins_classes = 'adsbygoogle';
        if (!empty($opts['class'])) {
            $ins_classes .= ' ' . esc_attr($opts['class']);
        }

        $inline_style = '';
        if (!empty($opts['style'])) {
            $inline_style .= esc_attr($opts['style']);
            if (substr($inline_style, -1) !== ';') {
                $inline_style .= ';';
            }
        }

        // If fixed sizes are given (non-responsive)
        if (!$opts['responsive'] && !is_null($opts['fixed_width']) && !is_null($opts['fixed_height'])) {
            // ensure px
            $width_px = intval($opts['fixed_width']) . 'px';
            $height_px = intval($opts['fixed_height']) . 'px';
            $inline_style .= "display:inline-block;width:$width_px;height:$height_px;";
            $ins_tag = "<ins class=\"ads-placeholder $ins_classes\" style=\"$inline_style\" "
                     . "data-ad-client=\"$client_id\" data-ad-slot=\"$slot_id\"></ins>";
        } else {
            // responsive
            // base responsive behaviour
            $inline_style .= 'display:block;';
            // optionally add data-ad-format and full-width responsive attributes
            $ins_tag = "<ins class=\"ads-placeholder $ins_classes\" style=\"$inline_style\" "
                     . "data-ad-client=\"$client_id\" data-ad-slot=\"$slot_id\" "
                     . "data-ad-format=\"auto\" data-full-width-responsive=\"true\"></ins>";
        }

        // If breakpoints provided, generate CSS for them
        $css = '';
        if (!empty($opts['breakpoints']) && is_array($opts['breakpoints'])) {
            // generate unique class if not already
            $uniq = 'adsense_slot_' . preg_replace('/[^A-Za-z0-9]/', '_', $slot_id);
            $ins_tag = str_replace('adsbygoogle', $ins_classes . ' ' . $uniq, $ins_tag);

            $css .= '<style>';
            foreach ($opts['breakpoints'] as $min_width => $size_array) {
                if (is_array($size_array) && count($size_array) == 2) {
                    $w = intval($size_array[0]);
                    $h = intval($size_array[1]);
                    $css .= "@media (min-width: {$min_width}px) { .{$uniq} { width: {$w}px; height: {$h}px; } }";
                }
            }
            $css .= '</style>';
        }

        $script = '<script>(adsbygoogle = window.adsbygoogle || []).push({});</script>';

        return $css . $ins_tag  . $script;
    }


    public function adsense_implementation() {
        global $web_config;
        if(empty($web_config['partners']['google_ads'])){
            return;
        }

        $client_id = $web_config['partners']['google_ads']['client_id'];
        if(empty($client_id)){
            return;
        }

        echo "
            <script async  src='https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=$client_id'  crossorigin='anonymous'></script>
        ";
        
    }

    function preconnect_dfp() {
		echo '
		<link rel="preconnect" href="//pagead2.googlesyndication.com" />
		';
	}

}

