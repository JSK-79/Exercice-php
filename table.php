<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
        $nombre = 29;

        echo "<h2>Table de multiplication de $nombre</h2>";

        echo "<table border='1' cellpadding='10'>";

        echo "<tr>
                 <th>Multiplication</th>
                <th>Résultat</th>
            </tr>";

        for ($i = 1; $i <= 10; $i++) {

         $resultat = $nombre * $i;

         echo   "<tr>
                <td>$nombre x $i</td>
                <td>$resultat</td>
                 </tr>";
}    
        
   ?>
    
</body>
</html>