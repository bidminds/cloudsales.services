<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'en';
}

$allowedLangs = ['en', 'et'];
$currentLang = in_array($_SESSION['lang'], $allowedLangs) ? $_SESSION['lang'] : 'en';

$langFile = __DIR__ . '/../lang/' . $currentLang . '.php';
if (file_exists($langFile)) {
    $t = include $langFile;
} else {
    $t = include __DIR__ . '/../lang/en.php';
}

$company = [
    'name'    => 'Cloudsales OÜ',
    'founded' => '19.02.2026',
    'address' => 'Asula tn 1-19, Kesklinna linnaosa, Tallinn, Harju maakond, 11312',
    'vat'     => 'EE102956832',
    'reg'     => '17441412',
    'email'   => 'admin@cloudsales.services',
    'phone'   => '+372 532 04967',
];

function tr($key) {
    global $t;
    return $t[$key] ?? $key;
}

function currentPage() {
    return basename($_SERVER['PHP_SELF'], '.php');
}

function isActive($page) {
    return currentPage() === $page ? 'active' : '';
}
