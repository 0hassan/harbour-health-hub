<?php
/**
 * API: GET /api/slots.php?date=YYYY-MM-DD&service=General+Health+Consultation
 * Returns available slots as JSON.
 */

header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');

require_once dirname(__DIR__) . '/db.php';

$date    = $_GET['date']    ?? '';
$service = $_GET['service'] ?? '';

// Validate date
if (!$date || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid or missing date.']);
    exit;
}

// Must not be in the past
if (strtotime($date) < strtotime('today')) {
    http_response_code(400);
    echo json_encode(['error' => 'Date must be today or in the future.']);
    exit;
}

// Must not be more than 90 days in the future
if (strtotime($date) > strtotime('+90 days')) {
    http_response_code(400);
    echo json_encode(['error' => 'Bookings are only available within the next 90 days.']);
    exit;
}

$pdo = getDB();

if ($service) {
    $stmt = $pdo->prepare(
        'SELECT id, service, slot_time, capacity, booked,
                (capacity - booked) AS available
         FROM slots
         WHERE slot_date = :date
           AND service   = :service
           AND (capacity - booked) > 0
         ORDER BY slot_time'
    );
    $stmt->execute([':date' => $date, ':service' => $service]);
} else {
    $stmt = $pdo->prepare(
        'SELECT id, service, slot_time, capacity, booked,
                (capacity - booked) AS available
         FROM slots
         WHERE slot_date = :date
           AND (capacity - booked) > 0
         ORDER BY service, slot_time'
    );
    $stmt->execute([':date' => $date]);
}

$slots = $stmt->fetchAll();

// Format time for display (H:i)
foreach ($slots as &$slot) {
    $slot['slot_time_display'] = date('g:i A', strtotime($slot['slot_time']));
    unset($slot['capacity'], $slot['booked']); // hide internal counts
}

echo json_encode(['slots' => $slots, 'date' => $date]);
