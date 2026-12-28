<?php
// Local PHP built-in server only. Hostinger must enforce its own .htaccess rules.
if (PHP_SAPI !== 'cli-server') {
  http_response_code(404);
  exit;
}
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/');
if (preg_match('~(?:^|/)\.|^/(?:storage|support/data|backup[s]?|scripts|migrations|docs|tests)(?:/|$)|/(?:config(?:\.example)?\.php|[^/]+\.(?:json|log|sql|env|zip|bak))$~i', $path)) {
  http_response_code(404);
  return true;
}
return false;
