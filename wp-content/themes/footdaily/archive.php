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
    <main class="container">
        <div class="row">
            <div class="col-xs-12 col-md-8">
                <?php get_template_part('include/templates/archive/game_week'); ?>
                <?php get_template_part('include/templates/archive/grid_match'); ?>
                <?php get_template_part('include/templates/archive/team_table'); ?>
                <?php get_template_part('include/templates/blocs/list_card'); ?>

            </div>
            <aside class="col-xs-12 col-md-4">
                <?php get_template_part('include/templates/archive/top_performers'); ?>
            </aside>
        </div>
    </main>
</section>
<?php
do_action('before_footer');
get_footer();
?>