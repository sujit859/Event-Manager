<?php
// Always start the session first before any other logic
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database Connection
$conn = mysqli_connect("localhost", "root", "", "event_manager");

// Error Handling
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>