
<?php
require 'header.php';
include 'config.php';

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM producten WHERE id = ?");
$stmt->bind_param("i",$id);
$stmt->execute();

$result = $stmt->get_result();
$product = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Product bewerken</title>
</head>

<body>

<h1>Product bewerken</h1>

<form method="POST" action="update.php">

<input type="hidden" name="id" value="<?php echo $product['id']; ?>">

Naam:<br>
<input type="text" name="naam" value="<?php echo $product['naam']; ?>"><br><br>

Prijs:<br>
<input type="number" step="0.01" name="prijs"
value="<?php echo $product['prijs']; ?>"><br><br>

Categorie:<br>
<input type="text" name="categorie"
value="<?php echo $product['categorie']; ?>"><br><br>

Beschrijving:<br>
<textarea name="beschrijving"><?php echo $product['beschrijving']; ?></textarea><br><br>

<button type="submit">Opslaan</button>

</form>

<br>
<a href="index.php">Terug</a>

</body>
</html>
