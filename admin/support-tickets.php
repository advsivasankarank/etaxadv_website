<?php
require_once __DIR__ . '/_auth.php';
require_once __DIR__ . '/../support/ticket-storage.php';

enq_auth_require_auth();
header('Cache-Control: no-store');
$statuses = ticket_status_labels();
$error = '';
$notice = '';
$tickets = [];

try {
  $database = ticket_use_database() ? db() : null;
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = clean_input($_POST['ticket_id'] ?? '', 32);
    $status = $_POST['status'] ?? '';
    if (!verify_csrf($_POST['_csrf'] ?? null) || !is_string($status) || !isset($statuses[$status])) {
      throw new DomainException('Invalid status update. Reload the page and try again.');
    }
    if ($database) {
      $update = $database->prepare('UPDATE tickets SET status = ?, last_update = NOW() WHERE ticket_id = ?');
      $update->execute([$statuses[$status], $id]);
    } else {
      private_json_update(TICKETS_FILE, static function (array $records) use ($id, $status): array {
        foreach ($records as &$ticket) {
          if ($ticket['ticket_id'] === $id) {
            $ticket['status'] = $status;
            $ticket['updated_at'] = date('c');
            return [$records, null];
          }
        }
        throw new DomainException('Ticket not found.');
      });
    }
    enq_auth_audit('ticket_status_updated', ['ticket_id' => $id, 'status' => $status]);
    $_SESSION['ticket_admin_notice'] = 'Ticket status saved.';
    header('Location: support-tickets.php', true, 303);
    exit;
  }
  $tickets = $database
    ? $database->query('SELECT ticket_id, created_at, category, priority, client_name, mobile, email, subject, message, status FROM tickets ORDER BY id DESC LIMIT 100')->fetchAll()
    : array_slice(array_reverse(private_json_read(TICKETS_FILE)), 0, 100);
  $notice = $_SESSION['ticket_admin_notice'] ?? '';
  unset($_SESSION['ticket_admin_notice']);
} catch (DomainException $problem) {
  $error = $problem->getMessage();
} catch (Throwable) {
  error_log('Staff support ticket operation failed.');
  $error = 'Support ticket storage is temporarily unavailable.';
}

$page_title = 'Support Tickets | E Tax Advisors';
$page_path = '/admin/support-tickets.php';
$page_robots = 'noindex,nofollow';
require_once __DIR__ . '/../includes/header.php';
?>
<main id="main-content" class="section">
  <div class="container">
    <h1>Support Tickets</h1>
    <p><a href="enquiries.php">Return to Consultation Workflow</a> · Latest 100 tickets</p>
    <?php if ($error !== ''): ?><p class="alert err" role="alert"><?= h($error) ?></p><?php endif; ?>
    <?php if ($notice !== ''): ?><p class="alert ok" role="status"><?= h($notice) ?></p><?php endif; ?>
    <?php foreach ($tickets as $ticket): ?>
      <article class="card">
        <h2><?= h($ticket['ticket_id']) ?> — <?= h($ticket['subject']) ?></h2>
        <p><?= h($ticket['created_at']) ?> · <?= h($ticket['category']) ?> · <?= h($ticket['priority']) ?></p>
        <p><?= h($ticket['client_name']) ?> · <?= h($ticket['mobile']) ?> · <?= h($ticket['email']) ?></p>
        <p><?= nl2br(h($ticket['message'])) ?></p>
        <form method="post">
          <?= csrf_field() ?>
          <input type="hidden" name="ticket_id" value="<?= h($ticket['ticket_id']) ?>">
          <label>Status
            <select name="status" required>
              <?php $current = str_replace(' ', '_', strtolower($ticket['status'])); ?>
              <?php if (!isset($statuses[$current])): ?>
                <option value="" selected disabled><?= h($ticket['status']) ?></option>
              <?php endif; ?>
              <?php foreach ($statuses as $key => $label): ?>
                <option value="<?= h($key) ?>" <?= $current === $key ? 'selected' : '' ?>><?= h($label) ?></option>
              <?php endforeach; ?>
            </select>
          </label>
          <button class="btn btn-outline" type="submit">Save status</button>
        </form>
      </article>
    <?php endforeach; ?>
  </div>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
