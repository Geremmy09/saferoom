<?php
session_start();
require_once 'db.php';

// 1. Verificar que el usuario tenga sesión iniciada
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php?error=Debes iniciar sesión para ver tu carrito.");
    exit();
}

$id_usuario = $_SESSION['usuario_id'];

// 2. Lógica para ELIMINAR un producto del carrito
if (isset($_GET['eliminar_id'])) {
    $id_carrito_eliminar = $_GET['eliminar_id'];
    // Borra el registro asegurándon de que pertenezca a este usuario por seguridad
    $sql_delete = "DELETE FROM Carrito WHERE id_carrito = ? AND id_usuario = ?";
    $stmt_delete = $conn->prepare($sql_delete);
    $stmt_delete->execute([$id_carrito_eliminar, $id_usuario]);
    
    // Recarga la página para actualizar la vista
    header("Location: carrito_vista.php");
    exit();
}

// 3. Consultar los productos en el carrito de este usuario
// Usamos JOIN para unir la tabla Carrito con la tabla Productos
$sql = "SELECT C.id_carrito, C.cantidad_producto, P.nombre_producto, P.precio_producto, 
               (C.cantidad_producto * P.precio_producto) AS subtotal 
        FROM Carrito C
        INNER JOIN Productos P ON C.id_producto = P.id_producto
        WHERE C.id_usuario = ?";

$stmt = $conn->prepare($sql);
$stmt->execute([$id_usuario]);
$items_carrito = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 4. Calcular el precio final total
$total_final = 0;
foreach ($items_carrito as $item) {
    $total_final += $item['subtotal'];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Safe Room Games | Mi Carrito</title>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;600&family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .carrito-container {
            max-width: 900px;
            margin: 50px auto;
            background: #1a1a1a;
            padding: 30px;
            border-top: 4px solid var(--red-accent);
            border-radius: 8px;
        }
        .carrito-container h2 {
            font-family: var(--font-titulos);
            text-align: center;
            margin-bottom: 30px;
            font-size: 32px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid var(--gray-secondary);
        }
        th {
            font-family: var(--font-titulos);
            color: var(--text-muted);
            text-transform: uppercase;
        }
        .btn-eliminar {
            color: var(--red-accent);
            text-decoration: none;
            font-weight: bold;
        }
        .btn-eliminar:hover {
            text-decoration: underline;
        }
        .total-box {
            text-align: right;
            font-size: 24px;
            font-family: var(--font-titulos);
            margin-bottom: 30px;
        }
        .btn-factura {
            display: inline-block;
            background-color: var(--red-accent);
            color: white;
            padding: 15px 30px;
            text-decoration: none;
            font-family: var(--font-titulos);
            font-size: 18px;
            border-radius: 4px;
            float: right;
        }
        .btn-factura:hover {
            background-color: #9c1917;
        }
    </style>
</head>
<body>

    <div style="padding: 20px 5%;">
        <a href="index.php" style="color: var(--text-muted); text-decoration: none; font-family: var(--font-titulos);">← VOLVER AL REFUGIO</a>
    </div>

    <div class="carrito-container">
        <h2>TU INVENTARIO</h2>

        <?php if (count($items_carrito) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Suministro</th>
                        <th>Precio Unitario</th>
                        <th>Cantidad</th>
                        <th>Subtotal</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items_carrito as $item): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['nombre_producto']); ?></td>
                            <td>$<?php echo number_format($item['precio_producto'], 2); ?></td>
                            <td><?php echo $item['cantidad_producto']; ?></td>
                            <td>$<?php echo number_format($item['subtotal'], 2); ?></td>
                            <td>
                                <a href="carrito_vista.php?eliminar_id=<?php echo $item['id_carrito']; ?>" class="btn-eliminar">Soltar Item</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="total-box">
                TOTAL A PAGAR: <span style="color: var(--red-accent);">$<?php echo number_format($total_final, 2); ?></span>
            </div>

            <a href="factura.php" class="btn-factura">GENERAR FACTURA</a>
            <div style="clear: both;"></div>

        <?php else: ?>
            <p style="text-align: center; color: var(--text-muted); padding: 40px 0;">
                Tu inventario está vacío. <br><br>
                <a href="index.php" style="color: var(--red-accent);">Ir a buscar suministros</a>
            </p>
        <?php endif; ?>
    </div>

</body>
</html>