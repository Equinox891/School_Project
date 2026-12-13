<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel rodzica</title>
    <link rel="stylesheet" href="css/styl.css">
    <link rel="stylesheet" href="css/styl_logowanie.css">
</head>
<body>
<?php
    $polaczenie = mysqli_connect("localhost", "root", "", "aurelian");
    $idRodzica = $_SESSION['id_rodzica'];
?>
<header>
    <h1>Panel rodzica</h1>
    <p>Zalogowano jako: 
    <?php 
        echo $_SESSION['imie'] . " " . $_SESSION['nazwisko']; 
    ?> (
        <?php
            echo $_SESSION['relacja']; 
        ?>
         )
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
        <h2>Twoje dziecko</h2>
        <?php
        $zapytanie = "SELECT d.imie, d.nazwisko, d.grupa, d.data_przyjecia, p.imie AS w_imie, p.nazwisko AS w_nazwisko, n.specjalizacja, n.stopien_awansu FROM dzieci_rodzice dr JOIN dzieci d ON dr.id_dziecka = d.id_dziecka JOIN nauczyciele n ON d.id_nauczyciela = n.id_nauczyciela JOIN pracownicy p ON n.id_pracownika = p.id_pracownika WHERE dr.id_rodzica = $idRodzica";
        $wynik = mysqli_query($polaczenie, $zapytanie);
        while ($wiersz = mysqli_fetch_array($wynik)) {
            echo "<p><b>Dziecko:</b> " . $wiersz['imie'] . " " . $wiersz['nazwisko'] . "</p>";
            echo "<p><b>Grupa:</b> " . $wiersz['grupa'] . "</p>";
            echo "<p><b>Data przyjęcia:</b> " . $wiersz['data_przyjecia'] . "</p>";
            echo "<p><b>Wychowawca:</b> " . $wiersz['w_imie'] . " " . $wiersz['w_nazwisko'] . "</p>";
            echo "<p><b>Specjalizacja wychowawcy:</b> " . $wiersz['specjalizacja'] . "</p>";
            echo "<p><b>Stopień awansu:</b> " . $wiersz['stopien_awansu'] . "</p>";
            echo "<hr>";
        }
        mysqli_close($polaczenie);
        ?>
    </section>
</main>
<script src="js/script.js"></script>
</body>
</html>
