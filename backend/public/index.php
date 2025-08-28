<?php
declare(strict_types=1);

// Basic CORS headers for local development
$requestOrigin = $_SERVER['HTTP_ORIGIN'] ?? '*';
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json; charset=utf-8');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'OPTIONS') {
    http_response_code(204);
    exit;
}

$httpMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$requestUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

function respondJson(array $data, int $statusCode = 200): void {
    http_response_code($statusCode);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

// Health endpoint
if ($requestUri === '/' || $requestUri === '/api/health') {
    respondJson([
        'status' => 'ok',
        'service' => 'jobfinder-php',
        'php' => PHP_VERSION,
        'time' => gmdate('c'),
    ]);
}

// Jobs - list
if ($requestUri === '/api/jobs' && $httpMethod === 'GET') {
    $jobs = [
        [
            'id' => 1,
            'title' => 'Frontend Developer',
            'company' => 'Acme Inc',
            'location' => 'Remote',
            'postedAt' => '2025-01-01',
        ],
        [
            'id' => 2,
            'title' => 'Backend Engineer',
            'company' => 'Globex',
            'location' => 'New York, NY',
            'postedAt' => '2025-01-10',
        ],
    ];

    respondJson(['jobs' => $jobs]);
}

// Jobs - create (echoes back without persistence)
if ($requestUri === '/api/jobs' && $httpMethod === 'POST') {
    $rawBody = file_get_contents('php://input');
    $payload = json_decode($rawBody ?: 'null', true);

    if (!is_array($payload)) {
        respondJson(['error' => 'Invalid JSON body'], 400);
    }

    $payload['id'] = random_int(1000, 9999);
    $payload['createdAt'] = gmdate('c');

    respondJson(['job' => $payload], 201);
}

// Fallback 404
respondJson([
    'error' => 'Not Found',
    'path' => $requestUri,
    'method' => $httpMethod,
], 404);

