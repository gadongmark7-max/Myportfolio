<?php
/*
============================================================
 CONTACT FORM HANDLER
============================================================
 This script receives the contact form from the homepage.
 It checks the inputs, tries to send the message by email,
 then sends the visitor back to the Contact section.

 To use it:
 1. Set your real email address in includes/config.php
 2. On many shared hosts, mail() works out of the box.
    (On a local XAMPP/WAMP setup, it usually will not send mail.)
============================================================
*/

// Only accept this page when the form was submitted with POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php#contact');
    exit;
}

// Read and clean the form inputs
$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');

// Basic validation
if ($name === '' || $email === '' || $message === '') {
    header('Location: index.php?status=error#contact');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: index.php?status=error#contact');
    exit;
}

// Load the email address from the config file
require_once __DIR__ . '/includes/config.php';

// Build the email
$subject = "Portfolio message from $name";
$body    = "Name: $name\nEmail: $email\n\nMessage:\n$message";
$headers = 'From: ' . $email;

// Try to send the message
$sent = mail($site['email'], $subject, $body, $headers);

// Send the visitor back to the Contact section
if ($sent) {
    header('Location: index.php?status=success#contact');
} else {
    header('Location: index.php?status=error#contact');
}
exit;