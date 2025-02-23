<?php
get_header();

?>
<?php do_action('before_page_content'); ?>
<div class="container">
    <div class="row">
        <div id="search-content" class="page-content search-content col-xs-12 col-sm-12 col-md-8 col-lg-8 pull-right">
            <header class="page-header">
                <h1 class="page-title"><?php printf(esc_html__('نتائج البحث عن: %s', 'tawdifenet'), '<span>' . get_search_query() . '</span>'); ?></h1>
            </header>

            <?php if (have_posts()) : ?>
                <div class="search-results-posts row">
                    <?php while (have_posts()) : the_post(); ?>

                        <?php
                        $archive_post_item = apply_filters('archive_post_item', 'include/templates/post_item.php');
                        include(locate_template($archive_post_item));

                        ?>
                    <?php endwhile; ?>
                </div>
                <div class="bottom-pagination">
                    <div class="pagination-container">
                        <?php arabic_pagination(); ?>
                    </div>
                </div>

            <?php else : ?>
                <div class="no-result row">
                    <div class="no-result-thumbnail col-xs-12">
                        <img src="<?php echo TEMPLATE_DIRECTORY_URI . '/assets/images/no-result.png' ?>" alt="no result image">
                    </div>
                    <div class="no-result-title col-xs-12">
                        <?php echo __('عفوا', 'tawdifenet') ?>

                    </div>
                    <div class="no-result-subtitle col-xs-12">
                        <?php echo  __('لم يتم العثور على نتائج تحتوي على جميع العبارات التي ادخلتها', 'tawdifenet') ?>
                    </div>
                </div>
            <?php endif; ?>

        </div>
        <?php if (!core_wp_is_mobile()) get_sidebar() ?>
    </div>
</div>


<?php


do_action("before_footer");
get_footer();
?>