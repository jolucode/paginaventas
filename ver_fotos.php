<?php
/**
 * Script para obtener imágenes y crear el carrusel del hero
 */

require_once 'config.php';

// Obtener imágenes de la carpeta fotos
$fotosDir = __DIR__ . '/fotos/';
$imagenes = glob($fotosDir . '*.{jpg,jpeg,png,gif,webp,JPG,JPEG,PNG,GIF,WEBP}', GLOB_BRACE);

echo "<h2>📸 Imágenes Disponibles para Carrusel</h2>";
echo "<p>Total: <strong>" . count($imagenes) . "</strong> imágenes</p>";
echo "<hr>";

foreach ($imagenes as $index => $imagen) {
    $nombreArchivo = basename($imagen);
    $url = SITE_URL . '/fotos/' . $nombreArchivo;
    echo "<div style='margin: 10px 0;'>";
    echo "<img src='$url' style='width: 200px; height: 150px; object-fit: cover; border-radius: 10px;'>";
    echo "<p><small>$nombreArchivo</small></p>";
    echo "</div>";
}
?>
