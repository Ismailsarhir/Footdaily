<?php
get_header();
global $is_live_content;
$is_live_content = false;
?>
<?php do_action('before_page_content'); ?>


<?php

do_action('before_footer');
get_footer();
?>