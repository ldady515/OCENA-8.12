<?php
require_once "config/seja.php";

// Izpraznimo podatke seje.
$_SESSION = [];

// Uničimo sejo.
session_destroy();

// Uporabnika preusmerimo na prijavo.
header("Location: prijava.php");
exit;
?>