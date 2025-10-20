<?php
/*
clear && php purge_cache_nginx_cats.php --host=tawdife.env 
*/
require(dirname(__FILE__) . '/init_script.php');

require_once(PATH_TEMPLATE_CORE.'/include/classes/football/api.php');

$football_api = football_api::get_instance();
foreach(['PL','CL','PPL','DED','BL1','FL1','EC','WC','BSA','ELC','PD','SA'] as $code ){
    // competition
    print("Start competition $code \n");
    $competition = $football_api->get_competitions_by_code($code);
    $football_api->insert_competitions($competition);
    // matches
    $matches = $football_api->get_matches_by_competition($code);
    $football_api->insert_matches($matches);
    print("End competition $code \n \n \n");
    sleep(5);
}