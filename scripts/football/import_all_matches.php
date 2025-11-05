<?php
/*
clear && php import_all_matches.php --host=footdaily.env
*/

require(dirname(__FILE__) . '../../init_script.php');
require_once(PATH_TEMPLATE_CORE.'/include/classes/football/api.php');

function log_with_time($message) {
    $time = date('Y-m-d H:i:s');
    print("[$time] $message\n");
}

$football_api = football_api::get_instance();
foreach (['PL', 'CL', 'PPL', 'DED', 'BL1', 'FL1', 'EC', 'WC', 'BSA', 'ELC', 'PD', 'SA'] as $code) {
    log_with_time("Start Import matches by competition $code");
    
    $matches = $football_api->get_matches_by_competition($code);
    $football_api->insert_matches($matches);
    
    log_with_time("End competition $code");
    print("\n\n");
    sleep(10);
}
