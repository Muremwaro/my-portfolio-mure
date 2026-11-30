<?php
// forms/contact.php

// --- Database settings ---
$db_host = 'localhost';
$db_name = 'my_website';
$db_user = 'web_user';
$db_pass = 'Mure2006'; // the password you set in Workbench

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed');
}

// Get and trim input
$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

// Server-side validation
if ($name === '' || $email === '' || $subject === '' || $message === '') {
    exit('Please fill in all fields.');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit('Please enter a valid email address.');
}

try {
    $pdo = new PDO(
        "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4",
        $db_user,
        $db_pass,
        [
            PDO::ATTR_ERRMODE          => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );

    $stmt = $pdo->prepare(
        "INSERT INTO contact_messages (name, email, subject, message)
         VALUES (:name, :email, :subject, :message)"
    );
    $stmt->execute([
        ':name'    => $name,
        ':email'   => $email,
        ':subject' => $subject,
        ':message' => $message,
    ]);

    echo 'OK'; // The template's JavaScript looks for exactly "OK"
} catch (PDOException $e) {
    error_log('Contact form error: ' . $e->getMessage());
    echo 'Sorry, something went wrong. Please try again later.';
}
