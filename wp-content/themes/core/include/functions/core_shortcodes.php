<?php

/* =========================================================
======================== Shortcodes ========================
========================================================= */
add_shortcode('read_also', 'read_also_shortcode');
add_shortcode('sidebar_dfp', 'sidebar_dfp_shortcode');
add_shortcode('dfp_masthead', 'dfp_masthead_shortcode');
add_shortcode('google_analytics_tag', 'google_analytics_shortcode');
add_shortcode('ads_placeholder', 'ads_placeholder_shortcode');

 
/* =========================================================
==================== Shortcodes callback ===================
========================================================= */

function read_also_shortcode($atts)
{
    $atts = shortcode_atts(array(
        'title' => 'اقرأ أيضا'
    ), $atts);

    global $post;
    $categories = get_the_category($post->ID);
    $placeholder_src = TEMPLATE_DIRECTORY_URI . "/assets/images/placeholder_small.png";

    if ($categories) {
        $category_ids = array();
        foreach ($categories as $category) {
            $category_ids[] = $category->term_id;
        }

        $args = array(
            'post__not_in' => array($post->ID),
            'posts_per_page' => 1,
            'cat' => $category_ids
        );

        $related_posts = new WP_Query($args);

        if ($related_posts->have_posts()) {
            $output = '<div class="read-also">';
            $output .= '<h2>' . esc_html($atts['title']) . '</h2>';
            $output .= '<div class="row content" >';
            $output .= '<a href="' . get_permalink() . '">';
            while ($related_posts->have_posts()) {
                $related_posts->the_post();

                $output .= '<div class="post-thumbnail col-sm-3 col-md-3 col-lg-3" >';
                $thumbnail_url = core_get_the_post_thumbnail_url(get_the_ID(), 'thumbnail_365_200', NULL);
                $post_thumbnail = $thumbnail_url ? $thumbnail_url : $placeholder_src;
                if (!empty($post_thumbnail)) {
                    $output .= '<img src="' . $post_thumbnail . '" alt="' . get_the_title() . '">';
                }
                $output .= "</div>";

                $output .= '<div class="post-title col-sm-9 col-md-9 col-lg-9" >';
                $output .= get_the_title();
                $output .= '</div>';
            }
            $output .= '</a></div></div>';
        }

        wp_reset_postdata();

        return $output;
    }
}



function sidebar_dfp_shortcode($atts)
{
    ob_start(); ?>
    <div class="dfp-widget">
        <div class="dfp_placeholder" style="max-width:300px; min-height:600px;"></div>
    </div>
    <?php
    return ob_get_clean();
}


function dfp_masthead_shortcode($atts)
{
    $output = "";
    $atts = shortcode_atts(array(
        'to_show_in' => 'home,archive,404,search,single'
    ), $atts);
    $pages = explode(',', $atts['to_show_in']);
    foreach ($pages as $page) {
        if (function_exists('is_' . $page)) {
            if (call_user_func_array('is_' . $page, [])) {
                $output = '<div class="dfp_placeholder masthead_pub" style="max-width:1000px; min-height:250px;margin:15px auto;"></div>';
                break;
            }
        }
    }
    return $output;
}


function google_analytics_shortcode($atts)
{
    $ga_shortcode = "";
    if (isset($atts['gaid'])) {
        ob_start(); ?>
        <!-- Google tag (gtag.js) -->
        <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo $atts['gaid'] ?>"></script>
        <script>
            window.dataLayer = window.dataLayer || [];

            function gtag() {
                dataLayer.push(arguments);
            }
            gtag('js', new Date());

            gtag('config', '<?php echo $atts['gaid'] ?>');
        </script>
<?php
        $ga_shortcode =  ob_get_clean();
    }
    return $ga_shortcode;
}


function ads_placeholder_shortcode($atts, $content = "") {
   
    
    $height = !empty($atts['height']) ? intval($atts['height']) : 0;
    $width = !empty($atts['width']) ? intval($atts['width']) : 0;
    $enable = !empty($atts['enable']) ? $atts['enable'] : 'off';

    if (!$content || $enable != 'on') {
        return '';
    }

    ob_start();
    ?>
    <div class="ads-placeholder" style="width:<?php echo $width; ?>px;height:<?php echo $height; ?>px;">
        <?php echo do_shortcode($content); ?>
    </div>
    <?php
    return ob_get_clean();
}
