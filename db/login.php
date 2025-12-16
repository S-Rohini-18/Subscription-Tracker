<?php
// db/login.php
session_start();

// ✅ Correct DB include (same folder)
include "database.php";

// Allow only POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../login.html");
    exit;
}

// Get inputs
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

// Validation
if ($username === '' || $password === '') {
    die("Username and password are required. <a href='../login.html'>Go back</a>");
}

// Fetch user
$sql = "SELECT id, username, password FROM users WHERE username = ? LIMIT 1";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Check user
if ($row = mysqli_fetch_assoc($result)) {

    // Verify password
    if (password_verify($password, $row['password'])) {

        // ✅ Create session
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['username'] = $row['username'];

        mysqli_stmt_close($stmt);

        // ✅ SUCCESS → Redirect to dashboard
        header("Location: ../user-dashboard.php");
        exit;

    } else {
        mysqli_stmt_close($stmt);
        die("Invalid username or password. <a href='../login.html'>Try again</a>");
    }

} else {
    mysqli_stmt_close($stmt);
    die("Invalid username or password. <a href='../login.html'>Try again</a>");
}
?>
