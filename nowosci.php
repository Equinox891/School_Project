<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nowości</title>
    <link rel="stylesheet" href="css/styl.css">
    <link rel="stylesheet" href="css/styl_nowosci.css">
</head>
<body>
    <header>
        <h1>Nowości</h1>
    </header>
    <nav>
        <a href="index.php">Strona Główna</a>
        <a href="nowosci.php" class="active">Nowości</a>
        <a href="kontakt.php">Kontakt</a>
        <a href="cennik.php">Cennik</a>
        <a href="logowanie.php">Logowanie</a>
    </nav>
    <main>
        <div id="container">
            <?php
            $polaczenie = mysqli_connect("localhost", "root", "", "aurelian");
            $zapytanie = "SELECT id_dziecka FROM dzieci ORDER BY id_dziecka LIMIT 12";
            $wynik = mysqli_query($polaczenie, $zapytanie);
            while ($wiersz = mysqli_fetch_array($wynik)) {
                echo '<section class="news_element">';
                echo '<img src="src/Austria.svg" alt="Zdjęcie">';
                echo '</section>';
            }
            mysqli_close($polaczenie);
            ?>
        </div>
    </main>
</body>
</html>
