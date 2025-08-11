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
define('DB_NAME', 'wplab');

/** Database username */
define('DB_USER', 'dblab');

/** Database password */
define('DB_PASSWORD', 'db1234');

/** Database hostname */
define('DB_HOST', 'localhost');

/** Database charset to use in creating database tables. */
define('DB_CHARSET', 'utf8mb4');

/** The database collate type. Don't change this if in doubt. */
define('DB_COLLATE', '');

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
define('AUTH_KEY',         'ekYUf[7p]k*f%1{`%S~om9`Q=>4 ra4Ud@DD<JuM1ldoxJ$/DDr &!Fp2&;L!}9v');
define('SECURE_AUTH_KEY',  'Nvr|?u29moP)3f@~oFpkR+Q&Q@lyM*yjOTpS}[5Tu|RYva1g:I!ZJnrfG[am`[Oj');
define('LOGGED_IN_KEY',    'Jr)>+Z:g7=)Ghg&Aipbg.wZ=>,i#Yw9{|sRvS2^4D]qfInMR$K(Wo#aTdZuXu]LB');
define('NONCE_KEY',        '@JFUl5@4|SFALi`lNg4FiQeecM+EF#}b!VO91KL@;8UE-X?]<PJaz)kXVy{OA9nB');
define('AUTH_SALT',        'vr{$&I?Z.N)!4c/1x;QaZx30}$KT(uLJ:[XN<-F!uG/^/+-VLJn]1][vMc$Z&P~$');
define('SECURE_AUTH_SALT', 'RsYl6DfK;.~//t7MEhZnu7 ZpynY.t3Ln]x+:5-6z~s[:`3cnDEbao]O8d_)d~.<');
define('LOGGED_IN_SALT',   'cMWa!)!]VBY4Oa-OttNo.I0Hajo,/0G:zG0n<aA]K{Yc+(gw5uNG2cE^a!2$k41{');
define('NONCE_SALT',       ' (s GkfHov@1satfq.+Lu,}^43i^i(T6*lySCQMcq!EN#x}W~yFGX8[&)4=RMX_3');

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
$table_prefix = 'wplab';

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
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if (! defined('ABSPATH')) {
    define('ABSPATH', __DIR__ . '/');
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
