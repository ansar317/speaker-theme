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
define( 'DB_NAME', 'ansarix' );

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
define( 'AUTH_KEY',         'UDE/0Be~IJ|0PH&c)Ju1-0!Th&|~.EuiUM]--+AbUc6TK|TB}Y$;{(uPN4/rbtx6' );
define( 'SECURE_AUTH_KEY',  'H_W%i$Uva1x=IAW<.d*!x|7mp6Plfe`j90FVS9 zKRp05Q{H}28!L5DcSo)_HA,C' );
define( 'LOGGED_IN_KEY',    'O2}k09[]8++B.u#YJ3CqD,O5vvBmU}etK*r*oOD.%Hv+KD.$6B-e2k+!`vp?^o[f' );
define( 'NONCE_KEY',        'S)5Yvb,|]Op a@Hb*N`iq4;dO?%Oe~i,]%`U^7#N7}H3V^>IbKAx=J)L#C15`[Hp' );
define( 'AUTH_SALT',        '<}dBkUPtZ GJ%pNQNPJ2Dfl~C^g&&,Z)0>.q]zp+08tz[YshpO`T3e,yUhw[OCYE' );
define( 'SECURE_AUTH_SALT', 'J1z6o3Mn*.R_Iw^C #[rA0!C$EL8abuQ;vj8%PA(sI2ky{2euW^![[w8;Hd&|{`Q' );
define( 'LOGGED_IN_SALT',   'bpd,nEvy{z~)>.Y71N*Ui?`,Py:.@7~k7+QOT-165TfY${EFO0:icJa/UVTQCHUJ' );
define( 'NONCE_SALT',       'qmq!]}TB)upfpST7*,8-I6T))zBp!#A&sllB{B!R3YP`AQ;[&lqi!C>iB@5TV^mR' );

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
