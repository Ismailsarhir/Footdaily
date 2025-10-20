<?php
get_header();
?>
<section class="section">
    <main class="container">
        <h2 class="default-title">Calendar</h2>
        <?php get_template_part('include/templates/datepicker'); ?>
        <?php get_template_part('include/templates/blocs/grid_match'); ?>
    </main>
    <main class="container">
        <h2 class="default-title">Articles</h2>
        <?php get_template_part('include/templates/blocs/grid_card'); ?>
    </main>
</section>
<?php
do_action('before_footer');
get_footer();
?>