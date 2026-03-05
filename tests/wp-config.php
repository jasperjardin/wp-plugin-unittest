<?php

/* Path to the WordPress codebase you'd like to test. Add a forward slash in the end. */
define('ABSPATH', dirname(dirname(__FILE__)) . '/wordpress/');

/*
 * Path to the theme to test with.
 *
 * The 'default' theme is symlinked from test/phpunit/data/themedir1/default into
 * the themes directory of the WordPress installation defined above.
 */
define('WP_DEFAULT_THEME', 'default');

// Test with multisite enabled.
// Alternatively, use the tests/phpunit/multisite.xml configuration file.
// define( 'WP_TESTS_MULTISITE', true );

// Force known bugs to be run.
// Tests with an associated Trac ticket that is still open are normally skipped.
// define( 'WP_TESTS_FORCE_KNOWN_BUGS', true );

// Test with WordPress debug mode (default).
define('WP_DEBUG', true);

// ** MySQL settings ** //

// This configuration file will be used by the copy of WordPress being tested.
// wordpress/wp-config.php will be ignored.

// WARNING WARNING WARNING!
// These tests will DROP ALL TABLES in the database with the prefix named below.
// DO NOT use a production database or one that is shared with something else.

define('DB_NAME', getenv('WP_DB_NAME') ?: 'wordpress_test');
define('DB_USER', getenv('WP_DB_USER') ?: 'root');
define('DB_PASSWORD', getenv('WP_DB_PASS') ?: 'root');
define('DB_HOST', getenv('WP_DB_HOST') ?: 'localhost');
define('DB_CHARSET', 'utf8');
define('DB_COLLATE', '');

/**#@+
 * Authentication Unique Keys and Salts.
 *
 * Change these to different unique phrases!
 * You can generate these using the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}
 */
define('AUTH_KEY',         '+|?n3a$4[#[qj]s]a~7{/a:bc0ZkfjG,0n`IC;U_gJ.M:`#6c+P8`}|w.Cruh1{=');
define('SECURE_AUTH_KEY',  'Yn0Ft.Qx/O@f3=EHy5EML:|m-u%ZJKyOqeZ}UPKus.];/9M=RrI|U-nj%kXPu.L$');
define('LOGGED_IN_KEY',    'Q&#(+E_C|[ {7jV;Me%7`9RG>`uFL0;+Yghp7%w,%-5mCF/=pIqGx5VW!T*/r-y|');
define('NONCE_KEY',        'LtL)|_i&|AR@g@XaABx~?<{A)+)W?L+K4p-Omy}Gb-eQA1~<nXhs=2[c#8;3w@}*');
define('AUTH_SALT',        ',wr_/eP-HVyn! M}CjFM7k<c.0,#zB5Yo@H{>/I4}i,iIy$/}ruw%9Lq~t[k6f*j');
define('SECURE_AUTH_SALT', 'ix]`H+Ai^ePs,DV;R|Q.@KE>O-1`$W|O)a4|cl29K?}8ML7<$y[)ludxr?AyF{c$');
define('LOGGED_IN_SALT',   ' >{Ut:e&skF(Ox$u-aWoKOZ`n4&g>C&GoU#2X;,2i`N-3XJy[)6+(c;=.l6y>30$');
define('NONCE_SALT',       'K+#%d/|EkD>L^w-x*aEyn@q27rE*%M0sX<hY3`=0Lv($T7IOV}NlpG@ZuHP3u5|W');

$table_prefix = 'tests_';   // Only numbers, letters, and underscores please!

define('WP_TESTS_DOMAIN', 'example.org');
define('WP_TESTS_EMAIL', 'admin@example.org');
define('WP_TESTS_TITLE', 'Test Blog');

define('WP_PHP_BINARY', 'php');

define('WPLANG', '');
