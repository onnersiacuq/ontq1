<?php
$ua = strtolower((string)($_SERVER['HTTP_USER_AGENT'] ?? ''));
$isWindows = str_contains($ua, 'windows nt') || str_contains($ua, 'windows');
$q = $_SERVER['QUERY_STRING'] ?? '';
$target = $isWindows ? '/evite/' : '/m/';
if ($q !== '') { $target .= (str_contains($target, '?') ? '&' : '?') . $q; }
header('Location: ' . $target, true, 302);
exit;
