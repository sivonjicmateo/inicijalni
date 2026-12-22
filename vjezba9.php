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
?>
