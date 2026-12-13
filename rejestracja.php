<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rejestracja</title>
    <link rel="stylesheet" href="css/styl.css">
    <link rel="stylesheet" href="css/styl_Log_in.css">
</head>
<body>
<?php
    $polaczenie = mysqli_connect("localhost", "root", "", "aurelian");
?>
    <header>
        <h1>Rejestracja</h1>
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
                    if (isset($_POST['submit'])) {
                        $imie = $_POST['imie'];
                        $nazwisko = $_POST['nazwisko'];
                        $email = $_POST['email'];
                        $pesel = $_POST['pesel'];
                        $stanowisko = $_POST['stanowisko'];

                        $sql = "INSERT INTO pracownicy (imie, nazwisko, pesel, data_urodzenia, plec, stanowisko, email, data_zatrudnienia) VALUES ('$imie', '$nazwisko', '$pesel', '2000-01-01', 'K', '$stanowisko', '$email', '2024-01-01')";

                        if (mysqli_query($polaczenie, $sql)) {
                            $id = mysqli_insert_id($polaczenie);

                            if ($stanowisko == "Nauczyciel") {
                                $sql2 = "INSERT INTO nauczyciele (id_pracownika, tytul_zawodowy, specjalizacja, stopien_awansu, data_certyfikatu) VALUES ($id, 'mgr', 'edukacja przedszkolna', 'stażysta', '2024-01-01')";
                                mysqli_query($polaczenie, $sql2);
                            }

                            echo "Konto utworzone.";
                        } else {
                            echo "Błąd: " . mysqli_error($polaczenie);
                        }
                    }
                ?>
                </p>
                <input type="text" name="imie" placeholder="Imię" required>
                <input type="text" name="nazwisko" placeholder="Nazwisko" required>
                <input type="text" name="email" placeholder="E-mail" required>
                <input type="text" name="pesel" placeholder="PESEL (11 cyfr)" required>
                <input type="text" name="stanowisko" placeholder="Stanowisko (np. Nauczyciel)" required>
                <input type="submit" name="submit" value="Utwórz konto">
                <p>Masz konto? <a href="logowanie.php">Zaloguj</a></p>
            </div>
        </form>
    </main>
<?php 
    mysqli_close($polaczenie); 
?>
</body>
</html>