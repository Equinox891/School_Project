function count() {
    let miesiace = Number(document.getElementById("il_miesiecy").value);
    let grupa = document.getElementById("grupa").value;

    if (miesiace < 1 || miesiace > 60) {
        document.getElementById("wynik").textContent = "Podaj liczbę miesięcy od 1 do 60.";
        return;
    }

    let cena = 0;
    if (grupa === "Biedronki") { cena = 800; }
    else if (grupa === "Słoneczka") { cena = 1000; }
    else if (grupa === "Pszczółki") { cena = 1200; }
    else if (grupa === "Motylki") { cena = 900; }
    else if (grupa === "Żabki") { cena = 1100; }
    else if (grupa === "Krasnoludki") { cena = 950; }
    else if (grupa === "Sowy") { cena = 1050; }
    else if (grupa === "Liski") { cena = 1150; }

    let koszt = miesiace * cena;
    document.getElementById("wynik").textContent = "Koszt: " + koszt + " zł";
}

document.getElementById("il_miesiecy").addEventListener("input", count);
document.getElementById("grupa").addEventListener("change", count);
