<link rel="stylesheet" href="stil.css">
<footer>
        <div class="footer-sadrzaj">
            <div class="footer-kolona">
                <h4>CyberShield Croatia</h4>
                <p>Adresa: Radnička cesta 42, Zagreb<br>Telefon: 01 2345 678<br>Email: info@cybershield.hr</p>
                <div class="drustvene-mreze">
                    <a href="https://facebook.com" target="_blank"><img src="facebook.png" alt=""></a>
                    <a href="https://instagram.com" target="_blank"><img src="instagram.png" alt=""></a>
                    <a href="https://linkedin.com" target="_blank"><img src="linkedin.png" alt=""></a>
                </div>

                <?php
$dan = (int) date("N");
$sat = (int) date("G");

if ($dan >= 1 && $dan <= 5 && $sat >= 8 && $sat < 16) {
    $poruka = "Otvoreno – radimo do 16:00";
    $klasa = "otvoreno";
} elseif ($dan === 6 && $sat >= 9 && $sat < 13) {
    $poruka = "Otvoreno – radimo do 13:00";
    $klasa = "otvoreno";
} else {
    $poruka = "Zatvoreno";
    $klasa = "zatvoreno";
}
?>

<p class="<?php echo $klasa; ?>"><?php echo $poruka; ?></p>

<table class="tablica-radno-vrijeme">
    <thead>
        <tr>
            <th>Dan u tjednu</th>
            <th>Radno vrijeme</th>
        </tr>
    </thead>
    <tbody>
        <tr class="<?php echo ($dan >= 1 && $dan <= 5) ? 'danas' : ''; ?>">
            <td>Ponedjeljak – Petak</td>
            <td>08:00 – 16:00</td>
        </tr>
        <tr class="<?php echo ($dan === 6) ? 'danas' : ''; ?>">
            <td>Subota</td>
            <td>09:00 – 13:00</td>
        </tr>
        <tr class="<?php echo ($dan === 7) ? 'danas' : ''; ?>">
            <td>Nedjelja</td>
            <td>Zatvoreno</td>
        </tr>
    </tbody>
</table>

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
    </footer>