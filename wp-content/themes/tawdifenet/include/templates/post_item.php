<?php
$post_title = !empty($post->post_title) ? $post->post_title : '';
?>
<div class="post-item col-sm-12 col-md-6 col-lg-4">
    <a href="<?php echo get_permalink($post) ?>">
        <div class="post-thumbnail">
            <?php
            $thumbnail_url = get_the_post_thumbnail_url($post, 'thumbnail_365_200', NULL);

            if (!empty($thumbnail_url)) {
                $thumbnail = '<img src="' . $thumbnail_url . '" alt="' . $post_title . '">';
                echo $thumbnail;
            }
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