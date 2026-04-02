<!DOCTYPE html>
<html>
<head>
    <title>Bisutería Virtual - Registro/Login</title>
</head>
<body>
    <h2>Registro</h2>
    <form method="POST" action="register.php">
        Usuario: <input type="text" name="usuario" required><br>
        Contraseña: <input type="password" name="password" required><br>
        <button type="submit">Registrarse</button>
    </form>

    <h2>Inicio de Sesión</h2>
    <form method="POST" action="login.php">
        Usuario: <input type="text" name="usuario" required><br>
        Contraseña: <input type="password" name="password" required><br>
        <button type="submit">Iniciar Sesión</button>
    </form>
</body>
</html>



