 <?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Manejar preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

$conexion = new mysqli("sql311.byetcluster.com", "if0_38974607", "Alaverga300", "if0_38974607_bitacoras");

if ($conexion->connect_error) {
    echo json_encode([
        "status" => "error", 
        "mensaje" => "Conexión fallida: " . $conexion->connect_error,
        "codigo_error" => $conexion->connect_errno
    ]);
    exit;
}

// Verificar que sea una petición POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => "error", "mensaje" => "Método no permitido"]);
    exit;
}

$input = file_get_contents("php://input");
if (empty($input)) {
    echo json_encode(["status" => "error", "mensaje" => "No se recibieron datos"]);
    exit;
}

$data = json_decode($input, true);

if (json_last_error() !== JSON_ERROR_NONE) {
    echo json_encode(["status" => "error", "mensaje" => "JSON inválido: " . json_last_error_msg()]);
    exit;
}

// Validar que exista el ID
if (!isset($data["id"]) || !is_numeric($data["id"])) {
    echo json_encode(["status" => "error", "mensaje" => "ID inválido o faltante"]);
    exit;
}

$id = intval($data["id"]);

// Verificar que el ID sea positivo
if ($id <= 0) {
    echo json_encode(["status" => "error", "mensaje" => "ID debe ser un número positivo"]);
    exit;
}

// Usar prepared statement para evitar inyección SQL
$stmt = $conexion->prepare("DELETE FROM actividades WHERE id = ?");

if (!$stmt) {
    echo json_encode(["status" => "error", "mensaje" => "Error en la preparación de la consulta: " . $conexion->error]);
    exit;
}

$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo json_encode([
            "status" => "ok",
            "mensaje" => "Actividad eliminada correctamente",
            "filas_afectadas" => $stmt->affected_rows
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "mensaje" => "No se encontró la actividad con ID: " . $id
        ]);
    }
} else {
    echo json_encode([
        "status" => "error", 
        "mensaje" => "Error al eliminar: " . $stmt->error
    ]);
}

$stmt->close();
$conexion->close();
?