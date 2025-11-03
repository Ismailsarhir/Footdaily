<?php
get_header();
$term = get_queried_object();
$current_matchday = get_term_meta($term->term_id, 'current_matchday', true);
$current_matchday = !empty($current_matchday) ? $current_matchday : 1;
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
                <input type='hidden' value='<?= $term->term_id; ?>' id='term_id'/>
                <?php get_template_part('include/templates/archive/game_week',null,['term' => $term,'current_matchday' => $current_matchday]); ?>
                <div id="matches-container">
                    <?php get_template_part('include/templates/archive/grid_match',null,['term' => $term]); ?>
                </div>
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