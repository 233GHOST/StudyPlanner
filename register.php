<?php
session_start();
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Insert new user
    $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";

    if ($conn->query($sql) === TRUE) {
        // Fetch the inserted user to get user_id
        $user_id = $conn->insert_id;

        // Set session variables for auto-login
        $_SESSION['user_id'] = $user_id;
        $_SESSION['username'] = $name;

        // Redirect to dashboard
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; margin:0; padding:0; display:flex; justify-content:center; align-items:center; height:100vh; }
        .form-container { background:#fff; padding:30px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.1); width:350px; text-align:center; }
        h2 { margin-bottom:20px; }
        input { width:90%; padding:10px; margin:10px 0; border-radius:5px; border:1px solid #ccc; }
        button { width:95%; padding:10px; border:none; border-radius:5px; background:#007bff; color:white; font-weight:bold; cursor:pointer; }
        button:hover { background:#0056b3; }
        a { text-decoration:none; color:#007bff; }
        a:hover { text-decoration:underline; }
        .error { color:red; margin-bottom:15px; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Register</h2>
        <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="POST">
            <input type="text" name="name" placeholder="Your Name" required><br>
            <input type="email" name="email" placeholder="Email Address" required><br>
            <input type="password" name="password" placeholder="Password" required><br>
            <button type="submit">Register</button>
        </form>
        <p>Already have an account? <a href="login.php">Login here</a></p>
    </div>
</body>

</html>