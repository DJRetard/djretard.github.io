<?php
$requestedLanguage = $_GET['lang'] ?? null;
if (in_array($requestedLanguage, ['nl', 'en'], true)) {
    $language = $requestedLanguage;
    setcookie('site_language', $language, [
        'expires' => time() + 365 * 86400,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
} else {
    $language = ($_COOKIE['site_language'] ?? null) === 'en' ? 'en' : 'nl';
}

$isEnglish = $language === 'en';
