<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Ambil data dari form
    $name    = isset($_POST["name"]) ? strip_tags(trim($_POST["name"])) : "";
    $email   = isset($_POST["email"]) ? filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL) : "";
    $subject = isset($_POST["subject"]) ? strip_tags(trim($_POST["subject"])) : "";
    $message = isset($_POST["message"]) ? trim($_POST["message"]) : "";

    // Email tujuan (GANTI dengan emailmu sendiri)
    $to = "youremail@gmail.com";

    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        http_response_code(400);
        echo "All fields are required.";
        exit;
    }

    $email_subject = "New message from $name: $subject";
    $email_body    = "Name: $name\n";
    $email_body   .= "Email: $email\n\n";
    $email_body   .= "Message:\n$message\n";

    $headers = "From: $name <$email>";

    // Coba kirim email
    if (mail($to, $email_subject, $email_body, $headers)) {
        http_response_code(200);
        echo "Your message has been sent. Thank you!";
    } else {
        http_response_code(500);
        echo "Failed to send message. Mail function not working.";
    }
} else {
    http_response_code(403);
    echo "Forbidden: Only POST method allowed.";
}
