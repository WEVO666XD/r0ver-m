 <?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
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
        "codigo_error" => $conexion->connect_errno,
        "actividades" => []
    ]);
    exit;
}

// Usar prepared statement
$stmt = $conexion->prepare("SELECT id, etapa AS stage, actividad AS activity, fecha_inicio AS startDate, fecha_fin AS endDate FROM actividades ORDER BY fecha_inicio ASC");

if (!$stmt) {
    echo json_encode([
        "status" => "error", 
        "mensaje" => "Error en la preparación de la consulta: " . $conexion->error,
        "actividades" => []
    ]);
    exit;
}

$stmt->execute();
$resultado = $stmt->get_result();

if (!$resultado) {
    echo json_encode([
        "status" => "error", 
        "mensaje" => "Error al ejecutar la consulta: " . $conexion->error,
        "actividades" => []
    ]);
    exit;
}

$actividades = [];

while ($fila = $resultado->fetch_assoc()) {
    $actividades[] = [
        'id' => (int)$fila['id'],
        'stage' => $fila['stage'],
        'activity' => $fila['activity'],
        'startDate' => $fila['startDate'],
        'endDate' => $fila['endDate']
    ];
}

echo json_encode([
    "status" => "ok", 
    "actividades" => $actividades,
    "total" => count($actividades),
    "mensaje" => "Actividades obtenidas correctamente"
]);

$stmt->close();
$conexion->close();
?