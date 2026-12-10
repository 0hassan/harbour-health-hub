<?php
require_once 'includes/auth.php';

// POST + CSRF only, so another site can't log staff out with a link
if ($_SERVER['REQUEST_METHOD'] === 'POST' && checkCsrf()) {
    $_SESSION = [];
    session_destroy();
    setcookie(session_name(), '', ['expires' => time() - 3600, 'path' => '/harbour-health-hub/']);
}
header('Location: /harbour-health-hub/login.php');
exit;
