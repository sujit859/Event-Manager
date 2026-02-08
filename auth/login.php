<?php 
include("../config/db.php");

// Redirect to dashboard if already logged in
if (isset($_SESSION['user'])) {
    header("Location: ../private/dashboard.php");
    exit();
}

$error = "";
$email = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $pass = $_POST['password'] ?? '';
    
    $email = mysqli_real_escape_string($conn, $email);
    
    $q = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    $u = mysqli_fetch_assoc($q);
    
    if ($u && password_verify($pass, $u['password'])) {
        $_SESSION['user'] = $u;
        header("Location: ../private/dashboard.php");  
        exit();
    } else {
        $error = "Invalid login credentials";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 50px; line-height: 1.6; }
        h2 { font-size: 32px; margin-bottom: 20px; }
        .error { color: red; font-size: 14px; margin-bottom: 10px; font-weight: bold; }
        label { font-size: 18px; display: block; margin-bottom: 5px; font-weight: bold;}
        input { 
            width: 500px; 
            padding: 10px; 
            margin-bottom: 20px; 
            border: 1px solid #000; 
            box-sizing: border-box; 
            font-size: 16px;
        }
        button { 
            padding: 12px 30px; 
            background-color: #28a745; 
            color: white; 
            border: none; 
            cursor: pointer; 
            font-size: 16px;
            display: block;
        }
        button:hover { background-color: #218838; }
        a { color: #4b0082; text-decoration: underline; }
        p { font-size: 18px; margin-top: 20px; }
        .success { color: green; font-weight: bold; margin-bottom: 10px; }
    </style>
</head>
<body>
    <h2>Login</h2>
    
    <?php if(isset($_GET['registered'])): ?>
        <p class="success">Registration successful! Please login.</p>
    <?php endif; ?>
    
    <?php if($error): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>
    
    <form method="POST">
        <label>Email:</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" placeholder="Enter email" required>
        
        <label>Password:</label>
        <input type="password" name="password" placeholder="......" required>
        
        <button type="submit">Login</button>
    </form>
    
    <p>Don't have an account? <a href="register.php">Register here</a></p>
    
</body>
</html>