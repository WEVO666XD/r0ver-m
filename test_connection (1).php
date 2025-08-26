 <?php
require_once 'db_config.php';

echo "<h1>Prueba de Conexión a la Base de Datos</h1>";

if ($conn->connect_error) {
    echo "<p style='color: red;'>Error de conexión: " . $conn->connect_error . "</p>";
} else {
    echo "<p style='color: green;'>Conexión exitosa a la base de datos: " . $dbname . "</p>";
    
    // Verificar si la tabla existe
    $result = $conn->query("SHOW TABLES LIKE 'bitacoras'");
    if ($result->num_rows > 0) {
        echo "<p style='color: green;'>La tabla 'bitacoras' existe.</p>";
        
        // Intentar insertar un registro de prueba
        $result = $conn->query("INSERT INTO bitacoras (titulo, descripcion, categoria) VALUES ('Prueba', 'Descripción de prueba', 'Prueba')");
        if ($result) {
            echo "<p style='color: green;'>Inserción de prueba exitosa.</p>";
        } else {
            echo "<p style='color: red;'>Error al insertar: " . $conn->error . "</p>";
        }
    } else {
        echo "<p style='color: red;'>La tabla 'bitacoras' no existe.</p>";
    }
}

$conn->close();
?