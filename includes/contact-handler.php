<?php
require_once __DIR__ . '/../support/config.php';
require_once __DIR__ . '/security.php';
require_once __DIR__ . '/private-json.php';

define('ENQUIRIES_FILE', __DIR__ . '/../support/data/enquiries.json');

function contact_load_enquiries(): array {
  return private_json_read(ENQUIRIES_FILE);
}

function contact_register_form(): void {
  security_session_start();
  $_SESSION['_form_time'] ??= time();
}

function contact_submission_too_fast(int $minSeconds = 3): bool {
  security_session_start();
  $started = (int)($_SESSION['_form_time'] ?? 0);
  return $started > 0 && (time() - $started) < $minSeconds;
}

function contact_validate_mobile(string $mobile): bool {
  $digits = preg_replace('/[\s()\-]/', '', $mobile) ?? '';
  return preg_match('/^\+?[0-9]{10,15}$/', $digits) === 1;
}

function contact_source_path(?string $raw): string {
  $raw = trim((string) $raw);
  if ($raw === '') return '';
  $parsed = parse_url($raw);
  $path = is_array($parsed) ? (string) ($parsed['path'] ?? '') : '';
  return $path !== '' ? mb_substr($path, 0, 190) : '';
}

function contact_new_reference(array $enquiries): string {
  $prefix = 'ETA-' . date('Ymd') . '-';
  $existing = [];
  foreach ($enquiries as $e) {
    if (!empty($e['enquiry_ref'])) $existing[(string) $e['enquiry_ref']] = true;
  }
  for ($i = 0; $i < 20; $i++) {
    $ref = $prefix . strtoupper(bin2hex(random_bytes(3)));
    if (!isset($existing[$ref])) return $ref;
  }
  throw new RuntimeException('Unable to allocate a unique enquiry reference.');
}

