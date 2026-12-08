<?php
require_once "../config/seja.php";

require_once "../config/povezava.php";

// Preverimo, ali je uporabnik prijavljen.
if (!isset($_SESSION["uporabnik_id"])) {
    header("Location: ../prijava.php");
    exit;
}

$sporocilo = "";
$uspesno = false;

// Dovoljeni storitvi.
$storitve = [
    "Varstvo psa",
    "Varstvo mačke"
];

// Obdelava obrazca.
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $termin_id = filter_input(INPUT_POST, "termin_id", FILTER_VALIDATE_INT);
    $storitev = $_POST["storitev"] ?? "";
    $dodatno_sporocilo = trim($_POST["sporocilo"] ?? "");

    if (!$termin_id || !in_array($storitev, $storitve, true)) {

        $sporocilo = "Izberite veljaven termin in storitev.";

    } else {

        try {
            // Začnemo transakcijo.
            $conn->begin_transaction();

            // Preverimo, ali termin obstaja in je še v prihodnosti.
            $sql = "SELECT id
                    FROM termini
                    WHERE id = ?
                    AND TIMESTAMP(datum, ura) > NOW()
                    FOR UPDATE";

            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $termin_id);
            $stmt->execute();

            $rezultat = $stmt->get_result();
            $termin = $rezultat->fetch_assoc();
            $stmt->close();

            if (!$termin) {

                $conn->rollback();
                $sporocilo = "Izbrani termin ni več na voljo.";

            } else {

                // Shranimo rezervacijo.
                $sql = "INSERT INTO rezervacije
                        (uporabnik_id, termin_id, storitev, sporocilo)
                        VALUES (?, ?, ?, ?)";

                $stmt = $conn->prepare($sql);

                $uporabnik_id = $_SESSION["uporabnik_id"];

                $stmt->bind_param(
                    "iiss",
                    $uporabnik_id,
                    $termin_id,
                    $storitev,
                    $dodatno_sporocilo
                );

                $stmt->execute();
                $stmt->close();

                // Potrdimo shranjevanje.
                $conn->commit();

                $sporocilo = "Rezervacija je bila uspešno oddana!";
                $uspesno = true;
            }

        } catch (mysqli_sql_exception $e) {

            $conn->rollback();

            if ($e->getCode() == 1062) {
                $sporocilo = "Ta termin je medtem rezerviral drug uporabnik.";
            } else {
                $sporocilo = "Pri rezervaciji je prišlo do napake.";
            }
        }
    }
}

// Pridobimo vse proste termine v naslednjih 30 dneh.
$sql = "SELECT t.id, t.datum, t.ura
        FROM termini t
        LEFT JOIN rezervacije r ON t.id = r.termin_id
        WHERE r.id IS NULL
        AND TIMESTAMP(t.datum, t.ura) > NOW()
        AND t.datum < DATE_ADD(CURDATE(), INTERVAL 30 DAY)
        ORDER BY t.datum, t.ura";

$rezultati = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="sl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Rezervacija termina</title>

    <link rel="stylesheet" href="../obl.css">
</head>

<body>

    <header class="glava">
        <h1>Rezervacija termina</h1>
        <p>Izberite storitev in prost termin za svojega ljubljenčka.</p>
    </header>

    <nav class="navigacija">
        <a href="../index.php">Domov</a>
        <a href="../storitve.php">Naše storitve</a>
        <a href="moj_racun.php">Moj račun</a>
    </nav>

    <main class="vsebina">

        <section class="kartica">

            <h2>Oddaj rezervacijo</h2>

            <?php if ($sporocilo != ""): ?>
                <p class="uspesno">
                    <?php echo htmlspecialchars($sporocilo); ?>
                </p>
            <?php endif; ?>

            <?php if (!$uspesno): ?>

                <form method="POST" action="rezervacija.php">

                    <label for="storitev">Izberi storitev:</label>

                    <select name="storitev" id="storitev" required>
                        <option value="">-- Izberi storitev --</option>

                        <option value="Varstvo psa">
                            Varstvo psa
                        </option>

                        <option value="Varstvo mačke">
                            Varstvo mačke
                        </option>
                    </select>

                    <br><br>

                    <label for="termin_id">Izberi datum in uro:</label>

                    <select name="termin_id" id="termin_id" required>

                        <option value="">-- Izberi termin --</option>

                        <?php while ($termin = $rezultati->fetch_assoc()): ?>

                            <option value="<?php echo $termin["id"]; ?>">

                                <?php
                                echo date(
                                    "d.m.Y",
                                    strtotime($termin["datum"])
                                );

                                echo " ob ";

                                echo substr($termin["ura"], 0, 5);
                                ?>

                            </option>

                        <?php endwhile; ?>

                    </select>

                    <br><br>

                    <label for="sporocilo">Dodatno sporočilo:</label>

                    <textarea
                        name="sporocilo"
                        id="sporocilo"
                        rows="4"
                        placeholder="Dodatne informacije o vašem ljubljenčku..."
                    ></textarea>

                    <br><br>

                    <button type="submit" class="gumb">
                        Rezerviraj termin
                    </button>

                </form>

            <?php else: ?>

                <p>Hvala za vašo rezervacijo.</p>

                <a href="moj_racun.php" class="gumb">
                    Nazaj na moj račun
                </a>

            <?php endif; ?>

        </section>

    </main>

</body>
</html>