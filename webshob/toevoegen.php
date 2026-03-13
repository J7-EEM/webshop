<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
<title>Product toevoegen</title>
</head>

<body>


<div class="container">

<h1>Product toevoegen</h1>

<form method="POST" action="opslaan.php">

Naam:
<input type="text" name="naam">

Prijs:
<input type="number" step="0.01" name="prijs">

Categorie:
<input type="text" name="categorie">

Beschrijving:
<textarea name="beschrijving"></textarea>

<button type="submit">Opslaan</button>

</form>

<a href="index.php">Terug naar overzicht</a>

</body>
</html>
