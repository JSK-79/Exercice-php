	Exercice 1

		<?php

$nombre = 15;

if ($nombre % 3 == 0 && $nombre % 5 == 0) {
    echo "$nombre est un multiple de 3 et de 5";
} else {
    echo "$nombre n'est pas un multiple de 3 et de 5";
}

?>

\\Exercice 2
<?php

$age = 25;
$sexe = "F";

if ($sexe == "F" && $age >= 21 && $age <= 40) {
    echo "Bienvenue madame";
} else {
    echo "Accès refusé";
}

?>
\\Exercice 3

<?php

do {

    $a = rand(1, 100);
    $b = rand(1, 100);
    $c = rand(1, 100);

    echo "$a - $b - $c <br>";

} while (
    $a % 2 != 0 ||   
    $b % 2 == 0 ||   
    $c % 2 == 0      
);

echo "Suite trouvée !";

?>

\\Exercice 4

INSTRUCTION : While

<?php

$nombre = 325;
$compteur = 0;

while (true) {

    $tirage = rand(100, 999);
    $compteur++;

    if ($tirage == $nombre) {
        break;
    }
}

echo "Nombre trouvé en $compteur tirages";

?>

INSTRUCTION : For

<?php

$nombre = 325;

for ($i = 1; ; $i++) {

    $tirage = rand(100, 999);

    if ($tirage == $nombre) {
        echo "Nombre trouvé en $i tirages";
        break;
    }
}

?>



