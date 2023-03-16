<?php 
set_post_views(get_the_ID());
get_header();

?>
<?php do_action('before_page_content'); ?>
<div class="single-container row">
    <?php do_action('single_body'); ?>    
    <?php if(!wp_is_mobile()) get_sidebar(); ?>
</div>


<?php


    do_action("before_footer");
    get_footer();
?>