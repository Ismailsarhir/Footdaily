<?php
/*
clear && php update_standings_by_all_competitions.php --host=footdaily.env
*/
require(dirname(__FILE__) . '../../init_script.php');
log_with_time("Start Script update standings by all competitions \n");

try{
    require_once(PATH_TEMPLATE_CORE.'/include/classes/football/api.php');
    $football_api = football_api::get_instance();
    foreach(['PL','CL','PPL','DED','BL1','FL1','EC','WC','BSA','ELC','PD','SA'] as $code ){
        log_with_time("Processing standings update for competition: {$code}\n");
        $tandings = $football_api->get_competition_standings_by_code($code);
        if(empty($tandings)){
            continue;
        }
        $football_api->update_standings_by_competition($tandings);
        log_with_time("Standings successfully updated for {$code}.\n");
        sleep(10);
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
