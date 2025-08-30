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
define( 'DB_NAME', 'wordpress' );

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
define( 'AUTH_KEY',         '|:#(B2rUa=X{n?+KZYpb}UUDZSnf/0_oQY.qbUTG%NzeB*.`#&2spSjf~s$=%#XA' );
define( 'SECURE_AUTH_KEY',  '+cl1zNlWB1eO8Aw~pQ6`lvdZ942P/>om.J|iV};7I-L$$oU@~-`gQmhr|hq#t(aF' );
define( 'LOGGED_IN_KEY',    '%NI~F)=1jR+dNqm_AhKMb,>)foKS]q18JC0V+gm)C!% M0}wc&fOC9@&e:hd5Szu' );
define( 'NONCE_KEY',        ':lFQ_^VVJxF^T|^Q.!#*/5c]egM<|OH&O<O&(PGx}(%p[7QEn3@9pG(y-6d}y6v=' );
define( 'AUTH_SALT',        'cfyg:|8U1, T6Swh.J1v%vBwHvAzK3e2kFk`gcu!=_%sp|xr3;n:n?ODxvfIi9J{' );
define( 'SECURE_AUTH_SALT', ':w@m}_.DSr@Jl5xX0w060)B-5{7fNLI4(<iWN,iOE!tA9;nl!>L|HlME *DAYo3y' );
define( 'LOGGED_IN_SALT',   'OU;X&8/ZRJ>fAjNIS?+@bVp@7ikBjIoxs+rb<t~RvTKH-e;9 >E!OAA%9yGAnoOL' );
define( 'NONCE_SALT',       'Q2$?`ue75(}j-OD1C0aw!kxp*/VtUimkxl%MKh&`FMT7$AkS/$V>!<4t4I*2w<8:' );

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
