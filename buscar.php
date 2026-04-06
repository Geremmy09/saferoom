<?php
session_start();
require_once 'db.php';

// 1. Capturar el término de búsqueda
$busqueda = isset($_GET['q']) ? $_GET['q'] : '';

$resultados = [];

if (!empty($busqueda)) {
    // 2. Consultar la base de datos usando LIKE para coincidencias parciales
    // Busca tanto en el nombre como en la descripción 
    $sql = "SELECT * FROM Productos WHERE nombre_producto LIKE ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute(["%$busqueda%"]);
    $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Safe Room | Resultados para: <?php echo htmlspecialchars($busqueda); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Oswald&family=Roboto&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header class="navbar">
        <div class="logo-container">
            <h1 class="logo-text">SAFE ROOM <span>GAMES</span></h1>
        </div>
        
        <form action="buscar.php" method="GET" class="search-bar">
            <input type="text" name="q" value="<?php echo htmlspecialchars($busqueda); ?>" placeholder="Buscar suministros...">
            <button type="submit" class="btn-search">Buscar</button>
        </form>

        <nav class="nav-links">
            <a href="index.php">Catálogo</a>
            <a href="carrito_vista.php">🛒 Carrito</a>
        </nav>
    </header>

    <main class="productos-container">
        <h3 class="section-title">RESULTADOS DEL ESCANEO: "<?php echo htmlspecialchars($busqueda); ?>"</h3>

        <div class="grid-productos">
            <?php if (count($resultados) > 0): ?>
                <?php foreach ($resultados as $p): ?>
                    <div class="tarjeta-producto">
                        <div class="img-contenedor">
                            <?php 
                                $foto = !empty($p['imagen_producto']) ? $p['imagen_producto'] : 'default.jpg';
                            ?>
                            <img src="img/<?php echo $foto; ?>" alt="<?php echo $p['nombre_producto']; ?>" style="width:100%; height:250px; object-fit:cover;">
                        </div>
                        
                        <div class="info-producto">
                            <h4><?php echo htmlspecialchars($p['nombre_producto']); ?></h4>
                            <p class="precio">$<?php echo number_format($p['precio_producto'], 2); ?></p>
                            
                            <a href="carrito_accion.php?add_id=<?php echo $p['id_producto']; ?>" class="btn-agregar">
                                Añadir al Carrito
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="grid-column: 1 / -1; text-align: center; padding: 50px;">
                    <p style="color: #524f4e; font-size: 20px;">No se encontraron suministros con ese nombre.</p>
                    <a href="index.php" style="color: #7C1413; text-decoration: none;">Ver todo el catálogo</a>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <footer>
        <p>&copy; 2026 Safe Room Games. Resultados de búsqueda.</p>
    </footer>

</body>
</html>