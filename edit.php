<?php
include "config.php";

$id = $_GET["id"];

$stmt = $pdo->prepare("SELECT * FROM transactions WHERE id=?");
$stmt->execute([$id]);
$data = $stmt->fetch();

if($_SERVER["REQUEST_METHOD"] == "POST"){

$title = $_POST["title"];
$amount = $_POST["amount"];
$desc = $_POST["description"];

$stmt = $pdo->prepare("UPDATE transactions SET title=?,amount=?,description=? WHERE id=?");
$stmt->execute([$title,$amount,$desc,$id]);

header("Location: dashboard.php");
}
?>

<link rel="stylesheet" href="style.css">

<form method="POST">

<input type="text" name="title" value="<?= $data["title"] ?>">
<input type="number" name="amount" value="<?= $data["amount"] ?>">
<textarea name="description"><?= $data["description"] ?></textarea>

<button type="submit">Update</button>

</form>