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
define( 'DB_NAME', 'ridwinasosikhi' );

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
define( 'AUTH_KEY',         'j1]P8HTGdxr;mYvOA/+aRo*o&osX df0_w4:FA[G`-pCV1DcWZ7]OQVp!m?gE5I1' );
define( 'SECURE_AUTH_KEY',  'g+2VDLxeglY$<3gyD_Kx;0i^Vht(MN+|Ry>UrIm&HD`/tNc;=R1:r%IhE2B(.; 9' );
define( 'LOGGED_IN_KEY',    '.MszYNiA>Nqq1GYfncVzXX,}52u eYffN9Y)!tf /L?5V=Hh*:E }*XsGnmm-pM2' );
define( 'NONCE_KEY',        'xTt}wltU%GSq:WyG Y[|A4uNOZEo5}a:QhIfF_@I^,4&6@VJZ!T_xj)K0fv[y@?1' );
define( 'AUTH_SALT',        'Oa*W[&&ell^8e{1n#9?xdme4|;~%kD`lEX~1%&e3O5fZa;p38^hNVJVu(P-(tj[1' );
define( 'SECURE_AUTH_SALT', '$frAnbp]nyP,J45PU;[hSo:j4Z[[W2=IlZSt~ m$MV|EN=e:<Y61jP2Lv5Ki./lZ' );
define( 'LOGGED_IN_SALT',   'd*#[6rxB#%CFS)l$<;:$i%Aejv7-O* ^hjOn.e`^f]-&+/z8`unb>?^X}:s,n6qA' );
define( 'NONCE_SALT',       '}Yp^O{0~@oAE0_NH*,/jjQI/oj5pxN,#=BB$]BK%v&7S{/7EpB(Cp0%#p4.skEg ' );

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
