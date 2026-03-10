<?php
include "config.php";

if($_SERVER["REQUEST_METHOD"] == "POST"){

$title = $_POST["title"];
$amount = $_POST["amount"];
$desc = $_POST["description"];

if(empty($title) || $amount < 0){
echo "Invalid input!";
}else{

$stmt = $pdo->prepare("INSERT INTO transactions(title,amount,description) VALUES(?,?,?)");
$stmt->execute([$title,$amount,$desc]);

header("Location: dashboard.php");

}
}
?>

<link rel="stylesheet" href="style.css">

<div class="container">
<h2>Add Transaction</h2>

<form method="POST">
<input type="text" name="title" placeholder="Title" required>
<input type="number" name="amount" placeholder="Amount" required>
<textarea name="description" placeholder="Description"></textarea>

<button type="submit">Save</button>
</form>
</div>