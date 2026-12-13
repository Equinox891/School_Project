<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cennik</title>
    <link rel="stylesheet" href="css/styl.css">
    <link rel="stylesheet" href="css/styl_cennik.css">
</head>
<body>
    <header><h1>Cennik</h1></header>
    <nav>
        <a href="index.php">Strona Główna</a>
        <a href="nowosci.php">Nowości</a>
        <a href="kontakt.php">Kontakt</a>
        <a href="cennik.php" class="active">Cennik</a>
        <a href="logowanie.php">Logowanie</a>
    </nav>
    <main>
        <section>
            <h2>Grupy w naszym przedszkolu</h2>
            <table>
                <tr>
                    <th>Grupa</th>
                    <th>Liczba dzieci</th>
                    <th>Cena za miesiąc</th>
                </tr>
                <?php
                $polaczenie = mysqli_connect("localhost", "root", "", "aurelian");
                $zapytanie = "SELECT d.grupa, COUNT(DISTINCT d.id_dziecka) AS ile_dzieci FROM dzieci d GROUP BY d.grupa ORDER BY d.grupa";
                $wynik = mysqli_query($polaczenie, $zapytanie);
                while ($wiersz = mysqli_fetch_array($wynik)) {
                    $nazwaGrupy = $wiersz['grupa'];
                    $cenaZaMiesiac = 0;
                    if ($nazwaGrupy == "Biedronki") { $cenaZaMiesiac = 800; }
                    if ($nazwaGrupy == "Słoneczka") { $cenaZaMiesiac = 1000; }
                    if ($nazwaGrupy == "Pszczółki") { $cenaZaMiesiac = 1200; }
                    if ($nazwaGrupy == "Motylki") { $cenaZaMiesiac = 900; }
                    if ($nazwaGrupy == "Żabki") { $cenaZaMiesiac = 1100; }
                    if ($nazwaGrupy == "Krasnoludki") { $cenaZaMiesiac = 950; }
                    if ($nazwaGrupy == "Sowy") { $cenaZaMiesiac = 1050; }
                    if ($nazwaGrupy == "Liski") { $cenaZaMiesiac = 1150; }

                    echo "<tr>";
                    echo "<td>" . $nazwaGrupy . "</td>";
                    echo "<td>" . $wiersz['ile_dzieci'] . "</td>";
                    echo "<td>" . $cenaZaMiesiac . " zł</td>";
                    echo "</tr>";
                }
                ?>
            </table>
        </section>

        <section>
            <h2>Oblicz koszt pobytu</h2>
            <fieldset>
                <legend>Wprowadź dane</legend>
                <label for="il_miesiecy">Wskaż ilość miesięcy:</label>
                <input type="number" id="il_miesiecy" min="1" max="60" value="1">

                <label for="grupa">Wybierz grupę:</label>
                <select id="grupa">
                    <?php
                    $zapytanie = "SELECT DISTINCT grupa FROM dzieci ORDER BY grupa";
                    $wynik = mysqli_query($polaczenie, $zapytanie);
                    while ($wiersz = mysqli_fetch_array($wynik)) {
                        echo "<option>" . $wiersz['grupa'] . "</option>";
                    }
                    mysqli_close($polaczenie);
                    ?>
                </select>
            </fieldset>
            <p id="wynik"></p>
        </section>
    </main>
<script src="js/script.js"></script>
</body>
</html>
