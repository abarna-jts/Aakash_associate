<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // make sure path is correct

header('Content-Type: application/json');

// Get POST data
$firstname = $_POST['firstname'] ?? '';
$lastname = $_POST['lastname'] ?? '';
$email = $_POST['email'] ?? '';
$number = $_POST['number'] ?? '';
$address = $_POST['address'] ?? '';
$experience = $_POST['experience'] ?? '';
$course = $_POST['course'] ?? '';
$resume = $_POST['resume'] ?? '';
// $serves = $_POST['serves'] ?? '';
$message = $_POST['message'] ?? '';

// Mail content
$subject = "New Contact Message from $firstname $lastname";
$body = "
  <h2>Contact Form Submission</h2>
  <p><strong>Name:</strong> $firstname $lastname</p>
  <p><strong>Email:</strong> $email</p>
  <p><strong>Phone:</strong> $number</p>
  <p><strong>Communication Address:</strong><br>$address</p>
  <p><strong>Experience:</strong><br>$experience</p>
  <p><strong>Course:</strong><br>$course</p>
  <p><strong>Resume:</strong><br>$resume</p>
  <p><strong>Message:</strong><br>$message</p>
";

$mail = new PHPMailer(true);

try {
    // SMTP config
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'sivakumarb3928@gmail.com';
    $mail->Password   = 'sqwy eleh iunc cjsu';
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    $mail->setFrom('noreply@yourdomain.com', 'Website Contact');
    $mail->addReplyTo('aakashassociates2024@gmail.com', 'Admin');
    $mail->setFrom($email, "$firstname $lastname");
    $mail->addAddress('abarnadevi.jorimts@gmail.com');

    $mail->isHTML(true);
    $mail->Subject = $subject;
    $mail->Body    = $body;

    $mail->send();

    echo json_encode([
        "success" => true,
        "message" => "Your message has been sent successfully!"
    ]);
} catch (Exception $e) {
    echo json_encode([
        "success" => false,
        "message" => "Mail could not be sent. Error: {$mail->ErrorInfo}"
    ]);
}
