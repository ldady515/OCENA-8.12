
<?php

require_once "config/seja.php";

$sporocilo = "";
$uspesno = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Pridobimo podatke iz obrazca
    $ime = trim($_POST["ime"]);
    $priimek = trim($_POST["priimek"]);
    $email = trim($_POST["email"]);
    $geslo = $_POST["geslo"];
    $ponovi_geslo = $_POST["ponovi_geslo"];

    // Preverimo, ali so polja izpolnjena
    if (empty($ime) || empty($priimek) ||
        empty($email) || empty($geslo)) {

        $sporocilo = "Izpolnite vsa obvezna polja.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $sporocilo = "Vnesite veljaven e-poštni naslov.";

    } elseif (strlen($geslo) < 8) {

        $sporocilo = "Geslo mora imeti vsaj 8 znakov.";

    } elseif ($geslo !== $ponovi_geslo) {

        $sporocilo = "Gesli se ne ujemata.";

    } else {

        // Geslo varno pretvorimo v zgoščeno vrednost
        $zgoščeno_geslo = password_hash(
            $geslo,
            PASSWORD_DEFAULT
        );

        // Pripravimo SQL poizvedbo
        $sql = "INSERT INTO uporabniki
                (ime, priimek, email, geslo)
                VALUES (?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "ssss",
            $ime,
            $priimek,
            $email,
            $zgoščeno_geslo
        );

        try {

            if ($stmt->execute()) {
                $sporocilo = "Registracija je bila uspešna!";
                $uspesno = true;
            }

        } catch (mysqli_sql_exception $e) {

            if ($e->getCode() == 1062) {
                $sporocilo = "Ta e-poštni naslov je že registriran.";
            } else {
                $sporocilo = "Pri registraciji je prišlo do napake.";
            }

        }

        $stmt->close();
    }
}

?>


<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registracija | Varstvo ljubljenčkov</title>
    <link rel="stylesheet" href="obl.css">
</head>

<body>

<header class="glava">
    <h1>Varstvo ljubljenčkov</h1>
    <p>Ustvarite svoj uporabniški račun</p>
</header>

<nav class="navigacija">
    <ul>
        <li><a href="index.php">Domov</a></li>
        <li><a href="storitve.php">Naše storitve</a></li>
        <li><a href="registracija.php" aria-current="page">Registracija</a></li>
        <li><a href="prijava.php">Prijava</a></li>
    </ul>
</nav>

<main class="vsebina">

    <section class="kartica">

        <h2>Registracija uporabnika</h2>

        <?php if ($sporocilo != ""): ?>
            <p class="uspesno">
                <?= htmlspecialchars($sporocilo, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <?php if (!$uspesno): ?>

        <form method="POST" action="registracija.php">

            <div class="izpolni">
                <label for="ime">Ime:</label>
                <input type="text" id="ime" name="ime"
                       required maxlength="50">
            </div>

            <div class="izpolni">
                <label for="priimek">Priimek:</label>
                <input type="text" id="priimek" name="priimek"
                       required maxlength="50">
            </div>

            <div class="izpolni">
                <label for="email">E-poštni naslov:</label>
                <input type="email" id="email" name="email"
                       required maxlength="100">
            </div>

            <div class="izpolni">
                <label for="geslo">Geslo:</label>
                <input type="password" id="geslo" name="geslo"
                       required minlength="8">
            </div>

            <div class="izpolni">
                <label for="ponovi_geslo">Ponovi geslo:</label>
                <input type="password" id="ponovi_geslo"
                       name="ponovi_geslo" required>
            </div>

            <button type="submit" class="gumb">
                Ustvari račun
            </button>

        </form>

        <?php else: ?>

            <p>Registracija je zaključena.</p>
            <a href="prijava.php" class="gumb">
                Prijavi se
            </a>

        <?php endif; ?>

    </section>

</main>

<footer class="noga">
    <p>Varstvo ljubljenčkov</p>
</footer>

</body>
</html>

