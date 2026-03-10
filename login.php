<?php
include "config.php";

if($_SERVER["REQUEST_METHOD"] == "POST"){

$email = $_POST["email"];
$password = $_POST["password"];

$stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
$stmt->execute([$email]);
$user = $stmt->fetch();

if($user && password_verify($password,$user["password"])){

$_SESSION["user"] = $user["username"];

if(isset($_POST["remember"])){
setcookie("user",$user["username"],time()+86400);
}

header("Location: dashboard.php");

}else{
echo "Invalid login!";
}
}
?>

<link rel="stylesheet" href="style.css">

<div class="container">
<h2>Login</h2>

<form method="POST">
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>

<label>
<input type="checkbox" name="remember"> Remember Me
</label>

<button type="primary">Login</button>
</form>

<a href="register.php" class="auth-link">Create account</a>
</div>