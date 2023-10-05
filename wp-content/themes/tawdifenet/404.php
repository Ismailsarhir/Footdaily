<?php
get_header();

?>
<?php do_action('before_page_content'); ?>
<div class="container">
    <div class="row">
        <div id="_404_content" class="page-content _404_content col-sx-12">
            <h1 class="page-title">404</h1>
            <h2 class="page-subtitle"><?php printf(esc_html__('الصفحة غير متوفرة', 'tawdifenet'), '<span>' . get_search_query() . '</span>'); ?><span>:(</span></h2>
            <p class="page-body">نعتدر منك الصفحة التي تحاول الدخول اليها قد حذفت او تم تغير الرابطها</p> 
        </div>
    </div>
</div>


<?php


do_action("before_footer");
get_footer();
?>