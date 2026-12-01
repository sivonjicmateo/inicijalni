<?php
$dan = (int) date("N");
$sat = (int) date("G");

if ($dan >= 1 && $dan <= 5 && $sat >= 8 && $sat < 16) {
    $poruka = "Otvoreno — radimo do 16:00";
    $klasa = "otvoreno";
} elseif ($dan === 6 && $sat >= 9 && $sat < 13) {
    $poruka = "Otvoreno — radimo do 13:00";
    $klasa = "otvoreno";
} else {
    $poruka = "Zatvoreno";
    $klasa = "zatvoreno";
}
?>
<p class="<?php echo $klasa; ?>"><?php echo $poruka; ?></p>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="stil.css">
    <title>radno vrijeme</title>
</head>
<body>
    
</body>
</html>