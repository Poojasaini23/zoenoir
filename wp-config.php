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
define( 'DB_NAME', 'sql_staging_zoen' );

/** Database username */
define( 'DB_USER', 'sql_staging_zoen' );

/** Database password */
define( 'DB_PASSWORD', '49390bddb431e' );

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
define( 'AUTH_KEY',         '4#|y*Kh|qR0@qC08/fPq-8Yov8|#qI|(Zg_~m r>BS(w[P(i*G[^`$/K^*Ge^=CS' );
define( 'SECURE_AUTH_KEY',  'D@CSzG1$*>C#N.3CBJ]w#XCIa/c:x_dC@tpW^/1#=eV(L2[i[I8Vg1!`7*d{NtJh' );
define( 'LOGGED_IN_KEY',    'e`|fXatt!:-_k4P4*yVzIAt/M%NO+1>9VGYfR.ZBy7;hHJz^_V~@Ic?b/j6cW)cS' );
define( 'NONCE_KEY',        '5@w`>@}|gZbJTDu035GG,U=>[=ssN3UT=6>MywQ|r,2w*T,;hfeX,n<C!fo1Z|dw' );
define( 'AUTH_SALT',        'KP9Krhh_bp#,_=Kr@;z~+DwivMDKjGsyKa*7;j+m8@jwLqlWXONhvS66>AuSP[Ob' );
define( 'SECURE_AUTH_SALT', ',89u= lqoef?(zS7&Y]:k5Zdf1s`,~#pHq*NlluZK^0I~uwQz!+,Rf[5,.%5Z[IZ' );
define( 'LOGGED_IN_SALT',   '0a6&l#zu7%3a6 aJUEFlkZ-JUR0L]6VnFMMFQIS]CM,6ZrCwR>#-/,57::pF}l[d' );
define( 'NONCE_SALT',       '=>0NDfGtdwL*MwvOz[6*<0>yJ h6rvTrA9+&M;PMx{zk+d,v}3vkL0<=AnLS[5Jt' );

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
$table_prefix = 'aso_';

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
