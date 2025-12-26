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
define( 'DB_NAME', 'w-ecommerce' );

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
define( 'AUTH_KEY',         'cJJ_yh,2NHN-,a(dl>_pjP cva^lV, I905)uJPP&[(WL4*3It$RFoSKYbG?=xbw' );
define( 'SECURE_AUTH_KEY',  'O.|m`@t!I<ylnXFo?TfX+z+V=9r>C5^+~5gMeaiRMAV$,$Y71x{z5$R3v(W3)H q' );
define( 'LOGGED_IN_KEY',    'h_4I0+m>I-cU*_&y:~5I5DD)aAe6i)QlVmAG]} FZuFv6n0?U(uUmoFNB}hD(U.4' );
define( 'NONCE_KEY',        'wtY4lB84o%rWl0 bsnlvLbkFq-/d3}1l,lxL(eAv&3`MG><dJW1GOX9s71z&B0M?' );
define( 'AUTH_SALT',        ':SQ~$+b+u>^BX7?lh^%[=3SEKVck{x TstX<5pg*;j*2tzm&2P~Iv]Nz&]^TDTVD' );
define( 'SECURE_AUTH_SALT', '<O N]HERQvr2Ub!eTZX}^T}[1beIt&e]?|-)Yy~CO4e<3qjT->EavOv]9HfP4&=D' );
define( 'LOGGED_IN_SALT',   'WG=oP5QPO,i:k~h#~;HTYVI/|w!,f Z^PKf[j|*^WsV QzStVzA+|.C.b3UYl).^' );
define( 'NONCE_SALT',       'HfiEt}FKfl#D,hjF_iSP:;|0:>%Qwd3=SZ_rhlH1BnpM[oC*Wt:h;wjXjR=Z:i`D' );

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
