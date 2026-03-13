<?php

include 'config.php';

$id = $_POST['id'];
$naam = $_POST['naam'];
$prijs = $_POST['prijs'];
$categorie = $_POST['categorie'];
$beschrijving = $_POST['beschrijving'];

$stmt = $conn->prepare(
"UPDATE producten 
SET naam=?, prijs=?, categorie=?, beschrijving=? 
WHERE id=?"
);

$stmt->bind_param("sdssi",
$naam,
$prijs,
$categorie,
$beschrijving,
$id
);

$stmt->execute();

header("Location: index.php");

?>
