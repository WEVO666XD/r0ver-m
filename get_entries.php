 <?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'db_config.php';

// Añadir encabezados para depuración
header('Content-Type: application/json');

// Consulta para obtener todas las entradas
$sql = "SELECT id, titulo, descripcion, categoria, imagen, fecha_creacion FROM bitacoras ORDER BY fecha_creacion DESC";
$result = $conn->query($sql);

$entries = [];

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        // Convertir la imagen a base64 si existe
        $imageData = null;
        if ($row["imagen"]) {
            $imageData = 'data:image/jpeg;base64,' . base64_encode($row["imagen"]);
        }
        
        $entries[] = [
            "id" => $row["id"],
            "title" => $row["titulo"],
            "description" => $row["descripcion"],
            "category" => $row["categoria"],
            "imageData" => $imageData,
            "date" => $row["fecha_creacion"]
        ];
    }
}

// Añadir información de depuración
$debug = [
    "count" => count($entries),
    "query" => $sql,
    "connection_info" => [
        "host" => $servername,
        "database" => $dbname,
        "charset" => $conn->character_set_name()
    ]
];

echo json_encode(["entries" => $entries, "debug" => $debug]);

$conn->close();
?