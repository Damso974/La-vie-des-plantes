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
define( 'DB_NAME', 'la vie des plantes v2' );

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
define( 'AUTH_KEY',         '`QF2|,eB1$G$8cT^Y=/Ypa1_IBmIxj:$*:XVGnQawwgP9|e gpaPS?*&/UQLlP E' );
define( 'SECURE_AUTH_KEY',  '*!Wq8guf3k;Pq-!<=rdt=A`!&z@RwQZOj2@c5-^9kycF9H[{qR89BG`I)Q_18$d=' );
define( 'LOGGED_IN_KEY',    'Wvw(WzIu$8N-hH~Yn=]?UpieedvqwBg]cF-ThoxmbKK1SWImipTx]SqJgcr+FfL]' );
define( 'NONCE_KEY',        'MwZa Wk:(=S]o<b[l,G)X?W{$.9.bO9[17*J43azA.%XZ:UHzA?$~b 8*?+J7$=8' );
define( 'AUTH_SALT',        '&A!k^LL2 }VsFz/g;RTDF)c|YJ8%au8s!`$3T?-IA4xB8Z<4RE5y,Xi(@bxQ<s-d' );
define( 'SECURE_AUTH_SALT', '%FC@]zu,S<}!Bgk)3eG|~i07av:`1OIg_r2b<^c]CN|@0FX,1!uJmggtcL ryJ:1' );
define( 'LOGGED_IN_SALT',   '={282o|US+c_e29n+4]T*69i8E0s# s;+i&baNP%<Z6?Xxj)kw}-,R3L_5)T4nCb' );
define( 'NONCE_SALT',       '!t=cu#rpjK:1C}Wn)`{N3Ziq>E%ba,T1Cl69H(vbP~MNz_Y$.QGU<q`A*$t;dyhe' );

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
