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
define( 'DB_NAME', 'elc466706' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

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
define( 'AUTH_KEY',         'xW3vZNUhZP8^$Bl}&1Se=]+N_6yFw-:03@|=B[p;dtJ8P3_}7BlU>p@Fn/tp7_7B' );
define( 'SECURE_AUTH_KEY',  '5~EJVsYAy|cMSm?)5ihZF<g;5jh(.559-RU{.vDcC$?m#%cG@@3sDC|x1TmpD[Lb' );
define( 'LOGGED_IN_KEY',    'no6U~eH[eC 9tY9sDp p+6I5;,};OxT|*fkmD&(-L%cG{!q#HLX4It/;/lHaN>?j' );
define( 'NONCE_KEY',        '(K THJA[Pwu0a`?e; TH_0Q9O8Y2V1?i)SQ$la]sBZ0B#&.n8Wx  IOb&5FcJg@*' );
define( 'AUTH_SALT',        'BD   ]kzi2&Kx?rSdw#`*-U52}ny*_%wb6buwTzb;*1GH7$v&J82?U-T--BG__Z+' );
define( 'SECURE_AUTH_SALT', 'xg.TiJfGad_@,)hXcU`(EA^oztGL_Vw}8ZY@}=i/h1Q lD/!,@W}NJv^3Kg!  |a' );
define( 'LOGGED_IN_SALT',   '5B%YiUTD[myGwGntTV&7ebweHe[v[&SujP>X}[j)nrd{mE^O0:P}LZYN5=fQ1vI?' );
define( 'NONCE_SALT',       'z}L8r`T=FeD*B? hIs?Z)mG9s2cO]3.)(/7*#~+?W<M6h).Q}$N=p)M=F7(hAkp*' );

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
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
