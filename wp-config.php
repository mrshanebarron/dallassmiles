<?php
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
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'dallassmiles' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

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
define( 'AUTH_KEY',          '=y^H|M!#[^<RNaBCH+%_I7.C,Uea941) 1*p_|nvl8v] 0^jh+@?=#x8%;[Q+w]H' );
define( 'SECURE_AUTH_KEY',   'j/6C/c7]`I.%mb}y<Defa =}Kg1Qsvgcpmt[WbO<vw^k;0$zR*kk KGbP$tZdlAs' );
define( 'LOGGED_IN_KEY',     '((p&$14$OkVUJ39}lG&H6>[=O 6n,9TKQnWK2[}yN3:ee?&Ilz*U|cxQ<jt _G`y' );
define( 'NONCE_KEY',         '*/T-ZdYWH]oXUjI:WVq~}GQ3==;1@+LrtU:f$Ue#nI{J3<l6hg|`SNdeo:&?qZ18' );
define( 'AUTH_SALT',         '<{9Yuvtrocqh8J}+q()Rsl{?ZCennv;Gq{kv-4jqGh}#@hU3&KBWztB?s/&m$c>^' );
define( 'SECURE_AUTH_SALT',  'g_}maCS7:d%w]lO?[Pxfyfg:WGQ%0+Y^k1ULkq3UR&n~{+qlZ~ZIK[&P]?;a,D`<' );
define( 'LOGGED_IN_SALT',    '!):uftjKb6bU1|nc#w lKMc6PrM*O`+4Wd6+D#`^#K{PR%;m#xcz)7yGfCD;(kM|' );
define( 'NONCE_SALT',        'xCa5GUa6YT[>1Ge$H+Fgf0(wS>,gLSk!l.^X:8%~Y~}_#Y.X>DFMXrVFwgF.|)g[' );
define( 'WP_CACHE_KEY_SALT', 'iyE/KCu_=.[et9q]03iml=^=C]RPq2xw8`A52ol{]SxJmlkv%KKXm8XaTr2vf{pu' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
