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

<h3>Naam:</h3>
<input type="text" name="naam" >

<h3>Prijs:</h3>
<input type="number" step="0.01" name="prijs">

<h3>Categorie:</h3>
<input type="text" name="categorie">

<h3>Beschrijving:</h3>
<textarea name="beschrijving"></textarea>

<button type="submit">Opslaan</button>

</form>

<a href="index.php">Terug naar overzicht</a>

</body>
</html>
