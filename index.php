<?php

$peliculas = ["Silent Hill",
"Resident Evil",
"Max Payne",
"Postal",
"Yakuza"];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Películas Favoritas (No creo jaja)</title>
</head>
<body>
    <h1> Cartelera de Cine <h1>
<?php
   
    
    
foreach ($peliculas as $peliculas){
echo "<li> $peliculas </li>";
}

?>
<ul>


   
</body>
</html>


