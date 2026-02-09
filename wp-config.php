<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'wpexam' );

/** Database username */
define( 'DB_USER', 'wpexam' );

/** Database password */
define( 'DB_PASSWORD', 'ypCYXSuU1Bp1IQ(I' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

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
define( 'AUTH_KEY',         'DQs<_|?x:_(0.?Xb+--HlO?yj1UnTtWekhOOfS|%03Z|/2i[&Wwm!.px,d^mE^I0' );
define( 'SECURE_AUTH_KEY',  '8mkhg%GYjw/d-qLGTrjm0<l-)}=/m^TDY?8:8r>$DUS0iGJKEBN]K@<2A)CU;5f1' );
define( 'LOGGED_IN_KEY',    'jKuoMB #Mo3DFqLvfU1 -<:8>>2!l-VI_0she}cUJJF:+<G,=K6eYnIpSJ JLF+b' );
define( 'NONCE_KEY',        'L`cC{gNk:Yf{MI`QH:3_j,{QG!#Uck*ZTC9B}9t)BF*[3+Tu6o/}0~6m-gyNzwlF' );
define( 'AUTH_SALT',        'Z6ri85:J0$+z,B)sxYoqrM.Y5+>R20dk?.k>qsFh/|P>x(z]kLj[Kv-~K:38V@bv' );
define( 'SECURE_AUTH_SALT', 'Y%f[t>p0SzjVel4(who]_>@f%B{f}OAM.@ eh:2_rJE.#E4I~Q4oi|VXmbM7abEM' );
define( 'LOGGED_IN_SALT',   'yCM&*%BLl3(3NZ%]yiT+/S,frK9-!CUQr;.OHzLNjuyX5,TE(c5JcD3K`U}cwb3^' );
define( 'NONCE_SALT',       'TyW5^C:{X0An~~C.2U-?FNEOwbz%>&&Wyj?2vK_@dC1Q)~`lo>=?LOGE_d(VGpQ!' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'wp_t_';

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
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */
define('FS_METHOD', 'direct');
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true); // Логи будут сохраняться в /wp-content/debug.log
define('WP_DEBUG_DISPLAY', false); // Чтобы ошибки не показывались на экране

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
