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
    <link rel="stylesheet" href="css/styl_Log_in.css">
</head>
<body>
    <?php
        $polaczenie = mysqli_connect("localhost", "root", "", "aurelian");

        if (isset($_POST['submit'])) {
            $email = $_POST['email'];
            $pesel = $_POST['pesel'];

            $sql = "SELECT id_pracownika, imie, nazwisko, stanowisko FROM pracownicy WHERE email = '$email' AND pesel = '$pesel'";
            $wynik = mysqli_query($polaczenie, $sql);

            if (mysqli_num_rows($wynik) > 0) {
                $p = mysqli_fetch_array($wynik);
                $_SESSION['id_pracownika'] = $p['id_pracownika'];
                $_SESSION['imie'] = $p['imie'];
                $_SESSION['nazwisko'] = $p['nazwisko'];
                $_SESSION['stanowisko'] = $p['stanowisko'];

                if ($p['stanowisko'] == 'Dyrektor') {
                    header("Location: panel_dyrektora.php");
                } else {
                header("Location: panel_pracownika.php");
            }
                exit;
            }

        $sql = "SELECT id_rodzica, imie, nazwisko, relacja FROM rodzice WHERE email = '$email' AND pesel = '$pesel'";
        $wynik = mysqli_query($polaczenie, $sql);

        if (mysqli_num_rows($wynik) > 0) {
            $r = mysqli_fetch_array($wynik);
            $_SESSION['id_rodzica'] = $r['id_rodzica'];
            $_SESSION['imie'] = $r['imie'];
            $_SESSION['nazwisko'] = $r['nazwisko'];
            $_SESSION['relacja'] = $r['relacja'];
            $_SESSION['typ'] = 'rodzic';

            header("Location: panel_rodzica.php");
            exit;
        }

    $komunikat = "Błędny e-mail lub PESEL.";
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
        <form method="post">
            <div id="container">
                <p>
                    <?php 
                        echo isset($komunikat) ? $komunikat : ""; 
                    ?></p>
                <input type="text" name="email" placeholder="Wprowadź e-mail" required>
                <input type="password" name="pesel" placeholder="Wprowadź PESEL" required>
                <input type="submit" name="submit" value="Wyślij">
                <p>Nie masz konta? <a href="rejestracja.php">Utwórz je</a></p>
            </div>
        </form>
    </main>
<?php mysqli_close($polaczenie); ?>
</body>
</html>