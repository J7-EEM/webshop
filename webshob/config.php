<?php

$host = "localhost";
$user = "root";
$password = "";
$db = "webshop";

$conn = new mysqli($host, $user, $password, $db);

if ($conn->connect_error) {
    die("Database verbinding mislukt");
}

?>
