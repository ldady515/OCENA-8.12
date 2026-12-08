<?php

require_once "config/povezava.php";

// Nastavimo slovenski časovni pas.
date_default_timezone_set("Europe/Ljubljana");

// Določimo ure terminov.
$ure = [
    "08:00:00",
    "10:00:00",
    "12:00:00",
    "14:00:00",
    "16:00:00",
    "18:00:00",
    "20:00:00"
];

// Pripravimo SQL poizvedbo.
$sql = "INSERT IGNORE INTO termini (datum, ura)
        VALUES (?, ?)";

$stmt = $conn->prepare($sql);

$stevilo_novih = 0;

// Ustvarimo termine za naslednjih 30 dni.
for ($i = 0; $i < 30; $i++) {

    $datum = date("Y-m-d", strtotime("+$i days"));

    foreach ($ure as $ura) {

        $stmt->bind_param("ss", $datum, $ura);
        $stmt->execute();

        // Štejemo samo na novo ustvarjene termine.
        $stevilo_novih += $stmt->affected_rows;
    }
}

$stmt->close();

echo "Ustvarjanje terminov je zaključeno.<br>";
echo "Novih terminov: " . $stevilo_novih . "<br>";
echo "Skupno število terminov v 30-dnevnem obdobju: 210.";

?>