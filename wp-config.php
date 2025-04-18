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


if(strpos( $_SERVER['HTTP_HOST']  , 'next-hours') !== false){

		// next-hours
		define('UPLOADS', 'wp-content/uploads/next-hours');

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

	if ( strpos( $_SERVER['HTTP_HOST']  , 'next-hours.env') !== false ) {
		define( 'DB_PASSWORD', 'root' );
		define('DB_HOST', 'db');
		define( 'WP_HOME', 'http://next-hours.env/' );
		define( 'WP_SITEURL', 'http://next-hours.env/' );
		define('WP_DEBUG_DISPLAY', false);
		define('WP_DEBUG', false);
		define('IS_PROD', false);
		define('IS_PREPROD', false);
		define('IS_LOCAL', true);
		define( 'DB_NAME', 'nexthours_db' );
		define('DOMAIN_NAME', "next-hours.env");
	
	}
	elseif( strpos( $_SERVER['HTTP_HOST']  , 'pp.next-hours.com') !== false ){
		define( 'DB_PASSWORD', 'RKs9b23NZ__Eq17zBi9S' );
		define('DB_HOST', 'localhost');
		define( 'WP_HOME', 'https://pp.next-hours.com/' );
		define( 'WP_SITEURL', 'https://pp.next-hours.com/' );
		define('WP_DEBUG_DISPLAY', true);
		define('WP_DEBUG', true);
		define('IS_PROD', false);
		define('IS_LOCAL', false);
		define('IS_PREPROD', true);
		define( 'DB_NAME', 'nexthourspp_db' );
		define('DISALLOW_FILE_MODS', true);
		define('DOMAIN_NAME', "pp.next-hour.net");
	}elseif( strpos( $_SERVER['HTTP_HOST']  , 'next-hours.com') !== false ){
		define( 'DB_PASSWORD', 'RKs9b23NZ__Eq17zBi9S' );
		define('DB_HOST', 'localhost');
		//define( 'DB_PASSWORD', 'root' );
		//define('DB_HOST', 'db');
		//define( 'WP_HOME', 'http://next-hours.com/' );
		//define( 'WP_SITEURL', 'http://next-hours.com/' );
		define('WP_DEBUG_DISPLAY', false);
		define('WP_DEBUG', false);
		define( 'WP_HOME', 'https://www.next-hours.com/' );
		define( 'WP_SITEURL', 'https://www.next-hours.com/' );
		define('IS_PROD', true);
		define('IS_LOCAL', false);
		define('IS_PREPROD', false);
		define( 'DB_NAME', 'nexthours_db' );
		define('DISALLOW_FILE_MODS', true);
		define('DOMAIN_NAME', "next-hours.com");
	}
}elseif( strpos( $_SERVER['HTTP_HOST']  , 'tawdife') !== false){

	// Tawdife
	define('UPLOADS', 'wp-content/uploads/tawdife');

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
	
	}elseif(strpos( $_SERVER['HTTP_HOST']  , 'tawdife.net') !== false ){
		define( 'DB_PASSWORD', 'RKs9b23NZ__Eq17zBi9S' );
		define('DB_HOST', 'localhost');
		define( 'WP_HOME', 'https://tawdife.net/' );
		define( 'WP_SITEURL', 'https://tawdife.net/' );
		define('IS_PROD', true);
		define('IS_LOCAL', false);
		define('IS_PREPROD', false);
		define( 'DB_NAME', 'tawdifenet_db' );
		define('DISALLOW_FILE_MODS', true);
		define('DOMAIN_NAME', "tawdife.net");

		/*
		if(!empty($_SERVER['REQUEST_URI']) && strpos($_SERVER['REQUEST_URI'],"wp-admin") !== false){
			$_GET["debug_mode"] = 1;
			define('WP_DEBUG_DISPLAY', true);
			define('WP_DEBUG', true);
		}
		*/
		define('WP_DEBUG', false);
		define('WP_DEBUG_DISPLAY', false);

	}
}elseif(strpos( $_SERVER['HTTP_HOST']  , 'sport') !== false){
	// sport
	define('UPLOADS', 'wp-content/uploads/sport');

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
	define('AUTH_KEY',         ':+Z7/D (~=Ec7 <|-$wJ3:Q${6.O=l/!S_@[#Iq_4UjZO.ddDZWNgxMS,$Y*Ij4N');
	define('SECURE_AUTH_KEY',  '%-0j*klpm`F<k[,9x[v+2/Z+%0rc6Tj|6fXq]akY?|h-(aP=9WfZxZt+E %GI#>@');
	define('LOGGED_IN_KEY',    'Noew]}S(|HlH; 5+u1jr$:it9jTU{A0Qn2|RKde-09W7^U+]XDtOhi&ck,]P[9G.');
	define('NONCE_KEY',        'G?ZV&s@qg=@-A|JWQ+dJ7D}>)DN*;($6]/b#>&L[k<eXY5UkqU:7$+XU{A^hMa0/');
	define('AUTH_SALT',        'N+*v]Aj-cZQ*X.hA3a|`j||Q{4G[jW{rGcx8ZsN/eS=l!Rfw`ch#rabs}tZyasn~');
	define('SECURE_AUTH_SALT', 'L@bX|+)Y%l`gUpI#eU%:x#&F{C(YpoiXvH7+M>agTF|FK9rnn2=_,JN|j,XTfJ; ');
	define('LOGGED_IN_SALT',   '0jC{:]b5jRT@qccT2@h:u:Eo<F$w$s1rsDGb./b6vyshrMB-`61wCA3wjLC2_Se6');
	define('NONCE_SALT',       'Y(H6K}0~5dr$+z/8S1![I;qIDEOpL`TqWTXc$Gpa;RJ)HCcnWbUC&ABaqr`%e{Vm');

	/**#@-*/
	if ( strpos( $_SERVER['HTTP_HOST']  , 'sport.env') !== false ) {
		define( 'DB_PASSWORD', 'root' );
		define('DB_HOST', 'db');
		define( 'WP_HOME', 'http://sport.env/' );
		define( 'WP_SITEURL', 'http://sport.env/' );
		define('WP_DEBUG_DISPLAY', true);
		define('WP_DEBUG', true);
		define('IS_PROD', false);
		define('IS_PREPROD', false);
		define('IS_LOCAL', true);
		define( 'DB_NAME', 'sport_db' );
		define('DOMAIN_NAME', "sport.env");

	}elseif( strpos( $_SERVER['HTTP_HOST']  , 'pp.sport.online') !== false ){
		define( 'DB_PASSWORD', 'RKs9b23NZ__Eq17zBi9S' );
		define('DB_HOST', 'localhost');
		define( 'WP_HOME', 'https://pp.sport.online/' );
		define( 'WP_SITEURL', 'https://pp.sport.online/' );
		define('WP_DEBUG_DISPLAY', true);
		define('WP_DEBUG', true);
		define('IS_PROD', false);
		define('IS_LOCAL', false);
		define('IS_PREPROD', true);
		define( 'DB_NAME', 'sportpp_db' );
		define('DISALLOW_FILE_MODS', true);
		define('DOMAIN_NAME', "pp.sport.online");

	}elseif(strpos( $_SERVER['HTTP_HOST']  , 'sport.online') !== false ){
		define( 'DB_PASSWORD', 'RKs9b23NZ__Eq17zBi9S' );
		define('DB_HOST', 'localhost');
		define( 'WP_HOME', 'https://sport.online/' );
		define( 'WP_SITEURL', 'https://sport.online/' );
		define('WP_DEBUG_DISPLAY', false);
		define('WP_DEBUG', false);
		define('IS_PROD', true);
		define('IS_LOCAL', false);
		define('IS_PREPROD', false);
		define( 'DB_NAME', 'sport_db' );
		define('DISALLOW_FILE_MODS', true);
		define('DOMAIN_NAME', "sport.online");
	}
}else{
	// docti
	define('UPLOADS', 'wp-content/uploads/docti');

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
	define('AUTH_KEY',         'QZj D+W2Zk*Q/3gD#G;I tVQ(NXid|[#WHVzttehSwv7l)V-ISd]sr$9UtWj.u D');
	define('SECURE_AUTH_KEY',  'D50V9SNfyqN^8jLnEEEd9RjJrem=#l7o=y1V+3u,+*m0+J1|=?j>eE-G{4)|1wOp');
	define('LOGGED_IN_KEY',    '+>h[<@,CXRjAT4TQxg5$_fCX]7;dh&C}6?=^;KfPHHR^w4Tmxm|C/|j+YMdG 07{');
	define('NONCE_KEY',        'Z>=|fX1*<VB6 XZ,D6~Fyr!A;3PIQp%Z>Ju,fXbeG7@-LhLXKYVi9`37J4B[3d*d');
	define('AUTH_SALT',        '+u_O<RKu=KM`2ps{Uclx`H57Se+NG1wUl$[+f6=+gMGQ+o8T. NN#L=;{NP@bfMX');
	define('SECURE_AUTH_SALT', '8x.cH)62~]PN@l~3XQ!fw[./xAKW0;3ek_g)y|Sna0rHQ?8+_^T0*.0YrsS)oVbr');
	define('LOGGED_IN_SALT',   'K=;`!~{Ls+K(FPb:G8feyH0>|~=@e?E(kZ^kO;NG$gRD-uh_d_C~x-N3r}`ME+Hq');
	define('NONCE_SALT',       '7F3>Q05F=Uh<ruQ2LB)kZA,! lJ|QJ/Gv5>R~u[?Vkn[SOREJ1W~a+QS}##l@Iw+');

	/**#@-*/
	if ( strpos( $_SERVER['HTTP_HOST']  , 'docti.env') !== false ) {
		define( 'DB_PASSWORD', 'root' );
		define('DB_HOST', 'db');
		define( 'WP_HOME', 'http://docti.env/' );
		define( 'WP_SITEURL', 'http://docti.env/' );
		define('WP_DEBUG_DISPLAY', true);
		define('WP_DEBUG', true);
		define('IS_PROD', false);
		define('IS_PREPROD', false);
		define('IS_LOCAL', true);
		define( 'DB_NAME', 'docti_db' );
		define('DOMAIN_NAME', "docti.env");

	}elseif( strpos( $_SERVER['HTTP_HOST']  , 'pp.docti.online') !== false ){
		define( 'DB_PASSWORD', 'RKs9b23NZ__Eq17zBi9S' );
		define('DB_HOST', 'localhost');
		define( 'WP_HOME', 'https://pp.docti.online/' );
		define( 'WP_SITEURL', 'https://pp.docti.online/' );
		define('WP_DEBUG_DISPLAY', true);
		define('WP_DEBUG', true);
		define('IS_PROD', false);
		define('IS_LOCAL', false);
		define('IS_PREPROD', true);
		define( 'DB_NAME', 'doctipp_db' );
		define('DISALLOW_FILE_MODS', true);
		define('DOMAIN_NAME', "pp.docti.online");

	}elseif(strpos( $_SERVER['HTTP_HOST']  , 'docti.online') !== false ){
		define( 'DB_PASSWORD', 'RKs9b23NZ__Eq17zBi9S' );
		define('DB_HOST', 'localhost');
		define( 'WP_HOME', 'https://docti.online/' );
		define( 'WP_SITEURL', 'https://docti.online/' );
		define('WP_DEBUG_DISPLAY', false);
		define('WP_DEBUG', false);
		define('IS_PROD', true);
		define('IS_LOCAL', false);
		define('IS_PREPROD', false);
		define( 'DB_NAME', 'docti_db' );
		define('DISALLOW_FILE_MODS', true);
		define('DOMAIN_NAME', "docti.online");
	}

}


require_once ABSPATH . 'wp-settings.php';
