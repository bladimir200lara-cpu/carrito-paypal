<?php
require 'config/conexion.php';

$id = ''; $nombre = ''; $descripcion = ''; $precio = ''; $stock = ''; $imagen = ''; $editando = false;

// Guardar nuevo o editar existente
if (isset($_POST['guardar'])) {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $stock = intval($_POST['stock']); // Capturar stock
    $imagen = $_POST['imagen'] != '' ? $_POST['imagen'] : 'https://via.placeholder.com/150';

    if (!empty($_POST['id'])) {
        // UPDATE incluyendo stock
        $stmt = $pdo->prepare("UPDATE productos SET nombre=?, descripcion=?, precio=?, stock=?, imagen=? WHERE id=?");
        $stmt->execute([$nombre, $descripcion, $precio, $stock, $imagen, $_POST['id']]);
    } else {
        // CREATE incluyendo stock
        $stmt = $pdo->prepare("INSERT INTO productos (nombre, descripcion, precio, stock, imagen) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$nombre, $descripcion, $precio, $stock, $imagen]);
    }
    header('Location: admin.php');
    exit;
}

// Cargar datos para editar
if (isset($_GET['editar'])) {
    $id = intval($_GET['editar']);
    $stmt = $pdo->prepare("SELECT * FROM productos WHERE id = ?");
    $stmt->execute([$id]);
    $p = $stmt->fetch();
    if ($p) {
        $nombre = $p['nombre']; $descripcion = $p['descripcion']; $precio = $p['precio']; $stock = $p['stock']; $imagen = $p['imagen']; $editando = true;
    }
}

// Eliminar Producto
if (isset($_GET['eliminar'])) {
    $id_eliminar = intval($_GET['eliminar']);
    $stmt = $pdo->prepare("DELETE FROM productos WHERE id = ?");
    $stmt->execute([$id_eliminar]);
    header('Location: admin.php');
    exit;
}

$productos = $pdo->query("SELECT * FROM productos")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Administrador CRUD</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<header>
    <h1>Panel de Administración (CRUD)</h1>
    <a href="index.php">Volver a la Tienda</a>
</header>

<form action="admin.php" method="POST">
    <h3><?php echo $editando ? "Editar Producto" : "Agregar Nuevo Producto"; ?></h3>
    <input type="hidden" name="id" value="<?php echo $id; ?>">
    <input type="text" name="nombre" placeholder="Nombre del producto" required value="<?php echo $nombre; ?>">
    <textarea name="descripcion" placeholder="Descripción" required><?php echo $descripcion; ?></textarea>
    <input type="number" step="0.01" name="precio" placeholder="Precio ($)" required value="<?php echo $precio; ?>">
    <input type="number" name="stock" placeholder="Cantidad en Stock" required value="<?php echo $stock; ?>">
    <input type="text" name="imagen" placeholder="URL de la imagen (Opcional)" value="<?php echo $imagen; ?>">
    <button type="submit" name="guardar" class="btn">Guardar Producto</button>
    <?php if($editando): ?> <a href="admin.php" class="btn btn-info">Cancelar</a> <?php endif; ?>
</form>

<table style="max-width: 1000px; margin: 20px auto;">
    <thead>
        <tr>
            <th>Imagen</th>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Precio</th>
            <th>Stock</th> <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($productos as $p): ?>
            <tr>
                <td><img src="<?php echo $p['imagen']; ?>" width="50" height="50" style="object-fit:cover;"></td>
                <td><?php echo $p['nombre']; ?></td>
                <td><?php echo $p['descripcion']; ?></td>
                <td>$<?php echo number_format($p['precio'], 2); ?></td>
                <td style="font-weight:bold; color: <?php echo $p['stock'] > 0 ? 'black' : 'red'; ?>;"><?php echo $p['stock']; ?></td>
                <td>
                    <a class="btn btn-info" href="admin.php?editar=<?php echo $p['id']; ?>">Editar</a>
                    <a class="btn btn-danger" href="admin.php?eliminar=<?php echo $p['id']; ?>" onclick="return confirm('¿Seguro que deseas eliminar?')">Eliminar</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</body>
</html>