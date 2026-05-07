<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'cliente') {
    header("Location: login.php");
    exit;
}

$categoria = trim($_GET['categoria'] ?? '');

if ($categoria !== '') {
    $stmt = $pdo->prepare("SELECT nombre, categoria, stock FROM productos WHERE categoria = ? ORDER BY nombre");
    $stmt->execute([$categoria]);
} else {
    $stmt = $pdo->query("SELECT nombre, categoria, stock FROM productos ORDER BY nombre");
}

$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Cliente</title></head>
<body>
<h2>Productos disponibles - Hola, <?= htmlspecialchars($_SESSION['nombre']) ?></h2>
<a href="logout.php">Cerrar sesión</a>

<h3>Filtrar por categoría (opcional)</h3>
<form method="GET">
    Categoría: <input type="text" name="categoria" value="<?= htmlspecialchars($categoria) ?>">
    <button type="submit">Buscar</button>
    <a href="cliente.php">Ver todos</a>
</form>

<h3>Lista de productos</h3>
<table border="1" cellpadding="5">
    <tr>
        <th>Nombre</th><th>Categoría</th><th>Stock disponible</th>
    </tr>
    <?php if (empty($productos)): ?>
        <tr><td colspan="3">No hay productos.</td></tr>
    <?php else: ?>
        <?php foreach ($productos as $p): ?>
        <tr>
            <td><?= htmlspecialchars($p['nombre']) ?></td>
            <td><?= htmlspecialchars($p['categoria']) ?></td>
            <td><?= $p['stock'] ?></td>
        </tr>
        <?php endforeach; ?>
    <?php endif; ?>
</table>
</body>
</html>