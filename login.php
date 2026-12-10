<?php
require_once 'includes/auth.php';

if (currentUser()) {
    header('Location: /harbour-health-hub/admin.php');
    exit;
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

    if (!checkCsrf()) {
        $error = 'Your session expired. Please try again.';
    } elseif ($email === '' || $password === '') {
        $error = 'Please enter your email and password.';
    } else {
        $stmt = getDB()->prepare('SELECT id, name, email, password_hash FROM users WHERE email = :email');
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true); // new session id on login (prevents session fixation)
            $_SESSION['user'] = ['id' => $user['id'], 'name' => $user['name'], 'email' => $user['email']];
            header('Location: /harbour-health-hub/admin.php');
            exit;
        }
        // ponytail: no lockout after repeated failures; add a failed_logins table if this goes beyond local testing
        $error = 'Incorrect email or password.';
    }
}

$pageTitle       = 'Staff Login';
$pageDescription = 'Staff login for Harbour Health Hub.';
$activePage      = '';
require_once 'includes/header.php';
?>

<section class="page-header">
  <div class="container">
    <nav aria-label="Breadcrumb" class="breadcrumb">
      <a href="/harbour-health-hub/">Home</a> &rsaquo; Staff Login
    </nav>
    <h1>Staff Login</h1>
    <p>Sign in to view bookings and enquiries.</p>
  </div>
</section>

<section class="section">
  <div class="container" style="max-width:480px;">
    <div class="booking-panel">
      <?php if ($error): ?>
        <div class="alert alert--error visible" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
      <?php endif; ?>

      <form method="post" action="/harbour-health-hub/login.php" aria-label="Staff login form">
        <input type="hidden" name="csrf" value="<?= csrfToken() ?>">

        <div class="form-group">
          <label for="login-email">Email Address <span class="req" aria-label="required">*</span></label>
          <input type="email" class="form-control" id="login-email" name="email" maxlength="120" required
                 autocomplete="username" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="form-group">
          <label for="login-password">Password <span class="req" aria-label="required">*</span></label>
          <input type="password" class="form-control" id="login-password" name="password" required
                 autocomplete="current-password">
        </div>

        <button type="submit" class="btn btn--primary btn--lg" style="width:100%;">Log In</button>
      </form>
    </div>
  </div>
</section>

<?php require_once 'includes/footer.php'; ?>
