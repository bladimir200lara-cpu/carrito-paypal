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