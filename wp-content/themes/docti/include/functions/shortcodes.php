<?php

/* =========================================================
======================== Shortcodes ========================
========================================================= */
add_shortcode('sidebar_nl', 'sidebar_nl_shortcode');
add_shortcode('sidebar_most_popular', 'sidebar_most_popular_shortcode');



/* =========================================================
==================== Shortcodes callback ===================
========================================================= */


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
        'description' => 'اكتشف المقالات والفيديوهات الأكثر مشاهدة في مجالات الصحة، الجمال، والعناية بالجسم. كن أول من يعرف أحدث المعلومات والنصائح الطبية من خلال الاشتراك في النشرة البريدية لفريق<span>Docti</span>.',
        'nb' => 5
    ), $atts);

    $args = array(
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
