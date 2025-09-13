<?php

get_header();

?>

<div class="home-top-posts-container">
    <?php  do_action('home_top_posts') ?>
</div>

<div class="home-container row">
    <?php do_action('home_body'); ?>    
    <?php if(!core_wp_is_mobile()) get_sidebar(); ?>
</div>


<?php


    do_action('before_footer');
    get_footer();
?>