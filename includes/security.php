<?php
require_once __DIR__ . '/runtime_config.php';

function send_security_headers(): void {
  if (headers_sent()) return;
  $scriptSrc = ["'self'", "'unsafe-inline'", 'https://cdn.jsdelivr.net'];
  $styleSrc = ["'self'", "'unsafe-inline'", 'https://cdn.jsdelivr.net', 'https://fonts.googleapis.com'];
  $fontSrc = ["'self'", 'https://fonts.gstatic.com'];
  $imgSrc = ["'self'", 'data:', 'https://www.etaxadv.com'];
  $connectSrc = ["'self'"];

  if (eta_google_analytics_id() !== null) {
    $scriptSrc[] = 'https://www.googletagmanager.com';
    $connectSrc[] = 'https://www.google-analytics.com';
    $connectSrc[] = 'https://www.googletagmanager.com';
  }

  $csp = [
    "default-src 'self'",
    'script-src ' . implode(' ', array_unique($scriptSrc)),
    'style-src ' . implode(' ', array_unique($styleSrc)),
    'font-src ' . implode(' ', array_unique($fontSrc)),
    'img-src ' . implode(' ', array_unique($imgSrc)),
    'connect-src ' . implode(' ', array_unique($connectSrc)),
    "base-uri 'self'",
    "object-src 'none'",
  ];
  if (basename($_SERVER['SCRIPT_NAME'] ?? '') === 'contact.php') {
    $csp[] = "frame-src 'self' https://www.google.com/maps/embed";
  }
  header_remove('X-Powered-By');
  header('X-Content-Type-Options: nosniff');
  header('X-Frame-Options: SAMEORIGIN');
  header('X-XSS-Protection: 1; mode=block');
  header('Referrer-Policy: strict-origin-when-cross-origin');
  header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
  header('Content-Security-Policy: ' . implode('; ', $csp));
  if (!isset($_SERVER['HTTPS']) || $_SERVER['HTTPS'] !== 'on') {
    return;
  }
  header('Strict-Transport-Security: max-age=31536000; includeSubDomains; preload');
}

function security_session_start(string $name = 'ETAX_SESSION'): void {
  if (session_status() !== PHP_SESSION_NONE) {
    return;
  }
  session_name($name);
  ini_set('session.use_strict_mode', '1');
  session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => eta_is_https(),
    'httponly' => true,
    'samesite' => 'Lax',
  ]);
  session_start();
}

function csrf_token(): string {
  security_session_start();
  if (empty($_SESSION['_csrf'])) {
    $_SESSION['_csrf'] = bin2hex(random_bytes(32));
  }
  return $_SESSION['_csrf'];
}

function csrf_field(): string {
  return '<input type="hidden" name="_csrf" value="' . htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') . '">';
}

function verify_csrf(mixed $token): bool {
  security_session_start();
  return is_string($token) && !empty($_SESSION['_csrf']) && hash_equals($_SESSION['_csrf'], $token);
}

function security_honeypot_filled(): bool {
  return isset($_POST['website']) && $_POST['website'] !== '';
}

function clean_input(mixed $value, int $maxLength = 1000): string {
  if (!is_string($value)) return '';
  $value = trim($value);
  $value = strip_tags($value);
  $value = preg_replace('/\s+/u', ' ', $value) ?? '';
  return mb_substr($value, 0, $maxLength);
}

function clean_multiline(mixed $value, int $maxLength = 5000): string {
  if (!is_string($value) || !mb_check_encoding($value, 'UTF-8')) return '';
  $value = trim($value);
  $value = strip_tags($value);
  $value = str_replace(["\r\n", "\r"], "\n", $value);
  $value = preg_replace("/[ \t]+/", ' ', $value) ?? '';
  $value = preg_replace("/\n{3,}/", "\n\n", $value) ?? '';
  return mb_substr($value, 0, $maxLength);
}

function validate_mobile(string $mobile): bool {
  return preg_match('/^[0-9+\-\s()]{7,20}$/', $mobile) === 1;
}

