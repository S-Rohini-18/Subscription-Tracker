<?php
// send_renewal_mails.php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

// ✅ Set timezone (India)
date_default_timezone_set('Asia/Kolkata');

// ✅ DB connection — CHANGE ONLY DB NAME if needed
$host = "localhost";
$user = "root";
$pass = ""; // add password if your MySQL has one
$db   = "sub_track"; // <-- 👈 CHANGE THIS to your DB name

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("DB Connection failed: " . $conn->connect_error);
}

// ✅ Today (YYYY-MM-DD)
$today = date('Y-m-d');

// 🔎 Fetch subscriptions whose renewal_date is today AND mail not sent yet
// ASSUMPTION:
//   users table: users(id, name, email, ...)
//   subscriptions.user_id -> users.id
// If your column names differ, tell me & I'll tweak.
$sql = "
    SELECT 
        s.id,
        s.platform,
        s.plan,
        s.cost,
        s.renewal_date,
        u.email,
        u.username
    FROM subscriptions s
    JOIN users u ON s.user_id = u.id
    WHERE s.renewal_date = ?
      AND s.mail_sent = 0
";


$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $today);
$stmt->execute();
$result = $stmt->get_result();

// For testing: show something on screen
if ($result->num_rows === 0) {
    echo "No subscriptions to notify today.<br>";
}

while ($row = $result->fetch_assoc()) {
    $subId        = $row['id'];
    $platform     = $row['platform'];
    $plan         = $row['plan'];
    $cost         = $row['cost'];
    $renewalDate  = $row['renewal_date'];
    $userEmail    = $row['email'];  // 👈 dynamic from DB
    $userName = $row['username'];
// default name
 // 👈 dynamic from DB

    $mailSent = sendRenewalMail($userEmail, $userName, $platform, $plan, $cost, $renewalDate);

    if ($mailSent) {
        // Mark this subscription as mail_sent = 1
        $update = $conn->prepare("UPDATE subscriptions SET mail_sent = 1 WHERE id = ?");
        $update->bind_param("i", $subId);
        $update->execute();
        $update->close();

        echo "✅ Mail sent to {$userEmail} for subscription ID {$subId}<br>";
    } else {
        echo "❌ Failed to send mail to {$userEmail} for subscription ID {$subId}<br>";
    }
}

$stmt->close();
$conn->close();

/**
 * Function to send the renewal mail
 */
function sendRenewalMail($toEmail, $toName, $platform, $plan, $cost, $renewalDate)
{
    $mail = new PHPMailer(true);

    try {
        // SMTP config (same as your test_mail.php)
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;

        // 👇👇👇 VERY IMPORTANT: YOUR GMAIL + APP PASSWORD 👇👇👇
        $mail->Username   = 'adhithyavenkatachalam@gmail.com'; // your Gmail (sender)

        // 🔐 PUT YOUR 16-CHAR GMAIL APP PASSWORD HERE:
        $mail->Password   = 'pfjq wzvy rywa ouoj';
        // e.g. 'abcd efgh ijkl mnop' (can keep spaces or remove, both work)

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Sender & receiver
        $mail->setFrom('adhithyavenkatachalam@gmail.com', 'Subscription Tracker');
        $mail->addAddress($toEmail, $toName); // 👈 this is the user's email from DB

        // Content
        $mail->isHTML(true);
        $mail->Subject = "Subscription renewal reminder: {$platform} ({$plan})";

        $body = "
            <p>Hi {$toName},</p>
            <p>This is a reminder that your <strong>{$platform}</strong> subscription 
            (<strong>{$plan}</strong>) is scheduled for renewal on <strong>{$renewalDate}</strong>.</p>
            <p>Amount: <strong>₹{$cost}</strong></p>
            <p>If you wish to cancel or modify this subscription, please check your subscription tracker.</p>
            <p>— Subscription Tracker</p>
        ";

        $mail->Body = $body;

        $mail->send();
        return true;

    } catch (Exception $e) {
        // Log error for debugging
        error_log("Mail error for {$toEmail}: {$mail->ErrorInfo}");
        return false;
    }
}
