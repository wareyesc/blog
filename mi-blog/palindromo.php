<?php

$texto = $_POST["texto"];

// Validar vacío
if (empty($texto)) {
    echo "La cadena no puede estar vacía";
    exit;
}

// Limpiar texto
$limpio = strtolower($texto);
$limpio = preg_replace('/\s+/', '', $limpio);

// Invertir cadena
$invertido = strrev($limpio);

// Validar
if ($limpio === $invertido) {
    echo "Sí es un palíndromo";
} else {
    echo "No es un palíndromo";
}

?>