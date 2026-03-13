<?php include 'config.php'; ?>

<!DOCTYPE html>
<html>
<head>
<title>Webshop</title>
<link rel="stylesheet" href="style.css">
</head>

<body>
    <button id="btn-switch" class="btn-switch">
                                <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#f5bd02"><path d="M480-280q-83 0-141.5-58.5T280-480q0-83 58.5-141.5T480-680q83 0 141.5 58.5T680-480q0 83-58.5 141.5T480-280ZM200-440H40v-80h160v80Zm720 0H760v-80h160v80ZM440-760v-160h80v160h-80Zm0 720v-160h80v160h-80ZM256-650l-101-97 57-59 96 100-52 56Zm492 496-97-101 53-55 101 97-57 59Zm-98-550 97-101 59 57-100 96-56-52ZM154-212l101-97 55 53-97 101-59-57Z"/></svg>
                                <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#f5bd02"><path d="M480-120q-150 0-255-105T120-480q0-150 105-255t255-105q14 0 27.5 1t26.5 3q-41 29-65.5 75.5T444-660q0 90 63 153t153 63q55 0 101-24.5t75-65.5q2 13 3 26.5t1 27.5q0 150-105 255T480-120Z"/></svg>
                </button>

<h1>Producten</h1>

<a href="toevoegen.php">Nieuw product toevoegen</a>
<a href="zoeken.php">zoeken</a>

<hr>

<?php

$sql = "SELECT * FROM producten";
$result = $conn->query($sql);

while($row = $result->fetch_assoc()){

echo "<div class='product'>";

echo "<h2>".$row['naam']."</h2>";
echo "<p>Prijs: €".$row['prijs']."</p>";
echo "<p>Categorie: ".$row['categorie']."</p>";
echo "<p>".$row['beschrijving']."</p>";

echo "</div>";

echo "<a href='bewerken.php?id=".$row['id']."'>Bewerken</a> | ";

echo "<a href='verwijderen.php?id=".$row['id']."'
onclick=\"return confirm('Weet je het zeker?');\">
Verwijderen</a>";

echo "<hr>";

}

?>
<script src="script.js"></script>
<?php require 'footer.php';?>
</body>
</html>
