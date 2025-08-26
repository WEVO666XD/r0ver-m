 <?php
$archivo = 'archivo.txt'; // ← reemplaza por el nombre de tu archivo real
if (file_exists($archivo)) {
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . basename($archivo) . '"');
    readfile($archivo);
    exit;
} else {
    echo "Archivo no encontrado.";
}
?>