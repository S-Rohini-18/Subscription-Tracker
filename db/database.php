<?php
// db/database.php

$host     = "localhost";
$db_user  = "root";        // ✅ renamed (WAS $username ❌)
$db_pass  = "";            // ✅ renamed
$db_name  = "sub_track";   // ✅ renamed

$conn = mysqli_connect($host, $db_user, $db_pass, $db_name);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// ✅ echo only for testing (remove later)
// echo "DB connected successfully";
?>
