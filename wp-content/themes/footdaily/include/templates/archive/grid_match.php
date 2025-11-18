<?php
$matchweek_id = !empty($args['matchweek_id']) ? $args['matchweek_id'] : 0;
$matches_args = !empty($args['matches_args']) ? $args['matches_args'] : [];
$split_by_date = !empty($args['split_by_date']) ? $args['split_by_date'] : false;
$team_id = !empty($args['team_id']) ? $args['team_id'] : 0;
$matches = [];

if(!empty($matchweek_id) || !empty($team_id)){
    $leagues = get_metaches_by_filters([
        'matchweek_id' => $matchweek_id,
        'team_id' => $team_id,
        'matches_args' => $matches_args
    ]);
    if(!empty($leagues['leagues']) && count($leagues['leagues']) && !empty(end($leagues['leagues'])['matches'])){
        $matches = end($leagues['leagues'])['matches'];
    }
}

if($split_by_date) {
 $matches_data = [];
 foreach($matches as $matche){
    $date = date_create( $matche['utc_date'] );
    $key = date_format($date, 'd').' '. date_format($date, 'F').' '.date_format($date, 'Y');
    if(!empty($matches_data[$key])){
        $matches_data[$key][] = $matche;
    }else{
        $matches_data[$key] = [$matche];
    }
 }
 $matches_data = array_reverse($matches_data);
 foreach($matches_data as $date => $matches){
?>
<div class="matches-container">
    <h2 class="matches-day"><?= $date ?></h2>
    <?php foreach ($matches as $match) : ?>
    <?php include locate_template('include/templates/editorial/card_match.php'); ?>
    <?php endforeach; ?>
</div>
<?php 
}

}
else { ?>
<div class="matches-container">
    <?php foreach ($matches as $match) : ?>
    <?php include locate_template('include/templates/editorial/card_match.php'); ?>
    <?php endforeach; ?>
</div>
<?php }?>