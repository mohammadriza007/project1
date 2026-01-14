<?php
$host = "localhost";
$dbname = "popkoorsing4you";
$user = "root";
$pass = "";

/* Databaseverbinding maken */
$conn = new mysqli($host, $user, $pass, $dbname);

/* Foutafhandeling */
if ($conn->connect_error) {
    die("Databaseverbinding mislukt: " . $conn->connect_error);
}
?>
