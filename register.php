<?php
session_start();

// Simulate registration (for demo purpose, no database)
if(isset($_POST['register'])){
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];

    if($password !== $confirm){
        $error = "Passwords do not match!";
    } else {
        $success = "Registration successful! You can now <a href='login.php'>Login</a>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - Weather App</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="colorful-form-container">
    <h2>Register</h2>

    <?php 
    if(isset($error)){ echo "<p class='error'>$error</p>"; } 
    if(isset($success)){ echo "<p class='success'>$success</p>"; } 
    ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="confirm" placeholder="Confirm Password" required>
        <button name="register">Register</button>
    </form>

    <a href="login.php">Already have an account? Login</a>
</div>

</body>
</html>