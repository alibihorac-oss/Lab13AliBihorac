<?php

require __DIR__ . '/../../vendor/autoload.php';

use App\Holidays;
use App\NagerClient;

header('Content-Type: application/json');

$country = strtoupper((string) ($_GET['country'] ?? 'BA'));
$year = (int) ($_GET['year'] ?? 2027);

if (!preg_match('/^[A-Z]{2}$/', $country) || $year < 2000 || $year > 2030) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid country or year']);
    exit;
}

try {
    $raw = (new NagerClient())->fetch($country, $year);
    echo json_encode(['holidays' => Holidays::summarize($raw)]);
} catch (\RuntimeException $e) {
    http_response_code(502);
    echo json_encode(['error' => $e->getMessage()]);
}
