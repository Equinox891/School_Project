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
<?php
$polaczenie = mysqli_connect("localhost", "root", "", "aurelian");
?>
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
                    $sql = "SELECT d.grupa, COUNT(DISTINCT d.id_dziecka) AS ile_dzieci FROM dzieci d GROUP BY d.grupa ORDER BY d.grupa";
                    $wynik = mysqli_query($polaczenie, $sql);
                    while ($wiersz = mysqli_fetch_array($wynik)) {
                        $grupa = $wiersz['grupa'];
                        $cena = 0;
                        if ($grupa == "Biedronki") { $cena = 800; }
                        if ($grupa == "Słoneczka") { $cena = 1000; }
                        if ($grupa == "Pszczółki") { $cena = 1200; }
                        if ($grupa == "Motylki") { $cena = 900; }
                        if ($grupa == "Żabki") { $cena = 1100; }
                        if ($grupa == "Krasnoludki") { $cena = 950; }
                        if ($grupa == "Sowy") { $cena = 1050; }
                        if ($grupa == "Liski") { $cena = 1150; }

                        echo "<tr>";
                        echo "<td>" . $grupa . "</td>";
                        echo "<td>" . $wiersz['ile_dzieci'] . "</td>";
                        echo "<td>" . $cena . " zł</td>";
                        echo "</tr>";
                    }
                ?>
            </table>
        </section>

        <section>
            <h2>Oblicz koszt pobytu</h2>
            <form method="post">
                <fieldset>
                    <legend>Wprowadź dane</legend>
                    <label for="num_of_months">Wskaż ilość miesięcy:</label>
                    <input type="number" id="num_of_months" name="miesiace" min="1" max="60" required>
                    <label for="group_choice">Wybierz grupę:</label>
                    <select id="group_choice" name="grupa">
                        <?php
                            $sql = "SELECT DISTINCT grupa FROM dzieci ORDER BY grupa";
                            $wynik = mysqli_query($polaczenie, $sql);
                            while ($g = mysqli_fetch_array($wynik)) {
                                echo "<option>" . $g['grupa'] . "</option>";
                            }
                        ?>
                    </select>
                    <button type="submit" name="submit">Wyślij</button>
                </fieldset>
            </form>

            <?php
                if (isset($_POST['submit'])) {
                    $miesiace = (int)$_POST['miesiace'];
                    $grupa = $_POST['grupa'];

                    $cena = 0;
                    if ($grupa == "Biedronki") { $cena = 800; }
                    if ($grupa == "Słoneczka") { $cena = 1000; }
                    if ($grupa == "Pszczółki") { $cena = 1200; }
                    if ($grupa == "Motylki") { $cena = 900; }
                    if ($grupa == "Żabki") { $cena = 1100; }
                    if ($grupa == "Krasnoludki") { $cena = 950; }
                    if ($grupa == "Sowy") { $cena = 1050; }
                    if ($grupa == "Liski") { $cena = 1150; }

                    $koszt = $miesiace * $cena;
                    echo "<p id='answer'>Koszt: " . $koszt . " zł</p>";
                }
            ?>
        </section>
    </main>
<?php 
    mysqli_close($polaczenie); 
?>
</body>
</html>