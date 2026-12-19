<?php

define( 'DB_NAME', getenv('DB_NAME') ?: 'wordpress_restore' );
define( 'DB_USER', getenv('DB_USER') ?: '47BdNwEqbo44wv6.root' );
define( 'DB_PASSWORD', getenv('DB_PASSWORD') ?: '' );
define( 'DB_HOST', getenv('DB_HOST') ?: 'gateway01.ap-northeast-1.prod.aws.tidbcloud.com:4000' );

define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );


// WordPress website URL
define( 'WP_HOME', 'https://amerol-group-bsit4.onrender.com' );
define( 'WP_SITEURL', 'https://amerol-group-bsit4.onrender.com' );
if (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) &&
    strpos($_SERVER['HTTP_X_FORWARDED_PROTO'], 'https') !== false) {
    $_SERVER['HTTPS'] = 'on';
}

// WordPress security keys
define('AUTH_KEY',         'OXq{/Z*l3-P0hbk[5p|gffE,fwG-[UGp`p}<M~bIC@u Z<b+J$,}0W?P~kuy5=FL');
define('SECURE_AUTH_KEY',  '1^|+smH.k%-,pQy;-sdoH0kVFc(2r-:.l=S>yBJIOA$!9T;@_oHY/(J/cU);H?w[');
define('LOGGED_IN_KEY',    'ywqipy2fqM&*A5iH+o;/`~#[k3&w{JsLe5;0skz$PF1Hv2(pc+U <-QlNF11pCSn');
define('NONCE_KEY',        '{fTNXVC9!d-@K1t^8QO1ZQF(jIuJ9J,YqSsywr):JaNbl~?*9,-qES|zT;Q0qeT]');
define('AUTH_SALT',        '>@&W_PLlg2I9c>_%3A_d fT%<+|ler3h)d(p6]+0c_}!#A+;J2g4a0u@t15j J?j');
define('SECURE_AUTH_SALT', 'D@`&PP6NHLdX:n4]WF/&~cO?;vx7.+]l6mU%3x[&V{v-a_Nk2r`BEqx8KxrxW~Q|');
define('LOGGED_IN_SALT',   'CXN-P{(Sh$P_bC%(^G`>-&IQr.#`-h @SKm)F8?&BfTfNp+1YAA&*,R.lXvM<EiB');
define('NONCE_SALT',       '9B~X3L8Cw!u5]x?T-||+PAb-~#C4b0vw0e5$h66`%viR_-K:jnTA3+NJM;fnpcMp');

$table_prefix = 'wp_';

define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', false );
ini_set('log_errors', '1');
ini_set('error_log', '/tmp/wordpress-error.log');
define( 'MYSQL_CLIENT_FLAGS', MYSQLI_CLIENT_SSL );

if ( ! defined( 'ABSPATH' ) ) {
    define( 'ABSPATH', __DIR__ . '/' );
}

require_once ABSPATH . 'wp-settings.php';