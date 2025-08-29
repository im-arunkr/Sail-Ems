<?php
// config.php
function load_env($path) {
    if (!file_exists($path)) return;
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || strpos($line, '#') === 0) continue;
        if (!strpos($line, '=')) continue;
        list($name, $val) = explode('=', $line, 2);
        $name = trim($name);
        $val = trim($val);
        $val = trim($val, " ");
        putenv("$name=$val");
        $_ENV[$name] = $val;
        $_SERVER[$name] = $val;
    }
}
load_env(__DIR__.'/.env');

define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_NAME', getenv('DB_NAME') ?: 'employee_akpoly');

define('APP_ENV', getenv('APP_ENV') ?: 'production');
define('APP_TIMEZONE', getenv('APP_TIMEZONE') ?: 'UTC');
