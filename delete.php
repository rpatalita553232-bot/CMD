<?php
include "config.php";

$id = $_GET["id"];

$stmt = $pdo->prepare("DELETE FROM transactions WHERE id=?");
$stmt->execute([$id]);

header("Location: dashboard.php");
?>