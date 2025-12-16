<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

$mail = new PHPMailer(true);

try {
    // Basic SMTP config
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;

    // ✅ CHANGE THESE TWO ONLY
    $mail->Username   = 'adhithyavenkatachalam@gmail.com';
    $mail->Password   = 'pfjq wzvy rywa ouoj';

    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    // Sender & receiver
    $mail->setFrom('adhithyavenkatachalam@gmail.com', 'Subscription Tracker');
    $mail->addAddress('dharneshwaran93@gmail.com'); // send to yourself

    // Mail content
    $mail->isHTML(true);
    $mail->Subject = 'PHPMailer Test Success ✅';
    $mail->Body    = '<h3>This is Test Mail from PHPMailer! If u receive this Mail Got Triggered!!🎉</h3>';

    $mail->send();
    echo '✅ Test mail sent successfully!';
} catch (Exception $e) {
    echo '❌ Mail failed: ' . $mail->ErrorInfo;
}
