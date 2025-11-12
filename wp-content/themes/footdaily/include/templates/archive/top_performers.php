<?php
$term_id = $args['term_id'];
$scorers = get_term_meta($term_id,'scorers',true);
if(empty($scorers)){
    return;
}
?>
<section class="top-performers">
    <h2>Top Performers</h2>
    <div class="performers-grid">
        <?php foreach($scorers as $key => $scorer){
            echo $key == 'assists' ? '<h3>Best Player</h3>' : '<h3>Best Assist</h3>';
            $thumbnail = get_thumbnail_by_term($scorer['player_team_id']);
            ?>
            <div class="performer-card">
                <img src="<?= $thumbnail; ?>">
                <div class="info">
                    <h4><?= $scorer['player_name']; ?></h4>
                    <p>Goals : <strong><?= $scorer['player_goals']; ?></strong></p>
                    <p>Assists : <strong><?= $scorer['player_assists']; ?></strong></p>
                    <p>Penalties : <strong><?= $scorer['player_penalties']; ?></strong></p>
                </div>
            </div>
        <?php } ?>
    </div>
</section>