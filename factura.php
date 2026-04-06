<?php
session_start();
require_once 'db.php';

// 1. Verificación de seguridad
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

$id_usuario = $_SESSION['usuario_id'];
$nombre_usuario = $_SESSION['nombre'];

// 2. Obtener los productos del carrito para la factura
$sql = "SELECT P.nombre_producto, P.precio_producto, C.cantidad_producto, 
               (P.precio_producto * C.cantidad_producto) AS subtotal
        FROM Carrito C
        INNER JOIN Productos P ON C.id_producto = P.id_producto
        WHERE C.id_usuario = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$id_usuario]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($items)) {
    echo "No hay productos para facturar.";
    exit();
}

// 3. Calcular el total
$total_final = 0;
foreach ($items as $item) {
    $total_final += $item['subtotal'];
}

// 4. (Opcional) Registrar en la tabla Factura

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Factura de Suministros | Safe Room Games</title>
    <link href="https://fonts.googleapis.com/css2?family=Oswald&family=Roboto&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Roboto', sans-serif; background-color: #fff; color: #000; padding: 40px; }
        .factura-box { max-width: 800px; margin: auto; border: 1px solid #eee; padding: 30px; }
        .header { display: flex; justify-content: space-between; border-bottom: 2px solid #7C1413; padding-bottom: 20px; }
        .logo { font-family: 'Oswald'; font-size: 28px; text-transform: uppercase; }
        .logo span { color: #7C1413; }
        
        .info-cliente { margin: 30px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #f4f4f4; padding: 10px; text-align: left; font-family: 'Oswald'; }
        td { padding: 10px; border-bottom: 1px solid #eee; }
        
        .total-section { text-align: right; margin-top: 30px; font-size: 22px; font-family: 'Oswald'; }
        
        /* Botones que no se imprimen */
        .no-print { margin-top: 50px; text-align: center; }
        .btn { padding: 12px 25px; text-decoration: none; color: #fff; border-radius: 4px; font-family: 'Oswald'; cursor: pointer; border: none; }
        .btn-print { background-color: #524f4e; }
        .btn-volver { background-color: #7C1413; margin-left: 10px; }

        @media print {
            .no-print { display: none; }
            body { padding: 0; }
            .factura-box { border: none; }
        }
    </style>
</head>
<body>

    <div class="factura-box">
        <div class="header">
            <div class="logo">SAFE ROOM <span>GAMES</span></div>
            <div>
                <strong>Factura N°:</strong> <?php echo rand(1000, 9999); ?><br>
                <strong>Fecha:</strong> <?php echo date("d/m/Y"); ?>
            </div>
        </div>

        <div class="info-cliente">
            <h3>RECIBO DE SUMINISTROS</h3>
            <p><strong>Cliente:</strong> <?php echo htmlspecialchars($nombre_usuario); ?></p>
            <p><strong>Estado:</strong> Zona Segura Alcanzada</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Descripción</th>
                    <th>Cant.</th>
                    <th>Precio Unit.</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td><?php echo htmlspecialchars($item['nombre_producto']); ?></td>
                    <td><?php echo $item['cantidad_producto']; ?></td>
                    <td>$<?php echo number_format($item['precio_producto'], 2); ?></td>
                    <td>$<?php echo number_format($item['subtotal'], 2); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="total-section">
            TOTAL FINAL: <span style="color: #7C1413;">$<?php echo number_format($total_final, 2); ?></span>
        </div>
    </div>

    <div class="no-print">
        <button onclick="window.print();" class="btn btn-print">🖨️ IMPRIMIR FACTURA</button>
        <a href="index.php" class="btn btn-volver">VOLVER AL REFUGIO</a>
    </div>

</body>
</html>