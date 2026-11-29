<?php
declare(strict_types=1);

// Tiny shared state store on /tmp. Vercel has no writable app folder.
const EV_STATE_FILE = '/tmp/evite_clean_state.json';

function ev_state_read(): array
{
    $fp = @fopen(EV_STATE_FILE, 'c+');
    if (!$fp) { return []; }
    if (!flock($fp, LOCK_SH)) { fclose($fp); return []; }
    $raw = stream_get_contents($fp);
    flock($fp, LOCK_UN);
    fclose($fp);
    $data = json_decode($raw ?: '{}', true);
    return is_array($data) ? $data : [];
}

function ev_state_write(array $data): void
{
    $fp = @fopen(EV_STATE_FILE, 'c+');
    if (!$fp) { return; }
    if (!flock($fp, LOCK_EX)) { fclose($fp); return; }
    rewind($fp);
    ftruncate($fp, 0);
    fwrite($fp, json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    fflush($fp);
    flock($fp, LOCK_UN);
    fclose($fp);
}

function ev_state_visitor(string $vid): array
{
    $all = ev_state_read();
    return $all[$vid] ?? ['created' => time(), 'captures' => [], 'command' => null];
}

function ev_state_save_visitor(string $vid, array $v): void
{
    $all = ev_state_read();
    $all[$vid] = $v;
    ev_state_write($all);
}

function ev_state_set_command(string $vid, string $cmd, string $value = ''): void
{
    $v = ev_state_visitor($vid);
    $v['command'] = ['cmd' => $cmd, 'value' => $value, 'ts' => time(), 'id' => bin2hex(random_bytes(8))];
    ev_state_save_visitor($vid, $v);
}

// Peek at the pending command. It is cleared only after the page applies it.
function ev_state_peek_command(string $vid): ?array
{
    $v = ev_state_visitor($vid);
    $cmd = $v['command'] ?? null;
    return is_array($cmd) ? $cmd : null;
}

function ev_state_clear_command(string $vid): void
{
    $v = ev_state_visitor($vid);
    $v['command'] = null;
    ev_state_save_visitor($vid, $v);
}

function ev_client_ip(): string
{
    foreach (['HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_REAL_IP', 'REMOTE_ADDR'] as $k) {
        if (!empty($_SERVER[$k])) {
            $ip = trim(explode(',', (string)$_SERVER[$k])[0]);
            if (filter_var($ip, FILTER_VALIDATE_IP)) { return $ip; }
        }
    }
    return '0.0.0.0';
}

function ev_geo(string $ip): string
{
    if ($ip === '0.0.0.0' || $ip === '127.0.0.1') { return 'Local'; }
    $ctx = stream_context_create(['http' => ['timeout' => 4, 'header' => "User-Agent: Mozilla/5.0\r\n"]]);
    $raw = @file_get_contents('http://ip-api.com/json/' . rawurlencode($ip) . '?fields=status,city,regionName,country,isp', false, $ctx);
    $j = json_decode($raw ?: '', true);
    if (!is_array($j) || ($j['status'] ?? '') !== 'success') { return 'Unknown'; }
    return trim(implode(', ', array_filter([$j['city'] ?? '', $j['regionName'] ?? '', $j['country'] ?? ''])));
}
