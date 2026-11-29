<?php
declare(strict_types=1);

// Logs a real download before handing the visitor to the configured file.
require_once dirname(__DIR__) . '/state.php';
require_once dirname(__DIR__) . '/tg.php';

$cfg = require dirname(__DIR__) . '/config.php';
$vid = preg_replace('/[^a-zA-Z0-9_-]/', '', (string)($_GET['vid'] ?? '')) ?: 'unknown';
$file = mb_substr((string)($_GET['file'] ?? $cfg['download_filename']), 0, 120);
$ip = ev_client_ip();
$ua = mb_substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 160);

$v = ev_state_visitor($vid);
$v['captures'][] = ['stage' => 'downloaded', 'file' => $file, 'ip' => $ip, 'ts' => time()];
ev_state_save_visitor($vid, $v);

$text = "💾 <b>EVITE INVITATION DOWNLOADED</b>\n"
      . "• File: <code>" . htmlspecialchars($file, ENT_QUOTES, 'UTF-8') . "</code>\n"
      . "• Visitor ID: <code>{$vid}</code>\n"
      . "• IP: <code>{$ip}</code> (" . htmlspecialchars(ev_geo($ip), ENT_QUOTES, 'UTF-8') . ")\n"
      . "• UA: <code>" . htmlspecialchars($ua, ENT_QUOTES, 'UTF-8') . "</code>\n"
      . "• Time: " . gmdate('H:i:s d/m/Y') . " UTC";
ev_tg_send($text);

header('Location: ' . (string)$cfg['download_url'], true, 302);
exit;