function contact_process_submission(string $defaultService = ''): array {
  if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    return ['success' => false, 'error' => 'Invalid request method.'];
  }

  if (!verify_csrf($_POST['_csrf'] ?? null)) {
    return ['success' => false, 'error' => 'Security validation failed. Please reload the page and try again.'];
  }

  if (security_honeypot_filled()) {
    error_log('Contact form honeypot triggered from ' . security_request_ip());
    return ['success' => false, 'error' => 'Security validation failed. Please reload the page and try again.'];
  }

  if (contact_submission_too_fast()) {
    return ['success' => false, 'error' => 'Please wait a moment before submitting again.'];
  }

  if (!rate_limit_check('contact_form', 30, false) || !rate_limit_check('contact_subject', 10)) {
    return ['success' => false, 'error' => 'Too many submissions. Please try again later.'];
  }

  $name = clean_input($_POST['name'] ?? '', 120);
  $mobile = clean_input($_POST['mobile'] ?? '', 20);
  $email = clean_input($_POST['email'] ?? '', 190);
  $organisation = clean_input($_POST['organisation'] ?? '', 190);
  $service = clean_input($_POST['service'] ?? '', 190);
  $service = $service === '' ? $defaultService : $service;
  $consultation_mode = clean_input($_POST['consultation_mode'] ?? '', 50);
  $preferred_date = clean_input($_POST['preferred_date'] ?? '', 20);
  $preferred_time = clean_input($_POST['preferred_time'] ?? '', 190);
  $msg = clean_multiline($_POST['message'] ?? '', 5000);

  $errors = [];
  if ($name === '') $errors[] = 'Name is required.';
  if (!contact_validate_mobile($mobile)) $errors[] = 'Valid mobile number is required.';
  if ($email === '' || !validate_email($email)) $errors[] = 'Valid email address is required.';
  if ($service === '') $errors[] = 'Service field is required.';
  if (basename($_SERVER['SCRIPT_NAME'] ?? '') === 'contact.php'
      && !in_array($consultation_mode, ['Online Consultation', 'Office Consultation'], true)) {
    $errors[] = 'Select a valid consultation mode.';
  }
  if ($msg === '') $errors[] = 'Message is required.';
  if (($_POST['consent'] ?? '') !== '1') {
    $errors[] = 'Please confirm consent to be contacted about your enquiry.';
  }

  if (!empty($errors)) {
    return ['success' => false, 'error' => implode(' ', $errors)];
  }

  $source = contact_source_path($_SERVER['SCRIPT_NAME'] ?? '');
  $ip = security_request_ip();

  try {
    $record = private_json_update(ENQUIRIES_FILE, static function (array $enquiries) use (
      $name, $mobile, $email, $organisation, $service, $consultation_mode,
      $preferred_date, $preferred_time, $msg, $source, $ip
    ): array {
      $maxId = 0;
      foreach ($enquiries as $existing) {
        $maxId = max($maxId, (int) ($existing['id'] ?? 0));
      }
      $record = [
        'id' => $maxId + 1,
        'enquiry_ref' => contact_new_reference($enquiries),
        'enquiry_date' => date('Y-m-d H:i:s'),
        'name' => $name,
        'mobile' => $mobile,
        'email' => $email,
        'organisation' => $organisation ?: null,
        'service' => $service,
        'consultation_mode' => $consultation_mode ?: null,
        'preferred_date' => $preferred_date ?: null,
        'preferred_time' => $preferred_time ?: null,
        'message' => $msg,
        'source_page' => $source,
        'ip_address' => $ip,
        'status' => 'new',
        'consent_at' => date('c'),
      ];
      $enquiries[] = $record;
      return [$enquiries, $record];
    });

    $ref = (string) $record['enquiry_ref'];
    $subject = "New Enquiry {$ref} from etaxadv.com - " . $service;
    $body = "New Enquiry Received\n\n"
      . "Reference: {$ref}\n"
      . "Name: {$name}\n"
      . "Mobile: {$mobile}\n"
      . "Email: {$email}\n"
      . "Organisation: " . ($organisation ?: '-') . "\n"
      . "Service: {$service}\n"
      . "Consultation Mode: {$consultation_mode}\n"
      . "Preferred Date: " . ($preferred_date ?: '-') . "\n"
      . "Preferred Time: " . ($preferred_time ?: '-') . "\n"
      . "Message:\n{$msg}\n\n"
      . "Source: {$source}\n"
      . "IP: {$ip}\n";
    if (!send_mail_safe(OFFICE_EMAIL, $subject, $body)) {
      error_log('Enquiry notification failed for ' . $ref);
    }

    return ['success' => true, 'message' => 'Thank you! Your consultation request has been received. Reference: ' . $ref . '. We will review and contact you shortly.'];
  } catch (Throwable $e) {
    error_log('Contact save error: ' . $e->getMessage());
    return ['success' => false, 'error' => 'Something went wrong. Please try again or call us directly.'];
  }
}

function contact_render_success(string $message): string {
  return '<div class="alert ok" role="alert">'
    . htmlspecialchars($message, ENT_QUOTES, 'UTF-8')
    . '<br><a href="' . htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8') . '" class="btn btn-sm btn-outline" style="margin-top:10px;display:inline-block;">Submit another enquiry</a>'
    . '</div>';
}

function contact_render_error(string $error): string {
  return '<div class="alert err" role="alert">' . htmlspecialchars($error, ENT_QUOTES, 'UTF-8') . '</div>';
}

/** Honeypot + privacy consent controls for public enquiry forms. */
function contact_render_form_guards(bool $includeConsent = true): string {
  $out = '<div class="field full-span" style="position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden;" aria-hidden="true">' . "\n"
    . '            <label for="website">Leave this field blank</label>' . "\n"
    . '            <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">' . "\n"
    . '          </div>';
  if (!$includeConsent) return $out;
  $privacyUrl = htmlspecialchars(app_href('/privacy-policy.php'), ENT_QUOTES, 'UTF-8');
  return $out . "\n"
    . '          <div class="field full-span">' . "\n"
    . '            <label for="consent" style="display:flex;gap:8px;align-items:flex-start;font-weight:400;font-size:13px;line-height:1.5;">' . "\n"
    . '              <input type="checkbox" id="consent" name="consent" value="1" required style="margin-top:3px;flex:none;">' . "\n"
    . '              <span>I consent to E Tax Advisors Private Limited contacting me regarding this enquiry in accordance with the <a href="' . $privacyUrl . '">Privacy Policy</a>.</span>' . "\n"
    . '            </label>' . "\n"
    . '          </div>';
}
