<?php
/*
clear && php import_competitions.php --host=footdaily.env
*/
require(dirname(__FILE__) . '../../init_script.php');
log_with_time("Start Script to import competitions \n");

try{
    require_once(PATH_TEMPLATE_CORE.'/include/classes/football/api.php');
    $football_api = football_api::get_instance();
    foreach(['PL','CL','PPL','DED','BL1','FL1','EC','WC','BSA','ELC','PD','SA'] as $code ){
        // competition
        log_with_time("Start competition $code \n");
        $competition = $football_api->get_competitions_by_code($code);
        $football_api->insert_competitions_data($competition);
        log_with_time("End competition $code  \n");
        sleep(5);
    }

}
catch(Exception $e)
{
    log_with_time("Error: ".$e->getMessage()."\n");
}

if(defined('LOCK_FILE') && !empty(LOCK_FILE ) && file_exists(LOCK_FILE ) ){
    unlink(LOCK_FILE );
}

log_with_time("All Done \n");
