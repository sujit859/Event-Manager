<?php include("../config/db.php"); ?>
<?php
$error = "";
$old = []; 

if ($_POST) {
    $old = $_POST;
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    $age = $_POST['age'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $interests = $_POST['interests'] ?? []; 
    $newsletter = $_POST['newsletter'] ?? 'no';
    
    if (!$name || !$email || !$pass || !$age || !$gender) {
        $error = "All fields required";
    } elseif (strlen($name) < 3) {
        $error = "Name too short (min 3 characters)";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format";
    } elseif (strlen($pass) < 6) {
        $error = "Password must be 6+ characters";
    } elseif (!is_numeric($age) || $age < 18 || $age > 100) {
        $error = "Age must be between 18-100";
    } elseif (empty($interests)) {
        $error = "Select at least one interest";
    } else {
        $check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
        if (mysqli_num_rows($check) > 0) {
            $error = "Email already registered";
        } else {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $interests_str = implode(',', $interests);
            mysqli_query($conn, "INSERT INTO users(name,email,password,age,gender,interests,newsletter) 
                                VALUES('$name','$email','$hash',$age,'$gender','$interests_str','$newsletter')");
            header("Location: login.php");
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
        }
        input[type="text"], 
        input[type="email"], 
        input[type="password"], 
        input[type="number"],
        select {
            width: 500px;
            padding: 8px;
            font-size: 16px;
            border: 1px solid #000;
            margin-bottom: 15px;
            box-sizing: border-box;
        }
        input[type="password"] {
            background-color: #f0f4ff; /* Matches the light blue tint in your screenshot */
            border: 1px solid #a9a9a9;
        }
        .radio-group, .checkbox-group {
            margin-bottom: 15px;
        }
        button {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 10px 25px;
            font-size: 16px;
            cursor: pointer;
            display: block;
            margin-bottom: 15px;
        }
        button:hover {
            background-color: #218838;
        }
        a {
            color: #4b0082;
            text-decoration: underline;
        }
        .error {
            color: red;
            margin-top: 10px;
        }
    </style>
</head>
<body>

    <h2>Register</h2>

    <form method="POST">
        <label>Name:</label>
        <input type="text" name="name" value="<?= htmlspecialchars($old['name'] ?? '') ?>" placeholder="Full Name">
        
        <label>Email:</label>
        <input type="email" name="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>" placeholder="Enter email">
        
        <label>Password:</label>
        <input type="password" name="password" placeholder="Min 6 characters">
        
        <label>Age:</label>
        <input type="number" name="age" value="<?= htmlspecialchars($old['age'] ?? '') ?>" min="18" max="100">
        
        <label>Gender:</label>
        <div class="radio-group">
            <input type="radio" name="gender" value="male" <?= ($old['gender'] ?? '') == 'male' ? 'checked' : '' ?>> Male
            <input type="radio" name="gender" value="female" <?= ($old['gender'] ?? '') == 'female' ? 'checked' : '' ?>> Female
            <input type="radio" name="gender" value="other" <?= ($old['gender'] ?? '') == 'other' ? 'checked' : '' ?>> Other
        </div>
        
        <label>Interests:</label>
        <div class="checkbox-group">
            <input type="checkbox" name="interests[]" value="technology" <?= in_array('technology', $old['interests'] ?? []) ? 'checked' : '' ?>> Technology
            <input type="checkbox" name="interests[]" value="music" <?= in_array('music', $old['interests'] ?? []) ? 'checked' : '' ?>> Music
            <input type="checkbox" name="interests[]" value="sports" <?= in_array('sports', $old['interests'] ?? []) ? 'checked' : '' ?>> Sports
            <input type="checkbox" name="interests[]" value="art" <?= in_array('art', $old['interests'] ?? []) ? 'checked' : '' ?>> Art
        </div>
        
        
        <button type="submit">Register</button>
    </form>

    <?php if($error): ?>
        <p class="error"><?= $error ?></p>
    <?php endif; ?>

    <p>Already have an account? <a href="login.php">Login</a></p>

</body>
</html>