<?php
/**
 * API: POST /api/contact.php
 * Handles contact form submissions.
 */

header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed.']);
    exit;
}

require_once dirname(__DIR__) . '/db.php';

$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;

// Sanitise helpers — strip_tags/trim only; htmlspecialchars applied at display time, NOT before DB storage
function sanitise($val): string {
    if (!is_string($val)) return '';
    return strip_tags(trim($val));
}

$required = ['name', 'email', 'subject', 'message'];
foreach ($required as $f) {
    if (empty($input[$f])) {
        http_response_code(422);
        echo json_encode(['error' => "Missing required field: $f"]);
        exit;
    }
}

// Type-check string fields before sanitising
foreach (['name', 'email', 'subject', 'message'] as $f) {
    if (!is_string($input[$f])) {
        http_response_code(422);
        echo json_encode(['error' => "Invalid value for: $f"]);
        exit;
    }
}

$name    = sanitise($input['name']);
$email   = filter_var(trim($input['email']), FILTER_SANITIZE_EMAIL);
$phone   = sanitise($input['phone'] ?? '');
$subject = sanitise($input['subject']);
$message = sanitise($input['message']);

// Length limits match the DB columns (strict SQL mode would otherwise throw an uncaught PDOException)
$limits = [
    'Name'         => [$name, 120],
    'Email'        => [$email, 120],
    'Phone number' => [$phone, 20],
    'Subject'      => [$subject, 200],
    'Message'      => [$message, 5000],
];
foreach ($limits as $label => [$value, $max]) {
    if (mb_strlen($value) > $max) {
        http_response_code(422);
        echo json_encode(['error' => "$label is too long (max $max characters)."]);
        exit;
    }
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(422);
    echo json_encode(['error' => 'Invalid email address.']);
    exit;
}

if (strlen($message) < 10) {
    http_response_code(422);
    echo json_encode(['error' => 'Message is too short.']);
    exit;
}

$pdo = getDB();

$stmt = $pdo->prepare(
    'INSERT INTO contacts (name, email, phone, subject, message)
     VALUES (:name, :email, :phone, :subject, :message)'
);
$stmt->execute([
    ':name'    => $name,
    ':email'   => $email,
    ':phone'   => $phone,
    ':subject' => $subject,
    ':message' => $message,
]);

// Plain text in JSON: the page renders it with textContent, so HTML-encoding here would show as &#039;
echo json_encode([
    'success' => true,
    'message' => "Thank you, {$name}! We'll be in touch within 24 hours.",
]);
