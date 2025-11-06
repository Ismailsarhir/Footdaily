<?php
get_header();
$term = get_queried_object();
$seasons = get_terms([
    'taxonomy'   => 'competitions',
    'parent'     => $term->term_id,
]);
$seasons = end($seasons);

$current_matchday = get_term_meta($seasons->term_id, 'current_matchday', true);
$current_matchday = !empty($current_matchday) ? $current_matchday : 1;

$matchweeks = get_terms([
    'taxonomy'   => 'competitions',
    'parent'     => $seasons->term_id,
    'hide_empty' => false,
    'orderby'    => 'term_id',
    'order'      => 'ASC',
]);
$matchweek_id = 0;
if(!empty($matchweeks[(int)$current_matchday-1])){
    $matchweek_id = $matchweeks[(int)$current_matchday-1]->term_id;
}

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
                <?php get_template_part('include/templates/archive/game_week',null,['matchweeks' => $matchweeks,'current_matchday' => $current_matchday]); ?>
                <div id="matches-container">
                    <?php get_template_part('include/templates/archive/grid_match',null,['term' => $term,'matchweek_id' => $matchweek_id]); ?>
                </div>
                <?php get_template_part('include/templates/archive/team_table',null,['term_id' => $term->term_id]); ?>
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