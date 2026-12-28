<?php
require_once __DIR__ . '/ticket-storage.php';

$page_title = 'Track Support Ticket | E Tax Advisors';
$page_description = 'Check the status of a client support ticket using your Ticket ID and registered mobile number.';
$page_path = '/support/status.php';
$page_robots = 'noindex,nofollow';

$feedback = '';
$feedbackType = '';
$result = null;
$ticketIdInput = '';
security_session_start();
header('Cache-Control: no-store');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $ticketIdInput = clean_input($_POST['ticket_id'] ?? '', 40);
  $mobile = clean_input($_POST['mobile'] ?? '', 20);
  if (!verify_csrf($_POST['_csrf'] ?? null) || security_honeypot_filled()) {
    $feedback = 'Security validation failed. Please reload the page and try again.';
    $feedbackType = 'err';
  } elseif (!rate_limit_check('ticket_status', 15, false)) {
    $feedback = 'Too many status requests. Please try again later.';
    $feedbackType = 'err';
  } elseif ($ticketIdInput === '' || !contact_validate_mobile($mobile)) {
    $feedback = 'Enter a valid Ticket ID and registered mobile number.';
    $feedbackType = 'err';
  } else {
    try {
      $result = ticket_find($ticketIdInput, $mobile);
      if (!$result) {
        $feedback = 'No matching ticket found. Please check your Ticket ID and registered mobile number.';
        $feedbackType = 'err';
      }
    } catch (Throwable) {
      error_log('Support ticket status storage unavailable.');
      $feedback = 'Ticket status is temporarily unavailable. Please contact Client Relations.';
      $feedbackType = 'err';
    }
  }
}

require_once __DIR__ . '/../includes/header.php';
$labels = ticket_status_labels();
?>
<main id="main-content">
  <section class="section">
    <div class="container" style="max-width:760px;">
      <p class="section-label">Client Support</p>
      <h1>Track Existing Ticket</h1>
      <p>Enter the Ticket ID issued at submission and the registered mobile number to view the current status.</p>

      <?php if ($feedback): ?>
        <div class="alert <?= $feedbackType === 'ok' ? 'ok' : 'err' ?>" role="alert" style="margin:20px 0;"><?= htmlspecialchars($feedback, ENT_QUOTES, 'UTF-8') ?></div>
      <?php endif; ?>

      <div class="card" style="margin-top:24px;">
        <form method="post" action="<?= htmlspecialchars(site_href('/support/status.php'), ENT_QUOTES, 'UTF-8') ?>">
          <?= csrf_field() ?>
          <?= contact_render_form_guards(false) ?>
          <div class="form-grid">
            <div class="field">
              <label for="ticket_id">Ticket ID</label>
              <input class="input" id="ticket_id" name="ticket_id" value="<?= htmlspecialchars($ticketIdInput, ENT_QUOTES, 'UTF-8') ?>" placeholder="ETA-YYYYMMDD-XXXXXX" required />
            </div>
            <div class="field">
              <label for="mobile">Registered Mobile Number</label>
              <input class="input" id="mobile" name="mobile" required />
            </div>
            <div class="field full-span">
              <button class="btn btn-primary" type="submit">Check Status</button>
            </div>
          </div>
        </form>
      </div>

      <?php if ($result): ?>
        <div class="card" style="margin-top:24px;">
          <h2 style="font-size:20px;margin:0 0 12px;">Ticket <?= htmlspecialchars((string) $result['ticket_id'], ENT_QUOTES, 'UTF-8') ?></h2>
          <ul class="list-clean">
            <li><strong>Status:</strong> <?= htmlspecialchars($labels[str_replace(' ', '_', strtolower($result['status']))] ?? (string) $result['status'], ENT_QUOTES, 'UTF-8') ?></li>
            <li><strong>Submitted:</strong> <?= htmlspecialchars((string) ($result['created_at'] ?? ''), ENT_QUOTES, 'UTF-8') ?></li>
          </ul>
        </div>
      <?php endif; ?>

      <p style="margin-top:20px;"><a href="<?= htmlspecialchars(site_href('/client-support.php'), ENT_QUOTES, 'UTF-8') ?>">&larr; Back to Client Support</a></p>
    </div>
  </section>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