function validate_email(string $email): bool {
  return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function rate_limit_check(string $action, int $maxPerHour = 5, bool $perSubject = true): bool {
  $fileResult = file_rate_limit_check($action, $maxPerHour, $perSubject);
  if ($fileResult !== null) {
    return $fileResult;
  }
  security_session_start();
  $key = '_rl_' . $action;
  $now = time();
  $window = 3600;
  $attempts = $_SESSION[$key] ?? [];
  $attempts = array_filter($attempts, fn($t) => $t > ($now - $window));
  if (count($attempts) >= $maxPerHour) {
    return false;
  }
  $attempts[] = $now;
  $_SESSION[$key] = $attempts;
  return true;
}

function security_storage_root(): string {
  return dirname(__DIR__) . '/storage/security';
}

function security_rate_limit_root(): string {
  return security_storage_root() . '/rate_limits';
}

function security_rate_limit_subject(): string {
  foreach (['email', 'username', 'user', 'login', 'mobile'] as $field) {
    $value = $_POST[$field] ?? $_REQUEST[$field] ?? null;
    if (!is_string($value)) {
      continue;
    }
    $value = strtolower(trim($value));
    if ($value !== '') {
      return $value;
    }
  }
  return '';
}

function security_request_ip(): string {
  $remote = trim((string) ($_SERVER['REMOTE_ADDR'] ?? ''));
  $remoteValid = filter_var($remote, FILTER_VALIDATE_IP) !== false;

  if (eta_is_trusted_proxy($remote)) {
    $trustedIps = eta_trusted_proxy_ips();
    $raw = (string) ($_SERVER[eta_trusted_proxy_header()] ?? '');
    foreach (array_reverse(array_map('trim', explode(',', $raw))) as $candidate) {
      if (filter_var($candidate, FILTER_VALIDATE_IP) === false) break;
      if (!in_array($candidate, $trustedIps, true)) {
        return $candidate;
      }
    }
  }

  return $remoteValid ? $remote : '0.0.0.0';
}

function security_rate_limit_file(string $action, string $ip, string $subjectHash): string {
  $bucket = hash('sha256', strtolower($action) . '|' . $ip . '|' . $subjectHash);
  return security_rate_limit_root() . '/' . $bucket . '.json';
}

function security_rate_limit_cleanup(string $root, int $window, int $now): void {
  foreach (glob($root . '/*.json') ?: [] as $file) {
    if (!is_file($file)) {
      continue;
    }
    $mtime = @filemtime($file);
    if ($mtime !== false && $mtime < ($now - ($window * 2))) {
      @unlink($file);
    }
  }
}

function file_rate_limit_check(string $action, int $maxPerHour = 5, bool $perSubject = true): ?bool {
  $root = security_rate_limit_root();
  if (!is_dir($root) && !@mkdir($root, 0775, true) && !is_dir($root)) {
    return null;
  }

  $ip = security_request_ip();
  $subject = $perSubject ? security_rate_limit_subject() : '';
  $subjectHash = $subject === '' ? 'anonymous' : hash('sha256', $subject);
  $file = security_rate_limit_file($action, $ip, $subjectHash);
  $window = 3600;
  $now = time();

  $handle = @fopen($file, 'c+');
  if ($handle === false) {
    return null;
  }

  try {
    if (!flock($handle, LOCK_EX)) {
      fclose($handle);
      return null;
    }

    $contents = stream_get_contents($handle);
    $payload = json_decode(is_string($contents) ? $contents : '', true);
    $attempts = is_array($payload['attempts'] ?? null) ? $payload['attempts'] : [];
    $attempts = array_values(array_filter($attempts, static fn($timestamp): bool => is_int($timestamp) && $timestamp > ($now - $window)));

    if (count($attempts) >= $maxPerHour) {
      ftruncate($handle, 0);
      rewind($handle);
      fwrite($handle, json_encode(['attempts' => $attempts], JSON_UNESCAPED_UNICODE));
      fflush($handle);
      flock($handle, LOCK_UN);
      fclose($handle);
      return false;
    }

    $attempts[] = $now;
    ftruncate($handle, 0);
    rewind($handle);
    fwrite($handle, json_encode(['attempts' => $attempts], JSON_UNESCAPED_UNICODE));
    fflush($handle);
    flock($handle, LOCK_UN);
    fclose($handle);
  } catch (Throwable) {
    @fclose($handle);
    return null;
  }

  if (random_int(1, 25) === 1) {
    security_rate_limit_cleanup($root, $window, $now);
  }

  return true;
}

function json_response(array $data, int $code = 200): void {
  http_response_code($code);
  header('Content-Type: application/json; charset=utf-8');
  echo json_encode($data, JSON_UNESCAPED_UNICODE);
  exit;
}

function redirect_safe(string $url): void {
  header('Location: ' . $url);
  exit;
}
