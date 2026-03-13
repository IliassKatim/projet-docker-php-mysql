<!DOCTYPE html>
<html>
<head>
<title>Formulaire d'enregistrement</title>
</head>

<body>

<h1>Formulaire d'enregistrement</h1>

<form action="save.php" method="post">

<label>Nom :</label><br>
<input type="text" name="nom" required><br><br>

<label>Email :</label><br>
<input type="email" name="email" required><br><br>

<button type="submit">Enregistrer</button>

<a href="list.php">Voir la liste</a>

</form>

</body>
</html>