<?php
get_header();

?>
<section class="section">
    <main class="container">
        <?php 
        get_breadcrumb('Footdaily');
        ?>
        <?php get_template_part('include/templates/archive/archive_banner'); ?>
    </main>
</section>
<?php
do_action('before_footer');
get_footer();
?>