<?php
session_start();
require 'config/conexion.php';

// Lógica para añadir al carrito validando stock disponible
if (isset($_GET['agregar'])) {
    $id = intval($_GET['agregar']);
    $stmt = $pdo->prepare("SELECT * FROM productos WHERE id = ?");
    $stmt->execute([$id]);
    $producto = $stmt->fetch();

    if ($producto && $producto['stock'] > 0) {
        if (!isset($_SESSION['carrito'])) {
            $_SESSION['carrito'] = [];
        }
        
        $cantidad_actual = isset($_SESSION['carrito'][$id]) ? $_SESSION['carrito'][$id]['cantidad'] : 0;
        
        // No permitir agregar más de lo que hay en stock remoto
        if ($cantidad_actual < $producto['stock']) {
            if (isset($_SESSION['carrito'][$id])) {
                $_SESSION['carrito'][$id]['cantidad']++;
            } else {
                $_SESSION['carrito'][$id] = [
                    'id' => $producto['id'], // Guardamos el ID para restar el stock al pagar
                    'nombre' => $producto['nombre'],
                    'precio' => $producto['precio'],
                    'cantidad' => 1
                ];
            }
        }
    }
    header('Location: index.php');
    exit;
}

$stmt = $pdo->query("SELECT * FROM productos");
$productos = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tienda Online</title>
    <link rel="stylesheet" href="estilos.css">

    <style>
    body {
    font-family: Arial, sans-serif;
    background: #e5e7eb;
    margin: 0;
    padding: 20px;
}

header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #111827;
    color: white;
    padding: 15px 30px;
    margin-bottom: 20px;
    border-bottom: 4px solid #06b6d4;
}

header h1 {
    color: #22d3ee;
    margin: 0;
}

header a {
    color: white;
    text-decoration: none;
    margin-left: 15px;
    font-weight: bold;
    transition: 0.3s;
}

header a:hover {
    color: #22d3ee;
}

.contenedor {
    display: flex;
    flex-wrap: wrap;
    gap: 25px;
    justify-content: center;
}

.card {
    background: white;
    border-radius: 12px;
    width: 300px;
    padding: 15px;
    text-align: center;
    box-shadow: 0 6px 15px rgba(0,0,0,0.15);
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-8px);
}

.card img {
    width: 100%;
    height: 180px;
    object-fit: cover;
    border-radius: 8px;
}

.card h3 {
    color: #111827;
    margin-top: 10px;
}

.card p {
    color: #555;
}

.btn {
    background: #06b6d4;
    color: white;
    border: none;
    padding: 10px 15px;
    cursor: pointer;
    border-radius: 6px;
    text-decoration: none;
    display: inline-block;
    font-weight: bold;
    transition: 0.3s;
}

.btn:hover {
    background: #0891b2;
}

.btn-danger {
    background: #dc3545;
}

.btn-danger:hover {
    background: #b91c1c;
}

.btn-info {
    background: #374151;
}

.btn-info:hover {
    background: #1f2937;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    margin-top: 20px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

th,
td {
    padding: 12px;
    border: 1px solid #d1d5db;
    text-align: left;
}

th {
    background: #111827;
    color: #22d3ee;
}

tr:hover {
    background: #f3f4f6;
}

form {
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    max-width: 500px;
    margin: 20px auto;
}

form h3 {
    text-align: center;
    color: #111827;
}

form input,
form textarea {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    box-sizing: border-box;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
}

form input:focus,
form textarea:focus {
    outline: none;
    border-color: #06b6d4;
}

.stock {
    color: #16a34a;
    font-weight: bold;
}

.agotado {
    color: #dc2626;
    font-weight: bold;
}
    </style>
</head>
<body>
<header>
    <h1>Tienda de Motos</h1>
    <div>
        <a href="index.php">Inicio</a>
        <a href="carrito.php">Carrito (<?php echo isset($_SESSION['carrito']) ? array_sum(array_column($_SESSION['carrito'], 'cantidad')) : 0; ?>)</a>
        <a href="admin.php">Panel Admin CRUD</a>
    </div>
</header>

<div class="contenedor">
    <?php foreach ($productos as $p): ?>
        <div class="card">
            <img src="<?php echo $p['imagen']; ?>" alt="<?php echo $p['nombre']; ?>">
            <h3><?php echo $p['nombre']; ?></h3>
            <p><?php echo $p['descripcion']; ?></p>
            <p><strong>$<?php echo number_format($p['precio'], 2); ?></strong></p>
            
            <p style="font-size: 0.9em; color: <?php echo $p['stock'] > 0 ? '#28a745' : '#dc3545'; ?>;">
                Stock disponible: <?php echo $p['stock']; ?>
            </p>

            <?php if ($p['stock'] > 0): ?>
                <a class="btn" href="index.php?agregar=<?php echo $p['id']; ?>">Agregar al carrito</a>
            <?php else: ?>
                <button class="btn btn-danger" disabled style="cursor: not-allowed;">Agotado</button>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>
</body>
</html>