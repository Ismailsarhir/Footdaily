<?php

global  $wp_query, $posts_exclude;
get_header();

$current_cat = $wp_query->queried_object;
$args = array(
    'parent' => $current_cat->term_id
);
$args["number"] = core_wp_is_mobile() ? 2 : 4;
$childs_categories = get_categories($args);
if (!empty($current_cat)) :
?>
    <?php do_action('before_page_content'); ?>
    <div class="row">
        <div id="archive-content" class="page-content archive-content col-xs-12 col-sm-12 col-md-8 col-lg-8 pull-right">
            <?php do_action('page_breadcrumbs'); ?>
            <div class="col-lg-12 category-name">
                <span class="h-line"></span>
                <?php echo $current_cat->name; ?>
                <span class="h-line"></span>
            </div>
            <?php if (!empty($childs_categories)) : ?>
                <div class="col-lg-12 category-childs">
                    <ul class="childs-list list-inline">
                        <?php
                        $output = "";
                        foreach ($childs_categories as $childs) {
                            $output .= '
                                    <li class="child-list-item"><a href="' . get_category_link($childs->term_id) . '" >' . $childs->cat_name . '</a></li>
                                ';
                        }
                        echo $output;
                        ?>
                    </ul>
                </div>
            <?php endif; ?>
            <div id="content" role="main" class="category-<?php echo $current_cat->term_id; ?> col-xs-12 col-md-12">
                <div class="row category-posts">
                    <?php
                    $paged = get_query_var('paged') != null ? get_query_var('paged') : 0;
                    $args = array(
                        'post_type' => ['post','jobs','news'],
                        'post__not_in' => $posts_exclude,
                        'offset' => $paged,
                        'posts_per_page' => get_option('posts_per_page'),
                        'tax_query' => array(
                            array(
                                'taxonomy' => 'category',
                                'field'    => 'term_id',
                                'terms'    =>  $current_cat->term_id,
                                //'include_children' => true,
                            )
                        )
                    );
                    $posts = get_posts($args);

                    if (!empty($posts)) {
                        $output = "";
                        $archive_post_item = apply_filters('archive_post_item', 'include/templates/post_item.php');
                        foreach ($posts as $post) {
                            ob_start();
                            include(locate_template($archive_post_item));
                            $output .= ob_get_clean();
                        }
                        echo $output;
                    }
                    ?>

                </div>

                <div class="bottom-pagination">
                    <div class="pagination-container">
                        <?php arabic_pagination(); ?>
                    </div>
                </div>
            </div>
        </div>
        <?php if (!core_wp_is_mobile()) get_sidebar() ?>
    </div>
<?php
endif;
get_footer();
