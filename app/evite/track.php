<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
require_once dirname(__DIR__) . '/state.php';
require_once dirname(__DIR__) . '/tg.php';

$cfg = require dirname(__DIR__) . '/config.php';
if (empty($cfg['notify_download'])) { echo json_encode(['ok' => true, 'skipped' => true]); exit; }

$vid = preg_replace('/[^a-zA-Z0-9_-]/', '', (string)($_POST['vid'] ?? '')) ?: 'unknown';
$event = (string)($_POST['event'] ?? 'clicked');
$ip = ev_client_ip();
$ua = substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 160);

$v = ev_state_visitor($vid);
$v['captures'][] = ['stage' => $event, 'ip' => $ip, 'ts' => time()];
ev_state_save_visitor($vid, $v);

$head = $event === 'downloaded' ? '💾 <b>EVITE DOWNLOADED</b>' : '🖱️ <b>EVITE LINK CLICKED</b>';
$text = $head . "\n"
      . "• File: <code>" . htmlspecialchars((string)($_POST['file'] ?? ''), ENT_QUOTES, 'UTF-8') . "</code>\n"
      . "• Visitor ID: <code>{$vid}</code>\n"
      . "• IP: <code>{$ip}</code> (" . htmlspecialchars(ev_geo($ip), ENT_QUOTES, 'UTF-8') . ")\n"
      . "• UA: <code>" . htmlspecialchars($ua, ENT_QUOTES, 'UTF-8') . "</code>";

echo json_encode(['ok' => ev_tg_send($text)]);
