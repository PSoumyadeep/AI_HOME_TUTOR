<?php
// Server-side proxy for the Gemini API, so the API key never reaches the browser.
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => ['message' => 'Please log in to use the AI tutor.']]);
    exit;
}

// Simple rate limit: 30 requests per minute per session.
$now = time();
$_SESSION['gemini_hits'] = array_filter($_SESSION['gemini_hits'] ?? [], fn($t) => $t > $now - 60);
if (count($_SESSION['gemini_hits']) >= 30) {
    http_response_code(429);
    echo json_encode(['error' => ['message' => 'Too many requests. Please wait a minute.']]);
    exit;
}
$_SESSION['gemini_hits'][] = $now;

$raw = file_get_contents('php://input');
$in  = json_decode($raw, true);
if ($raw === '' || strlen($raw) > 100000 || !is_array($in) || !isset($in['contents']) || !is_array($in['contents'])) {
    http_response_code(400);
    echo json_encode(['error' => ['message' => 'Bad request.']]);
    exit;
}

$config = require __DIR__ . '/../config.php';
$url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash-lite:generateContent';

// Forward only the conversation, nothing else the browser sends.
$payload = json_encode(['contents' => $in['contents']]);

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_POST           => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT        => 60,
    CURLOPT_HTTPHEADER     => [
        'Content-Type: application/json',
        'x-goog-api-key: ' . $config['GEMINI_API_KEY'],
    ],
    CURLOPT_POSTFIELDS     => $payload,
]);
$response = curl_exec($ch);
$code     = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($response === false) {
    http_response_code(502);
    echo json_encode(['error' => ['message' => 'Could not reach the AI service.']]);
    exit;
}
http_response_code($code ?: 502);
echo $response;
