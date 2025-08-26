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

// Validar que existan los campos requeridos
$required_fields = ['stage', 'activity', 'startDate', 'endDate'];
foreach ($required_fields as $field) {
    if (!isset($data[$field]) || trim($data[$field]) === '') {
        echo json_encode(["status" => "error", "mensaje" => "Campo requerido faltante: " . $field]);
        exit;
    }
}

// Sanitizar y validar datos
$etapa = $conexion->real_escape_string(trim($data["stage"]));
$actividad = $conexion->real_escape_string(trim($data["activity"]));
$fecha_inicio = $conexion->real_escape_string(trim($data["startDate"]));
$fecha_fin = $conexion->real_escape_string(trim($data["endDate"]));

// Validar formato de fechas
if (!DateTime::createFromFormat('Y-m-d', $fecha_inicio) || !DateTime::createFromFormat('Y-m-d', $fecha_fin)) {
    echo json_encode(["status" => "error", "mensaje" => "Formato de fecha inválido. Use YYYY-MM-DD"]);
    exit;
}

// Validar que la fecha de inicio no sea posterior a la fecha de fin
if (strtotime($fecha_inicio) > strtotime($fecha_fin)) {
    echo json_encode(["status" => "error", "mensaje" => "La fecha de inicio no puede ser posterior a la fecha de fin"]);
    exit;
}

// Usar prepared statement para mayor seguridad
$stmt = $conexion->prepare("INSERT INTO actividades (etapa, actividad, fecha_inicio, fecha_fin) VALUES (?, ?, ?, ?)");

if (!$stmt) {
    echo json_encode(["status" => "error", "mensaje" => "Error en la preparación de la consulta: " . $conexion->error]);
    exit;
}

$stmt->bind_param("ssss", $etapa, $actividad, $fecha_inicio, $fecha_fin);

if ($stmt->execute()) {
    $insert_id = $conexion->insert_id;
    echo json_encode([
        "status" => "ok", 
        "id" => $insert_id,
        "mensaje" => "Actividad insertada correctamente"
    ]);
} else {
    echo json_encode([
        "status" => "error", 
        "mensaje" => "Error al insertar: " . $stmt->error
    ]);
}

$stmt->close();
$conexion->close();
?