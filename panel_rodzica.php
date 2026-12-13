<?php
    session_start();

    if (!isset($_SESSION['id_rodzica'])) {
        header("Location: logowanie.php");
        exit;
    }
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel rodzica</title>
    <link rel="stylesheet" href="css/styl.css">
    <link rel="stylesheet" href="css/styl_Log_in.css">
</head>
<body>
<?php
    $polaczenie = mysqli_connect("localhost", "root", "", "aurelian");
    $id_rodzica = $_SESSION['id_rodzica'];
?>
    <header>
        <h1>Panel rodzica</h1>
        <p>Zalogowano jako: <?php echo $_SESSION['imie'] . " " . $_SESSION['nazwisko']; ?> (<?php echo $_SESSION['relacja']; ?>)</p>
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
            <h2>Twoje dziecko</h2>
            <?php
                $sql = "SELECT d.imie, d.nazwisko, d.grupa, d.data_przyjecia, p.imie AS w_imie, p.nazwisko AS w_nazwisko, n.specjalizacja, n.stopien_awansu FROM dzieci_rodzice dr JOIN dzieci d ON dr.id_dziecka = d.id_dziecka JOIN nauczyciele n ON d.id_nauczyciela = n.id_nauczyciela JOIN pracownicy p ON n.id_pracownika = p.id_pracownika WHERE dr.id_rodzica = $id_rodzica";
                $wynik = mysqli_query($polaczenie, $sql);
                while ($w = mysqli_fetch_array($wynik)) {
                    echo "<p><b>Dziecko:</b> " . $w['imie'] . " " . $w['nazwisko'] . "</p>";
                    echo "<p><b>Grupa:</b> " . $w['grupa'] . "</p>";
                    echo "<p><b>Data przyjęcia:</b> " . $w['data_przyjecia'] . "</p>";
                    echo "<p><b>Wychowawca:</b> " . $w['w_imie'] . " " . $w['w_nazwisko'] . "</p>";
                    echo "<p><b>Specjalizacja wychowawcy:</b> " . $w['specjalizacja'] . "</p>";
                    echo "<p><b>Stopień awansu:</b> " . $w['stopien_awansu'] . "</p>";
                    echo "<hr>";
                }
            ?>
        </section>

        <section>
            <h2>Informacje o grupie</h2>
            <?php
                $sql = "SELECT d.grupa, COUNT(DISTINCT d.id_dziecka) AS ile_dzieci, p.imie AS w_imie, p.nazwisko AS w_nazwisko FROM dzieci d JOIN dzieci_rodzice dr ON d.id_dziecka = dr.id_dziecka LEFT JOIN nauczyciele n ON d.id_nauczyciela = n.id_nauczyciela LEFT JOIN pracownicy p ON n.id_pracownika = p.id_pracownika WHERE dr.id_rodzica = $id_rodzica GROUP BY d.grupa";
                $wynik = mysqli_query($polaczenie, $sql);
                while ($w = mysqli_fetch_array($wynik)) {
                    echo "<p><b>Grupa:</b> " . $w['grupa'] . "</p>";
                    echo "<p><b>Liczba dzieci w grupie:</b> " . $w['ile_dzieci'] . "</p>";
                    echo "<p><b>Wychowawca:</b> " . $w['w_imie'] . " " . $w['w_nazwisko'] . "</p>";
                }
            ?>
        </section>
    </main>
<?php
    mysqli_close($polaczenie); 
?>
</body>
</html>