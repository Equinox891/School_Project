<?php
session_start();

if (!isset($_SESSION['id_pracownika'])) {
    header("Location: logowanie.php");
    exit;
}

if ($_SESSION['stanowisko'] != 'Dyrektor') {
    header("Location: panel_pracownika.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel dyrektora</title>
    <link rel="stylesheet" href="css/styl.css">
    <link rel="stylesheet" href="css/styl_Log_in.css">
</head>
<body>
<?php
    $polaczenie = mysqli_connect("localhost", "root", "", "aurelian");
?>
    <header>
        <h1>Panel dyrektora</h1>
        <p>Zalogowano jako: 
        <?php
            echo $_SESSION['imie'] . " " . $_SESSION['nazwisko']; 
         ?>
        </p>
    </header>
    <nav>
        <a href="index.php">Strona Główna</a>
        <a href="nowosci.php">Nowości</a>
        <a href="kontakt.php">Kontakt</a>
        <a href="cennik.php">Cennik</a>
        <a href="wyloguj.php">Wyloguj</a>
    </nav>

    <main>
        <section>
            <h2>Wszyscy pracownicy</h2>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Imię i nazwisko</th>
                    <th>Stanowisko</th>
                    <th>Telefon</th>
                    <th>E-mail</th>
                </tr>
                <?php
                $sql = "SELECT id_pracownika, imie, nazwisko, stanowisko, telefon, email FROM pracownicy ORDER BY nazwisko";
                $wynik = mysqli_query($polaczenie, $sql);
                while ($w = mysqli_fetch_array($wynik)) {
                    echo "<tr>";
                    echo "<td>" . $w['id_pracownika'] . "</td>";
                    echo "<td>" . $w['imie'] . " " . $w['nazwisko'] . "</td>";
                    echo "<td>" . $w['stanowisko'] . "</td>";
                    echo "<td>" . $w['telefon'] . "</td>";
                    echo "<td>" . $w['email'] . "</td>";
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
                    $sql = "SELECT d.grupa, COUNT(DISTINCT d.id_dziecka) AS ile_dzieci, COUNT(DISTINCT dr.id_rodzica) AS ile_rodzicow FROM dzieci d JOIN dzieci_rodzice dr ON d.id_dziecka = dr.id_dziecka GROUP BY d.grupa ORDER BY d.grupa";
                    $wynik = mysqli_query($polaczenie, $sql);
                    while ($w = mysqli_fetch_array($wynik)) {
                        echo "<tr>";
                        echo "<td>" . $w['grupa'] . "</td>";
                        echo "<td>" . $w['ile_dzieci'] . "</td>";
                        echo "<td>" . $w['ile_rodzicow'] . "</td>";
                        echo "</tr>";
                    }
                ?>
            </table>
        </section>

        <section>
            <h2>Liczba nauczycieli</h2>
            <p>
                <?php
                    $sql = "SELECT COUNT(*) AS ile FROM nauczyciele";
                    $wynik = mysqli_query($polaczenie, $sql);
                    $w = mysqli_fetch_array($wynik);
                    echo $w['ile'];
                ?>
                nauczycieli w placówce.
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
                    $sql = "SELECT d.imie AS d_imie, d.nazwisko AS d_nazwisko, d.grupa, r.imie AS r_imie, r.nazwisko AS r_nazwisko, r.relacja, r.telefon FROM dzieci_rodzice dr JOIN dzieci d ON dr.id_dziecka = d.id_dziecka JOIN rodzice r ON dr.id_rodzica = r.id_rodzica ORDER BY d.nazwisko, r.nazwisko LIMIT 30";
                    $wynik = mysqli_query($polaczenie, $sql);
                    while ($w = mysqli_fetch_array($wynik)) {
                        echo "<tr>";
                        echo "<td>" . $w['d_imie'] . " " . $w['d_nazwisko'] . "</td>";
                        echo "<td>" . $w['grupa'] . "</td>";
                        echo "<td>" . $w['r_imie'] . " " . $w['r_nazwisko'] . "</td>";
                        echo "<td>" . $w['relacja'] . "</td>";
                        echo "<td>" . $w['telefon'] . "</td>";
                        echo "</tr>";
                    }
                ?>
            </table>
        </section>
    </main>
<?php 
    mysqli_close($polaczenie); 
?>
</body>
</html>