<?php
header('Content-Type: application/json; charset=utf-8');

$raw  = file_get_contents('php://input');
$body = json_decode($raw, true);

$doctorId = $body['doctorId'] ?? null;
$name     = trim($body['name'] ?? '');
$phone    = trim($body['phone'] ?? '');
$date     = trim($body['date'] ?? '');
$time     = trim($body['time'] ?? '');

if (!$doctorId || !$name || !$phone || !$date || !$time) {
    http_response_code(400);
    echo json_encode(['error' => 'اطلاعات ناقص است'], JSON_UNESCAPED_UNICODE);
    exit;
}

$ref = 'PZ' . str_pad((string)random_int(0, 99999), 5, '0', STR_PAD_LEFT);

// In production: save to database here
// error_log("[Appointment] doctorId=$doctorId name=$name phone=$phone date=$date time=$time ref=$ref");

echo json_encode(['success' => true, 'ref' => $ref], JSON_UNESCAPED_UNICODE);
