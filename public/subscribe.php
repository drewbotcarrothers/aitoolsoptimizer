<?php
// Newsletter signup handler for aitoolsoptimizer.com -> Hostinger Reach public API.
// Security: API token is loaded from a config file OUTSIDE public_html (never committed to git).
declare(strict_types=1);

const REACH_API_BASE       = 'https://developers.hostinger.com/api/reach/v1';
const DEFAULT_PROFILE_UUID = 'ffd6ca6d-a01b-4644-a8e5-f975eab55d5f'; // AIToolsOptimizer Reach profile
const MIN_SECONDS          = 2;      // form must be open at least this long
const MAX_AGE              = 86400;  // ...and no more than a day
const RATE_LIMIT           = 8;      // submissions per IP...
const RATE_WINDOW          = 3600;   // ...per hour

$wantsJson = stripos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false
  || ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'fetch';

function respond(bool $ok, string $msg, int $code = 200): void {
  global $wantsJson;
  http_response_code($code);
  if ($wantsJson) {
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode(['ok' => $ok, 'message' => $msg]);
  } else {
    header('Content-Type: text/html; charset=utf-8');
    $title = $ok ? 'Subscribed — AI Tools Optimizer' : 'Could not subscribe';
    $m = htmlspecialchars($msg, ENT_QUOTES, 'UTF-8');
    echo "<!doctype html><meta charset=utf-8><meta name=viewport content='width=device-width'><title>$title</title>"
       . "<body style='font-family:system-ui;background:#070A13;color:#E6ECFF;padding:3rem;max-width:40rem;margin:auto'>"
       . "<h1>$title</h1><p>$m</p><p><a style='color:#00E5FF' href='/'>Back to AI Tools Optimizer</a></p></body>";
  }
  exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
  header('Location: /', true, 303);
  exit;
}

function clean_line(string $v, int $max): string {
  $v = preg_replace('/[\r\n\t\x00-\x1F\x7F]+/u', ' ', $v) ?? '';
  return mb_substr(trim($v), 0, $max);
}

$email  = clean_line((string)($_POST['email'] ?? ''), 254);
$source = clean_line((string)($_POST['source'] ?? 'website'), 55);
$honey  = (string)($_POST['website'] ?? '');
$ts     = (int)($_POST['ts'] ?? 0);

// Anti-spam: honeypot + form-open age check. Pretend success to honeypot bots.
if ($honey !== '') respond(true, "You're subscribed! Watch your inbox for the next issue.");
$age = time() - intdiv($ts, 1000);
if ($ts <= 0 || $age < MIN_SECONDS || $age > MAX_AGE) {
  respond(false, 'Please wait a couple of seconds and try again.', 400);
}

// Validation
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
  respond(false, 'Please enter a valid email address.', 422);
}

// Rate limit per IP (hashed), stored in temp dir.
$ip  = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$rlf = rtrim(sys_get_temp_dir(), '/') . '/aito_sub_' . hash('sha256', $ip . __FILE__) . '.json';
$now = time();
$hits = is_file($rlf) ? (json_decode((string)@file_get_contents($rlf), true) ?: []) : [];
$hits = array_values(array_filter($hits, fn($t) => is_int($t) && $t > $now - RATE_WINDOW));
if (count($hits) >= RATE_LIMIT) {
  respond(false, 'Too many signup attempts from your connection. Please try again later.', 429);
}
$hits[] = $now;
@file_put_contents($rlf, json_encode($hits), LOCK_EX);

// Load Reach credentials from outside public_html (or environment variables).
$config = [];
$configPaths = [
  dirname(__DIR__) . '/reach-config.php',
  dirname(__DIR__, 2) . '/reach-config.php',
];
foreach ($configPaths as $p) {
  if (is_file($p) && is_readable($p)) {
    $loaded = require $p;
    if (is_array($loaded)) {
      $config = $loaded;
      break;
    }
  }
}

$apiToken    = trim((string)($config['api_token'] ?? getenv('HOSTINGER_REACH_API_KEY') ?: ''));
$profileUuid = trim((string)($config['profile_uuid'] ?? getenv('HOSTINGER_REACH_PROFILE_UUID') ?: DEFAULT_PROFILE_UUID));
$tagUuids    = is_array($config['tag_uuids'] ?? null) ? array_values(array_filter($config['tag_uuids'], 'is_string')) : [];

