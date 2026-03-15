<?php
session_start();
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Check if user exists
    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();

        // Verify password
        if (password_verify($password, $user['password'])) {
            // Store user info in session
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['name']; // <-- store the name for dashboard

            // Redirect to dashboard
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Wrong password!";
        }
    } else {
        $error = "User not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Study Planner</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; display: flex; justify-content:center; align-items:center; height:100vh; }
        .login-container { background: #fff; padding: 30px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.2); text-align:center; }
        input { padding: 10px; margin: 5px 0; width: 80%; border-radius:5px; border:1px solid #ccc; }
        button { padding: 10px 20px; border:none; background:#28a745; color:#fff; border-radius:5px; cursor:pointer; }
        button:hover { background:#218838; }
        .error { color:red; margin-bottom: 10px; }
        a { text-decoration:none; color:#007bff; }
        a:hover { text-decoration:underline; }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Login</h2>
        <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="POST">
            <input type="email" name="email" placeholder="Email" required><br>
            <input type="password" name="password" placeholder="Password" required><br>
            <button type="submit">Login</button>
        </form>
        <p>Don't have an account? <a href="register.php">Register Here</a></p>
    </div>
</body>
</html>