<?php
// TSD-4RT | MS | 22. 12. 2026.

const PDV = 0.25;

function cijenaSPdv($cijena) {
    return $cijena * (1 + PDV);
}


function formatirajCijenu($iznos) {
    return number_format($iznos, 2, ",", ".") . " €";
}


function zvjezdice($ocjena, $najvise = 5) {
    $rezultat = "";
    for ($i = 1; $i <= $najvise; $i++) {
        if ($i <= $ocjena) {
            $rezultat .= "★";
        } else {
            $rezultat .= "☆";
        }
    }
    return $rezultat;
}


function jeOtvoreno($dan, $sat) {
    if ($dan >= 1 && $dan <= 5) {
        return ($sat >= 8 && $sat < 16);
    } elseif ($dan == 6) {
        return ($sat >= 9 && $sat < 13);
    }
    return false;
}
?>
