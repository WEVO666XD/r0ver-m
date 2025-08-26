 <?php
header('Content-Type: application/json');
$conexion = new mysqli("sql311.byetcluster.com", "if0_38974607", "Alaverga300", "if0_38974607_bitacoras");

if ($conexion->connect_error) {
    die(json_encode(["error" => "Error de conexión: " . $conexion->connect_error]));
}

$id = $_POST['id'] ?? null;
$titulo = $_POST['codeTitle'] ?? '';
$descripcion = $_POST['codeDescription'] ?? '';
$funcion = $_POST['codeFunction'] ?? '';
$codigo = $_POST['codeSnippet'] ?? '';

if (!$id || empty($titulo) || empty($descripcion) || empty($funcion) || empty($codigo)) {
    die(json_encode(["error" => "Faltan datos obligatorios"]));
}

// Procesar imagen (opcional)
$imagen = null;
$actualizarImagen = false;

if (isset($_FILES['imageUpload']) && $_FILES['imageUpload']['error'] === UPLOAD_ERR_OK) {
    $permitidos = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
    if (in_array($_FILES['imageUpload']['type'], $permitidos)) {
        $imagen = file_get_contents($_FILES['imageUpload']['tmp_name']);
        $actualizarImagen = true;
    }
}

// Consulta
if ($actualizarImagen) {
    $stmt = $conexion->prepare("UPDATE codigos SET titulo=?, descripcion=?, funcion=?, codigo=?, imagen_circuito=? WHERE id=?");
    $stmt->bind_param("sssssi", $titulo, $descripcion, $funcion, $codigo, $imagen, $id);
} else {
    $stmt = $conexion->prepare("UPDATE codigos SET titulo=?, descripcion=?, funcion=?, codigo=? WHERE id=?");
    $stmt->bind_param("ssssi", $titulo, $descripcion, $funcion, $codigo, $id);
}

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "✅ Código actualizado"]);
} else {
    echo json_encode(["error" => "❌ Error al actualizar: " . $stmt->error]);
}

$stmt->close();
$conexion->close();
?>