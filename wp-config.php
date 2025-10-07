<?php
/** Enable W3 Total Cache */
define('WP_CACHE', true);
define('MEMCACHED_HOST', '127.0.0.1'); 
define('MEMCACHED_PORT', 11211);
/** Enable W3 Total Cache */



/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

 
/** Database username */
define( 'DB_USER', 'root' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );



/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


define('WP_DEBUG_LOG', true);



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */

require_once(ABSPATH . 'detect-mobile.php');

if( isset($_SERVER['DEVICE_TYPE']) ) {
    define('DEVICE_TYPE' , $_SERVER['DEVICE_TYPE']);
}


if(strpos( $_SERVER['HTTP_HOST']  , 'footdaily') !== false){

		// footdaily
		define('UPLOADS', 'wp-content/uploads/footdaily');

		/**#@+
	 * Authentication unique keys and salts.
	 *
	 * Change these to different unique phrases! You can generate these using
	 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
	 *
	 * You can change these at any point in time to invalidate all existing cookies.
	 * This will force all users to have to log in again.
	 *
	 * @since 2.6.0
	 */
		define('AUTH_KEY',         '%7A:>*p/-TO_v7#:43y$Bu{A!i*NJ7/FzG!{Fa%f-hJc]5T0i^[5klz./ jWm]C)');
		define('SECURE_AUTH_KEY',  'VTN3+oiRv22MO#Lriqyc=EoZ_Ge}]3:gmM9M+w$~Kt~FSbA!LR~R_>Q~SLG mj|Q');
		define('LOGGED_IN_KEY',    ']HJ+qAUcrpD|&X7jAS|=F4$>y>zxybHUq4qji}:Fh?/+;teo`hWY>O$y<5^;g6UE');
		define('NONCE_KEY',        'vHdIp>pdI7`SkobX-?+B6FfK+=F~h%>|z61k4N<,Dy9bx:+XMH<>b~w|XD}~/E|G');
		define('AUTH_SALT',        'VZz:5ZTRM>Vhh=)Q}oa<ZR-q(4S|@ma)+irnTeR^DDKzdp?+ca|zji2VvW-T!Vd-');
		define('SECURE_AUTH_SALT', 'w){dB )+dB`ECeNe>s(&h5qE)v(*4u5Z_eI,vOIe|{Xe>J+JwX5d,e,5}z|DZ[9%');
		define('LOGGED_IN_SALT',   'C_@_KW5|}.5Y|?zY5n=~4b^,x*=vgzFgs}$5&fz=+>**EZ%EHaeL|q6ufxhTT!n/');
		define('NONCE_SALT',       '-y^g[#Fu?=.%h||vfi%l)H[5J9{oEDScH%QW5g@`gBlmlw#OHh@l~xOCWITyDUwa');

	if ( strpos( $_SERVER['HTTP_HOST']  , 'footdaily.env') !== false ) {
		define( 'DB_PASSWORD', 'root' );
		define('DB_HOST', 'db');
		define( 'WP_HOME', 'http://footdaily.env/' );
		define( 'WP_SITEURL', 'http://footdaily.env/' );
		define('WP_DEBUG_DISPLAY', true);
		define('WP_DEBUG', true);
		define('IS_PROD', false);
		define('IS_PREPROD', false);
		define('IS_LOCAL', true);
		define( 'DB_NAME', 'nexthours_db' );
		define('DOMAIN_NAME', "footdaily.env");
	
	}
	elseif( strpos( $_SERVER['HTTP_HOST']  , 'pp.footdaily.com') !== false ){
		define( 'DB_PASSWORD', 'RKs9b23NZ__Eq17zBi9S' );
		define('DB_HOST', 'localhost');
		define( 'WP_HOME', 'https://pp.footdaily.com/' );
		define( 'WP_SITEURL', 'https://pp.footdaily.com/' );
		define('WP_DEBUG_DISPLAY', true);
		define('WP_DEBUG', true);
		define('IS_PROD', false);
		define('IS_LOCAL', false);
		define('IS_PREPROD', true);
		define( 'DB_NAME', 'nexthourspp_db' );
		define('DISALLOW_FILE_MODS', true);
		define('DOMAIN_NAME', "pp.next-hour.net");
	}elseif( strpos( $_SERVER['HTTP_HOST']  , 'footdaily.com') !== false ){
		define( 'DB_PASSWORD', 'RKs9b23NZ__Eq17zBi9S' );
		define('WP_DEBUG_DISPLAY', false);
		define('WP_DEBUG', false);
		define('DB_HOST', 'localhost');
		define( 'WP_HOME', 'https://www.footdaily.com/' );
		define( 'WP_SITEURL', 'https://www.footdaily.com/' );
		define('IS_PROD', true);
		define('IS_LOCAL', false);
		define('IS_PREPROD', false);
		define( 'DB_NAME', 'nexthours_db' );
		define('DISALLOW_FILE_MODS', true);
		define('DOMAIN_NAME', "footdaily.com");
	}
}

require_once ABSPATH . 'wp-settings.php';
