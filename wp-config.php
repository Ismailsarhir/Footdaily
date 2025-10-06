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


if(strpos( $_SERVER['HTTP_HOST']  , 'goalina') !== false){

		// goalina
		define('UPLOADS', 'wp-content/uploads/goalina');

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
	define('AUTH_KEY',         'HJh!-#dg29(sw,I`5sO=ki%r({:5i=bwu+D+W7GW-6N%uFoWe:0SgdHQUX)^oT:e');
	define('SECURE_AUTH_KEY',  'o!vwCe7}US=7!.zJ%&zXbWD#F>o~m!Mpkzw:lMy|U9j%T%i0r1N6jH[5wfk*!lU,');
	define('LOGGED_IN_KEY',    'U[c,gC1d*ayL+Wx[5eX&!=G8m_k@~*T/{V)&jBn;!NzZjB,7.c{<@h?Z9^g-Dx<z');
	define('NONCE_KEY',        'l+&RYD~ps_gY+~hLj&[3<L7ovIm%|<2jJ!*#&$G=y0eL@d@?_v!iIU*7$`nxT0R-');
	define('AUTH_SALT',        'JNE*nPa+3c~o:rTG=BS->bkH89-o}xGO 8sDGF@?wK<3me1yyGIz<_kr>`&)3<HM');
	define('SECURE_AUTH_SALT', 'brewg0[,?10-Nn1TVg^a&|RFnmU$+o*DZAbuQDAJ)qS1$o1{IH0/yz}bB:f=>d6N');
	define('LOGGED_IN_SALT',   'E+#on4.:*A4%aM$q],#8q-.?wbR !qqi&*DUQoO]_H</]0mas[qm]?bF`{v. 54Q');
	define('NONCE_SALT',       '27fE;mdmA2Qd%~tM#|WsYrZgzH6Y`t|tDCS3FL(O!}+P?k7AMaBOiP2~rbJ4w3!X');

	if ( strpos( $_SERVER['HTTP_HOST']  , 'goalina.env') !== false ) {
		define( 'DB_PASSWORD', 'root' );
		define('DB_HOST', 'db');
		define( 'WP_HOME', 'http://goalina.env/' );
		define( 'WP_SITEURL', 'http://goalina.env/' );
		define('WP_DEBUG_DISPLAY', true);
		define('WP_DEBUG', true);
		define('IS_PROD', false);
		define('IS_PREPROD', false);
		define('IS_LOCAL', true);
		define( 'DB_NAME', 'nexthours_db' );
		define('DOMAIN_NAME', "goalina.env");
	
	}
	elseif( strpos( $_SERVER['HTTP_HOST']  , 'pp.goalina.com') !== false ){
		define( 'DB_PASSWORD', 'RKs9b23NZ__Eq17zBi9S' );
		define('DB_HOST', 'localhost');
		define( 'WP_HOME', 'https://pp.goalina.com/' );
		define( 'WP_SITEURL', 'https://pp.goalina.com/' );
		define('WP_DEBUG_DISPLAY', true);
		define('WP_DEBUG', true);
		define('IS_PROD', false);
		define('IS_LOCAL', false);
		define('IS_PREPROD', true);
		define( 'DB_NAME', 'nexthourspp_db' );
		define('DISALLOW_FILE_MODS', true);
		define('DOMAIN_NAME', "pp.next-hour.net");
	}elseif( strpos( $_SERVER['HTTP_HOST']  , 'goalina.com') !== false ){
		define( 'DB_PASSWORD', 'RKs9b23NZ__Eq17zBi9S' );
		define('WP_DEBUG_DISPLAY', false);
		define('WP_DEBUG', false);
		define('DB_HOST', 'localhost');
		define( 'WP_HOME', 'https://www.goalina.com/' );
		define( 'WP_SITEURL', 'https://www.goalina.com/' );
		define('IS_PROD', true);
		define('IS_LOCAL', false);
		define('IS_PREPROD', false);
		define( 'DB_NAME', 'nexthours_db' );
		define('DISALLOW_FILE_MODS', true);
		define('DOMAIN_NAME', "goalina.com");
	}
}

require_once ABSPATH . 'wp-settings.php';
