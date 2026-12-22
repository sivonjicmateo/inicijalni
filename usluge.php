<?php
// TSD-4RT | MS | 22. 12. 2026.
require_once "dijelovi/funkcije.php";

$usluge = [
    [
        "naziv" => "Procjena rizika",
        "opis" => "Pregled računala i mreže u vašoj tvrtki uz izradu detaljnog izvještaja.",
        "cijena" => 450
    ],
    [
        "naziv" => "Sigurnosna analiza",
        "opis" => "Dubinska provjera ranjivosti sustava i zaštita od vanjskih napada.",
        "cijena" => 1280
    ],
    [
        "naziv" => "Edukacija zaposlenika",
        "opis" => "Predavanje o prepoznavanju phishing e-mailova i sigurnom korištenju lozinki.",
        "cijena" => 300
    ],
];

$trenutnaStranica = "usluge.php";
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>CyberShield Croatia - Usluge</title>
    <link rel="stylesheet" href="stil.css">
</head>
<body>

    <?php include "dijelovi/zaglavlje.php"; ?>

    <div class="kontejner">
        <div class="kartica">
            <h2>Naše Usluge i Cjenik</h2>
            <p>Želimo biti u potpunosti transparentni s našim klijentima. Ovdje možete pronaći pregled naših usluga.</p>

            <table>
                <thead>
                    <tr>
                        <th>Usluga</th>
                        <th>Opis</th>
                        <th>Bez PDV-a</th>
                        <th>PDV</th>
                        <th>Ukupno</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $ukupniZbroj = 0;
                    foreach ($usluge as $usluga) {
                        $ukupno = cijenaSPdv($usluga["cijena"]);
                        $iznosPdv = $ukupno - $usluga["cijena"];
                        $ukupniZbroj += $ukupno;

                        echo "<tr>";
                        echo "<td><strong>{$usluga['naziv']}</strong></td>";
                        echo "<td>{$usluga['opis']}</td>";
                        echo "<td>" . formatirajCijenu($usluga["cijena"]) . "</td>";
                        echo "<td>" . formatirajCijenu($iznosPdv) . "</td>";
                        echo "<td>" . formatirajCijenu($ukupno) . "</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>

            <p><strong>Ukupan broj usluga:</strong> <?php echo count($usluge); ?></p>
            <p><strong>Zbroj ukupnih cijena s PDV-om:</strong> <?php echo formatirajCijenu($ukupniZbroj); ?></p>
            <p>Cijene ažurirane: <?php echo date("j. n. Y."); ?></p>

            <br>
            <a href="kontakt.php" class="gumb">Zatražite ponudu</a>
        </div>

        <?php
        const CIJENA_PO_RACUNALU = 12;
        const POPUST = 0.10;
        const PRAG_POPUSTA = 20;
        ?>
        <table>
            <tr><th>Broj računala</th><th>Mjesečno</th></tr>
            <?php
            for ($racunala = 5; $racunala <= 50; $racunala += 5) {
                $iznos = $racunala * CIJENA_PO_RACUNALU;
                $klasa = "";
                if ($racunala >= PRAG_POPUSTA) {
                    $iznos = $iznos * (1 - POPUST);
                    $klasa = ' class="popust"';
                }
                echo "<tr$klasa><td>$racunala</td><td>" . formatirajCijenu($iznos) . "</td></tr>";
            }
            ?>
        </table>

    </div>

    <footer>
        <div class="footer-sadrzaj">
            <div class="footer-kolona">
                <h4>CyberShield Croatia</h4>
                <p>Adresa: Radnička cesta 42, Zagreb<br>Telefon: 01 2345 678<br>Email: info@cybershield.hr</p>
                <div class="drustvene-mreze">
                    <a href="https://facebook.com" target="_blank">Facebook</a>
                    <a href="https://instagram.com" target="_blank">Instagram</a>
                    <a href="https://linkedin.com" target="_blank">LinkedIn</a>
                </div>
            </div>
            <div class="footer-kolona">
                <h4>Newsletter</h4>
                <p>Prijavite se za primanje sigurnosnih savjeta.</p>
                <form onsubmit="alert('Hvala na prijavi!'); return false;">
                    <input type="email" placeholder="Vaš e-mail..." required>
                    <button type="submit" class="gumb" style="margin-top: 8px;">Prijava</button>
                </form>
                <p class="privatnost-tekst">Vaš e-mail koristimo isključivo za slanje edukativnog sadržaja i ne dijelimo ga s drugima.</p>
            </div>
        </div>
        <div class="kopirajt">© 2026 CyberShield Croatia. Sva prava pridržana.</div>
        <?php
        // TSD-4RT | MS | 27.10.2026.

        $godinaOsnutka = 2019;
        $x = date("Y") - $godinaOsnutka;
        echo "Na tržištu od 2019. — već " . $x . " godina<br><br>";

        $email = " Info@SigurnaMreza.HR ";
        $cisti_email = strtolower(trim($email));

        echo "<a href='mailto:" . $cisti_email . "'>" . $cisti_email . "</a>";
        ?>

    </footer>

</body>
</html>
