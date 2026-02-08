<?php include("../config/db.php"); ?>

<?php
// Check login - session_start is already in db.php
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}

$id = intval($_GET['id']); // Secure the ID as an integer
$result = mysqli_query($conn, "SELECT * FROM events WHERE id=$id");
$e = mysqli_fetch_assoc($result);

// If event doesn't exist, go back
if (!$e) {
    header("Location: ../private/dashboard.php");
    exit();
}

// Authorization: Only owner or admin can delete
$user = $_SESSION['user'];
if ($user['role'] != 'admin' && $e['created_by'] != $user['id']) {
    die("Unauthorized");
}

// Delete the physical poster file from the server if it exists
if (!empty($e['poster_url'])) {
    $file_path = "../uploads/posters/" . $e['poster_url'];
    if (file_exists($file_path)) {
        unlink($file_path); // This removes the file from the folder
    }
}

// Delete the record from the database
mysqli_query($conn, "DELETE FROM events WHERE id=$id");

header("Location: ../private/dashboard.php");
exit();
?>