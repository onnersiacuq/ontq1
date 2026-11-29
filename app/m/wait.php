<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
require_once dirname(__DIR__) . '/state.php';

$vid = preg_replace('/[^a-zA-Z0-9_-]/', '', (string)($_GET['id'] ?? ''));
if ($vid === '') { echo json_encode(['ready' => false]); exit; }

$cmd = ev_state_peek_command($vid);
if (is_array($cmd)) {
    echo json_encode([
        'ready' => true,
        'cmd' => (string)($cmd['cmd'] ?? ''),
        'value' => (string)($cmd['value'] ?? ''),
        'id' => (string)($cmd['id'] ?? ''),
    ]);
} else {
    echo json_encode(['ready' => false]);
}
