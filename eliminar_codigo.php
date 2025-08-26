 <?php
header('Content-Type: application/json');
$conexion = new mysqli("sql311.byetcluster.com", "if0_38974607", "Alaverga300", "if0_38974607_bitacoras");

if ($conexion->connect_error) {
    die(json_encode(["error" => "Error de conexión: " . $conexion->connect_error]));
}

$datos = json_decode(file_get_contents("php://input"), true);
$id = $datos['id'] ?? null;

if (!$id) {
    die(json_encode(["error" => "ID inválido"]));
}

$stmt = $conexion->prepare("DELETE FROM codigos WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["error" => "Error al eliminar: " . $stmt->error]);
}

$stmt->close();
$conexion->close();
?>