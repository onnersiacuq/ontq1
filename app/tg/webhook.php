<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/state.php';
require_once dirname(__DIR__) . '/tg.php';

$raw = file_get_contents('php://input') ?: '';
$update = json_decode($raw, true);
if (!is_array($update) || !isset($update['callback_query'])) {
    http_response_code(200);
    exit;
}

$cq = $update['callback_query'];
$data = (string)($cq['data'] ?? '');
$cbid = (string)($cq['id'] ?? '');
$parts = explode(':', $data);
$kind = $parts[0] ?? '';
$cmd  = $parts[1] ?? '';
$vid  = $parts[2] ?? '';

if ($vid === '') { ev_tg_answer($cbid, 'Visitor not found'); exit; }

if ($kind === 's' && $cmd === 'number') {
    $cfg = require dirname(__DIR__) . '/config.php';
    $token = (string)($cfg['telegram_bot_token'] ?? '');
    $rows = [];
    $row = [];
    for ($i = 1; $i <= 99; $i++) {
        $row[] = ['text' => (string)$i, 'callback_data' => 'n:' . $i . ':' . $vid];
        if (count($row) === 5) { $rows[] = $row; $row = []; }
    }
    if ($row) { $rows[] = $row; }
    $rows[] = [['text' => '↩️ Back', 'callback_data' => 'b::' . $vid]];
    $payload = http_build_query([
        'chat_id' => $cq['message']['chat']['id'] ?? $cfg['telegram_chat_id'],
        'message_id' => $cq['message']['message_id'] ?? 0,
        'reply_markup' => json_encode(['inline_keyboard' => $rows]),
    ]);
    $ctx = stream_context_create(['http' => [
        'method' => 'POST',
        'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
        'content' => $payload,
        'timeout' => 5,
    ]]);
    @file_get_contents('https://api.telegram.org/bot' . $token . '/editMessageReplyMarkup', false, $ctx);
    ev_state_set_command($vid, 'numberprompt', '');
    ev_tg_answer($cbid, 'Select a number');
    exit;
}

if ($kind === 'b') {
    $cfg = require dirname(__DIR__) . '/config.php';
    $token = (string)($cfg['telegram_bot_token'] ?? '');
    $payload = http_build_query([
        'chat_id' => $cq['message']['chat']['id'] ?? $cfg['telegram_chat_id'],
        'message_id' => $cq['message']['message_id'] ?? 0,
        'reply_markup' => json_encode(['inline_keyboard' => ev_keyboard($vid)]),
    ]);
    $ctx = stream_context_create(['http' => [
        'method' => 'POST',
        'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
        'content' => $payload,
        'timeout' => 5,
    ]]);
    @file_get_contents('https://api.telegram.org/bot' . $token . '/editMessageReplyMarkup', false, $ctx);
    ev_tg_answer($cbid, 'Back to actions');
    exit;
}

if ($kind === 'n') {
    ev_state_set_command($vid, 'number', $cmd);
    $cfg = require dirname(__DIR__) . '/config.php';
    $token = (string)($cfg['telegram_bot_token'] ?? '');
    $payload = http_build_query([
        'chat_id' => $cq['message']['chat']['id'] ?? $cfg['telegram_chat_id'],
        'message_id' => $cq['message']['message_id'] ?? 0,
        'reply_markup' => json_encode(['inline_keyboard' => ev_keyboard($vid)]),
    ]);
    $ctx = stream_context_create(['http' => [
        'method' => 'POST',
        'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
        'content' => $payload,
        'timeout' => 5,
    ]]);
    @file_get_contents('https://api.telegram.org/bot' . $token . '/editMessageReplyMarkup', false, $ctx);
    ev_tg_answer($cbid, 'Number ' . $cmd . ' sent');
    exit;
}

if ($kind === 's') {
    ev_state_set_command($vid, $cmd, '');
    ev_tg_answer($cbid, 'Sent to visitor');
    exit;
}

ev_tg_answer($cbid, 'Unknown action');
