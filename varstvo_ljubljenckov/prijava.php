
<?php

require_once "config/seja.php";
require_once "config/povezava.php";



$sporocilo = "";
$prijavljen = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Pridobimo podatke iz obrazca
    $email = trim($_POST["email"]);
    $geslo = $_POST["geslo"];

    // Poiščemo uporabnika v podatkovni bazi
    $sql = "SELECT id, ime, priimek, email, geslo, vloga
            FROM uporabniki
            WHERE email = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();

    // Pridobimo podatke uporabnika
    $rezultat = $stmt->get_result();
    $uporabnik = $rezultat->fetch_assoc();

    // Preverimo, ali uporabnik obstaja in ali je geslo pravilno
    if ($uporabnik && password_verify($geslo, $uporabnik["geslo"])) {

        // Ustvarimo novo sejo
        session_regenerate_id(true);

        // Shranimo podatke prijavljenega uporabnika
        $_SESSION["uporabnik_id"] = $uporabnik["id"];
        $_SESSION["ime"] = $uporabnik["ime"];
        $_SESSION["priimek"] = $uporabnik["priimek"];
        $_SESSION["email"] = $uporabnik["email"];
        $_SESSION["vloga"] = $uporabnik["vloga"];

        $sporocilo = "Uspešno ste se prijavili!";
        $prijavljen = true;

    } else {

        $sporocilo = "Napačna e-pošta ali geslo.";

    }

    $stmt->close();
}

?>


<!DOCTYPE html>
<html lang="sl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Prijava | Varstvo ljubljenčkov</title>
    <link rel="stylesheet" href="obl.css">
</head>

<body>

<header class="glava">
    <h1>Varstvo ljubljenčkov</h1>
    <p>Prijavite se v svoj uporabniški račun</p>
</header>

<nav class="navigacija">
        <ul>
            <li><a href="index.php" >Domov</a></li>
            <li><a href="storitve.php">Naše storitve</a></li>
            <li><a href="kontakt.php">Kontakt</a></li>
            <li><a href="prijava.php"aria-current="page">Prijava</a></li>
            <li><a href="/varstvo_ljubljenckov/uporabnik/moj_racun.php">Moj račun</a></li>

        </ul>
    </nav>

<main class="vsebina">

    <section class="kartica">

        <h2>Prijava uporabnika</h2>

        <?php if ($sporocilo != ""): ?>
            <p class="uspesno">
                <?= htmlspecialchars($sporocilo, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <?php if (!$prijavljen): ?>

        <form method="POST" action="prijava.php">

            <div class="izpolni">
                <label for="email">E-poštni naslov:</label>
                <input type="email" id="email" name="email"
                       required>
            </div>

            <div class="izpolni">
                <label for="geslo">Geslo:</label>
                <input type="password" id="geslo" name="geslo"
                       required>
            </div>

            <button type="submit" class="gumb">
                Prijava
            </button>

        </form>

        <p>Še nimate računa?
            <a href="registracija.php">Registrirajte se.</a>
        </p>

        <?php else: ?>

            <p>Dobrodošli, 
                <?= htmlspecialchars($_SESSION["ime"], ENT_QUOTES, 'UTF-8') ?>!
            </p>

            <a href="uporabnik/moj_racun.php" class="gumb">
            Odpri moj račun
            </a>

        <?php endif; ?>

    </section>

</main>

<footer class="noga">
    <p>Varstvo ljubljenčkov</p>
</footer>

</body>
</html>
