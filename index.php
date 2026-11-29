<?php
declare(strict_types=1);

$root = dirname(__DIR__) . '/app';
date_default_timezone_set('UTC');
ini_set('display_errors', '0');
error_reporting(E_ALL & ~E_DEPRECATED);

$path = parse_url((string)($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH);
$path = rawurldecode((string)$path);
if ($path === '' || $path === false) { $path = '/'; }
$rel = ltrim(str_replace('\\', '/', $path), '/');

if (preg_match('#(^|/)\.\.(/|$)#', $rel)) { http_response_code(403); exit('Forbidden'); }
if (preg_match('#(^|/)(config|state|tg)\.php$#i', $rel)) { http_response_code(403); exit('Forbidden'); }

$file = $root . '/' . $rel;
if ($rel === '' || is_dir($file)) { $file = rtrim($file, '/') . '/index.php'; }
if (!is_file($file) && is_file($file . '.php')) { $file .= '.php'; }
if (!is_file($file)) { http_response_code(404); exit('Not found'); }

if (!preg_match('/\.php$/i', $file)) {
    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    $mime = [
        'css' => 'text/css; charset=utf-8', 'js' => 'application/javascript; charset=utf-8',
        'json' => 'application/json; charset=utf-8', 'svg' => 'image/svg+xml',
        'png' => 'image/png', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg',
        'webp' => 'image/webp', 'gif' => 'image/gif', 'ico' => 'image/x-icon',
        'pdf' => 'application/pdf', 'txt' => 'text/plain; charset=utf-8',
    ];
    header('Content-Type: ' . ($mime[$ext] ?? 'application/octet-stream'));
    readfile($file);
    exit;
}

$_SERVER['SCRIPT_FILENAME'] = $file;
$_SERVER['SCRIPT_NAME'] = '/' . $rel;
$_SERVER['PHP_SELF'] = '/' . $rel;
chdir(dirname($file));
include $file;
