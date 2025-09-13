<?php
get_header();

?>
<?php do_action('before_page_content'); ?>
<div class="container">
    <div class="row">
        <div id="single-content" class="page-content single-content col-xs-12 col-sm-12 col-md-8 col-lg-8 pull-right">
            <?php do_action('page_breadcrumbs'); ?>
            <h1 class="post-title"><?php the_title(); ?></h1>
            <span class="post-date"><?php echo get_arabic_date(get_the_date('D-M-j-Y', $post->ID)); ?></span>
            <?php if($post->post_type != "page"){ ?>
                <div class="post-thumbnail">
                    <?php echo get_the_post_thumbnail_core(get_the_ID(), 'post-thumbnail', array('alt' => get_the_title())); ?>
                </div>
            <?php } ?>
            <?php if($post->post_type != "page"){ ?>
            <div class="post-excerpt">
                <?php the_excerpt(); ?>
            </div>
            <?php } ?>
            <?php if (is_active_sidebar('after-mobile-post-thumbnail') && core_wp_is_mobile()) : ?>
                <?php dynamic_sidebar('after-mobile-post-thumbnail'); ?>
            <?php endif; ?>
            <?php if (is_active_sidebar('after-post-thumbnail') && !core_wp_is_mobile()) : ?>
                <?php dynamic_sidebar('after-post-thumbnail'); ?>
            <?php endif; ?>
            <?php do_action('before_post_content') ?>
            <div class="post-content">
                <?php do_action('init_post_content') ?>
                <?php the_content() ?>
            </div>
            <?php do_action('after_post_content') ?>

        </div>
        <?php if (!core_wp_is_mobile()) get_sidebar() ?>
    </div>
</div>


<?php


do_action('before_footer');
get_footer();
?>