<?php
header("Content-Type: application/json");

// Salimos de la carpeta api para buscar la conexión
include '../db.php'; 

// 1. Verificamos la conexión (Idioma MySQLi)
if ($conn->connect_error) {
    echo json_encode(["error" => "Fallo de conexión: " . $conn->connect_error]);
    exit();
}

// 2. Preparamos la consulta
$sql = "SELECT * FROM productos";
$result = $conn->query($sql);

if ($result) {
    $productos = [];
    
    // 3. Recorremos los resultados y los guardamos en una lista
    while($row = $result->fetch_assoc()) {
        $productos[] = $row;
    }

    // 4. Mostramos el JSON final
    echo json_encode($productos);
} else {
    echo json_encode(["error" => "Error en la consulta: " . $conn->error]);
}

$conn->close();
?>