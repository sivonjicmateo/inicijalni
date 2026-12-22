<?php


$brojevi = [4, 8, 15, 16, 23];
$brojevi[] = 42;
$brojevi[1] = 9;

$dani = ["ponedjeljak", "utorak", "srijeda", "četvrtak", "petak", "subota", "nedjelja"]; 

echo "Prvi dan: " . $dani[0] . "<br>";
echo "Zadnji dan: " . $dani[count($dani) - 1] . "<br>";


for ($i = 0; $i < count($dani); $i++) {
    echo $dani[$i] . "<br>";
}


echo "<ol>";
foreach ($dani as $dan) {
    echo "<li>$dan</li>";
}
echo "</ol>";


?>


<?php

$tvrtka = [
    "naziv" => "Tvrtka d.o.o.",
    "grad" => "Daruvar",
    "godinaOsnutka" => 2022
];

echo "{$tvrtka['naziv']} iz grada {$tvrtka['grad']} radi od {$tvrtka['godinaOsnutka']}.<br>";

$tvrtka["email"] = "info@tvrtka.hr";

foreach ($tvrtka as $kljuc => $vrijednost) {
    echo "$kljuc: $vrijednost<br>";
}


$usluge = [
    ["naziv" => "Procjena rizika", "cijena" => 450],
    ["naziv" => "Sigurnosna analiza", "cijena" => 1280],
    ["naziv" => "Edukacija zaposlenika", "cijena" => 300],
];

$zbroj = 0;
$najskuplja = $usluge[0];
$ispod500 = 0;

foreach ($usluge as $usluga) {
    $zbroj += $usluga["cijena"];
    if ($usluga["cijena"] > $najskuplja["cijena"]) {
        $najskuplja = $usluga;
    }
    if ($usluga["cijena"] < 500) {
        $ispod500++;
    }

echo "Zbroj cijena: " . $zbroj . " €<br>";
echo "Najskuplja usluga: " . $najskuplja["naziv"] . " (" . $najskuplja["cijena"] . " €)<br>";
echo "Broj usluga ispod 500 €: " . $ispod500 . "<br>";
}

// B3 — Funkcije za nizove
$ocjene = [4, 5, 3, 5, 2];
$prosjek = array_sum($ocjene) / count($ocjene);
echo "Prosjek: " . number_format($prosjek, 2, ",", ".") . "<br>";

rsort($ocjene);
echo implode(", ", $ocjene) . "<br>";

$tehnologije = explode(",", "HTML,CSS,PHP,SQL");
echo "<ul>";
foreach ($tehnologije as $teh) {
    echo "<li>$teh</li>";
}
echo "</ul>";
?>