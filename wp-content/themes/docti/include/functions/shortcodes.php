<?php

/* =========================================================
======================== Shortcodes ========================
========================================================= */
add_shortcode('read_also', 'read_also_shortcode');
add_shortcode('register_link', 'register_link_shortcode');
add_shortcode('concours_example', 'concours_example_shortcode');
add_shortcode('sidebar_nl', 'sidebar_nl_shortcode');
add_shortcode('sidebar_dfp', 'sidebar_dfp_shortcode');
add_shortcode('sidebar_most_popular', 'sidebar_most_popular_shortcode');
add_shortcode('dfp_masthead', 'dfp_masthead_shortcode');
add_shortcode('google_analytics_tag', 'google_analytics_shortcode');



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
                $thumbnail_url = get_the_post_thumbnail_url(get_the_ID(), 'thumbnail_365_200', NULL);
                $post_thumbnail = $post_thumbnail ? $post_thumbnail : $placeholder_src;
                if (!empty($thumbnail_url)) {
                    $output .= '<img src="' . $thumbnail_url . '" alt="' . get_the_title() . '">';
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
        'description' => 'اشترك الآن في النشرة البريدية لفريق Docti وكن أول من يتلقى أحدث الأخبار والنصائح الطبية، والجمال، والعناية بالجسم مباشرة إلى بريدك الإلكتروني.',
    ), $atts);

    ob_start(); ?>
    <div class="nl-widget">
        <div class="sidebar-ln">
            <div class="nl-title col-xs-12"><?php echo $atts['title'] ?></div>
            <div class="nl-image col-xs-12">
                <img src="<?php echo TEMPLATE_DIRECTORY_URI ?>/assets/images/nl-image.webp" alt="newslatter image">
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

function sidebar_dfp_shortcode($atts)
{
    ob_start(); ?>
    <div class="dfp-widget">
        <div class="dfp_placeholder" style="max-width:300px; min-height:600px;"></div>
    </div>
    <?php
    return ob_get_clean();
}


function sidebar_most_popular_shortcode($atts)
{

    $output = "";
    $atts = shortcode_atts(array(
        'title' => 'الأكثر مشاهدة',
        'description' => 'اكتشف المقالات والفيديوهات الأكثر مشاهدة في مجالات الصحة، الجمال، والعناية بالجسم. كن أول من يعرف أحدث المعلومات والنصائح الطبية من خلال الاشتراك في النشرة البريدية لفريق<span>Docti</span>.',
        'nb' => 5
    ), $atts);

    $args = array(
        'orderby'        => 'meta_value',
        'meta_key'       => 'post_views_count',
        'order'          => 'DESC',
        'posts_per_page' => $atts['nb']
    );

    $posts = get_posts($args);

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
