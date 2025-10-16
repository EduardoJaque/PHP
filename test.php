<?php
$servername = "localhost";
$username = "tu_usuario_mysql";
$password = "tu_contraseña_mysql";
$database = "tu_base_de_datos";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $database);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

echo "Conexión exitosa a la base de datos.<br>";

// Consulta de prueba
$sql = "SELECT * FROM tu_tabla";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Mostrar datos
    while($row = $result->fetch_assoc()) {
        echo "Dato: " . $row["columna"] . "<br>";
    }
} else {
    echo "0 resultados";
}

$conn->close();
?>
