<?php

date_default_timezone_set("asia/ho_chi_minh");
$root = realpath(dirname(__FILE__));
$domain = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '';

$url = "http://";

$root = str_replace("\\",'/',$root);
$url .= $domain;
define('BASE_URL', $url.'/');
define('MAIN_URL', 'https://mumuhotpot.net/');
define('BASE_ADMIN_URL', BASE_URL."admin/");
define('MEDIA_NAME',"/storage/app/public"); //Tên đường dẫn lưu media
define('MEDIA_PATH',str_replace('\\','/',dirname($root)  . MEDIA_NAME)); //Đường dẫn lưu media



define('MEDIA_PATH_CURRENT',str_replace('\\','/',$root . DIRECTORY_SEPARATOR));



define('MEDIA_URL', "https://mumuhotpot.net/public/media/");
define('TEMPLATES_ASSETS',BASE_URL . 'public/');

define('DB_DEFAULT_HOST','109.123.232.90');
define('DB_DEFAULT_USER','mumuhotpot2a4b');
define('DB_DEFAULT_PASSWORD','e552e424e3bf6e1c');
define('DB_DEFAULT_NAME','mumuhotpot__2a4b');
define('MAINTAIN_MODE',FALSE); //Bảo trì

define('DEBUG_MODE', TRUE);
define('CACHE_MODE', FALSE);
define('CACHE_FILE_MODE', FALSE);
define('CACHE_PREFIX_NAME','jui_');
define('MEDIA_HIDE_FOLDER', 'mcith|thumb|2019');

define('CACHE_ADAPTER','memcached');
define('CACHE_TIMEOUT_LOGIN',1800);
