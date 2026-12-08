<?php
require_once "../config/seja.php";

if (!isset($_SESSION["uporabnik_id"])) {
    header("Location: ../prijava.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moj račun - Varstvo ljubljenčkov</title>
    <link rel="stylesheet" href="../obl.css">
</head>

<body>

    <header class="glava">
        <h1>Moj račun</h1>
        <p>Dobrodošli v svojem uporabniškem računu.</p>
    </header>

    <nav class="navigacija">
    <ul>
        <li><a href="/varstvo_ljubljenckov/index.php">Domov</a></li>
        <li><a href="/varstvo_ljubljenckov/storitve.php">Naše storitve</a></li>
        <li><a href="/varstvo_ljubljenckov/kontakt.php">Kontakt</a></li>
        <li><a href="/varstvo_ljubljenckov/prijava.php">Prijava</a></li>
        <li><a href="/varstvo_ljubljenckov/uporabnik/moj_racun.php" aria-current="page">Uporabnik</a></li>
    </ul>
    </nav>

    <main class="vsebina">
        <section class="kartica">
            <h2>Podatki uporabnika</h2>

            <p>
                <strong>Ime:</strong>
                <?php echo htmlspecialchars($_SESSION["ime"]); ?>
            </p>

            <p>
                <strong>Priimek:</strong>
                <?php echo htmlspecialchars($_SESSION["priimek"]); ?>
            </p>

            <p>
                <strong>E-pošta:</strong>
                <?php echo htmlspecialchars($_SESSION["email"]); ?>
            </p>

            <br><br>

<a href="rezervacija.php" class="gumb">
    Rezerviraj termin
</a>

            <a href="../odjava.php" class="gumb">Odjava</a>
        </section>
    </main>

</body>
</html>