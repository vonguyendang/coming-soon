<?php
// api/subscribe.php

header('Content-Type: application/json');

// Allow CORS if needed (for local testing/different domains)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

// Handle preflight request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);
$email = $input['email'] ?? '';

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['error' => 'Valid email is required']);
    exit;
}

// Path to emails.json
$dataFile = __DIR__ . '/../data/emails.json';

// Ensure data file exists
if (!file_exists($dataFile)) {
    file_put_contents($dataFile, json_encode([]));
}

// Read current emails
$jsonContent = file_get_contents($dataFile);
$emails = json_decode($jsonContent, true);

if (!is_array($emails)) {
    $emails = [];
}

// Check if email exists
if (in_array($email, $emails)) {
    // Return success even if already exists to avoid leaking info, or specific message
    // User requested "Email already subscribed" in node version?
    // Node version: returned 200 with message "Email already subscribed"
    echo json_encode(['message' => 'Email already subscribed']);
    exit;
}

// Append and save
$emails[] = $email;

if (file_put_contents($dataFile, json_encode($emails, JSON_PRETTY_PRINT))) {
    echo json_encode(['message' => 'Subscription successful']);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Internal server error']);
}
