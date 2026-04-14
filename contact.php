<?php
header('Content-Type: application/json');

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || $email === '' || $message === '') {
  echo json_encode(['success' => false, 'error' => 'All fields required']);
  exit;
}

// --- CONFIG ---
// Option 1: Save to MySQL
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'portfolio_site';

// Option 2: Email
$MAIL_TO = ''; // e.g. "your@email.com"

try {
  if ($DB_NAME) {
    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS);
    $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)");
    $stmt->execute([$name, $email, $message]);
    echo json_encode(['success' => true, 'mode' => 'db']);
    exit;
  } elseif ($MAIL_TO) {
    $subject = "New Message from $name";
    $body = "Name: $name\nEmail: $email\n\n$message";
    mail($MAIL_TO, $subject, $body, "From: $email");
    echo json_encode(['success' => true, 'mode' => 'mail']);
    exit;
  }
} catch (Exception $e) {
  echo json_encode(['success' => false, 'error' => $e->getMessage()]);
  exit;
}

echo json_encode(['success' => false, 'error' => 'No storage configured']);
