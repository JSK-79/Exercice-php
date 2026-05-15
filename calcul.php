<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculatrice</title>
</head>
<body>

<?php

// déclaration des variables

$nombre1 = 20;
$nombre2 = 10;

// calculs et affichage

$somme = $nombre1 + $nombre2;
echo "Somme : " . $somme . "<br>";

$difference = $nombre1 - $nombre2;
echo "Différence : " . $difference . "<br>";

$produit = $nombre1 * $nombre2;
echo "Produit : " . $produit . "<br>";

$quotient = $nombre1 / $nombre2;
echo "Quotient : " . $quotient . "<br><br>";


// COMPARAISON

if ($nombre1 > $nombre2) {

    echo "$nombre1 est supérieur à $nombre2";

} elseif ($nombre1 < $nombre2) {

    echo "$nombre1 est inférieur à $nombre2";

} else {

    echo "$nombre1 est égal à $nombre2";
}

?>

</body>
</html>