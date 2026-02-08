<?php include("../config/db.php"); ?>
<?php

if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}

$error = "";
$old = [];

if ($_POST) {
    $old = $_POST;
    $title = trim($_POST['title'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $date = $_POST['event_datetime'] ?? '';
    $loc = trim($_POST['location'] ?? '');
    $category = $_POST['category'] ?? '';
    $event_type = $_POST['event_type'] ?? '';
    $max_attendees = $_POST['max_attendees'] ?? '';
    $is_published = isset($_POST['is_published']) ? 1 : 0;
    
    $poster_url = '';
    if (isset($_FILES['poster']) && $_FILES['poster']['error'] == 0) {
        $file = $_FILES['poster'];
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'application/pdf'];
        $max_size = 2 * 1024 * 1024;
        
        if (!in_array($file['type'], $allowed_types)) {
            $error = "Only JPG, PNG, GIF or PDF allowed";
        } elseif ($file['size'] > $max_size) {
            $error = "File size must be less than 2MB";
        } else {
            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $poster_url = time() . '_' . uniqid() . '.' . $ext;
            $upload_path = '../uploads/posters/' . $poster_url;
            if (!move_uploaded_file($file['tmp_name'], $upload_path)) {
                $error = "Failed to upload file";
                $poster_url = '';
            }
        }
    }
    
    if (!$error) {
        if (!$title || !$desc || !$date || !$loc || !$category || !$event_type || !$max_attendees) {
            $error = "All fields required";
        } else {
            $uid = $_SESSION['user']['id'];
            $poster_field = $poster_url ? "'$poster_url'" : "NULL";
            mysqli_query($conn, "INSERT INTO events(title,description,category,event_type,event_datetime,location,max_attendees,is_published,poster_url,created_by) 
                                VALUES('$title','$desc','$category','$event_type','$date','$loc',$max_attendees,$is_published,$poster_field,$uid)");
            header("Location: ../private/dashboard.php");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            line-height: 1.6;
        }
        h2 {
            font-size: 32px;
            margin-bottom: 20px;
        }
        label {
            font-size: 18px;
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="text"], 
        input[type="number"], 
        input[type="datetime-local"],
        select, 
        textarea {
            width: 500px;
            padding: 10px;
            font-size: 16px;
            border: 1px solid #000;
            margin-bottom: 20px;
            box-sizing: border-box;
            background-color: #fff;
        }
        textarea {
            resize: vertical;
        }
        input[type="radio"], input[type="checkbox"] {
            margin-right: 10px;
        }
        .form-section {
            margin-bottom: 15px;
        }
        button {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 12px 30px;
            font-size: 16px;
            cursor: pointer;
            display: block;
        }
        button:hover {
            background-color: #218838;
        }
        .error { color: red; margin: 10px 0; }
        a { color: #4b0082; text-decoration: underline; }
        small { color: #666; display: block; margin-top: 5px; margin-bottom: 20px; }
    </style>
</head>
<body>

    <h2>Create Event</h2>

    <form method="POST" enctype="multipart/form-data">
        <label>Title:</label>
        <input type="text" name="title" value="<?= htmlspecialchars($old['title'] ?? '') ?>" placeholder="Event title (min 5 chars)">

        <label>Description:</label>
        <textarea name="description" rows="4" placeholder="Event description (min 10 chars)"><?= htmlspecialchars($old['description'] ?? '') ?></textarea>

        <label>Category:</label>
        <select name="category">
            <option value="">-- Select Category --</option>
            <option value="academic" <?= ($old['category'] ?? '') == 'academic' ? 'selected' : '' ?>>Academic</option>
            <option value="sports" <?= ($old['category'] ?? '') == 'sports' ? 'selected' : '' ?>>Sports</option>
            <option value="cultural" <?= ($old['category'] ?? '') == 'cultural' ? 'selected' : '' ?>>Cultural</option>
            <option value="career" <?= ($old['category'] ?? '') == 'career' ? 'selected' : '' ?>>Career</option>
            <option value="social" <?= ($old['category'] ?? '') == 'social' ? 'selected' : '' ?>>Social</option>
        </select>

        <label>Event Type:</label>
        <div class="form-section">
            <input type="radio" name="event_type" value="free" <?= ($old['event_type'] ?? '') == 'free' ? 'checked' : '' ?>> Free
            <input type="radio" name="event_type" value="paid" <?= ($old['event_type'] ?? '') == 'paid' ? 'checked' : '' ?>> Paid
            <input type="radio" name="event_type" value="invitation" <?= ($old['event_type'] ?? '') == 'invitation' ? 'checked' : '' ?>> By Invitation
        </div>

        <label>Event Date & Time:</label>
        <input type="datetime-local" name="event_datetime" value="<?= htmlspecialchars($old['event_datetime'] ?? '') ?>">

        <label>Location:</label>
        <input type="text" name="location" value="<?= htmlspecialchars($old['location'] ?? '') ?>" placeholder="Event location">

        <label>Maximum Attendees:</label>
        <input type="number" name="max_attendees" value="<?= htmlspecialchars($old['max_attendees'] ?? '') ?>" min="1">

        <div class="form-section">
            <label style="display:inline; font-weight:normal;">
                <input type="checkbox" name="is_published" value="1" <?= isset($old['is_published']) ? 'checked' : 'checked' ?>>
                Publish immediately
            </label>
        </div>

        <label>Event Poster (optional):</label>
        <input type="file" name="poster" accept=".jpg,.jpeg,.png,.gif,.pdf">
        <small>Allowed: JPG, PNG, PDF | Max: 2MB</small>

        <button type="submit">Create Event</button>
    </form>

    <?php if($error): ?>
        <p class="error"><?= $error ?></p>
    <?php endif; ?>

    <p><a href="../private/dashboard.php">Back to Dashboard</a></p>

</body>
</html>