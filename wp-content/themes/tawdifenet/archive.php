<?php

global  $wp_query, $posts_exclude;
get_header();
$posts = $wp_query->posts;
$current_cat = false;
$childs_terms = [];
if (is_tax() || is_category()) {
    $current_cat = $wp_query->queried_object;
    $args = array(
        'parent' => $current_cat->term_id,
        'taxonomy'   => $current_cat->taxonomy
    );
    $args["number"] = core_wp_is_mobile() ? 2 : 4;
    $cache_key = "archive_childs_term_".md5(serialize($args));
    $childs_terms = get_data_from_cache($cache_key, 'list_tax',TIME_BLOC_HR , function() use($args){
        $childs_terms = get_terms($args);
        foreach ($childs_terms as $key => $child) {
            $childs_terms[$key]->term_link =  get_term_link($child->term_id,$child->taxonomy);
        }
        return $childs_terms;
    });
}

?>
<?php do_action('before_page_content'); ?>
<div class="row">
    <div id="archive-content" class="page-content archive-content col-xs-12 col-sm-12 col-md-8 col-lg-8 pull-right">
        <?php do_action('page_breadcrumbs'); ?>
        <?php if (!empty($current_cat)) { ?>
            <div class="col-lg-12 category-name">
                <span class="h-line"></span>
                <h1 class="archive_title_h1"><?php echo $current_cat->name; ?></h1>
                <span class="h-line"></span>
            </div>
        <?php } ?>
        <?php if (!empty($childs_terms)) : ?>
            <div class="col-lg-12 category-childs">
                <ul class="childs-list list-inline">
                    <?php
                    $output = "";
                    foreach ($childs_terms as $child) {
                        $term_link = !empty($child->term_link) ? $child->term_link : get_term_link($child->term_id,$child->taxonomy) ;
                        $output .= '
                                    <li class="child-list-item"><a href="'.$term_link . '" >' . $child->name . '</a></li>
                                ';
                    }
                    echo $output;
                    ?>
                </ul>
            </div>
        <?php endif; ?>
        <?php
        $class = !empty($current_cat) ? "category-" . $current_cat->term_id : "archive";

        ?>
        <div id="content" role="main" class="<?php echo $class; ?> col-xs-12 col-md-12">
            <div class="row category-posts">
                <?php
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
get_footer();
