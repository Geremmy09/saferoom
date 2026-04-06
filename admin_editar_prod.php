<?php
session_start();
require_once 'db.php';

// 1. VERIFICACIÓN DE SEGURIDAD (Solo entra el administrador)
if (!isset($_SESSION['usuario_id']) || $_SESSION['es_admin'] != 1) {
    header("Location: index.php");
    exit();
}

$mensaje_error = "";
$id_producto = isset($_GET['id']) ? intval($_GET['id']) : 0;

// 2. OBTENER LOS DATOS ACTUALES DEL PRODUCTO
try {
    $stmt = $conn->prepare("SELECT * FROM Productos WHERE id_producto = ?");
    $stmt->execute([$id_producto]);
    $producto = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$producto) {
        die("Error crítico: El suministro solicitado no existe en el inventario.");
    }
} catch (PDOException $e) {
    die("Error de base de datos: " . $e->getMessage());
}

// 3. LÓGICA PARA GUARDAR LOS CAMBIOS (PROCESAR FORMULARIO)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_product'])) {
    $nombre = trim($_POST['nombre_producto']);
    $precio = $_POST['precio_producto'];
    $imagen = trim($_POST['imagen_producto']);
    $categoria = $_POST['categoria'];

    try {
        // Actualiza la tabla Productos incluyendo la columna categoria
        $sql = "UPDATE Productos SET nombre_producto = ?, precio_producto = ?, imagen_producto = ?, categoria = ? WHERE id_producto = ?";
        $stmt = $conn->prepare($sql);
        
        if ($stmt->execute([$nombre, $precio, $imagen, $categoria, $id_producto])) {
            // Redirigir al panel con un mensaje de éxito
            header("Location: admin_dashboard.php?status=success");
            exit();
        } else {
            $mensaje_error = "No se pudieron guardar los cambios.";
        }
    } catch (PDOException $e) {
        $mensaje_error = "Error al actualizar: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Safe Room | Editar Suministro</title>
    <link href="https://fonts.googleapis.com/css2?family=Oswald&family=Roboto&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        body { background: #0a0a0a; color: white; font-family: 'Roboto', sans-serif; margin: 0; padding: 20px; }
        .edit-container { max-width: 500px; margin: 40px auto; background: #1a1a1a; padding: 30px; border-top: 4px solid #f39c12; border-radius: 8px; box-shadow: 0 10px 25px rgba(0,0,0,0.5); }
        h2 { font-family: 'Oswald', sans-serif; text-align: center; color: #f39c12; text-transform: uppercase; margin-bottom: 25px; }
        .input-group { margin-bottom: 18px; }
        .input-group label { display: block; color: #aaa; margin-bottom: 5px; font-size: 14px; }
        .input-group input, .input-group select { width: 100%; padding: 12px; background: #333; border: 1px solid #444; color: white; border-radius: 4px; box-sizing: border-box; }
        .input-group input:focus { border-color: #f39c12; outline: none; }
        .btn-save { width: 100%; padding: 15px; background: #f39c12; color: white; border: none; font-family: 'Oswald', sans-serif; text-transform: uppercase; cursor: pointer; border-radius: 4px; font-size: 16px; transition: 0.3s; }
        .btn-save:hover { background: #e67e22; }
        .btn-cancel { display: block; text-align: center; margin-top: 15px; color: #888; text-decoration: none; font-size: 13px; }
        .btn-cancel:hover { color: white; }
        .error-box { background: rgba(192, 57, 43, 0.2); color: #ff6b6b; padding: 10px; border: 1px solid #c0392b; border-radius: 4px; margin-bottom: 20px; text-align: center; }
    </style>
</head>
<body>

    <div class="edit-container">
        <h2>Modificar Artículo</h2>

        <?php if (!empty($mensaje_error)): ?>
            <div class="error-box"><?php echo $mensaje_error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="input-group">
                <label>Nombre del Producto</label>
                <input type="text" name="nombre_producto" value="<?php echo htmlspecialchars($producto['nombre_producto']); ?>" required>
            </div>

            <div class="input-group">
                <label>Precio Unitario (USD)</label>
                <input type="number" step="0.01" name="precio_producto" value="<?php echo $producto['precio_producto']; ?>" required>
            </div>

            <div class="input-group">
                <label>Ruta de Imagen (ej: item.jpg)</label>
                <input type="text" name="imagen_producto" value="<?php echo htmlspecialchars($producto['imagen_producto']); ?>">
            </div>

            <div class="input-group">
                <label>Categoría de Inventario</label>
                <select name="categoria" required>
                    <option value="Videojuegos" <?php echo ($producto['categoria'] == 'Videojuegos') ? 'selected' : ''; ?>>Videojuegos</option>
                    <option value="Coleccionables" <?php echo ($producto['categoria'] == 'Coleccionables') ? 'selected' : ''; ?>>Coleccionables</option>
                    <option value="Equipamiento" <?php echo ($producto['categoria'] == 'Equipamiento') ? 'selected' : ''; ?>>Equipamiento</option>
                </select>
            </div>

            <button type="submit" name="update_product" class="btn-save">Actualizar Suministro</button>
            <a href="admin_dashboard.php" class="btn-cancel">← Cancelar y volver al Panel</a>
        </form>
    </div>

</body>
</html>