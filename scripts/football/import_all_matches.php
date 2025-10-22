<?php
/*
clear && php import_all_matches.php --host=footdaily.env
*/
require(dirname(__FILE__) . '../../init_script.php');

require_once(PATH_TEMPLATE_CORE.'/include/classes/football/api.php');

$football_api = football_api::get_instance();
foreach(['PL','CL','PPL','DED','BL1','FL1','EC','WC','BSA','ELC','PD','SA'] as $code ){
    print("Start Import matches by competition $code \n");
    // matches
    $matches = $football_api->get_matches_by_competition($code);
    $football_api->insert_matches($matches);
    print("End competition $code \n \n \n");
    sleep(10);
}