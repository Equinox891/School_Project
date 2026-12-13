<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logowanie</title>
    <link rel="stylesheet" href="css/styl.css">
    <link rel="stylesheet" href="css/styl_logowanie.css">
</head>
<body>
<?php
$polaczenie = mysqli_connect("localhost", "root", "", "aurelian");

if (isset($_POST['submit'])) {
    $emailUzytkownika = $_POST['email'];
    $peselUzytkownika = $_POST['pesel'];

    $zapytanie = "SELECT id_pracownika, imie, nazwisko, stanowisko FROM pracownicy WHERE email = '$emailUzytkownika' AND pesel = '$peselUzytkownika'";
    $wynikZapytania = mysqli_query($polaczenie, $zapytanie);

    if (mysqli_num_rows($wynikZapytania) > 0) {
        $pracownik = mysqli_fetch_array($wynikZapytania);
        $_SESSION['id_pracownika'] = $pracownik['id_pracownika'];
        $_SESSION['imie'] = $pracownik['imie'];
        $_SESSION['nazwisko'] = $pracownik['nazwisko'];
        $_SESSION['stanowisko'] = $pracownik['stanowisko'];

        if ($pracownik['stanowisko'] == 'Dyrektor') {
            header("Location: panel_dyrektora.php");
        } else {
            header("Location: panel_pracownika.php");
        }
        exit;
    }

    $zapytanie = "SELECT id_rodzica, imie, nazwisko, relacja FROM rodzice WHERE email = '$emailUzytkownika' AND pesel = '$peselUzytkownika'";
    $wynik = mysqli_query($polaczenie, $zapytanie);

    if (mysqli_num_rows($wynik) > 0) {
        $rodzic = mysqli_fetch_array($wynik);
        $_SESSION['id_rodzica'] = $rodzic['id_rodzica'];
        $_SESSION['imie'] = $rodzic['imie'];
        $_SESSION['nazwisko'] = $rodzic['nazwisko'];
        $_SESSION['relacja'] = $rodzic['relacja'];

        header("Location: panel_rodzica.php");
        exit;
    }

    $komunikat = "Błędny e-mail lub PESEL.";
    mysqli_close($polaczenie);
}
?>
<header>
    <h1>Logowanie</h1>
</header>
<nav>
    <a href="index.php">Strona Główna</a>
    <a href="nowosci.php">Nowości</a>
    <a href="kontakt.php">Kontakt</a>
    <a href="cennik.php">Cennik</a>
    <a href="logowanie.php" class="active">Logowanie</a>
</nav>
<main>
    <form method="post" onsubmit="return walidujLogowanie()">
        <div id="container">
            <p>
            <?php 
                if (isset($komunikat)) {
                    echo $komunikat;
                } else {
                echo "";
                } 
            ?>  
            </p>
            <input type="text" id="email" name="email" placeholder="Wprowadź e-mail" required>
            <input type="password" id="pesel" name="pesel" placeholder="Wprowadź PESEL" required>
            <input type="submit" name="submit" value="Wyślij">
            <p>Nie masz konta? <a href="rejestracja.php">Utwórz je</a></p>
        </div>
    </form>
</main>
<script src="js/script.js"></script>
</body>
</html>
