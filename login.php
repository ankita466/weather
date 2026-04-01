<?php
session_start();

// Pre-filled credentials
$correct_email = "ankitabca008@gmail.com";
$correct_password = "anku@1234"; 
$correct_username = "ankita";

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    if($email === $correct_email && $password === $correct_password){
        $_SESSION['user'] = $correct_username;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid email or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Weather App</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="colorful-form-container">
    <h2>Login</h2>

    <?php if(isset($error)){ echo "<p class='error'>$error</p>"; } ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button name="login">Login</button>
    </form>

    <a href="register.php">Register Here</a>
</div>

</body>
</html>