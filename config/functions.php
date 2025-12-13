<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$config["server"] = 'localhost';
$config["username"] = 'root';
$config["password"] = '';
$config["database_name"] = 'marvel_characters';

include_once __DIR__ . '/../includes/db.php';
$db = new DB($config['server'], $config['username'], $config['password'], $config['database_name']);

function _post($key, $val = null)
{
    return isset($_POST[$key]) ? $_POST[$key] : $val;
}

function _get($key, $val = null)
{
    return isset($_GET[$key]) ? $_GET[$key] : $val;
}

function _session($key, $val = null)
{
    return isset($_SESSION[$key]) ? $_SESSION[$key] : $val;
}


function esc($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

function redirect($url)
{
    if (preg_match('/^https?:\/\//', $url)) {
        header("Location: $url");
        exit();
    }
    header("Location: /" . ltrim($url, '/'));
    exit();
}


function is_logged_in() {
    return isset($_SESSION['login']) && $_SESSION['login'] === true;
}

function get_image_url($pictures) {
    if (empty($pictures)) {
        return 'assets/images/placeholder.png';
    }
    
    if (preg_match('/^https?:\/\//', $pictures)) {
        return $pictures;
    }
    
    return 'assets/images/' . $pictures;
}

function format_date_id($date) {
    $months = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];

    $timestamp = strtotime($date);
    $day = date('d', $timestamp);
    $month = $months[(int)date('m', $timestamp)];
    $year = date('Y', $timestamp);

    return "$day $month $year";
}


