<html>
<head><title>Ejemplo PG 21</title></head>
<body>
<h1>Ejemplos de las funciones para las variables</h1>
<?php
$ed = 20;
$nom = 'Kevyn';
if (is_integer($ed) && is_string($nom))
    print "La edad es $ed y el nombre es $nom";
?>