<?php
global $post;
$post_id = get_the_ID();
$data = get_related_posts_by_post_id($post);
extract($data);

?>

<div class="more-posts row">
    <div class="more-posts-header col-xl-12 col-md-12 col-sm-12">
        <span class="h-line"></span>
            <?php echo $bloc_title; ?> 
        <span class="h-line"></span>
    </div>
    <div class="content col-xl-12 col-md-12 col-sm-12">
        <div class="more-post-list row">
            <?php
            $projects_template = apply_filters('post_item_template', 'include/templates/post_item.php');
            foreach ($posts as $post) {
                include(locate_template($projects_template));
            }
            ?>
        </div>
    </div>
</div>