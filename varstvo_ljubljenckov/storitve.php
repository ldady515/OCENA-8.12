<?php require_once "config/seja.php"; ?>
<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Varstvo ljubljenčkov | Storitve</title>
    <link rel="stylesheet" href="obl.css">
</head>
<body>
    <header class="glava">
        <h1>Naše storitve</h1>
        <p>Izberite skrb za svojega ljubljenčka.</p>
    </header>

    <nav class="navigacija">
        <ul>
            <li><a href="index.php" >Domov</a></li>
            <li><a href="storitve.php"aria-current="page">Naše storitve</a></li>
            <li><a href="kontakt.php">Kontakt</a></li>
            <li><a href="prijava.php">Prijava</a></li>
            <li><a href="/varstvo_ljubljenckov/uporabnik/moj_racun.php">Moj račun</a></li>

        </ul>
    </nav>

    <main class="vsebina">
        <h2>Kaj ponujamo?</h2>

        <section class="stolpci">
            <article class="kartica">
                <h3>Varstvo psov</h3>
                <p>Za pse poskrbimo z veliko gibanja in pozornosti.</p>
                <ul>
                    <li>Sprehajanje psov</li>
                    <li>Hranjenje in sveža voda</li>
                    <li>Igra in druženje</li>

                </ul>
            </article>

            <article class="kartica">
                <h3>Varstvo mačk</h3>
                <p>Mačkam zagotovimo mirno in prijetno oskrbo.</p>
                <ul>
                    <li>Hranjenje</li>
                    <li>Čiščenje mačjega stranišča</li>
                    <li>Igra in pozornost</li>
                </ul>
            </article>
        </section>

        <section id="cenik">
            <h2>Naš cenik</h2>
            <p>Cene so okvirne in se lahko prilagodijo dogovoru.</p>

            <div>
                <table>
                    <caption>Cenik storitev varstva živali</caption>
                    <thead>
                        <tr>
                            <th>Storitev</th>
                            <th>Trajanje</th>
                            <th>Cena</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Sprehajanje psa</td>
                            <td>30 minut</td>
                            <td>8 €</td>
                        </tr>
                        <tr>
                            <td>Varstvo psa</td>
                            <td>1 ura</td>
                            <td>12 €</td>
                        </tr>
                        <tr>
                            <td>Obisk mačke na domu</td>
                            <td>30 minut</td>
                            <td>10 €</td>
                        </tr>
                        <tr>
                            <td>Dnevno varstvo</td>
                            <td>Do 8 ur</td>
                            <td>25 €</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <aside class="obvestilo">
            <h3>Pomembno obvestilo</h3>
            <p>
                Pred varstvom se dogovorimo o prehrani, navadah
                in posebnih potrebah živali.
            </p>
            <a class="gumb" href="kontakt.php">Pošlji povpraševanje</a>
        </aside>
    </main>

    <footer class="noga">
        <p>Varstvo ljubljenčkov</p>
        <p><a href="index.php">Nazaj na domačo stran</a></p>
    </footer>
</body>
</html>


