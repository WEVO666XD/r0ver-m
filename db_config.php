 <?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$servername = "sql311.byetcluster.com";
$username = "if0_38974607"; // Corregido según el archivo SQL
$password = "Alaverga300"; 
$dbname = "if0_38974607_bitacoras"; // Corregido según el archivo SQL

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Establecer charset
$conn->set_charset("utf8");
?