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

?>

