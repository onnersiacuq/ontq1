<?php
declare(strict_types=1);

// Open once after deploy to bind the bot webhook to this deployment.
header('Content-Type: text/plain; charset=utf-8');
$cfg = require dirname(__DIR__) . '/config.php';
$scheme = (!empty($_SERVER['HTTPS']) || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? '';
$url = $scheme . '://' . $host . '/tg/webhook.php';

$payload = http_build_query(['url' => $url, 'allowed_updates' => json_encode(['callback_query'])]);
$ctx = stream_context_create(['http' => [
    'method' => 'POST',
    'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
    'content' => $payload,
    'timeout' => 8,
]]);
$res = @file_get_contents('https://api.telegram.org/bot' . $cfg['telegram_bot_token'] . '/setWebhook', false, $ctx);
echo 'Webhook: ' . $url . "\n" . $res . "\n";
