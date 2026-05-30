<?php
session_start();

if (isset($_GET['vaciar'])) {
    unset($_SESSION['carrito']);
    header('Location: carrito.php');
    exit;
}

$total = 0;
if (isset($_SESSION['carrito'])) {
    foreach ($_SESSION['carrito'] as $item) {
        $total += $item['precio'] * $item['cantidad'];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tu Carrito de Compras</title>
    <link rel="stylesheet" href="estilos.css">
    <script src="https://www.paypal.com/sdk/js?client-id=sb&currency=USD"></script>
</head>
<body>
<header>
    <h1>Resumen del Carrito</h1>
    <div>
        <a href="index.php">Volver a la Tienda</a>
        <a href="carrito.php?vaciar=1" style="color: #ffc107;">Vaciar Carrito</a>
    </div>
</header>

<div style="max-width: 800px; margin: 0 auto;">
    <?php if (!empty($_SESSION['carrito'])): ?>
        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Precio</th>
                    <th>Cantidad</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($_SESSION['carrito'] as $item): ?>
                    <tr>
                        <td><?php echo $item['nombre']; ?></td>
                        <td>$<?php echo number_format($item['precio'], 2); ?></td>
                        <td><?php echo $item['cantidad']; ?></td>
                        <td>$<?php echo number_format($item['precio'] * $item['cantidad'], 2); ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr>
                    <td colspan="3" style="text-align: right; font-weight: bold;">TOTAL:</td>
                    <td style="font-weight: bold; color: green;">$<?php echo number_format($total, 2); ?></td>
                </tr>
            </tbody>
        </table>

        <div id="paypal-button-container" style="margin-top: 30px; text-align: center;"></div>

    <?php else: ?>
        <p>Tu carrito está vacío. <a href="index.php">Ir a comprar algo.</a></p>
    <?php endif; ?>
</div>

<script>
    paypal.Buttons({
        createOrder: function(data, actions) {
            return actions.order.create({
                purchase_units: [{
                    amount: { value: '<?php echo $total; ?>' }
                }]
            });
        },
        onApprove: function(data, actions) {
            return actions.order.capture().then(function(details) {
                return fetch('procesar_pago.php', {
                    method: 'POST',
                    headers: { 'content-type': 'application/json' },
                    body: JSON.stringify({
                        id_transaccion: details.id,
                        total: details.purchase_units[0].amount.value,
                        estado: details.status
                    })
                }).then(function(response) {
                    if(response.ok) {
                        alert('¡Pago realizado con éxito, ' + details.payer.name.given_name + '!');
                        window.location.href = "index.php";
                    }
                });
            });
        }
    }).render('#paypal-button-container');
</script>
</body>
</html>