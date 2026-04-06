<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['es_admin'] != 1) {
    header("Location: index.php");
    exit();
}

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre_producto']);
    $precio = $_POST['precio_producto'];
    $categoria = $_POST['categoria'];
    
    // Configuración de la subida de imagen
    $directorio_subida = "img/"; 
    $nombre_archivo = basename($_FILES["imagen_archivo"]["name"]);
    $ruta_final = $directorio_subida . $nombre_archivo;
    $subida_ok = true;
    $tipo_archivo = strtolower(pathinfo($ruta_final, PATHINFO_EXTENSION));

    // Validaciones
    if ($precio < 0) {
        $mensaje = "<div class='msg-error'>⚠️ El precio no puede ser negativo.</div>";
        $subida_ok = false;
    }

    // Verificar si es una imagen real
    if (!empty($_FILES["imagen_archivo"]["tmp_name"])) {
        $check = getimagesize($_FILES["imagen_archivo"]["tmp_name"]);
        if($check === false) {
            $mensaje = "<div class='msg-error'>❌ El archivo no es una imagen válida.</div>";
            $subida_ok = false;
        }
    } else {
        $nombre_archivo = "default.jpg"; // Imagen por defecto si no suben nada
    }

    if ($subida_ok) {
        if (move_uploaded_file($_FILES["imagen_archivo"]["tmp_name"], $ruta_final) || $nombre_archivo == "default.jpg") {
            try {
                $sql = "INSERT INTO Productos (nombre_producto, precio_producto, imagen_producto, categoria) VALUES (?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                if ($stmt->execute([$nombre, $precio, $nombre_archivo, $categoria])) {
                    $mensaje = "<div class='msg-exito'>✅ Producto y suministro visual registrados con éxito.</div>";
                }
            } catch (PDOException $e) {
                $mensaje = "<div class='msg-error'>Error: " . $e->getMessage() . "</div>";
            }
        } else {
            $mensaje = "<div class='msg-error'>❌ Error al mover el archivo a la carpeta /img.</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Safe Room | Subir Suministro</title>
    <link href="https://fonts.googleapis.com/css2?family=Oswald&family=Roboto&display=swap" rel="stylesheet">
    <style>
        body { background: #0a0a0a; color: white; font-family: 'Roboto', sans-serif; padding: 20px; }
        .form-container { max-width: 500px; margin: 40px auto; background: #1a1a1a; padding: 30px; border-top: 5px solid #27ae60; border-radius: 8px; }
        h2 { font-family: 'Oswald'; text-align: center; color: #27ae60; text-transform: uppercase; }
        .input-group { margin-bottom: 20px; }
        label { display: block; color: #888; margin-bottom: 8px; font-size: 14px; }
        input, select { width: 100%; padding: 12px; background: #222; border: 1px solid #333; color: white; border-radius: 4px; box-sizing: border-box; }
        /* Estilo especial para el input de archivo */
        input[type="file"] { background: #111; padding: 10px; border: 1px dashed #444; }
        .btn-add { width: 100%; padding: 16px; background: #27ae60; color: white; border: none; font-family: 'Oswald'; text-transform: uppercase; cursor: pointer; border-radius: 4px; font-size: 16px; }
        .msg-exito { background: rgba(39, 174, 96, 0.2); color: #2ecc71; padding: 15px; border: 1px solid #27ae60; border-radius: 4px; margin-bottom: 20px; text-align: center; }
        .msg-error { background: rgba(192, 57, 43, 0.2); color: #e74c3c; padding: 15px; border: 1px solid #c0392b; border-radius: 4px; margin-bottom: 20px; text-align: center; }
    </style>
</head>
<body>

    <div class="form-container">
        <h2>Nuevo Suministro Visual</h2>
        <?php echo $mensaje; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="input-group">
                <label>Nombre del Producto</label>
                <input type="text" name="nombre_producto" required>
            </div>

            <div class="input-group">
                <label>Precio Unitario (USD)</label>
                <input type="number" step="0.01" min="0" name="precio_producto" required>
            </div>

            <div class="input-group">
                <label>Seleccionar Imagen del Producto</label>
                <input type="file" name="imagen_archivo" accept="image/*" required>
            </div>

            <div class="input-group">
                <label>Categoría</label>
                <select name="categoria" required>
                    <option value="Videojuegos">Videojuegos</option>
                    <option value="Coleccionables">Coleccionables</option>
                    <option value="Equipamiento">Equipamiento</option>
                </select>
            </div>

            <button type="submit" class="btn-add">Subir y Registrar</button>
            <a href="admin_dashboard.php" style="display:block; text-align:center; color:#555; margin-top:15px; text-decoration:none;">← Volver</a>
        </form>
    </div>

</body>
</html>