<?php 
include("../config/db.php"); 

$id = intval($_GET['id']);
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user'])) {
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $uid = $_SESSION['user']['id'];
    $query = "REPLACE INTO attendees(user_id, event_id, status) VALUES($uid, $id, '$status')";
    if (mysqli_query($conn, $query)) {
        $message = "Confirmed!";
    }
}

$e = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM events WHERE id=$id"));
?>

<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; line-height: 1.6; }
        h2 { font-size: 32px; margin-bottom: 20px; }
        
        /* Matching the UI from your image_36dd43.png */
        .details p { font-size: 18px; margin: 10px 0; }
        .details strong { display: inline-block; width: 150px; }
        
        .rsvp-box { 
            border: 1px solid #ccc; 
            padding: 20px; 
            width: 500px; 
            margin-top: 30px; 
        }
        
        select { 
            width: 100%; 
            padding: 10px; 
            border: 1px solid #000; 
            font-size: 16px; 
            margin: 10px 0 20px 0; 
        }

        /* Green button matching your login screen */
        .btn-submit { 
            background-color: #28a745; 
            color: white; 
            border: none; 
            padding: 10px 25px; 
            font-size: 16px; 
            cursor: pointer; 
        }

        .alert { background: #d4edda; color: #155724; padding: 10px; width: 480px; margin-bottom: 20px; border: 1px solid #c3e6cb; }
        a { color: #4b0082; text-decoration: underline; }
    </style>
</head>
<body>

    <?php if ($message): ?>
        <div class="alert"><?= $message ?></div>
    <?php endif; ?>

    <h2><?= htmlspecialchars($e['title']) ?></h2>

    <div class="details">
        <p><strong>Category:</strong> <?= ucfirst(htmlspecialchars($e['category'])) ?></p>
        <p><strong>Location:</strong> <?= htmlspecialchars($e['location']) ?></p>
        <p><strong>Date & Time:</strong> <?= $e['event_datetime'] ?></p>
    </div>

    <div class="rsvp-box">
        <?php if (isset($_SESSION['user'])): ?>
            <form method="POST">
                <label style="font-size: 18px; font-weight: bold;">Confirm Attendance:</label>
                <select name="status">
                    <option value="going">Going</option>
                    <option value="declined">Declined</option>
                </select>
                <button type="submit" class="btn-submit">Submit</button>
            </form>
        <?php else: ?>
            <p><a href="../auth/login.php">Login to Confirm Attendance</a></p>
        <?php endif; ?>
    </div>

    <p style="margin-top: 20px;"><a href="index.php">← Back to All Events</a></p>

</body>
</html>