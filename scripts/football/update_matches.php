<?php
/*
clear && php update_matches.php --host=footdaily.env
*/
require(dirname(__FILE__) . '../../init_script.php');

log_with_time("Start Script to Update all matches \n");

try {
    require_once(PATH_TEMPLATE_CORE.'/include/classes/football/api.php');
    $today = date('Y-m-d');
    $football_api = football_api::get_instance();
    log_with_time("Get matches for date $today \n");
    $matches = $football_api->get_matches_by_filters(false,false,$today);
    $football_api->insert_matches($matches);
    log_with_time("End updating matches for date $today \n");
} catch(Exception $e) {
    log_with_time("Error: ".$e->getMessage()."\n");
}

if(defined('LOCK_FILE') && !empty(LOCK_FILE ) && file_exists(LOCK_FILE ) ){
    unlink(LOCK_FILE );
}

log_with_time("All Done \n");

