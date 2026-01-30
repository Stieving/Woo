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
define( 'DB_NAME', 'wooooo' );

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
define( 'AUTH_KEY',         'cB@,uJz!+=n5~Fb(}>72bhMwXaV86yQryzThN:>sefi=wv(3Ntz1RHY)}0jOYJkp' );
define( 'SECURE_AUTH_KEY',  '&.6j`~lr[X2xnaAj|Ul)8{OX~gD/~GCLLVA>CvDUgvETP]+NTkgU+oKBXdoVL&}K' );
define( 'LOGGED_IN_KEY',    '4Ht44JgCXeB)QCXp+@$Lb/%7iIuRcBIhEFVHfC]],`INt4fyQ|j<D):=vHJM&ZCp' );
define( 'NONCE_KEY',        'AeVuXi7fAb5& *v ovx.x YKfB&#,]?^L[`<@B436`0lWuvn-=!XXLjwMfHla/*+' );
define( 'AUTH_SALT',        'PUmWZt<*XGzWgT+hhe~n!J<$.WhEQv|Q2Mx{u+t/L[`Eu*f00eeMzw[GL~?_nc?Z' );
define( 'SECURE_AUTH_SALT', '9/|EH&~ 0gnXnueh8R7I4rO1PSc:.Nv=>SwIC*CDL#:>$$i#(x.GAp;O-dV6<*CS' );
define( 'LOGGED_IN_SALT',   ',!B}Z#wc_HfD4ZC% [DNhSF8NJq-.[RA)ENU%JL}d]r-NXIO14oJX,}xn2DEiBC1' );
define( 'NONCE_SALT',       '~v/ad[v#=;fVL/u?<Z8$tB]vpZ(`@4n2p, @eoeeo6Q|N@dZ$J*u!l +/&]OK(8I' );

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
