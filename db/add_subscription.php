<?php
session_start();
include "database.php";

/* ✅ Block unauthenticated access */
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.html");
    exit;
}

/* ✅ Only POST allowed */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../subscriptions.php");
    exit;
}

/* ✅ User from session */
$user_id = $_SESSION['user_id'];

/* ✅ Form data */
$platform        = trim($_POST['platform'] ?? '');
$plan            = trim($_POST['plan'] ?? '');
$cost            = $_POST['cost'] ?? 0;
$month_duration  = $_POST['month_duration'] ?? '';
$from_date       = $_POST['from_date'] ?? null;
$to_date         = $_POST['to_date'] ?? null;
$renewal_date    = $_POST['renewal_date'] ?? null;

/* ✅ Validation */
if ($platform === '' || $month_duration === '' || !$from_date || !$to_date || !$renewal_date) {
    die("Required fields missing");
}

/* ✅ Insert query */
$sql = "INSERT INTO subscriptions
(user_id, platform, plan, cost, month_duration, from_date, to_date, renewal_date)
VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "issdisss",
    $user_id,
    $platform,
    $plan,
    $cost,
    $month_duration,
    $from_date,
    $to_date,
    $renewal_date
);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: ../subscriptions.php?success=1");
    exit;
}

mysqli_stmt_close($stmt);
die("Failed to add subscription");