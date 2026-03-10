<?php
include "config.php";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm = $_POST["confirm"];

    if(empty($username) || empty($email) || empty($password)){
        echo "All fields required!";
    }
    elseif($password !== $confirm){
        echo "Passwords do not match!";
    }
    else{

        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("INSERT INTO users(username,email,password) VALUES(?,?,?)");
        $stmt->execute([$username,$email,$hashed]);

        header("Location: login.php");
    }
}
?>

<link rel="stylesheet" href="style.css">

<div class="container">
<h2>Register</h2>

<form method="POST">
<input type="text" name="username" placeholder="Username" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<input type="password" name="confirm" placeholder="Confirm Password" required>

<button type="submit">Register</button>
</form>

<a href="login.php" class="auth-link">Login here</a>
</div>