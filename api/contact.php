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

function clean(string $val): string {
    return htmlspecialchars(strip_tags(trim($val)), ENT_QUOTES, 'UTF-8');
}

$required = ['name', 'email', 'subject', 'message'];
foreach ($required as $f) {
    if (empty($input[$f])) {
        http_response_code(422);
        echo json_encode(['error' => "Missing required field: $f"]);
        exit;
    }
}

$name    = clean($input['name']);
$email   = filter_var(trim($input['email']), FILTER_SANITIZE_EMAIL);
$phone   = clean($input['phone'] ?? '');
$subject = clean($input['subject']);
$message = clean($input['message']);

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

echo json_encode([
    'success' => true,
    'message' => "Thank you, $name! We'll be in touch within 24 hours.",
]);
