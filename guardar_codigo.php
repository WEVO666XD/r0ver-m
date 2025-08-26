 <?php 
ini_set('display_errors', 1); 
ini_set('display_startup_errors', 1); 
error_reporting(E_ALL);

header('Content-Type: application/json');

// Configuración de la base de datos
$conexion = new mysqli("sql311.byetcluster.com", "if0_38974607", "Alaverga300", "if0_38974607_bitacoras");

// Verificar conexión
if ($conexion->connect_error) {
    die(json_encode(["error" => "Error de conexión: " . $conexion->connect_error]));
}

// Configurar charset
$conexion->set_charset("utf8");

// Verificar método de solicitud
if (!in_array($_SERVER['REQUEST_METHOD'], ['POST', 'PUT', 'DELETE'])) {
    die(json_encode(["error" => "Método no permitido"]));
}

// ELIMINAR CÓDIGO
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Obtener ID desde query string o desde el cuerpo de la solicitud
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    
    if ($id <= 0) {
        die(json_encode(["error" => "ID no válido"]));
    }
    
    $stmt = $conexion->prepare("DELETE FROM codigos WHERE id = ?");
    if (!$stmt) {
        die(json_encode(["error" => "Error en la preparación: " . $conexion->error]));
    }
    
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode([
                "success" => true,
                "message" => "🗑️ Código eliminado correctamente"
            ]);
        } else {
            echo json_encode(["error" => "No se encontró el código a eliminar"]);
        }
    } else {
        echo json_encode(["error" => "❌ Error al eliminar: " . $stmt->error]);
    }
    
    $stmt->close();
    $conexion->close();
    exit;
}

// EDITAR CÓDIGO (PUT)
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Para PUT, necesitamos leer los datos del cuerpo de la solicitud
    parse_str(file_get_contents("php://input"), $_PUT);
    
    $id = isset($_PUT['id']) ? (int)$_PUT['id'] : 0;
    $titulo = isset($_PUT['codeTitle']) ? trim($_PUT['codeTitle']) : '';
    $descripcion = isset($_PUT['codeDescription']) ? trim($_PUT['codeDescription']) : '';
    $funcion = isset($_PUT['codeFunction']) ? trim($_PUT['codeFunction']) : '';
    $codigo = isset($_PUT['codeSnippet']) ? trim($_PUT['codeSnippet']) : '';
    
    // Validar ID y campos obligatorios
    if ($id <= 0) {
        die(json_encode(["error" => "ID no válido"]));
    }
    
    if (empty($titulo) || empty($descripcion) || empty($funcion) || empty($codigo)) {
        die(json_encode(["error" => "Todos los campos son obligatorios"]));
    }
    
    // Para edición, la imagen es opcional
    $updateImageQuery = "";
    $params = [$titulo, $descripcion, $funcion, $codigo, $id];
    $bindTypes = "ssssi";
    
    // Si hay nueva imagen, incluirla en la actualización
    if (isset($_FILES['imageUpload']) && $_FILES['imageUpload']['error'] === UPLOAD_ERR_OK) {
        $tipoArchivo = $_FILES['imageUpload']['type'];
        $tiposPermitidos = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        
        if (in_array($tipoArchivo, $tiposPermitidos)) {
            $imagen = file_get_contents($_FILES['imageUpload']['tmp_name']);
            
            if (strlen($imagen) > 5 * 1024 * 1024) { // 5MB
                die(json_encode(["error" => "La imagen es demasiado grande (máximo 5MB)"]));
            }
            
            $updateImageQuery = ", imagen_circuito = ?";
            array_splice($params, -1, 0, [$imagen]); // Insertar imagen antes del ID
            $bindTypes = "sssssi";
        } else {
            die(json_encode(["error" => "Formato de imagen no soportado"]));
        }
    }
    
    $sql = "UPDATE codigos SET titulo = ?, descripcion = ?, funcion = ?, codigo = ?" . $updateImageQuery . " WHERE id = ?";
    $stmt = $conexion->prepare($sql);
    
    if (!$stmt) {
        die(json_encode(["error" => "Error en la preparación: " . $conexion->error]));
    }
    
    $stmt->bind_param($bindTypes, ...$params);
    
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode([
                "success" => true,
                "message" => "✏️ Código actualizado correctamente"
            ]);
        } else {
            echo json_encode(["error" => "No se encontró el código a actualizar o no hubo cambios"]);
        }
    } else {
        echo json_encode(["error" => "❌ Error al actualizar: " . $stmt->error]);
    }
    
    $stmt->close();
    $conexion->close();
    exit;
}

// CREAR CÓDIGO (POST) - Código original
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Obtener datos del formulario con validación
    $titulo = isset($_POST['codeTitle']) ? trim($_POST['codeTitle']) : '';
    $descripcion = isset($_POST['codeDescription']) ? trim($_POST['codeDescription']) : '';
    $funcion = isset($_POST['codeFunction']) ? trim($_POST['codeFunction']) : '';
    $codigo = isset($_POST['codeSnippet']) ? trim($_POST['codeSnippet']) : '';
    
    // Validar campos obligatorios
    if (empty($titulo) || empty($descripcion) || empty($funcion) || empty($codigo)) {
        die(json_encode(["error" => "Todos los campos son obligatorios"]));
    }
    
    // Procesar imagen
    $imagen = NULL;
    if (isset($_FILES['imageUpload']) && $_FILES['imageUpload']['error'] === UPLOAD_ERR_OK) {
        $tipoArchivo = $_FILES['imageUpload']['type'];
        $tiposPermitidos = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        
        if (in_array($tipoArchivo, $tiposPermitidos)) {
            $imagen = file_get_contents($_FILES['imageUpload']['tmp_name']);
            
            // Opcional: Comprimir imagen si es muy grande
            if (strlen($imagen) > 5 * 1024 * 1024) { // 5MB
                die(json_encode(["error" => "La imagen es demasiado grande (máximo 5MB)"]));
            }
        } else {
            die(json_encode(["error" => "Formato de imagen no soportado"]));
        }
    }
    
    // Preparar y ejecutar consulta de inserción
    $stmt = $conexion->prepare("INSERT INTO codigos (titulo, descripcion, funcion, codigo, imagen_circuito) VALUES (?, ?, ?, ?, ?)");
    
    if (!$stmt) {
        die(json_encode(["error" => "Error en la preparación: " . $conexion->error]));
    }
    
    $stmt->bind_param("sssss", $titulo, $descripcion, $funcion, $codigo, $imagen);
    
    if ($stmt->execute()) {
        echo json_encode([
            "success" => true,
            "message" => "✅ Código guardado correctamente",
            "id" => $conexion->insert_id
        ]);
    } else {
        echo json_encode([
            "error" => "❌ Error al guardar: " . $stmt->error
        ]);
    }
    
    $stmt->close();
    $conexion->close();
}
?