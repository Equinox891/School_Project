<?php
    session_start();

    if (!isset($_SESSION['id_pracownika'])) {
        header("Location: logowanie.php");
        exit;
    }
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
        <p>Zalogowano jako: <?php echo $_SESSION['imie'] . " " . $_SESSION['nazwisko']; ?> (<?php echo $_SESSION['stanowisko']; ?>)</p>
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
            <h2>Witaj, 
            <?php 
                echo $_SESSION['imie']; 
            ?>!</h2>
            <p>Twoje stanowisko: <b><?php echo $_SESSION['stanowisko']; ?></b></p>
            <p>Dostęp do pełnego panelu ma tylko dyrektor.</p>
        </section>
    </main>
</body>
</html>