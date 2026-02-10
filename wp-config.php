<?php
define('DB_NAME', 'wordpress');
define('DB_USER', 'wpuser');
define('DB_PASSWORD', 'Fullsail1!');
define('DB_HOST', 'localhost');

define('DB_CHARSET', 'utf8');
define('DB_COLLATE', '');

define('AUTH_KEY',         'put-your-key-here');
define('SECURE_AUTH_KEY',  'put-your-key-here');
define('LOGGED_IN_KEY',    'put-your-key-here');
define('NONCE_KEY',        'put-your-key-here');
define('AUTH_SALT',        'put-your-key-here');
define('SECURE_AUTH_SALT', 'put-your-key-here');
define('LOGGED_IN_SALT',   'put-your-key-here');
define('NONCE_SALT',       'put-your-key-here');

$table_prefix = 'wp_';

define('WP_DEBUG', false);

if ( !defined('ABSPATH') )
    define('ABSPATH', dirname(__FILE__) . '/');

require_once(ABSPATH . 'wp-settings.php');
