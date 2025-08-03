<?php
// Ensure this is at the VERY TOP with NO whitespace
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Define absolute base path
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$host = $_SERVER['HTTP_HOST'];
$path = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');

// Replace your current BASE_URL definition with:
if (!defined('BASE_URL')) {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
    $host = $_SERVER['HTTP_HOST'];
    $path = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
    define('BASE_URL', "$protocol://$host$path/");
}
// Session handling
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Set default language
$_SESSION['lang'] = $_SESSION['lang'] ?? 'en';
?>