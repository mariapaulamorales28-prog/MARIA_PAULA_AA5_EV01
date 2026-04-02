<?php
include("db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = trim($_POST["usuario"]);
    $password = trim($_POST["password"]);

    if (empty($usuario) || empty($password)) {
        echo "❌ Error: Usuario y contraseña son obligatorios.";
        exit;
    }

    $checkUser = $conn->query("SELECT * FROM usuarios WHERE usuario='$usuario'");
    if ($checkUser->num_rows > 0) {
        echo "❌ Error: El usuario ya está registrado.";
        exit;
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios (usuario, password) VALUES ('$usuario', '$passwordHash')";
    if ($conn->query($sql) === TRUE) {
        echo "✅ Registro exitoso. Ahora puedes iniciar sesión.";
    } else {
        echo "❌ Error en el registro: " . $conn->error;
    }
}
?>

