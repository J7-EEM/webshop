<?php include 'config.php'; ?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
<title>Zoeken</title>
</head>

<body>

<h1>Zoekresultaten</h1>

<form method="GET">
<input type="text" name="zoek">
<button type="submit">Zoeken</button>
</form>

<a href="index.php">Terug</a>

<hr>

<?php

if(isset($_GET['zoek'])){

$zoek = "%".$_GET['zoek']."%";

$stmt = $conn->prepare(
"SELECT * FROM producten 
WHERE naam LIKE ? OR categorie LIKE ?"
);

$stmt->bind_param("ss",$zoek,$zoek);

$stmt->execute();

$result = $stmt->get_result();

while($row = $result->fetch_assoc()){

echo "<h3>".$row['naam']."</h3>";
echo "Prijs: €".$row['prijs']."<br>";
echo "Categorie: ".$row['categorie']."<br>";
echo $row['beschrijving']."<br><br>";

}

}

?>

</body>
</html>
