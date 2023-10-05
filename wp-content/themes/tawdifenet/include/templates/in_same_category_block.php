<div class="more-posts row">
    <div class="more-posts-header col-xl-12 col-md-12 col-sm-12">
        <span class="h-line"></span>
            مقالات مشابهة
        <span class="h-line"></span>
    </div>
    <div class="content col-xl-12 col-md-12 col-sm-12">
        <div class="more-post-list row">
            <?php
            $post_categories = wp_get_post_categories(get_the_ID());

            $args = array(
                'post_status' => array('publish'),
                'posts_per_page' => 3,
                'category'       => $post_categories,
                'post__not_in' => array(get_the_ID()),
            );

            $posts = get_posts($args);
            if (!empty($posts)) {
                $projects_template = apply_filters('post_item_template', 'include/templates/post_item.php');
                foreach ($posts as $post) {
                    include(locate_template($projects_template));
                }
            }
            ?>
        </div>

    </div>

</div>