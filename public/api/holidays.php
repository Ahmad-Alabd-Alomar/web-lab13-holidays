<?php
require __DIR__ . '/../../vendor/autoload.php';

use App\NagerClient;
use App\Holidays;

header('Content-Type: application/json');

$country = strtoupper($_GET['country'] ?? 'BA');
$year = (int)($_GET['year'] ?? 2027);

if (!preg_match('/^[A-Z]{2}$/', $country) || $year < 1900 || $year > 2100) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid country or year']);
    exit;
}

try {
    $raw = (new NagerClient())->fetch($year, $country);
    echo json_encode(Holidays::summarize($raw));
} catch (\Throwable $e) {
    http_response_code(502);
    echo json_encode(['error' => 'Could not load holidays']);
}