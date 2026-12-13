<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontakt</title>
    <link rel="stylesheet" href="css/styl.css">
    <link rel="stylesheet" href="css/styl_kontakt.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>

</head>
<body>
<?php
    $polaczenie = mysqli_connect("localhost", "root", "", "aurelian");
?>
    <header><h1>Kontakt</h1></header>
    <nav>
        <a href="index.php">Strona Główna</a>
        <a href="nowosci.php">Nowości</a>
        <a href="kontakt.php" class="active">Kontakt</a>
        <a href="cennik.php">Cennik</a>
        <a href="logowanie.php">Logowanie</a>
    </nav>
    <main>
        <section>
            <h2>Napisz, albo zadzwoń do nas!</h2>
            <p>Nasz zespół liczy obecnie
                <b>
                    <?php
                        $sql = "SELECT COUNT(*) AS ile FROM pracownicy";
                        $wynik = mysqli_query($polaczenie, $sql);
                        $r = mysqli_fetch_array($wynik);
                        echo $r['ile'];
                    ?>
                </b>
                pracowników.
            </p>

            <section class="telefon">
                <i class="fa">&#xf095</i>
                <a href="tel:+48667758747">+48 667 758 747</a>
            </section>
            <section class="mail">
                <i class="fa">&#xf0e0</i>
                <a href="mailto:przedszkole.aurelian@gmail.com">przedszkole.aurelian@gmail.com</a>
            </section>
        </section>

        <section>
            <h2>Nasi nauczyciele</h2>
            <table>
                <tr>
                    <th>Imię i nazwisko</th>
                    <th>Specjalizacja</th>
                    <th>Stopień awansu</th>
                </tr>
                <?php
                    $sql = "SELECT p.imie, p.nazwisko, n.specjalizacja, n.stopien_awansu FROM nauczyciele n JOIN pracownicy p ON n.id_pracownika = p.id_pracownika ORDER BY p.nazwisko";
                    $wynik = mysqli_query($polaczenie, $sql);
                    while ($wiersz = mysqli_fetch_array($wynik)) {
                        echo "<tr>";
                        echo "<td>" . $wiersz['imie'] . " " . $wiersz['nazwisko'] . "</td>";
                        echo "<td>" . $wiersz['specjalizacja'] . "</td>";
                        echo "<td>" . $wiersz['stopien_awansu'] . "</td>";
                        echo "</tr>";
                    }
                ?>
            </table>
        </section>
    </main>
<?php mysqli_close($polaczenie); ?>
</body>
</html>
