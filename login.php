<?php
include("db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = trim($_POST["usuario"]);
    $password = trim($_POST["password"]);

    if (empty($usuario) || empty($password)) {
        echo "❌ Error: Usuario y contraseña son obligatorios.";
        exit;
    }

    $sql = "SELECT * FROM usuarios WHERE usuario='$usuario'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        if (password_verify($password, $row["password"])) {
            echo "✅ Autenticación satisfactoria. Bienvenido $usuario";
        } else {
            echo "❌ Error: Contraseña incorrecta.";
        }
    } else {
        echo "❌ Error: Usuario no encontrado.";
    }
}
?>

