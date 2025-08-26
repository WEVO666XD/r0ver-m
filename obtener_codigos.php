 <?php
header('Content-Type: application/json');
$conexion = new mysqli("sql311.byetcluster.com", "if0_38974607", "Alaverga300", "if0_38974607_bitacoras");

if ($conexion->connect_error) {
    die(json_encode(["error" => "Error de conexión: " . $conexion->connect_error]));
}

$conexion->set_charset("utf8");

$resultado = $conexion->query("SELECT id, titulo, descripcion, funcion, codigo, imagen_circuito FROM codigos ORDER BY id DESC");

if (!$resultado) {
    die(json_encode(["error" => "Error en la consulta: " . $conexion->error]));
}

$codigos = [];
while ($fila = $resultado->fetch_assoc()) {
    if (!is_null($fila['imagen_circuito'])) {
        $fila['imagen_circuito'] = base64_encode($fila['imagen_circuito']);
    }
    $codigos[] = $fila;
}

echo json_encode($codigos);
$conexion->close();
?>