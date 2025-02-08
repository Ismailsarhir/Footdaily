<?php
/** Enable W3 Total Cache */
define('WP_CACHE', true); // Added by W3 Total Cache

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
define('AUTH_KEY',         'Z)#|Fs^{i^._^w,Eu4J$P*{WX!N{m5M^{4,*ET<>6oZMuh BV^w*f=$C:NTKuWj$');
define('SECURE_AUTH_KEY',  'OFy^SJdpS!<eV>8s:;*Dm%Tb;J:S]9]/U0_|tPd Wv`vsz#M+=^Be[Q>Y@y?n;2|');
define('LOGGED_IN_KEY',    '|S{NZ|&,f=haSAT{?{Dw8.GM|,E?9PXoEE08HR*q-5%I(XV{L^~$B3)Ofm56oG^^');
define('NONCE_KEY',        'SIfHOV +ER:.<Rd|aq|1bIH1SPZSq>p|spqNd{bg|+12/j2=l-j/pf]M;QxB/7^v');
define('AUTH_SALT',        '+$$:*WNncKlr&WiZ[ZNGg{i&^!vpZirCe2XGC*)h25==x}?`lGU?:gbjl8-)[(2x');
define('SECURE_AUTH_SALT', '<2E0dsk5{5aFOAUE-7}-{.@@J@$NTD<|zQtY`}M~d8X*36%PL6j++g=x/3verfl`');
define('LOGGED_IN_SALT',   'DOdwg)p#`$21~+AI{R|P/qXmio6t@N7}!RG$09#.{[o}+~8|jK3Y!|)_$9Y-f^t;');
define('NONCE_SALT',       'tFQ-m`Xq6{0I2H|j)}Hyld `]K2Q>[weeBcXCG`evz=w765PXUqdwY@3^~)7&ptV');

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */

/* Add any custom values between this line and the "stop editing" line. */


define('UPLOADS', 'wp-content/uploads');

// DEBUG

define('WP_DEBUG_LOG', true);



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */

if ( strpos( $_SERVER['HTTP_HOST']  , 'tawdife.env') !== false ) {
	define( 'DB_PASSWORD', 'root' );
	define('DB_HOST', 'db');
	define( 'WP_HOME', 'http://tawdife.env/' );
	define( 'WP_SITEURL', 'http://tawdife.env/' );
	define('WP_DEBUG_DISPLAY', true);
	define('WP_DEBUG', true);
	define('IS_PROD', false);
	define('IS_PREPROD', false);
	define('IS_LOCAL', true);
	define( 'DB_NAME', 'tawdifenet_db' );
	define('DOMAIN_NAME', "tawdife.env");

}elseif( strpos( $_SERVER['HTTP_HOST']  , 'pp.tawdife.net') !== false ){
	define( 'DB_PASSWORD', 'RKs9b23NZ__Eq17zBi9S' );
	define('DB_HOST', 'localhost');
	define( 'WP_HOME', 'https://pp.tawdife.net/' );
	define( 'WP_SITEURL', 'https://pp.tawdife.net/' );
	define('WP_DEBUG_DISPLAY', true);
	define('WP_DEBUG', true);
	define('IS_PROD', false);
	define('IS_LOCAL', false);
	define('IS_PREPROD', true);
	define( 'DB_NAME', 'tawdifenetpp_db' );
	define('DISALLOW_FILE_MODS', true);
	define('DOMAIN_NAME', "pp.tawdife.net");

}else{
	define( 'DB_PASSWORD', 'RKs9b23NZ__Eq17zBi9S' );
	define('DB_HOST', 'localhost');
	define( 'WP_HOME', 'https://tawdife.net/' );
	define( 'WP_SITEURL', 'https://tawdife.net/' );
	define('WP_DEBUG_DISPLAY', false);
	define('WP_DEBUG', false);
	define('IS_PROD', true);
	define('IS_LOCAL', false);
	define('IS_PREPROD', false);
	define( 'DB_NAME', 'tawdifenet_db' );
	define('DISALLOW_FILE_MODS', true);
	define('DOMAIN_NAME', "tawdife.net");
}



require_once ABSPATH . 'wp-settings.php';
