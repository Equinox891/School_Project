<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel dyrektora</title>
    <link rel="stylesheet" href="css/styl.css">
    <link rel="stylesheet" href="css/styl_logowanie.css">
</head>
<body>
<header>
    <h1>Panel dyrektora</h1>
    <p>Zalogowano jako: 
    <?php 
        $polaczenie = mysqli_connect("localhost", "root", "", "aurelian");
        echo $_SESSION['imie'] . " " . $_SESSION['nazwisko']; 
    ?>
    </p>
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
        <h2>Wszyscy pracownicy</h2>
        <table>
            <tr>
                <th>Imię i nazwisko</th>
                <th>Stanowisko</th>
                <th>Telefon</th>
                <th>E-mail</th>
            </tr>
            <?php
            $idDyrektora = $_SESSION['id_pracownika'];
            $zapytanie = "SELECT imie, nazwisko, stanowisko, telefon, email FROM pracownicy WHERE id_pracownika != $idDyrektora";
            $wynik = mysqli_query($polaczenie, $zapytanie);
            while ($wiersz = mysqli_fetch_array($wynik)) {
                echo "<tr>";
                echo "<td>" . $wiersz['imie'] . " " . $wiersz['nazwisko'] . "</td>";
                echo "<td>" . $wiersz['stanowisko'] . "</td>";
                echo "<td>" . $wiersz['telefon'] . "</td>";
                echo "<td>" . $wiersz['email'] . "</td>";
                echo "</tr>";
            }
            ?>
        </table>
    </section>

    <section>
        <h2>Liczba dzieci w każdej grupie</h2>
        <table>
            <tr>
                <th>Grupa</th>
                <th>Liczba dzieci</th>
                <th>Liczba rodziców</th>
            </tr>
            <?php
            $zapytanie = "SELECT d.grupa, COUNT(DISTINCT d.id_dziecka) AS ile_dzieci, COUNT(DISTINCT dr.id_rodzica) AS ile_rodzicow FROM dzieci d JOIN dzieci_rodzice dr ON d.id_dziecka = dr.id_dziecka GROUP BY d.grupa ORDER BY d.grupa";
            $wynik = mysqli_query($polaczenie, $zapytanie);
            while ($wiersz = mysqli_fetch_array($wynik)) {
                echo "<tr>";
                echo "<td>" . $wiersz['grupa'] . "</td>";
                echo "<td>" . $wiersz['ile_dzieci'] . "</td>";
                echo "<td>" . $wiersz['ile_rodzicow'] . "</td>";
                echo "</tr>";
            }
            ?>
        </table>
    </section>

    <section>
        <h2>Liczba nauczycieli</h2>
        <p>
            <?php
            $zapytanie = "SELECT COUNT(*) AS ile FROM nauczyciele";
            $wynik = mysqli_query($polaczenie, $zapytanie);
            $wiersz = mysqli_fetch_array($wynik);
            echo $wiersz['ile'];
            ?>
            nauczycieli w placówce
        </p>
    </section>

    <section>
        <h2>Powiązania dziecko–rodzic</h2>
        <table>
            <tr>
                <th>Dziecko</th>
                <th>Grupa</th>
                <th>Rodzic</th>
                <th>Relacja</th>
                <th>Telefon</th>
            </tr>
            <?php
            $zapytanie = "SELECT d.imie AS d_imie, d.nazwisko AS d_nazwisko, d.grupa, r.imie AS r_imie, r.nazwisko AS r_nazwisko, r.relacja, r.telefon FROM dzieci_rodzice dr JOIN dzieci d ON dr.id_dziecka = d.id_dziecka JOIN rodzice r ON dr.id_rodzica = r.id_rodzica ORDER BY d.nazwisko, r.nazwisko LIMIT 30";
            $wynik = mysqli_query($polaczenie, $zapytanie);
            while ($wiersz = mysqli_fetch_array($wynik)) {
                echo "<tr>";
                echo "<td>" . $wiersz['d_imie'] . " " . $wiersz['d_nazwisko'] . "</td>";
                echo "<td>" . $wiersz['grupa'] . "</td>";
                echo "<td>" . $wiersz['r_imie'] . " " . $wiersz['r_nazwisko'] . "</td>";
                echo "<td>" . $wiersz['relacja'] . "</td>";
                echo "<td>" . $wiersz['telefon'] . "</td>";
                echo "</tr>";
            }
            mysqli_close($polaczenie);
            ?>
        </table>
    </section>
</main>
<script src="js/script.js"></script>
</body>
</html>
