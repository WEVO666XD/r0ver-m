 <?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'db_config.php';

// Verificar si es una solicitud POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verificar si estamos en modo edición
    $editMode = isset($_POST['editMode']) && $_POST['editMode'] === 'true';
    
    $titulo = $_POST['title'];
    $descripcion = $_POST['description'];
    $categoria = $_POST['category'];
    
    // Manejar la imagen
    $imagenData = null;
    $tieneNuevaImagen = isset($_FILES['fileInput']) && $_FILES['fileInput']['size'] > 0;
    
    if ($tieneNuevaImagen) {
        $imagenData = file_get_contents($_FILES['fileInput']['tmp_name']);
    }
    
    if ($editMode && isset($_POST['entryId'])) {
        $id = $_POST['entryId'];
        
        if ($tieneNuevaImagen) {
            // Actualizar con nueva imagen
            $stmt = $conn->prepare("UPDATE bitacoras SET titulo = ?, descripcion = ?, categoria = ?, imagen = ? WHERE id = ?");
            $stmt->bind_param("ssssi", $titulo, $descripcion, $categoria, $imagenData, $id);
        } else {
            // Actualizar sin cambiar la imagen
            $stmt = $conn->prepare("UPDATE bitacoras SET titulo = ?, descripcion = ?, categoria = ? WHERE id = ?");
            $stmt->bind_param("sssi", $titulo, $descripcion, $categoria, $id);
        }
    } else {
        // Insertar nueva entrada
        $stmt = $conn->prepare("INSERT INTO bitacoras (titulo, descripcion, categoria, imagen) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $titulo, $descripcion, $categoria, $imagenData);
    }
    
    // Ejecutar la consulta
    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Entrada guardada correctamente"]);
    } else {
        echo json_encode(["success" => false, "message" => "Error al guardar: " . $stmt->error]);
    }
    
    $stmt->close();
} else {
    echo json_encode(["success" => false, "message" => "Método no permitido"]);
}

$conn->close();
?