<?php
/**
 * API: POST /api/book.php
 * Body (JSON): slot_id, first_name, last_name, email, phone, membership, notes
 */

header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed.']);
    exit;
}

require_once dirname(__DIR__) . '/db.php';

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
    // Fall back to form-encoded
    $input = $_POST;
}

// Sanitise helpers
function clean(string $val): string {
    return htmlspecialchars(strip_tags(trim($val)), ENT_QUOTES, 'UTF-8');
}

// Required fields
$required = ['slot_id', 'first_name', 'last_name', 'email', 'phone'];
foreach ($required as $field) {
    if (empty($input[$field])) {
        http_response_code(422);
        echo json_encode(['error' => "Missing required field: $field"]);
        exit;
    }
}

$slotId     = (int) $input['slot_id'];
$firstName  = clean($input['first_name']);
$lastName   = clean($input['last_name']);
$email      = filter_var(trim($input['email']), FILTER_SANITIZE_EMAIL);
$phone      = clean($input['phone']);
$membership = in_array($input['membership'] ?? '', ['pay-as-you-go','standard','premium'])
              ? $input['membership']
              : 'pay-as-you-go';
$notes      = clean($input['notes'] ?? '');

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(422);
    echo json_encode(['error' => 'Invalid email address.']);
    exit;
}

$pdo = getDB();

// Check slot exists and has availability (lock row)
$pdo->beginTransaction();
try {
    $stmt = $pdo->prepare(
        'SELECT id, capacity, booked FROM slots
         WHERE id = :id AND slot_date >= CURDATE()
         FOR UPDATE'
    );
    $stmt->execute([':id' => $slotId]);
    $slot = $stmt->fetch();

    if (!$slot) {
        $pdo->rollBack();
        http_response_code(404);
        echo json_encode(['error' => 'Slot not found or in the past.']);
        exit;
    }

    if ($slot['booked'] >= $slot['capacity']) {
        $pdo->rollBack();
        http_response_code(409);
        echo json_encode(['error' => 'Sorry, this slot is now fully booked.']);
        exit;
    }

    // Insert booking
    $ins = $pdo->prepare(
        'INSERT INTO bookings
         (slot_id, first_name, last_name, email, phone, membership, notes, status)
         VALUES (:slot_id, :fn, :ln, :email, :phone, :mem, :notes, "confirmed")'
    );
    $ins->execute([
        ':slot_id' => $slotId,
        ':fn'      => $firstName,
        ':ln'      => $lastName,
        ':email'   => $email,
        ':phone'   => $phone,
        ':mem'     => $membership,
        ':notes'   => $notes,
    ]);
    $bookingId = $pdo->lastInsertId();

    // Increment booked count
    $pdo->prepare('UPDATE slots SET booked = booked + 1 WHERE id = :id')
        ->execute([':id' => $slotId]);

    $pdo->commit();

    echo json_encode([
        'success'    => true,
        'booking_id' => $bookingId,
        'message'    => "Booking confirmed! Reference: HHH-$bookingId",
    ]);

} catch (Exception $e) {
    $pdo->rollBack();
    http_response_code(500);
    echo json_encode(['error' => 'Booking failed. Please try again.']);
}
