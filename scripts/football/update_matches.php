<?php
/*
clear && php update_matches.php --host=footdaily.env
*/
require(dirname(__FILE__) . '../../init_script.php');

log_with_time("Start Script to Update all matches \n");

try {
    require_once(PATH_TEMPLATE_CORE.'/include/classes/football/api.php');
    $football_api = football_api::get_instance();
    $in_live = $football_api->is_live_now();
    if(!empty($in_live)){
        log_with_time("** Live match starting at $in_live");
        $today = date('Y-m-d');
        log_with_time("Get matches for date $today \n");
        $matches = $football_api->get_matches_by_filters(false,false,$today);
        $football_api->insert_matches($matches);
        log_with_time("End updating matches for date $today \n");
    }else{
        log_with_time("** No live matches in the current time range ( -2h , +1h ).");
    }

} catch(Exception $e) {
    log_with_time("Error: ".$e->getMessage()."\n");
}

if(defined('LOCK_FILE') && !empty(LOCK_FILE ) && file_exists(LOCK_FILE ) ){
    unlink(LOCK_FILE );
}

log_with_time("All Done \n");

