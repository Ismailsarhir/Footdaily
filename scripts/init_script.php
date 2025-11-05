<?php

define( 'INIT_SCRIPT', 1 ); 

if(!defined( 'WP_ADMIN' )){
	define( 'WP_ADMIN', 0 ); 
}


error_reporting(E_ALL);
set_time_limit(0);


$host = @$argv[1];

$options = getopt('', ['host::','start::','end::']);
if(isset($options['host']))
	$host = $options['host'];


$use_console = (php_sapi_name() == 'cli');
$args_copy = $argv;
$script_name = basename( array_shift($args_copy));

if( $use_console ){
	defined('USE_CONSOLE') or define('USE_CONSOLE' , true );
	$_SERVER['REQUEST_URI'] = '/' ;
}

if(defined('USE_CONSOLE')){
	if( defined('DO_MONITOR') && defined('DG_CHECK')) {
		$dg_tags = array( 'script' => $script_name  , 'args' => implode(',',$args_copy) ) ;
	}
}

if ($use_console && !$host) {
    echo ("Il faut mettre le 1er parametre \n");
    exit();
}
if ($use_console) {
    define('HTTP_HOST', $host);
    $_SERVER['HTTP_HOST'] = $host;
    $_SERVER['SERVER_NAME'] = $host;
}

defined('WP_ADMIN') or define('WP_ADMIN', 1);

if(!defined('LOCK_FILE')){

	$lock_dir = dirname(__FILE__) . '/lock/';
	if (!file_exists($lock_dir)) {
	    @mkdir($lock_dir);
	}

	$script_name = '' ;
	foreach ($argv as  $value) {
		$script_name .= str_replace('/', '_', $value); 
	}

	define('LOCK_FILE', $lock_dir  . $script_name .'.lock');
	echo LOCK_FILE ;
}

$debug_optins = getopt('', [ 'debug::']);
$debug = !empty($debug_optins['debug'])?? false ;

if ( !$debug AND defined('LOCK_FILE') ) {
	

	if(defined('CHECK_SHELL_PARAMS') OR true ){
		$ps_ax = shell_exec('ps ax');

		// delete lock_file if exists and only this current script is executed 
		$script_cmd = implode('( +)', $argv) ;
		$script_cmd = str_replace(array('.', '/'), array('\.', '\/'), $script_cmd) ;
		$script_cmd  = '/[0-9] *php *' . $script_cmd  .'/';




		if(file_exists(LOCK_FILE ) AND preg_match_all($script_cmd , $ps_ax, $matches) AND count($matches[0]) <= 1){ 
			unlink(LOCK_FILE);
		}elseif(file_exists(LOCK_FILE )){
			echo(" CHECK_SHELL_PARAMS  no unlink regix $script_cmd  number prosess : $script_cmd : " .count($matches[0]) . "\n");	
		}
	}else{

			$ps_ax = shell_exec('ps ax');
			if((substr_count($ps_ax, $script_name) == 1 || substr_count($ps_ax, $script_name) == 2) && file_exists(LOCK_FILE )){ 
				unlink(LOCK_FILE);
			}

			$regex = '#\/bin\/sh.*' . $script_name . '#' ;

			if(file_exists(LOCK_FILE ) AND preg_match_all($regex , $ps_ax, $matches) AND count($matches[0]) == 1){ 
				unlink(LOCK_FILE);
			}
	}


	if( !file_exists(LOCK_FILE ))
		touch(LOCK_FILE );
	else {
		echo( 'Lock File Present '. LOCK_FILE ."\n" );
		exit();
	}
}


// load env config
if (file_exists(dirname(__FILE__) . '/config.php')) {
    require_once (dirname(__FILE__) . '/config.php');
}

define("WP_PATH", dirname(__FILE__) . '/../');
require_once (WP_PATH . 'wp-load.php');

if ( !$use_console && !is_user_logged_in() ) {
	echo 'Vous devez vous connecter pour exécuter cette tache' ;
	exit();
}

$_SERVER['SERVER_PROTOCOL'] = null;

add_filter('posts_request', function ( $request, $query ){
    if($query->is_main_query() && !$query->is_admin()){
    	return false;
	}
	return $request ;
}, 10, 2);




set_time_limit(0);
if (!$use_console)
	header("HTTP/1.1 200 OK" , true, 200);

// Force implicite flush
ob_implicit_flush(true);

function lock_required_file( $file ) {
	$fp = fopen( $file, 'c' );

	if ( flock( $fp, LOCK_EX ) ) { // acquière un verrou exclusif
		$content = require( $file );

		fflush( $fp ); // libère le contenu avant d'enlever le verrou
		flock( $fp, LOCK_UN ); // libère le verrou
		fclose( $fp );

		return $content;
	}
	else {
		print_flush( 'Unable to lock the file ! : ' . $file );
		usleep( 10000 );
		fclose( $fp );
		lock_required_file( $file );
	}
}

function date_system($format){
	exec('date +"'. $format .'"', $output) ;
	return $output[0] ;

}

function log_with_time($message) {
    $time = date('Y-m-d H:i:s');
    print("[$time] $message\n");
}