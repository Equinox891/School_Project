<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel pracownika</title>
    <link rel="stylesheet" href="css/styl.css">
    <link rel="stylesheet" href="css/styl_Log_in.css">
</head>
<body>
<header>
    <h1>Panel pracownika</h1>
    <p>Zalogowano jako: <?php echo $_SESSION['imie'] . " " . $_SESSION['nazwisko']; ?></p>
</header>
<nav>
    <a href="index.php">Strona Główna</a>
    <a href="nowosci.php">Nowości</a>
    <a href="kontakt.php">Kontakt</a>
    <a href="cennik.php">Cennik</a>
    <a href="wyloguj.php" onclick="return potwierdzWylogowanie()">Wyloguj</a>
</nav>
<main>
    <section>
        <h2>Witaj, <?php echo $_SESSION['imie']; ?>!</h2>
        <p>Twoje stanowisko: <b><?php echo $_SESSION['stanowisko']; ?></b></p>
    </section>

    <section>
        <h2>Twoja grupa</h2>
        <?php
        $polaczenie = mysqli_connect("localhost", "root", "", "aurelian");
        $idPracownika = $_SESSION['id_pracownika'];
        $zapytanie = "SELECT id_nauczyciela, specjalizacja FROM nauczyciele WHERE id_pracownika = $idPracownika";
        $wynik = mysqli_query($polaczenie, $zapytanie);
        $nauczyciel = mysqli_fetch_array($wynik);

        if ($nauczyciel) {
            $idNauczyciela = $nauczyciel['id_nauczyciela'];

            $zapytanie2 = "SELECT grupa FROM dzieci WHERE id_nauczyciela = $idNauczyciela LIMIT 1";
            $wynik2 = mysqli_query($polaczenie, $zapytanie2);
            $grupa = mysqli_fetch_array($wynik2);

            if ($grupa) {
                echo "<p><b>Grupa:</b> " . $grupa['grupa'] . "</p>";
            } else {
                echo "<p>Nie przypisano Cię do żadnej grupy.</p>";
            }
        } else {
            echo "<p>Nie jesteś nauczycielem.</p>";
        }
        ?>
    </section>

    <section>
        <h2>Wychowankowie w Twojej grupie</h2>
        <table>
            <tr>
                <th>Imię i nazwisko</th>
                <th>Data przyjęcia</th>
                <th>Rodzic</th>
                <th>Relacja</th>
                <th>Telefon</th>
                <th>E-mail</th>
            </tr>
            <?php
            if ($nauczyciel) {
                $zapytanie3 = "SELECT d.imie, d.nazwisko, d.data_przyjecia, r.imie AS r_imie, r.nazwisko AS r_nazwisko, r.relacja, r.telefon, r.email
                               FROM dzieci d
                               JOIN dzieci_rodzice dr ON d.id_dziecka = dr.id_dziecka
                               JOIN rodzice r ON dr.id_rodzica = r.id_rodzica
                               WHERE d.id_nauczyciela = $idNauczyciela
                               ORDER BY d.nazwisko";
                $wynik3 = mysqli_query($polaczenie, $zapytanie3);
                while ($wiersz = mysqli_fetch_array($wynik3)) {
                    echo "<tr>";
                    echo "<td>" . $wiersz['imie'] . " " . $wiersz['nazwisko'] . "</td>";
                    echo "<td>" . $wiersz['data_przyjecia'] . "</td>";
                    echo "<td>" . $wiersz['r_imie'] . " " . $wiersz['r_nazwisko'] . "</td>";
                    echo "<td>" . $wiersz['relacja'] . "</td>";
                    echo "<td>" . $wiersz['telefon'] . "</td>";
                    echo "<td>" . $wiersz['email'] . "</td>";
                    echo "</tr>";
                }
            }
            ?>
        </table>
    </section>
</main>
<?php mysqli_close($polaczenie); ?>
<script src="js/script.js"></script>
</body>
</html>
