<?php
// register.php (in TRACKING root)
session_start();
include "database.php";   // use your db folder + file

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username         = trim($_POST['username'] ?? '');
    $email            = trim($_POST['email'] ?? '');
    $password         = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($username === '' || $email === '' || $password === '' || $confirm_password === '') {
        die("All fields are required. <a href='login.html'>Go back</a>");
    }

    if ($password !== $confirm_password) {
        die("Passwords do not match. <a href='login.html'>Go back</a>");
    }

    // check if user exists
    $checkSql = "SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1";
    $stmt = mysqli_prepare($conn, $checkSql);
    mysqli_stmt_bind_param($stmt, "ss", $username, $email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) > 0) {
        mysqli_stmt_close($stmt);
        die("Username or Email already exists. <a href='login.html'>Go back</a>");
    }
    mysqli_stmt_close($stmt);

    // hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // insert user
    $insertSql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($conn, $insertSql);
    mysqli_stmt_bind_param($stmt, "sss", $username, $email, $hashedPassword);

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        header("Location: login.html?registered=1");
        exit;
    } else {
        mysqli_stmt_close($stmt);
        die("Error creating account: " . mysqli_error($conn));
    }
} else {
    echo "Invalid request method.";
}
?>
