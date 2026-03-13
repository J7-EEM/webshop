<!DOCTYPE html>
<html>
<head>
<title>Product toevoegen</title>
</head>

<body>

<h1>Product toevoegen</h1>

<form method="POST" action="opslaan.php">

Naam:<br>
<input type="text" name="naam" required><br><br>

Prijs:<br>
<input type="number" step="0.01" name="prijs" required><br><br>

Categorie:<br>
<input type="text" name="categorie" required><br><br>

Beschrijving:<br>
<textarea name="beschrijving"></textarea><br><br>

<button type="submit">Opslaan</button>

</form>

<br>

<a href="index.php">Terug naar overzicht</a>

</body>
</html>
