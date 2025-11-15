<?php
$matchweek_id = !empty($args['matchweek_id']) ? $args['matchweek_id'] : 0;
$matches_args = !empty($args['matches_args']) ? $args['matches_args'] : [];
$date_type = !empty($args['date_type']) ? $args['date_type'] : '';
$team_id = !empty($args['team_id']) ? $args['team_id'] : 0;
$matches = [];

if(!empty($matchweek_id) || !empty($team_id)){
    $leagues = get_metaches_by_filters('',$matchweek_id,$team_id,$matches_args);
    if(count($leagues['leagues']) && !empty(end($leagues['leagues'])['matches'])){
        $matches = end($leagues['leagues'])['matches'];
    }
}
        
?>
<?php if(!empty($matches)) : ?>
    <div class="matches-container">
        <?php foreach ($matches as $match) : ?>
            <?php include locate_template('include/templates/editorial/card_match.php'); ?>
        <?php endforeach; ?>
    </div>
<?php endif; ?>