<?php 
include("../config/db.php"); 

// Only show events that are actually published
$q = mysqli_query($conn, "SELECT * FROM events WHERE is_published = 1 ORDER BY event_datetime DESC"); 
?>

<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; line-height: 1.6; }
        h2 { font-size: 32px; margin-bottom: 25px; }
        .event-card {
            border: 1px solid #000;
            padding: 20px;
            margin-bottom: 20px;
            width: 500px;
            box-sizing: border-box;
        }
        .event-card h3 { margin-top: 0; font-size: 22px; }
        .event-card p { font-size: 16px; color: #333; }
        .btn-view {
            background-color: #28a745;
            color: white !important;
            text-decoration: none;
            padding: 8px 20px;
            font-size: 14px;
            display: inline-block;
        }
        .btn-view:hover { background-color: #218838; }
        .nav-links { margin-top: 30px; border-top: 1px solid #ddd; padding-top: 20px; }
        .nav-links a { color: #4b0082; text-decoration: underline; font-size: 18px; }
    </style>
</head>
<body>

    <h2>Upcoming Events</h2>

    <?php if (mysqli_num_rows($q) > 0): ?>
        <?php while ($e = mysqli_fetch_assoc($q)): ?>
        <div class="event-card">
            <h3><?= htmlspecialchars($e['title']) ?></h3>
            <p><strong>Location:</strong> <?= htmlspecialchars($e['location']) ?></p>
            <p><strong>Date:</strong> <?= date('M d, Y - h:i A', strtotime($e['event_datetime'])) ?></p>
            <a href="view.php?id=<?= $e['id'] ?>" class="btn-view">View Event</a>
        </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No published events found.</p>
    <?php endif; ?>

    <div class="nav-links">
        <?php if (isset($_SESSION['user'])): ?>
            <a href="../private/dashboard.php">Go to Dashboard</a>
        <?php else: ?>
            <a href="../auth/login.php">Login</a> | <a href="../auth/register.php">Register</a>
        <?php endif; ?>
    </div>

</body>
</html>