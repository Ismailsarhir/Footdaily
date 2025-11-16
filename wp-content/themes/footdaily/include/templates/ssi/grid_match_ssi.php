<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/wp-load.php');
$type = !empty($_GET['type']) ? $_GET['type'] : 'home';
if($type == 'home'){
    get_template_part('include/templates/blocs/grid_match'); 
}elseif($type == 'team'){
    $matches_args = [
        'include_status' => !empty($_GET['include_status']) ? $_GET['include_status'] : '',
        'exclude_status' => !empty($_GET['exclude_status']) ? $_GET['exclude_status'] : ''
    ];
    $team_id = !empty($_GET['team_id']) ? $_GET['team_id'] : 0;
    get_template_part('include/templates/archive/grid_match',null,['team_id' => $team_id,'matches_args' => $matches_args,'split_by_date' => true]);
}elseif($type == 'archive'){
    $matchweek_id = !empty($_GET['matchweek_id']) ? $_GET['matchweek_id'] : 0;
    get_template_part('include/templates/archive/grid_match',null,['matchweek_id' => $matchweek_id,'split_by_date' => true]);
}

?>
