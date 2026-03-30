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
define( 'DB_NAME', 'proyectosCA' );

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
define( 'AUTH_KEY',         '|RzNd*8Ju~n+b]nxuxmL6aWZL?|4+ :!LgLUwFzYKf(nU7N+s+YN(tB_#UILv99h' );
define( 'SECURE_AUTH_KEY',  '*{w6wWtg+aK^BaR`WC/uJ 5W(qj7UTxuV;. )MdsT1J$j5`z;d_W/H!DyRmZ!oFo' );
define( 'LOGGED_IN_KEY',    '9M21@_Y@I-02pr4p/%G!e^*Es$y*=2tTi&Aif+<JwyXtg`Zu& [SHZG=tQmFQT&*' );
define( 'NONCE_KEY',        '4xIFd{})Gou:QB%Xs^hHoG?:|PQ|=CapG5}=-vEb_FVLp[o7l>3$PWnOict&[]Y.' );
define( 'AUTH_SALT',        'iN#Z};=[Jm38U?!>xbWgN#tF%0^8&[y-gLW,<ZEat`P1Ct4>efwM^B_^B3d>Ewt_' );
define( 'SECURE_AUTH_SALT', '|+opJH70EIjGsrn1:[< (U~PEL).-t92-ZTwP`z{r]%_]ThCZLPpxSY0h$i#KPYo' );
define( 'LOGGED_IN_SALT',   'HgjJ~B!)m)>bi^!0A?:kp;{dM?:3DHunk]qz1*NfEv-OVH#!ZoVKje*7Qv@j?!IR' );
define( 'NONCE_SALT',       ':@LhHf!nxOj!]vXs9x+b&B2/teFK^2++z:#t0iY<-Gz8T^l8E:t@s_aAmVIIUEe+' );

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
