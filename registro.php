<?php
session_start();
require 'conexion.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $email  = trim($_POST['email']);
    $pass   = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $rol    = $_POST['rol'];

    try {
        $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, email, password, rol) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nombre, $email, $pass, $rol]);
        header("Location: login.php");
        exit;
    } catch (Exception $e) {
        $error = "El email ya está registrado.";
    }
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Registro</title></head>
<body>
<h2>Registro</h2>
<?php if ($error) echo "<p style='color:red'>$error</p>"; ?>
<form method="POST">
    Nombre: <input type="text" name="nombre" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    Rol:
    <select name="rol">
        <option value="cliente">Cliente</option>
        <option value="admin">Administrador</option>
    </select><br><br>
    <button type="submit">Registrarse</button>
</form>
<a href="login.php">Ya tengo cuenta</a>
</body>
</html>