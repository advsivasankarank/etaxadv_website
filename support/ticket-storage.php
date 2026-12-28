<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/../includes/contact-handler.php';

define('TICKETS_FILE', __DIR__ . '/data/tickets.json');

function ticket_status_labels(): array {
  return [
    'open' => 'Open',
    'in_progress' => 'In Progress',
    'awaiting_client' => 'Awaiting Client Response',
    'resolved' => 'Resolved',
    'closed' => 'Closed',
  ];
}

function ticket_categories(): array {
  return ['Service Concern', 'Feedback', 'Suggestion', 'Escalation Request'];
}

function ticket_priorities(): array {
  return ['Normal', 'High', 'Urgent'];
}

function ticket_use_database(): bool {
  return eta_support_db_is_configured() || eta_is_production();
}

function ticket_mobile_key(string $mobile): string {
  $digits = preg_replace('/\D+/', '', $mobile) ?? '';
  return preg_match('/^(?:91|0)([0-9]{10})$/', $digits, $match) ? $match[1] : $digits;
}

function ticket_create(array $fields): array {
  if (ticket_use_database()) {
    $ticket = $fields;
    $ticket['client_name'] = $fields['name'];
    $ticket['created_at'] = date('Y-m-d H:i:s');
    $statement = db()->prepare('INSERT INTO tickets
      (ticket_id, created_at, last_update, category, priority, client_name, mobile, email, subject, message)
      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
    for ($attempt = 0; $attempt < 5; $attempt++) {
      $ticket['ticket_id'] = make_ticket_id();
      try {
        $statement->execute([$ticket['ticket_id'], $ticket['created_at'], $ticket['created_at'],
          $fields['category'], $fields['priority'], $fields['name'], $fields['mobile'],
          $fields['email'] ?: null, $fields['subject'], $fields['message']]);
        return $ticket;
      } catch (PDOException $error) {
        if ((int) ($error->errorInfo[1] ?? 0) !== 1062) throw $error;
      }
    }
    throw new RuntimeException('Unable to allocate a unique ticket ID.');
  }
  return private_json_update(TICKETS_FILE, static function (array $tickets) use ($fields): array {
    $existing = [];
    foreach ($tickets as $t) {
      if (!empty($t['ticket_id'])) $existing[(string) $t['ticket_id']] = true;
    }
    for ($i = 0; $i < 20; $i++) {
      $id = make_ticket_id();
      if (!isset($existing[$id])) break;
    }
    if (isset($existing[$id])) {
      throw new RuntimeException('Unable to allocate a unique ticket ID.');
    }

    $record = [
      'ticket_id' => $id,
      'created_at' => date('Y-m-d H:i:s'),
      'updated_at' => date('c'),
      'category' => $fields['category'],
      'priority' => $fields['priority'],
      'client_name' => $fields['name'],
      'mobile' => $fields['mobile'],
      'mobile_key' => ticket_mobile_key($fields['mobile']),
      'email' => $fields['email'] ?: null,
      'subject' => $fields['subject'],
      'message' => $fields['message'],
      'status' => 'open',
      'remarks' => [],
      'consent_at' => date('c'),
      'ip_address' => security_request_ip(),
    ];
    $tickets[] = $record;
    return [$tickets, $record];
  });
}

function ticket_find(string $ticketId, string $mobile): ?array {
  $id = strtoupper(trim($ticketId));
  $key = ticket_mobile_key($mobile);
  if ($id === '' || $key === '') return null;
  if (ticket_use_database()) {
    $statement = db()->prepare('SELECT ticket_id, mobile, status, created_at FROM tickets WHERE ticket_id = ?');
    $statement->execute([$id]);
    $ticket = $statement->fetch();
    return $ticket && hash_equals(ticket_mobile_key($ticket['mobile']), $key) ? $ticket : null;
  }
  foreach (private_json_read(TICKETS_FILE) as $ticket) {
    if (strtoupper((string) ($ticket['ticket_id'] ?? '')) === $id
      && (string) ($ticket['mobile_key'] ?? '') === $key) {
      return $ticket;
    }
  }
  return null;
}

function ticket_notify(array $ticket): void {
  $subject = 'New Support Ticket ' . $ticket['ticket_id'] . ' - ' . $ticket['category'];
  $body = "New Client Support Ticket\n\n"
    . "Ticket ID: {$ticket['ticket_id']}\n"
    . "Date: {$ticket['created_at']}\n"
    . "Category: {$ticket['category']}\n"
    . "Priority: {$ticket['priority']}\n"
    . "Client: {$ticket['client_name']}\n"
    . "Mobile: {$ticket['mobile']}\n"
    . "Email: " . ($ticket['email'] ?: '-') . "\n"
    . "Subject: {$ticket['subject']}\n"
    . "Message:\n{$ticket['message']}\n";
  if (!send_mail_safe(OFFICE_EMAIL, $subject, $body)) {
    error_log('Support notification failed for ' . $ticket['ticket_id']);
  }

  if (!empty($ticket['email']) && validate_email((string) $ticket['email'])) {
    $clientSubject = 'Support Ticket ' . $ticket['ticket_id'] . ' Received - E Tax Advisors';
    $clientBody = "Dear {$ticket['client_name']},\n\n"
      . "Your support ticket has been registered.\n"
      . "Ticket ID: {$ticket['ticket_id']}\n"
      . "You can track its status at https://www.etaxadv.com/support/status.php using your Ticket ID and registered mobile number.\n\n"
      . "Regards,\nE Tax Advisors Private Limited";
    if (!send_mail_safe((string) $ticket['email'], $clientSubject, $clientBody)) {
      error_log('Client acknowledgment failed for ' . $ticket['ticket_id']);
    }
  }
}
