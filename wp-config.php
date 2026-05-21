<?php
define('WP_TOOLKIT_API_TOKEN', 'eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzUxMiJ9.eyJpc3MiOiJlNmEyMzI1MS01MmRmLTQ2M2UtOTEzOS1lYTQ3OTU4NzM4YWEiLCJuYmYiOjE3NzkzMTY2ODcuMjkwMDg4LCJleHAiOjE3Nzk0MDMwODcuMjkwMDg4LCJqdGkiOiJkM2RiZGU1ZC0zM2ZlLTQ2MGYtYjNkMi1hZGJhYzNmNzc1MDgiLCJpbnN0YWxsYXRpb25JZCI6NjgsImFwaVVybCI6Imh0dHBzOi8vbG9jYWxob3N0OjIwODMvYXBpL3dwdGsvd3B0L2luZGV4LnBocCIsInVzZXJHdWlkIjoiMzQyZjhlYTMtMmEyMC00MDVmLThkZjctZDRjNDFhODE5MjA4In0.qG4PyTMWa6t4iTY9lvfSIfXde7AeEQpzjBsPpFvV8piLkQkL4t7MpbJsR8sLvVQ0iO3GgG_KYeJAVVnLyeh6KFt7IxHyeUUfQNWwvw1QNd4xo7TKQDUogEEcSlWvT-Y4nbGzYomGaoE7sYbZTBLgIyKbkncbVmAJ2oyl9fEJV6ihfU8f9iQN5K-h1fr_v5BWos_3M2k0HxK9py9EQcoURk13bI8QvXLCgbVssoGyC6kZS8BHs6uGvp0cxTrwycafnXHFh7obAUxT2ocBBQbcRWnJT49RKqpO6LYBK1rOdiKO_d5G_1gEaDIZHFwI3IoTrJ8nWMBVomO5p7iXPYqTSX-ltCuYef37P2CqgHo5IhFSc6YvKhyRFdrX9zhLVf83p7n4O4sMJw8rD_TmUcHWDifh6-uZx2jFXICS1Uj802VEITVyA4LXIjaAC-xbeqmChAB2oogFe-ywYBJAfCwqJNARACfd8MGbvEjQ_OFRIBVWKMrit4fDlAhOhk8oNXsYbxW1KFnFeszxWZL9nSwUW-BdDn31OZmLKsJbjEvXoHDFIhX_VqHY0LobtFI05w6Ktwnkj_JbJeKzn4qjCx-hNybk287Rm1ITTUzutHV9vUJBix9PyhR3yd0R5wuOLo0BDo-k3EuUBVLb1mAZGixxrJ-sixwFfjWyZ_9caUe5PJ8');
define('WP_HOME','https://crdvietnam.org');
define('WP_SITEURL','https://crdvietnam.org');
define('WP_AUTO_UPDATE_CORE', 'minor');
/**
 * The base configurations of the WordPress.
 *
 * This file has the following configurations: MySQL settings, Table Prefix,
 * Secret Keys, and ABSPATH. You can find more information by visiting
 * {@link https://codex.wordpress.org/Editing_wp-config.php Editing wp-config.php}
 * Codex page. You can get the MySQL settings from your web host.
 *
 * This file is used by the wp-config.php creation script during the
 * installation. You don't have to use the web site, you can just copy this file
 * to "wp-config.php" and fill in the values.
 *
 * @package WordPress
 */

$domain = $_SERVER['HTTP_HOST'];
$domain = str_replace('www.', '', $domain);

// ** MySQL settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define('DB_NAME', 'nhcrd5fs_crd2025');

/** MySQL database username */
define('DB_USER', 'nhcrd5fs_websama');

/** MySQL database password */
define('DB_PASSWORD', '8wc,S@coFl-k');

/** MySQL hostname */
define('DB_HOST', 'localhost');

/** Database Charset to use in creating database tables. */
define('DB_CHARSET', 'utf8mb4');

/** The Database Collate type. Don't change this if in doubt. */
define('DB_COLLATE', '');


if (isset($_SERVER['HTTP_X_SSL']) or
    (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) and $_SERVER['HTTP_X_FORWARDED_PROTO'] == 'https'))
	$_SERVER['HTTPS'] = 'on';
$proto = (isset($_SERVER['HTTPS']) and $_SERVER['HTTPS'] == 'on') ? 'https' : 'http';

define('WP_SITEURL', $proto.'://'.$_SERVER['HTTP_HOST']);
define('WP_HOME', $proto.'://'.$_SERVER['HTTP_HOST']);

/**#@+
 * Authentication Unique Keys and Salts.
 *
 * Change these to different unique phrases!
 * You can generate these using the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}
 * You can change these at any point in time to invalidate all existing cookies. This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define('AUTH_KEY',         '_v31d(@4Oi&+-pAcW j3>GChX6Qngq)Ie9<ZsxEYa0yu.hoR}odOCIC*+~j,OZp ');
define('SECURE_AUTH_KEY',  '{tj]igo5F/P^)9v/J#b[-:h.TM6D5ow=!FFG_~6MY|f}0p6YZ+T)[g,eH}y+@]T+');
define('LOGGED_IN_KEY',    '.8Jg^* d>egRE0-mS(l!dWzis=!Q!JyoMnn:O)Z{1E#[IrlG?]F[*` 93N>iq^/:');
define('NONCE_KEY',        '+ L&o=.dB+eqLHO|KNg-3|U(1uj],>rHY?Q]Vj]bhy*^G8EDHI9{#Q2|Y&xJ3?HQ');
define('AUTH_SALT',        'P>BwkjFkqTGhr5 76B-QboP_ZY;G-]=FFJCcR@n~H;o#eHKosnG+#zIXa+[I}j-#');
define('SECURE_AUTH_SALT', '*%e$*xv*i,jF4!D+wr@T{vr61K|5A:^4T}ulpu8ap9@}6*4-tM?$jo,gH H+$mcm');
define('LOGGED_IN_SALT',   '3[--THr%5J<tc-a=PBdPKoop^s|k`XuUI+QcX-x+N,@(mln*L#6U,#$%;q^G9)?c');
define('NONCE_SALT',       'QMa!F[&@j72UM&gv%|);PL=.~JW_[c|k~;},JLRle||>3YuUV-Z_x/Ny[Y^:Qn</');

/**#@-*/

/**
 * WordPress Database Table prefix.
 *
 * You can have multiple installations in one database if you give each a unique
 * prefix. Only numbers, letters, and underscores please!
 */
$table_prefix  = 'wp4w_';

define('WP_MEMORY_LIMIT', '128M');
define( 'WP_MAX_MEMORY_LIMIT', '128M' );

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 */
define('WP_DEBUG', false);
define('DISALLOW_FILE_EDIT',false);
define('DISALLOW_FILE_MODS',false);
define('WP_POST_REVISIONS', false );
/* That's all, stop editing! Happy blogging. */

/** Absolute path to the WordPress directory. */
if ( !defined('ABSPATH') )
	define('ABSPATH', dirname(__FILE__) . '/');

/** Sets up WordPress vars and included files. */
require_once(ABSPATH . 'wp-settings.php');
