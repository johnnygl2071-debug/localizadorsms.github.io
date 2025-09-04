<?php
// Conexión a la base de datos
$servername = "localhost";
$username = "root"; // tu usuario de MySQL
$password = ""; // tu contraseña
$dbname = "premios"; // nombre de tu base de datos

$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die(json_encode(["success" => false, "error" => "Error de conexión"]));
}

// Recibir datos en formato JSON
$data = json_decode(file_get_contents("php://input"), true);

if (isset($data["latitud"]) && isset($data["longitud"])) {
    $lat = $data["latitud"];
    $lon = $data["longitud"];

    $sql = "INSERT INTO ubicaciones (latitud, longitud) VALUES ('$lat', '$lon')";

    if ($conn->query($sql) === TRUE) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "error" => $conn->error]);
    }
} else {
    echo json_encode(["success" => false, "error" => "Datos incompletos"]);
}

$conn->close();
?>
