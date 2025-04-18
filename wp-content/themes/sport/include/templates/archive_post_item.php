<?php
$post_title = !empty($post->post_title) ? $post->post_title : '';
$post_item_classes =  is_archive() ? "col-xs-12 col-sm-6 col-md-6" : "col-sm-12 col-md-6 col-lg-4";

?>
<div class="post-item <?php echo $post_item_classes ?>" id="post-<?php echo $post->ID ?>">
    <a href="<?php echo get_permalink($post) ?>">
        <div class="post-thumbnail">
            <?php
            $placeholder_src = !core_wp_is_mobile() ? TEMPLATE_DIRECTORY_URI . "/assets/images/placeholder.png" : TEMPLATE_DIRECTORY_URI . "/assets/images/placeholder_small.png";
            $thumbnail_url = core_get_the_post_thumbnail_url($post, 'thumbnail_365_200', NULL);
            $thumbnail_url = $thumbnail_url ? $thumbnail_url : $placeholder_src;

            $thumbnail = '<img  src="'.$placeholder_src.'"  data-src="' . $thumbnail_url . '" alt="' . $post_title . '">';
            echo $thumbnail;
            ?>
        </div>

        <div class="post-title">
            <?php echo $post_title ?>
        </div>
    </a>
    <div class="post-date">
        <?php
        $post_date = get_the_date('D-M-j-Y', $post->ID);
        echo get_arabic_date($post_date);
        ?>
    </div>
</div>