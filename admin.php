<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$mensaje = "";

if (isset($_POST['agregar'])) {
    $nombre    = trim($_POST['nombre']);
    $categoria = trim($_POST['categoria']);
    $stock     = (int)$_POST['stock'];
    $stmt = $pdo->prepare("INSERT INTO productos (nombre, categoria, stock) VALUES (?, ?, ?)");
    $stmt->execute([$nombre, $categoria, $stock]);
    $mensaje = "Producto agregado.";
}

if (isset($_GET['eliminar'])) {
    $id = (int)$_GET['eliminar'];
    $pdo->prepare("DELETE FROM productos WHERE id = ?")->execute([$id]);
    $mensaje = "Producto eliminado.";
}

if (isset($_POST['modificar'])) {
    $id        = (int)$_POST['id'];
    $nombre    = trim($_POST['nombre']);
    $categoria = trim($_POST['categoria']);
    $stock     = (int)$_POST['stock'];
    $stmt = $pdo->prepare("UPDATE productos SET nombre=?, categoria=?, stock=? WHERE id=?");
    $stmt->execute([$nombre, $categoria, $stock, $id]);
    $mensaje = "Producto modificado.";
}

$productos = $pdo->query("SELECT * FROM productos ORDER BY stock DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Admin</title></head>
<body>
<h2>Panel Administrador - Hola, <?= htmlspecialchars($_SESSION['nombre']) ?></h2>
<a href="logout.php">Cerrar sesión</a>

<?php if ($mensaje) echo "<p style='color:green'>$mensaje</p>"; ?>

<h3>Agregar Producto</h3>
<form method="POST">
    Nombre: <input type="text" name="nombre" required>
    Categoría: <input type="text" name="categoria" required>
    Stock: <input type="number" name="stock" required min="0">
    <button type="submit" name="agregar">Agregar</button>
</form>

<h3>Productos (ordenados por stock)</h3>
<table border="1" cellpadding="5">
    <tr>
        <th>ID</th><th>Nombre</th><th>Categoría</th><th>Stock</th><th>Acciones</th>
    </tr>
    <?php foreach ($productos as $p): ?>
    <tr>
        <form method="POST">
        <input type="hidden" name="id" value="<?= $p['id'] ?>">
        <td><?= $p['id'] ?></td>
        <td><input type="text" name="nombre" value="<?= htmlspecialchars($p['nombre']) ?>"></td>
        <td><input type="text" name="categoria" value="<?= htmlspecialchars($p['categoria']) ?>"></td>
        <td><input type="number" name="stock" value="<?= $p['stock'] ?>"></td>
        <td>
            <button type="submit" name="modificar">Guardar</button>
            <a href="admin.php?eliminar=<?= $p['id'] ?>" onclick="return confirm('¿Eliminar?')">Eliminar</a>
        </td>
        </form>
    </tr>
    <?php endforeach; ?>
</table>
</body>
</html>