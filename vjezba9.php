<?php
// TSD-4RT | MS | 22. 12. 2026.


function kvadrat($broj) {
    return $broj * $broj;
}

function formatirajCijenu($iznos) {
    return number_format($iznos, 2, ",", ".") . " €";
}

echo "Kvadrat od 7: " . kvadrat(7) . "<br>";
echo "Kvadrat kvadrata od 2: " . kvadrat(kvadrat(2)) . "<br>";
echo "Formatirana cijena: " . formatirajCijenu(1234.5) . "<br>";

// A2 — echo ili return
function a($x) {
    echo $x * 2;
}

function b($x) {
    return $x * 2;
}

echo "<br>";
echo "b(5) + 1 = " . (b(5) + 1) . "<br>";
echo "Poziv a(5): ";
a(5);
echo "<br>";
$r = a(5);
var_dump($r);
echo "<br>b(b(3)) = " . b(b(3)) . "<br>";



function ukupnoSPdv($cijena, $stopa = 0.25) {
    return $cijena * (1 + $stopa);
}

function trajanje($minute) {
    $sati = intdiv($minute, 60);
    $ostMin = $minute % 60;
    if ($sati == 0) {
        return "$ostMin min";
    }
    return "$sati h $ostMin min";
}

echo "<br>";
echo "ukupnoSPdv(100): " . ukupnoSPdv(100) . "<br>";
echo "ukupnoSPdv(100, 0.13): " . ukupnoSPdv(100, 0.13) . "<br>";
echo "trajanje(135): " . trajanje(135) . "<br>";
echo "trajanje(45): " . trajanje(45) . "<br>";


$brojac = 5;
function povecaj($brojac) {
    $brojac++;
    return $brojac;
}

echo "<br>";
echo "povecaj(\$brojac): " . povecaj($brojac) . "<br>";
echo "Vanjski \$brojac: " . $brojac . "<br>";

?>

