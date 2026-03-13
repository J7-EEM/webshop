<?php include 'config.php'; ?>

<!DOCTYPE html>
<html>
<head>
<title>Webshop</title>
<link rel="stylesheet" href="style.css">
</head>

<body>
    

<h1>Producten</h1>

<a href="toevoegen.php">Nieuw product toevoegen</a>
<a href="zoeken.php">zoeken</a>

<hr>

<?php

$sql = "SELECT * FROM producten";
$result = $conn->query($sql);

while($row = $result->fetch_assoc()){

echo "<h3>".$row['naam']."</h3>";
echo "Prijs: €".$row['prijs']."<br>";
echo "Categorie: ".$row['categorie']."<br>";
echo $row['beschrijving']."<br>";

echo "<a href='bewerken.php?id=".$row['id']."'>Bewerken</a> | ";

echo "<a href='verwijderen.php?id=".$row['id']."'
onclick=\"return confirm('Weet je het zeker?');\">
Verwijderen</a>";

echo "<hr>";

}

?>

</body>
</html>
