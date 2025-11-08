<?php
get_header();
global $wp_query;
$team = get_queried_object();
?>
<section class="section">
    <main class="container">
        <?php
        get_breadcrumb('Footdaily');
        ?>
        <?php get_template_part('include/templates/archive/archive_banner'); ?>
        <div id="matches-container">
            <!--# include virtual="/grid-match?type=archive&team_id=<?= $team->term_id; ?>" -->
        </div>
    </main>
    <main class="container">
        <div class="row">
            <div class="col-xs-12 col-md-8">
                <?php get_template_part('include/templates/blocs/list_card'); ?>
            </div>
            <aside class="col-xs-12 col-md-4">
                <?php get_template_part('include/templates/archive/top_performers',null,['term_id' => $team->term_id]); ?>
            </aside>
        </div>
    </main>
</section>
<?php
do_action('before_footer');
get_footer();
?>