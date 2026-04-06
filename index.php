<?php
session_start();
require_once 'db.php';

try {
    $consulta = $conn->query("SELECT * FROM Productos");
    $productos = $consulta->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Error al conectar con los suministros: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Safe Room Games | Tu Refugio Gamer</title>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;600&family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header class="navbar">
        <div class="logo-container">
            <h1 class="logo-text">SAFE ROOM <span>GAMES</span></h1>
        </div>
        
        <form action="buscar.php" method="GET" class="search-bar">
            <input type="text" name="q" placeholder="Buscar suministros...">
            <button type="submit" class="btn-search">Buscar</button>
        </form>

        <nav class="nav-links">
            <a href="index.php">Catálogo</a>
            
            <?php if (isset($_SESSION['usuario_id'])): ?>
                <a href="perfil.php">Mi Perfil</a>
                <?php if ($_SESSION['es_admin'] == 1): ?>
                    <a href="admin_dashboard.php" style="color: #7C1413;">Admin</a>
                <?php endif; ?>
                <a href="logout.php">Salir</a>
            <?php else: ?>
                <a href="login.php">Iniciar Sesión</a>
            <?php endif; ?>

            <a href="carrito_vista.php" class="cart-link">
                🛒 Carrito
            </a>
        </nav>
    </header>

    <section class="hero">
        <div class="hero-content">
            <h2>LLEGASTE A LA ZONA SEGURA</h2>
            <p>El refugio definitivo para coleccionistas de horror y acción.</p>
        </div>
    </section>

    <main class="productos-container">
        <h3 class="section-title">EQUIPAMIENTO DISPONIBLE</h3>

        <?php if (isset($error)): ?>
            <p style="color: #7C1413;"><?php echo $error; ?></p>
        <?php endif; ?>

        <div class="grid-productos">
            <?php if (!empty($productos)): ?>
                <?php foreach ($productos as $p): ?>
                    <div class="tarjeta-producto">
                        
                        <div class="img-contenedor" style="background-color: #0e0e0e;">
                            <?php 
                                // Si el producto tiene imagen en la BD, la usa. Si no, o si hay un error, pone una por defecto.
                                $foto = !empty($p['imagen_producto']) ? $p['imagen_producto'] : 'default.jpg';
                            ?>
                            <img src="img/<?php echo htmlspecialchars($foto); ?>" alt="<?php echo htmlspecialchars($p['nombre_producto']); ?>" style="width:100%; height:300px; object-fit:cover; display:block;">
                        </div>
                        
                        <div class="info-producto">
                            <h4><?php echo htmlspecialchars($p['nombre_producto']); ?></h4>
                            <p class="precio">$<?php echo number_format($p['precio_producto'], 2); ?></p>
                            
                            <a href="carrito_accion.php?add_id=<?php echo $p['id_producto']; ?>" class="btn-agregar" style="text-decoration:none; display:block; text-align:center;">
                                Añadir al Carrito
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="grid-column: 1 / -1; text-align: center; padding: 50px;">
                    <p style="color: var(--text-muted);">No hay productos registrados en la base de datos.</p>
                    <a href="admin_dashboard.php" style="color: var(--red-accent);">Ir al Panel para agregar productos</a>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <footer>
        <p>&copy; 2026 Safe Room Games. Todos los derechos reservados.</p>
    </footer>

</body>
</html>