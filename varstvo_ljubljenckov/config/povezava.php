
<?php

// Podatki za povezavo s podatkovno bazo
$servername = "localhost";
$username = "root";
$password = "";
$database = "varstvo_ljubljenckov";

// Ustvarimo povezavo
$conn = new mysqli(
    $servername,
    $username,
    $password,
    $database
);

// Preverimo, ali je povezava uspela
if ($conn->connect_error) {
    die("Napaka pri povezavi: " . $conn->connect_error);
}

// Nastavimo kodiranje znakov
$conn->set_charset("utf8mb4");

?>
