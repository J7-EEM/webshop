<?php
require 'header.php';
include 'config.php';

$naam = $_POST['naam'];
$prijs = $_POST['prijs'];
$categorie = $_POST['categorie'];
$beschrijving = $_POST['beschrijving'];

if(empty($naam) || empty($prijs) || empty($categorie)){

echo "Vul alle verplichte velden in";
exit;

}

$stmt = $conn->prepare(
"INSERT INTO producten (naam, prijs, categorie, beschrijving)
VALUES (?, ?, ?, ?)"
);

$stmt->bind_param("sdss", $naam, $prijs, $categorie, $beschrijving);

if($stmt->execute()){

echo "Product succesvol toegevoegd<br>";
echo "<a href='index.php'>Terug naar producten</a>";

}else{

echo "Fout bij opslaan";

}

$stmt->close();
$conn->close();

?>
