<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<h1>Index array</h1>
 <?php
    $Nums = [20, 40, 60, 80, 100];
    echo $Nums[0];
    ?>

<h1>Associative Array</h1>
 
<?php
$colores = [
    "rojo" => "red",
    "azul" => "blue",
    "verde" => "green"
];

foreach ($colores as $nombre => $codigo) {
    echo "<p style='color:$codigo;'>Color: $nombre</p>";
}

?>
    

<?php
$persona = [ 
    "nombre" => "juan",
    "edad" => 20,
    "ciudad" => "Guatemala"
];
 
foreach ($persona as $clave => $valor) {
    echo $clave . ": " . $valor . "<br>";
}
?>

<?php
$notas = [
    "Maria" => 90,
    "Carlos" => 80,
    "Ana" => 95
];

foreach ($notas as $estudiante => $nota) {
    echo "Estudiante: " . $estudiante . " - Nota: " . $nota . "<br>";
}
?>

<?php
$utiles = ["marcadores", "estuche", "libros"];
foreach ($utiles as $pelota) { 
   echo $pelota
}

?>

<?php
$carros = ["mazda", "honda", "MBW", "checrolet"]
 foreach ($carros as $metal){ 
    echo $metal 
 }
 ?>



</body>
</html>