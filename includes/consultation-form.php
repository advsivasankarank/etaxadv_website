<?php
require_once __DIR__ . '/contact-handler.php';

/** Process a self-posting consultation form for a specific action token. */
function consultation_handle_action(string $action, string $defaultService = ''): ?array {
  if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === $action) {
    return contact_process_submission($defaultService);
  }
  return null;
}

function consultation_render_result(?array $result): string {
  if (!$result) return '';
  return $result['success']
    ? contact_render_success((string) $result['message'])
    : contact_render_error((string) $result['error']);
}
