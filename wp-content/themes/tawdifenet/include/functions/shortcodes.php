<?php

/* =========================================================
======================== Shortcodes ========================
========================================================= */
add_shortcode('register_link', 'register_link_shortcode');
add_shortcode('concours_example', 'concours_example_shortcode');

add_shortcode('sidebar_nl', 'sidebar_nl_shortcode');
add_shortcode('sidebar_most_popular', 'sidebar_most_popular_shortcode');



/* =========================================================
==================== Shortcodes callback ===================
========================================================= */

function register_link_shortcode($atts)
{
    $atts = shortcode_atts(array(
        'url' => '',
        'text' => 'رابط التسجيل',
    ), $atts);

    if (!empty($atts['url'])) {
        $tag_a = '<a rel="nofollow" href="' . esc_url($atts['url']) . '>' . esc_html($atts['text']) . '</a>';
        $tag_a = seo_link($tag_a,true);
        return '<div class="register-button" >'.$tag_a.'</div>';
    } else {
        return '';
    }
}

function concours_example_shortcode($atts)
{
    global $post;
    $output  = "";
    if (isset($atts["images"])) {
        $header_title =  isset($atts["header_title"]) ? $atts["header_title"] : "";
        $images = explode(',', $atts["images"]);
        $output .= '<div class="concours-example">';
        $output .= '<h3 class="concours-example-header" >' . $header_title . '</h3>';
        $output .= '<div class="concours-example-body">';
        foreach ($images as $image_id) {
            $image_data = wp_get_attachment_image_src($image_id, 'full');
            if (!empty($image_data)) {
                $image_url =  isset($image_data[0]) ? $image_data[0] : "";
                $image_width =  isset($image_data[1]) ? $image_data[1] : "";
                $image_height =  isset($image_data[2]) ? $image_data[2] : "";
                $post_title = isset($post->post_title) ? $post->post_title : "";
                $alt = $header_title . " | " . $post_title;
                $output .=
                    '<a href="' . $image_url . '" target="_blank" ><img class="alignnone size-full" src="' . $image_url . '" alt="' . $alt . '" width="' . $image_width . '" height="' . $image_height . '" /></a>';
            }
        }
        $output .= '</div></div>';
    }
    return $output;
}

function sidebar_nl_shortcode($atts)
{

    $atts = shortcode_atts(array(
        'title' => 'النشرة البريدية',
        'description' => 'كن اول شخص يتلقى اخبار التوضيف من خلال التسجيل في نشرة البريدية لفريق<span>Tawdifenet</span>',
    ), $atts);

    ob_start(); ?>
    <div class="nl-widget">
        <div class="sidebar-ln">
            <div class="nl-title col-xs-12"><?php echo $atts['title'] ?></div>
            <div class="nl-image col-xs-12">
                <img src="<?php echo TEMPLATE_DIRECTORY_URI ?>/assets/images/nl-image.png" alt="newslatter image">
            </div>
            <div class="nl-sub-title col-xs-12">
                <?php echo $atts['description'] ?>
            </div>
            <div class="nl-form row">
                <?php
                $newsletter_shortcode = get_option('newslatter');
                if (!empty($newsletter_shortcode)) {
                    echo do_shortcode($newsletter_shortcode);
                }
                ?>
            </div>
        </div>
    </div>
<?php
    return ob_get_clean();
}


function sidebar_most_popular_shortcode($atts)
{

    $output = "";
    $atts = shortcode_atts(array(
        'title' => 'الأكثر مشاهدة',
        'description' => 'كن اول شخص يتلقى اخبار التوضيف من خلال التسجيل في نشرة البريدية لفريق<span>Tawdifenet</span>',
        'nb' => 5
    ), $atts);

    $args = array(
        'post_type' => ['post','jobs','news'],
        'order'          => 'DESC',
        'posts_per_page' => $atts['nb']
    );

    $cache_key = "most_popular_posts_".md5(serialize($args));
    $posts = get_data_from_cache($cache_key, 'list_posts',TIME_BLOC_SITE , function() use($args){
        $posts = get_posts($args);
        return $posts;
    });

    $placeholder_src = TEMPLATE_DIRECTORY_URI . "/assets/images/placeholder_small.png";

    if (!empty($posts)) {
        ob_start(); ?>
        <div class="most-popular-widget">
            <div class="most-popular">
                <div class="mp-title col-xs-12"><?php echo $atts["title"] ?></div>
                <div class="mp-posts col-xs-12">
                    <?php foreach ($posts as $post) : ?>
                        <div class="mp-item">
                            <div class="mp-right">
                                <?php $post_url =  get_permalink($post); ?>
                                <a target="_self" title="<?php echo  $post->post_title ?>" href="<?php echo  $post_url ?>">
                                    <?php 
                                        $post_thumbnail = get_the_post_thumbnail_url($post->ID, 'thumbnail_142_78'); 
                                        $post_thumbnail = $post_thumbnail ? $post_thumbnail : $placeholder_src;
                                    ?>
                                    <img width="142" height="78" src="<?php echo $placeholder_src ?>" data-src="<?php echo $post_thumbnail ?>" class="mp-item-thumbnail" alt="<?php echo $post->post_title ?>">
                                </a>
                            </div>
                            <div class="mp-body">
                                <a target="_self" title="<?php echo $post->post_title ?>" href="<?php echo $post_url ?>" class="mp-item-title">
                                    <?php echo $post->post_title ?>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    <?php
        $output = ob_get_clean();
    }

    return $output;
}
