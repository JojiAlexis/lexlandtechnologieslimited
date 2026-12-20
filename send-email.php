<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=UTF-8');

function respond(int $status, string $message): void
{
    http_response_code($status);
    echo json_encode(['success' => $status >= 200 && $status < 300, 'message' => $message], JSON_UNESCAPED_SLASHES);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    respond(405, 'Please submit the contact form.');
}

if (!empty(trim((string) ($_POST['website'] ?? '')))) {
    respond(200, 'Thank you! Your message has been received.');
}

$name = trim(strip_tags((string) ($_POST['name'] ?? '')));
$email = trim((string) ($_POST['email'] ?? ''));
$message = trim((string) ($_POST['message'] ?? ''));

if ($name === '' || $message === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    respond(400, 'Please complete all fields with a valid email address.');
}

if (strlen($name) > 100 || strlen($email) > 254 || strlen($message) > 5000) {
    respond(413, 'One or more fields are too long.');
}

$email = filter_var($email, FILTER_SANITIZE_EMAIL);
$name = str_replace(["\r", "\n"], ' ', $name);
$message = str_replace("\r\n", "\n", $message);

$recipient = 'lexlandtec@gmail.com';
$subject = 'Website inquiry from ' . $name;
$emailContent = "Name: {$name}\nEmail: {$email}\n\nMessage:\n{$message}\n";
$headers = [
    'From: Lexland Website <noreply@lexlandtechnologieslimited.com>',
    'Reply-To: ' . $email,
    'Content-Type: text/plain; charset=UTF-8',
    'X-Mailer: PHP/' . phpversion(),
];

if (mail($recipient, $subject, $emailContent, implode("\r\n", $headers))) {
    respond(200, 'Thank you! Your message has been sent.');
}

respond(500, 'We could not send your message. Please try again or email lexlandtec@gmail.com.');