if ($apiToken === '') {
  error_log('subscribe.php: Hostinger Reach API token not configured in reach-config.php');
  respond(false, 'Newsletter signup is being finalized. Please try again shortly.', 503);
}

function reach_request(string $method, string $path, string $token, ?array $payload = null): array {
  $ch = curl_init(REACH_API_BASE . $path);
  $headers = [
    'Authorization: Bearer ' . $token,
    'Accept: application/json',
  ];
  curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT        => 12,
    CURLOPT_CONNECTTIMEOUT => 5,
    CURLOPT_CUSTOMREQUEST  => $method,
  ]);
  if ($payload !== null) {
    $json = json_encode($payload);
    $headers[] = 'Content-Type: application/json';
    curl_setopt($ch, CURLOPT_POSTFIELDS, $json);
  }
  curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
  $body = curl_exec($ch);
  $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
  $err  = curl_error($ch);
  curl_close($ch);
  return ['code' => $code, 'body' => is_string($body) ? $body : '', 'error' => $err];
}

// Auto-resolve profile UUID once and cache it for 24h if explicitly cleared.
if ($profileUuid === '') {
  $cacheFile = rtrim(sys_get_temp_dir(), '/') . '/aito_reach_profile_' . hash('sha256', $apiToken) . '.json';
  if (is_file($cacheFile)) {
    $cached = json_decode((string)@file_get_contents($cacheFile), true);
    if (is_array($cached) && !empty($cached['uuid']) && ($cached['exp'] ?? 0) > $now) {
      $profileUuid = (string)$cached['uuid'];
    }
  }
  if ($profileUuid === '') {
    $res = reach_request('GET', '/profiles', $apiToken);
    if ($res['code'] >= 200 && $res['code'] < 300) {
      $data = json_decode($res['body'], true);
      $profiles = [];
      if (is_array($data)) {
        foreach ($data as $entry) {
          if (is_array($entry) && isset($entry['profiles']) && is_array($entry['profiles'])) {
            foreach ($entry['profiles'] as $p) $profiles[] = $p;
          } elseif (is_array($entry) && !empty($entry['uuid'])) {
            $profiles[] = $entry;
          }
        }
      }
      foreach ($profiles as $prof) {
        if (!is_array($prof) || empty($prof['uuid'])) continue;
        $hay = strtolower(json_encode($prof) ?: '');
        if (strpos($hay, 'aitoolsoptimizer') !== false) {
          $profileUuid = (string)$prof['uuid'];
          break;
        }
      }
      if ($profileUuid === '' && !empty($profiles[0]['uuid'])) {
        $profileUuid = (string)$profiles[0]['uuid'];
      }
      if ($profileUuid !== '') {
        @file_put_contents($cacheFile, json_encode(['uuid' => $profileUuid, 'exp' => $now + 86400]), LOCK_EX);
      }
    }
  }
}

$note = mb_substr('Source: ' . ($source ?: 'website'), 0, 75);
$payload = [
  'email' => $email,
  'note'  => $note,
];
if (!empty($tagUuids)) {
  $payload['tag_uuids'] = $tagUuids;
}

$endpoint = $profileUuid !== '' ? ('/profiles/' . rawurlencode($profileUuid) . '/contacts') : '/contacts';
$res = reach_request('POST', $endpoint, $apiToken, $payload);

if ($res['code'] >= 200 && $res['code'] < 300) {
  respond(true, "You're in! Check your inbox for our next weekly AI roundup.");
}

// Treat duplicate-contact 409/422 gracefully if Reach reports email already exists.
if (($res['code'] === 409 || $res['code'] === 422) && stripos($res['body'], 'already') !== false) {
  respond(true, "You're already on the list! Thanks for reading AI Tools Optimizer.");
}

error_log('subscribe.php: Reach API failed HTTP ' . $res['code'] . ' err=' . $res['error'] . ' body=' . substr($res['body'], 0, 300));
respond(false, 'Something went wrong while subscribing. Please try again in a moment.', 502);
