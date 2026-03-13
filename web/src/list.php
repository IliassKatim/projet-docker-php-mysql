<?php

$mysqli = new mysqli("mysql", "user", "userpassword", "testdb");


$result = $mysqli->query("SELECT * FROM users ORDER BY id DESC");

?>

<!DOCTYPE html>
<html>

<head>
<title>Liste utilisateurs</title>
</head>

<body>

<h1>Utilisateurs enregistrés</h1>

<a href="index.php">Nouveau</a>

<table border="1">

<tr>
<th>ID</th>
<th>Nom</th>
<th>Email</th>
<th>Date</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>

<tr>
<td><?= $row['id'] ?></td>
<td><?= htmlspecialchars($row['nom']) ?></td>
<td><?= htmlspecialchars($row['email']) ?></td>
<td><?= $row['created_at'] ?></td>
</tr>

<?php endwhile; ?>

</table>

</body>
</html>