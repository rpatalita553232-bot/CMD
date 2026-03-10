<?php
include "config.php";

if(!isset($_SESSION["user"])){
header("Location: login.php");
}

$stmt = $pdo->prepare("SELECT * FROM transactions");
$stmt->execute();
$data = $stmt->fetchAll();
?>

<link rel="stylesheet" href="style.css">

<div class="header">

    <h2>Welcome <?php echo $_SESSION['user']; ?></h2>

    <div class="top-actions">
        <a href="add.php" class="btn btn-add">Add Transaction</a>
        <a href="logout.php" class="btn btn-logout">Logout</a>
    </div>

</div>

<table>
<tr>
<th>ID</th>
<th>Title</th>
<th>Amount</th>
<th>Description</th>
<th>Actions</th>
</tr>

<?php foreach($data as $row): ?>

<tr>
<td><?= $row["id"] ?></td>
<td><?= $row["title"] ?></td>
<td><?= $row["amount"] ?></td>
<td><?= $row["description"] ?></td>

<td>
<a href="edit.php?id=<?= $row["id"] ?>">Edit</a>
<a href="delete.php?id=<?= $row["id"] ?>" onclick="return confirm('Delete this record?')">Delete</a>
</td>
</tr>

<?php endforeach; ?>

</table>