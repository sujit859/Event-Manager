<?php 
include("../config/db.php");

// Check login - db.php handles session_start
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user = $_SESSION['user'];

// Admin sees all events, users see only their own
$where = ($user['role'] == 'admin') ? "" : "WHERE created_by = " . intval($user['id']);
$q = mysqli_query($conn, "SELECT * FROM events $where ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; line-height: 1.6; }
        
        .header { 
            background: #f0f0f0; 
            padding: 15px; 
            margin-bottom: 20px; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
        }
        .nav-links a { 
            color: #4b0082; 
            text-decoration: underline; 
            margin-left: 15px; 
        }

        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #007bff; color: white; }
        
        .btn { padding: 5px 10px; text-decoration: none; color: white; border-radius: 3px; margin-right: 5px; display: inline-block; border: none; cursor: pointer; }
        .btn-new { background: #28a745; padding: 10px 20px; font-weight: bold; margin-bottom: 10px; }
        .btn-edit { background: #ffc107; color: #000; }
        .btn-delete { background: #dc3545; }
        .btn:hover { opacity: 0.8; }
    </style>
</head>
<body>
    <div class="header">
        <div>
            Welcome, <strong><?php echo htmlspecialchars($user['name']); ?></strong> 
            <span style="color: #666;">(<?php echo htmlspecialchars($user['role']); ?>)</span>
        </div>
        <div class="nav-links">
            <a href="../public/index.php">View Events</a>
            <a href="../auth/logout.php">Logout</a>
        </div>
    </div>

    <h2>Dashboard</h2>
    <a href="../events/create.php" class="btn btn-new">+ New Post</a>

    <table>
        <thead>
            <tr>
                <th>SN</th> <th>Title</th>
                <th>Category</th>
                <th>Status</th>
                <th>Author</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $sn = 1; // Start counter at 1
            while ($e = mysqli_fetch_assoc($q)): 
                $author_q = mysqli_query($conn, "SELECT name FROM users WHERE id = " . intval($e['created_by']));
                $author = mysqli_fetch_assoc($author_q);
            ?>
            <tr>
                <td><?php echo $sn++; ?></td> 
                
                <td><?php echo htmlspecialchars($e['title']); ?></td>
                
                <td><?php echo ucfirst(htmlspecialchars($e['category'])); ?></td>
                
                <td><?php echo $e['is_published'] ? 'published' : 'draft'; ?></td>
                <td><?php echo $author ? htmlspecialchars($author['name']) : 'Unknown'; ?></td>
                <td><?php echo date('Y-m-d', strtotime($e['created_at'] ?? 'now')); ?></td>
                <td>
                    <a href="../events/edit.php?id=<?php echo $e['id']; ?>" class="btn btn-edit">Edit</a>
                    <a href="../events/delete.php?id=<?php echo $e['id']; ?>" class="btn btn-delete" onclick="return confirm('Delete this event?')">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>