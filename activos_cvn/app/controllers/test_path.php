<?php
echo "<h1>Diagnóstico de Rutas</h1>";

echo "<p>El directorio actual de este archivo (test_path.php) es: <br><strong>" . __DIR__ . "</strong></p>";

$ruta_al_modelo = __DIR__ . '/../models/ActivoModel.php';
echo "<p>La ruta absoluta que estamos intentando cargar es: <br><strong>" . $ruta_al_modelo . "</strong></p>";

echo "<p>¿Existe el archivo en esa ruta? ";
if (file_exists($ruta_al_modelo)) {
    echo "<strong style='color:green;'>SÍ, ¡el archivo se encontró!</strong></p>";
} else {
    echo "<strong style='color:red;'>NO, ¡el archivo NO se encontró!</strong></p>";
}

echo "<p>¿Podemos leer el archivo? ";
if (is_readable($ruta_al_modelo)) {
    echo "<strong style='color:green;'>SÍ, ¡el archivo es legible!</strong></p>";
} else {
    echo "<strong style='color:red;'>NO, ¡el archivo NO es legible! (¡Problema de permisos!)</strong></p>";
}
?>