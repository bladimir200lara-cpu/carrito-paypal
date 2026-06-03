<?php
require 'config/conexion.php';
include 'validar_xml.php';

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
    
<style>
    *{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family: Arial, sans-serif;
    background:#111827;
    color:white;
    padding:20px;
}

/* HEADER */

header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    background:#0f172a;
    border-bottom:3px solid #00d4ff;
    padding:20px 30px;
    margin-bottom:25px;
    border-radius:10px;
}

header h1{
    color:#00d4ff;
}

header a{
    color:white;
    text-decoration:none;
    margin-left:15px;
    font-weight:bold;
    transition:0.3s;
}

header a:hover{
    color:#00d4ff;
}

/* PRODUCTOS */

.contenedor{
    display:flex;
    flex-wrap:wrap;
    justify-content:center;
    gap:25px;
}

.card{
    background:#1f2937;
    width:300px;
    padding:15px;
    border-radius:15px;
    text-align:center;
    border:1px solid #374151;
    transition:0.3s;
    box-shadow:0 0 15px rgba(0,212,255,.15);
}

.card:hover{
    transform:translateY(-8px);
    box-shadow:0 0 20px rgba(0,212,255,.5);
}

.card img{
    width:100%;
    height:180px;
    object-fit:cover;
    border-radius:10px;
}

.card h3{
    margin:12px 0;
    color:#00d4ff;
}

.card p{
    margin:8px 0;
}

/* BOTONES */

.btn{
    background:#00d4ff;
    color:#000;
    padding:10px 15px;
    border:none;
    border-radius:8px;
    text-decoration:none;
    font-weight:bold;
    cursor:pointer;
    display:inline-block;
    transition:.3s;
}

.btn:hover{
    background:#00a8cc;
    transform:scale(1.05);
}

.btn-danger{
    background:#dc3545;
    color:white;
}

.btn-danger:hover{
    background:#b91c1c;
}

.btn-info{
    background:#374151;
    color:white;
}

.btn-info:hover{
    background:#4b5563;
}

/* FORMULARIO ADMIN */

form{
    background:#1f2937;
    max-width:600px;
    margin:25px auto;
    padding:25px;
    border-radius:15px;
    border:1px solid #374151;
    box-shadow:0 0 20px rgba(0,212,255,.2);
}

form h3{
    text-align:center;
    margin-bottom:20px;
    color:#00d4ff;
}

form input,
form textarea{
    width:100%;
    padding:12px;
    margin:10px 0;
    border:none;
    border-radius:8px;
    background:#374151;
    color:white;
}

form input::placeholder,
form textarea::placeholder{
    color:#cbd5e1;
}

/* TABLAS */

table{
    width:100%;
    border-collapse:collapse;
    background:#1f2937;
    margin-top:30px;
    border-radius:10px;
    overflow:hidden;
}

th{
    background:#00d4ff;
    color:black;
    padding:12px;
}

td{
    padding:12px;
    border:1px solid #374151;
}

tr:hover{
    background:#273549;
}

/* CARRITO */

#paypal-button-container{
    margin-top:30px;
}

.total{
    color:#00ff88;
    font-size:22px;
    font-weight:bold;
}

/* SCROLL */

::-webkit-scrollbar{
    width:10px;
}

::-webkit-scrollbar-track{
    background:#111827;
}

::-webkit-scrollbar-thumb{
    background:#00d4ff;
    border-radius:10px;
}
    </style>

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