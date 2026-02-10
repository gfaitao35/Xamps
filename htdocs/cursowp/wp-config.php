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
define('WP_DEBUG_DISPLAY', false);

define( 'DB_NAME', 'cursowp' );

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
define( 'AUTH_KEY',         'qL%:o9K~Sg(xHA.y 8v3;*XC,<8y)2sM}S|S|^pnwD3 -{9~VY1tXH>#@kS7Vn6Y' );
define( 'SECURE_AUTH_KEY',  'L1g9?F^hS= 3_n}~2S=0]v@f#RD+QO_X0b[^UiN`rZwo2Ux=|I1kGP<162t. )7-' );
define( 'LOGGED_IN_KEY',    'i#s,}i)=&nDH|fc0I+@Q=-iA!]Nv#OMxOVesi|_`)@YG<oP(Jr+9#V2pm]#S%HB_' );
define( 'NONCE_KEY',        'Z-xTFR$D^sR>W<z`(:d#U=H42iloH}#(eA3S?x+PR^.^ eG$(2.G5Og!o(Spr+- ' );
define( 'AUTH_SALT',        'uC6qFB[lp<dd!,?-J|-Qy}KUsTmt]kh!(Mo[-4$CE]zTp-[TbMJRkvmo>6D-&m4`' );
define( 'SECURE_AUTH_SALT', 'h*&nb-A[aTjgCYk25ZA!YHLk1yn-Wps(Q<6I Zd2?z.X+vrC#|SRuJ!!a!5[u.Yb' );
define( 'LOGGED_IN_SALT',   'dg#$=mM$wGxFSm!3_bSeB.~#,PB)ZWoKTE3-kuG>ud!OMW,)`strmd_h2/({o/@ ' );
define( 'NONCE_SALT',       '@D,|]W+B73;yUxn^to!^<E22oC{2GcTDL~vpf7Z}dfj=Uv.V-PE.#3@{M%y*AV(!' );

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
$table_prefix = 'fy_';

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
