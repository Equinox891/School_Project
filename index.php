<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Przedszkola Aurelian</title>
    <link rel="stylesheet" href="css/styl.css">
    <link rel="stylesheet" href="css/styl_index.css">
    <link rel="icon" href="src/header_icon.jpeg" type="image/jpeg">
</head>
<body>
<header>
    <h1 class="index_header">Aurelian</h1>
    <p>przedszkole terapeutyczne i integracyjne</p>
</header>
<nav>
    <a href="index.php" class="active">Strona Główna</a>
    <a href="logowanie.php">Logowanie</a>
    <a href="nowosci.php">Nowości</a>
    <a href="cennik.php">Cennik</a>
    <a href="kontakt.php">Kontakt</a>
</nav>
<aside>
    <div id="container">
        <a href="#o_nas">O nas</a>
        <br><a href="#oferta">Oferta</a>
        <br><a href="#Atmosfera">Atmosfera</a>
        <br><a href="#opieka">Opieka</a>
        <br><a href="#terapia">Terapia</a>
    </div>
</aside>
<main>
    <section class="hero" id="Atmosfera">
        <h3>Atmosfera</h3>
        <p>Aurelian to przestrzeń, w której każde dziecko może poczuć się wyjątkowo i bezpiecznie. W naszym prywatnym przedszkolu oferujemy wyjątkowe warunki do rozwoju dzieci w każdym wieku.</p>
        <p>Nasza placówka to miejsce, gdzie domowa atmosfera sprzyja budowaniu silnych więzi emocjonalnych – zarówno między dziećmi i opiekunami, jak i rodzicami.</p>
    </section>

    <section class="o_nas" id="o_nas">
        <h3>O nas</h3>
        <p>Aurelian działa od 2010 roku. To kameralne i pełne ciepła przedszkole terapeutyczne, w którym najmłodsi – niezależnie od swoich potrzeb – mogą rozwijać się w atmosferze miłości i wsparcia.</p>
        <p>Założycielka to doświadczony pedagog, logopeda, terapeuta integracji sensorycznej i anglista, a przede wszystkim mama dwójki wspaniałych dzieci. Dzięki jej pasji i zaangażowaniu nasze przedszkole stanowi bezpieczną przystań, w której dzieci mogą rozwijać swoje talenty i zainteresowania pod opieką doświadczonych pedagogów.</p>
    </section>

    <section class="statystyki">
        <section class="stat">
            <b>
                <?php
                $polaczenie = mysqli_connect("localhost", "root", "", "aurelian");
                $zapytanie = "SELECT COUNT(*) AS ile FROM dzieci";
                $wynik= mysqli_query($polaczenie, $zapytanie);
                $wiersz = mysqli_fetch_array($wynik);
                echo $wiersz['ile'];
                ?>
            </b>
            <p>dzieci w przedszkolu</p>
        </section>
        <section class="stat">
            <b>
                <?php
                $zapytanie = "SELECT COUNT(*) AS ile FROM rodzice";
                $wynik = mysqli_query($polaczenie, $zapytanie);
                $wiersz = mysqli_fetch_array($wynik);
                echo $wiersz['ile'];
                ?>
            </b>
            <p>zapisanych rodziców</p>
        </section>
        <section class="stat">
            <b>
                <?php
                $zapytanie = "SELECT COUNT(*) AS ile FROM pracownicy";
                $wynik = mysqli_query($polaczenie, $zapytanie);
                $wiersz = mysqli_fetch_array($wynik);
                echo $wiersz['ile'];
                mysqli_close($polaczenie); 
                ?>
            </b>
            <p>pracowników placówki</p>
        </section>
    </section>

    <section class="opieka" id="opieka">
        <h3>Opieka</h3>
        <p>Pedagodzy z naszego przedszkola posiadają bogate doświadczenie w pracy z dziećmi ze specjalnymi potrzebami edukacyjnymi.</p>
        <p>Zajmujemy się dziećmi z autyzmem, zespołem Aspergera, zespołem Downa, afazją oraz dziećmi chorującymi na cukrzycę.</p>
        <p>Oferujemy wsparcie terapeutyczne oraz zajęcia specjalistyczne w ramach Indywidualnego Programu Edukacyjno-Terapeutycznego (IPET).</p>
        <p>Jako przedszkole integracyjne i terapeutyczne, specjalizujące się również w pracy z dziećmi z autyzmem, zapewniamy indywidualne podejście dostosowane do unikalnych potrzeb każdego malucha – wspierając jego rozwój w bezpiecznym i troskliwym środowisku.</p>
    </section>

    <section class="oferta" id="oferta">
        <h3>Program</h3>
        <p>W naszym kameralnym przedszkolu realizujemy podstawę programową zatwierdzoną przez MEN, wzbogaconą o szereg zajęć dodatkowych, które rozwijają kreatywność, umiejętności społeczne oraz zdolności poznawcze naszych małych podopiecznych.</p>
        <ul>
            <li>zajęcia z języka angielskiego pięć razy w tygodniu</li>
            <li>logorytmika</li>
            <li>zajęcia muzyczne</li>
            <li>sensoplastyka</li>
            <li>kodowanie</li>
            <li>zajęcia taneczne</li>
            <li>joga</li>
            <li>dogoterapia</li>
            <li>zajęcia plastyczno-techniczne</li>
            <li>warsztaty origami</li>
            <li>zajęcia gimnastyczne w ramach programu „Zdrowo i sportowo", „Przedszkoliada"</li>
            <li>warsztaty szachowe, kulinarne, występy grup teatralnych, koncerty muzyczne, a także liczne imprezy tematyczne i wycieczki</li>
        </ul>
    </section>

    <section class="terapia" id="terapia">
        <h3>Terapia w Aurelian</h3>
        <p>W ramach oferty terapeutycznej prowadzimy:</p>
        <ul>
            <li>Terapię logopedyczną</li>
            <li>Terapię pedagogiczną</li>
            <li>Terapię Integracji Sensorycznej</li>
            <li>Terapię Metodą Tomatisa</li>
            <li>Wczesne Wspomaganie Rozwoju (WWR) – bezpłatne zajęcia na podstawie opinii poradni</li>
        </ul>
        <p>Nasza placówka oferuje bezpieczne i wspierające środowisko, w którym każda pociecha – bez względu na swoje potrzeby – może rozwijać swoje umiejętności, zainteresowania i pasje.</p>
    </section>
</main>
<footer>
    <h2 class="footer_nowosci">Nowości</h2>
    <div class="nowosci">
        <div class="element"><img src="src/Austria.svg" alt="Austria"></div>
        <div class="element"><img src="src/Austria.svg" alt="Austria"></div>
        <div class="element"><img src="src/Austria.svg" alt="Austria"></div>
        <div class="element"><img src="src/Austria.svg" alt="Austria"></div>
        <div class="element"><img src="src/Austria.svg" alt="Austria"></div>
        <div class="element"><img src="src/Austria.svg" alt="Austria"></div>
        <div class="element"><img src="src/Austria.svg" alt="Austria"></div>
        <div class="element"><img src="src/Austria.svg" alt="Austria"></div>
        <div class="element"><img src="src/Austria.svg" alt="Austria"></div>
        <div class="element"><img src="src/Austria.svg" alt="Austria"></div>
        <div class="element"><img src="src/Austria.svg" alt="Austria"></div>
        <div class="element"><img src="src/Austria.svg" alt="Austria"></div>
        <div class="element"><img src="src/Austria.svg" alt="Austria"></div>
    </div>
    <b>©Copyright bla bla bla</b>
</footer>
</body>
</html>
