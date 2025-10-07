<?php

global  $wp_query, $posts_exclude;
get_header();
$posts = $wp_query->posts;

do_action('before_page_content')
?>


<?php
get_footer();
