<?php include("../config/db.php"); ?>

<?php
// Check login
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}

$id = intval($_GET['id']); // Secure ID by forcing it to be an integer
$result = mysqli_query($conn, "SELECT * FROM events WHERE id=$id");
$e = mysqli_fetch_assoc($result);

if (!$e) {
    header("Location: ../private/dashboard.php");
    exit();
}

// Authorization: Only owner or admin can edit
$user = $_SESSION['user'];
if ($user['role'] != 'admin' && $e['created_by'] != $user['id']) {
    die("Unauthorized");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $category = $_POST['category'];
    $event_type = $_POST['event_type'];
    $date = $_POST['event_datetime'];
    $loc = mysqli_real_escape_string($conn, $_POST['location']);
    $max_attendees = intval($_POST['max_attendees']);
    $is_published = isset($_POST['is_published']) ? 1 : 0;
    
    mysqli_query($conn, "UPDATE events SET 
        title='$title',
        description='$desc',
        category='$category',
        event_type='$event_type',
        event_datetime='$date',
        location='$loc',
        max_attendees=$max_attendees,
        is_published=$is_published
        WHERE id=$id");
    
    header("Location: ../private/dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Event</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; line-height: 1.6; }
        h2 { font-size: 32px; margin-bottom: 20px; }
        label { font-size: 18px; display: block; margin-bottom: 5px; font-weight: bold; }
        
        input[type="text"], input[type="number"], input[type="datetime-local"], select, textarea {
            width: 500px; 
            padding: 10px;
            font-size: 16px;
            border: 1px solid #000;
            margin-bottom: 20px;
            box-sizing: border-box;
            display: block;
        }

        textarea { resize: vertical; }

        button {
            background-color: #28a745; 
            color: white;
            border: none;
            padding: 12px 30px;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover { background-color: #218838; }

        .form-section { margin-bottom: 15px; }
        a { color: #4b0082; text-decoration: underline; }
    </style>
</head>
<body>

    <h2>Edit Event</h2>

    <form method="POST">
        <label>Title:</label>
        <input type="text" name="title" value="<?= htmlspecialchars($e['title']) ?>">
        
        <label>Description:</label>
        <textarea name="description" rows="4"><?= htmlspecialchars($e['description']) ?></textarea>
        
        <label>Category:</label>
        <select name="category">
            <option value="academic" <?= $e['category'] == 'academic' ? 'selected' : '' ?>>Academic</option>
            <option value="sports" <?= $e['category'] == 'sports' ? 'selected' : '' ?>>Sports</option>
            <option value="cultural" <?= $e['category'] == 'cultural' ? 'selected' : '' ?>>Cultural</option>
            <option value="career" <?= $e['category'] == 'career' ? 'selected' : '' ?>>Career</option>
            <option value="social" <?= $e['category'] == 'social' ? 'selected' : '' ?>>Social</option>
        </select>
        
        <label>Event Type:</label>
        <div class="form-section">
            <input type="radio" name="event_type" value="free" <?= $e['event_type'] == 'free' ? 'checked' : '' ?>> Free
            <input type="radio" name="event_type" value="paid" <?= $e['event_type'] == 'paid' ? 'checked' : '' ?>> Paid
            <input type="radio" name="event_type" value="invitation" <?= $e['event_type'] == 'invitation' ? 'checked' : '' ?>> By Invitation
        </div>
        
        <label>Event Date & Time:</label>
        <input type="datetime-local" name="event_datetime" value="<?= date('Y-m-d\TH:i', strtotime($e['event_datetime'])) ?>">
        
        <label>Location:</label>
        <input type="text" name="location" value="<?= htmlspecialchars($e['location']) ?>">
        
        <label>Maximum Attendees:</label>
        <input type="number" name="max_attendees" value="<?= $e['max_attendees'] ?>" min="1">
        
        <div class="form-section">
            <label style="display:inline; font-weight:normal;">
                <input type="checkbox" name="is_published" value="1" <?= $e['is_published'] ? 'checked' : '' ?>>
                Published
            </label>
        </div>
        
        <button type="submit">Update Event</button>
    </form>

    <p style="margin-top: 20px;"><a href="../private/dashboard.php">Cancel</a></p>

</body>
</html>