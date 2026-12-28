<?php
require_once __DIR__ . '/ticket-storage.php';

security_session_start();

$returnUrl = app_href('/client-support.php') . '#ticket';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  $_SESSION['ticket_flash'] = ['type' => 'err', 'message' => 'Invalid request method.'];
  redirect_safe($returnUrl);
}

if (!verify_csrf($_POST['_csrf'] ?? null) || security_honeypot_filled()) {
  $_SESSION['ticket_flash'] = ['type' => 'err', 'message' => 'Security validation failed. Please reload the page and try again.'];
  redirect_safe($returnUrl);
}

if (contact_submission_too_fast(3) || !rate_limit_check('support_ticket', 20, false)
    || !rate_limit_check('support_ticket_subject', 5)) {
  $_SESSION['ticket_flash'] = ['type' => 'err', 'message' => 'Too many requests. Please wait a moment and try again.'];
  redirect_safe($returnUrl);
}

$category = clean_input($_POST['category'] ?? '', 80);
$priority = clean_input($_POST['priority'] ?? '', 30);
$name = clean_input($_POST['name'] ?? '', 120);
$mobile = clean_input($_POST['mobile'] ?? '', 20);
$email = clean_input($_POST['email'] ?? '', 190);
$subject = clean_input($_POST['subject'] ?? '', 190);
$message = clean_multiline($_POST['message'] ?? '', 5000);

$errors = [];
if (!in_array($category, ticket_categories(), true)) $errors[] = 'Select a valid category.';
if (!in_array($priority, ticket_priorities(), true)) $errors[] = 'Select a valid priority.';
if ($name === '') $errors[] = 'Client name is required.';
if (!contact_validate_mobile($mobile)) $errors[] = 'Valid registered mobile number is required.';
if ($email !== '' && !validate_email($email)) $errors[] = 'Valid email address is required.';
if ($subject === '') $errors[] = 'Subject is required.';
if ($message === '') $errors[] = 'Please describe the issue or feedback.';
if (($_POST['consent'] ?? '') !== '1') {
  $errors[] = 'Please confirm consent to be contacted regarding your ticket.';
}

if (!empty($errors)) {
  $_SESSION['ticket_flash'] = ['type' => 'err', 'message' => implode(' ', $errors)];
  redirect_safe($returnUrl);
}

try {
  $ticket = ticket_create([
    'category' => $category,
    'priority' => $priority,
    'name' => $name,
    'mobile' => $mobile,
    'email' => $email,
    'subject' => $subject,
    'message' => $message,
  ]);
  ticket_notify($ticket);

  $id = htmlspecialchars((string) $ticket['ticket_id'], ENT_QUOTES, 'UTF-8');
  $statusUrl = htmlspecialchars(app_href('/support/status.php'), ENT_QUOTES, 'UTF-8');
  $_SESSION['ticket_flash'] = [
    'type' => 'ok',
    'message' => 'Your ticket has been registered. Ticket ID: <strong>' . $id . '</strong>. <a href="' . $statusUrl . '">Track ticket status</a> using your Ticket ID and registered mobile number.',
    'html' => true,
  ];
} catch (Throwable $e) {
  error_log('Ticket save error: ' . $e->getMessage());
  $_SESSION['ticket_flash'] = ['type' => 'err', 'message' => 'Something went wrong. Please try again or call Client Relations at +91-9500601119.'];
}

redirect_safe($returnUrl);
