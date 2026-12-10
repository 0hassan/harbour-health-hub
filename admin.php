<?php
require_once 'includes/auth.php';
requireLogin();

$pdo = getDB();
$bookings = $pdo->query(
    'SELECT b.id, b.first_name, b.last_name, b.email, b.phone, b.membership, b.status, b.booked_at,
            s.service, s.slot_date, s.slot_time
     FROM bookings b JOIN slots s ON s.id = b.slot_id
     ORDER BY b.booked_at DESC LIMIT 100'
)->fetchAll();
$contacts = $pdo->query(
    'SELECT id, name, email, phone, subject, message, status, created_at
     FROM contacts ORDER BY created_at DESC LIMIT 100'
)->fetchAll();

function e($v): string { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); }

$pageTitle       = 'Staff Dashboard';
$pageDescription = 'Bookings and enquiries.';
$activePage      = '';
require_once 'includes/header.php';
?>

<section class="page-header">
  <div class="container">
    <h1>Staff Dashboard</h1>
    <p>Latest bookings and contact enquiries (100 most recent of each).</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="dash-bar">
      <p class="mb-0">Logged in as <strong><?= e(currentUser()['name']) ?></strong> (<?= e(currentUser()['email']) ?>)</p>
      <form method="post" action="/harbour-health-hub/logout.php">
        <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
        <button type="submit" class="btn btn--outline">Log Out</button>
      </form>
    </div>

    <div class="table-wrap">
      <table class="data-table">
        <caption>Bookings (<?= count($bookings) ?>)</caption>
        <thead>
          <tr><th scope="col">Ref</th><th scope="col">Service</th><th scope="col">Date &amp; time</th><th scope="col">Name</th>
              <th scope="col">Email</th><th scope="col">Phone</th><th scope="col">Membership</th><th scope="col">Status</th></tr>
        </thead>
        <tbody>
          <?php if (!$bookings): ?>
            <tr><td colspan="8">No bookings yet.</td></tr>
          <?php endif; ?>
          <?php foreach ($bookings as $b): ?>
            <tr>
              <td>HHH-<?= e($b['id']) ?></td>
              <td><?= e($b['service']) ?></td>
              <td><?= e(date('D j M Y', strtotime($b['slot_date']))) ?>, <?= e(date('g:i A', strtotime($b['slot_time']))) ?></td>
              <td><?= e($b['first_name'] . ' ' . $b['last_name']) ?></td>
              <td><?= e($b['email']) ?></td>
              <td><?= e($b['phone']) ?></td>
              <td><?= e($b['membership']) ?></td>
              <td><?= e($b['status']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <div class="table-wrap">
      <table class="data-table">
        <caption>Contact enquiries (<?= count($contacts) ?>)</caption>
        <thead>
          <tr><th scope="col">Received</th><th scope="col">Name</th><th scope="col">Email</th><th scope="col">Phone</th>
              <th scope="col">Subject</th><th scope="col">Message</th><th scope="col">Status</th></tr>
        </thead>
        <tbody>
          <?php if (!$contacts): ?>
            <tr><td colspan="7">No enquiries yet.</td></tr>
          <?php endif; ?>
          <?php foreach ($contacts as $c): ?>
            <tr>
              <td><?= e(date('j M Y, g:i A', strtotime($c['created_at']))) ?></td>
              <td><?= e($c['name']) ?></td>
              <td><?= e($c['email']) ?></td>
              <td><?= e($c['phone']) ?></td>
              <td><?= e($c['subject']) ?></td>
              <td><?= nl2br(e($c['message'])) ?></td>
              <td><?= e($c['status']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
