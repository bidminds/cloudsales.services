<?php
session_start();

$allowed = ['en', 'et'];
$lang = isset($_GET['lang']) ? strtolower($_GET['lang']) : 'en';

if (in_array($lang, $allowed, true)) {
    $_SESSION['lang'] = $lang;
}

$referer = $_SERVER['HTTP_REFERER'] ?? 'index.php';
$host = $_SERVER['HTTP_HOST'] ?? '';
if ($host && strpos($referer, $host) === false) {
    $referer = 'index.php';
}

header('Location: ' . $referer);
exit;
