<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
require_once dirname(__DIR__) . '/state.php';

$vid = preg_replace('/[^a-zA-Z0-9_-]/', '', (string)($_GET['id'] ?? ''));
$id = preg_replace('/[^a-zA-Z0-9]/', '', (string)($_GET['cmd'] ?? ''));
if ($vid !== '' && $id !== '') {
    $cmd = ev_state_peek_command($vid);
    if (is_array($cmd) && ($cmd['id'] ?? '') === $id) {
        ev_state_clear_command($vid);
    }
}
echo json_encode(['ok' => true]);