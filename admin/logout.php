<?php
if (!defined('BASE')) {
    $_base = rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'])), '/');
    define('BASE', $_base === '.' ? '' : $_base);
}
if (session_status() === PHP_SESSION_NONE) session_start();
session_destroy();
header('Location: ' . BASE . '/admin/login');
exit;
