<?php
session_start();
require_once 'db.php';

// Verifica que el usuario esté logueado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

$mensaje = "";
$id_usuario = $_SESSION['usuario_id'];

// --- LÓGICA PARA ACTUALIZAR DATOS Y CONTRASEÑA ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre']);
    $apellido = trim($_POST['apellido']);
    $correo = trim($_POST['correo']);
    $nueva_pass = trim($_POST['nueva_contrasena']);
    $confirmar_pass = trim($_POST['confirmar_contrasena']);

    try {
        // Validar si se intentó cambiar la contraseña
        if (!empty($nueva_pass)) {
            // 1. Validar que ambas contraseñas sean iguales
            if ($nueva_pass !== $confirmar_pass) {
                $mensaje = "<div class='msg-error'>❌ Las contraseñas no coinciden.</div>";
            } else {
                // 2. Actualizar con nueva contraseña (texto plano)
                $sql = "UPDATE Usuarios SET nombre = ?, apellido = ?, correo = ?, contrasena = ? WHERE id_usuario = ?";
                $params = [$nombre, $apellido, $correo, $nueva_pass, $id_usuario];
                
                $stmt = $conn->prepare($sql);
                if ($stmt->execute($params)) {
                    $mensaje = "<div class='msg-exito'>✅ Datos y contraseña actualizados.</div>";
                }
            }
        } else {
            // Actualizar solo datos básicos si la clave se dejó vacía
            $sql = "UPDATE Usuarios SET nombre = ?, apellido = ?, correo = ? WHERE id_usuario = ?";
            $params = [$nombre, $apellido, $correo, $id_usuario];
            
            $stmt = $conn->prepare($sql);
            if ($stmt->execute($params)) {
                $mensaje = "<div class='msg-exito'>✅ Datos actualizados correctamente.</div>";
            }
        }
        
        // Actualizamos la sesión por si cambió el nombre
        $_SESSION['nombre'] = $nombre;

    } catch (PDOException $e) {
        $mensaje = "<div class='msg-error'>❌ Error: " . $e->getMessage() . "</div>";
    }
}

// Obtenemos los datos actuales para mostrar en el formulario
try {
    $stmt = $conn->prepare("SELECT * FROM Usuarios WHERE id_usuario = ?");
    $stmt->execute([$id_usuario]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error al cargar perfil: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Safe Room | Mi Expediente</title>
    <link href="https://fonts.googleapis.com/css2?family=Oswald&family=Roboto&display=swap" rel="stylesheet">
    <style>
        body { background: #0a0a0a; color: white; font-family: 'Roboto', sans-serif; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 20px; }
        .profile-card { background: #1a1a1a; padding: 30px; width: 100%; max-width: 400px; border-top: 5px solid #7C1413; border-radius: 4px; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        h2 { font-family: 'Oswald'; text-align: center; text-transform: uppercase; color: white; margin-bottom: 20px; letter-spacing: 1px; }
        .avatar-circle { width: 60px; height: 60px; background: #7C1413; margin: 0 auto 15px; border-radius: 50%; display: flex; justify-content: center; align-items: center; font-family: 'Oswald'; font-size: 24px; text-transform: uppercase; }
        .input-group { margin-bottom: 15px; }
        label { display: block; color: #888; font-size: 12px; margin-bottom: 5px; text-transform: uppercase; }
        input { width: 100%; padding: 10px; background: #2a2a2a; border: 1px solid #333; color: white; border-radius: 4px; box-sizing: border-box; }
        input:focus { border-color: #7C1413; outline: none; }
        .btn-update { width: 100%; padding: 12px; background: #7C1413; color: white; border: none; font-family: 'Oswald'; text-transform: uppercase; cursor: pointer; border-radius: 4px; margin-top: 10px; transition: 0.3s; }
        .btn-update:hover { background: #a01a1a; }
        .msg-exito { color: #2ecc71; text-align: center; font-size: 13px; margin-bottom: 15px; border: 1px solid #2ecc71; padding: 5px; border-radius: 4px; background: rgba(46, 204, 113, 0.1); }
        .msg-error { color: #e74c3c; text-align: center; font-size: 13px; margin-bottom: 15px; border: 1px solid #e74c3c; padding: 5px; border-radius: 4px; background: rgba(231, 76, 60, 0.1); }
        .footer-links { margin-top: 20px; text-align: center; display: flex; justify-content: space-around; font-size: 13px; }
        .footer-links a { color: #555; text-decoration: none; }
        .footer-links a:hover { color: white; }
    </style>
</head>
<body>

    <div class="profile-card">
        <div class="avatar-circle"><?php echo substr($user['nombre'], 0, 1); ?></div>
        <h2>Mi Expediente</h2>
        
        <?php echo $mensaje; ?>

        <form method="POST">
            <div class="input-group">
                <label>Nombre</label>
                <input type="text" name="nombre" value="<?php echo htmlspecialchars($user['nombre']); ?>" required>
            </div>
            <div class="input-group">
                <label>Apellido</label>
                <input type="text" name="apellido" value="<?php echo htmlspecialchars($user['apellido']); ?>" required>
            </div>
            <div class="input-group">
                <label>Correo Electrónico</label>
                <input type="email" name="correo" value="<?php echo htmlspecialchars($user['correo']); ?>" required>
            </div>
            
            <hr style="border: 0; border-top: 1px solid #333; margin: 20px 0;">
            
            <div class="input-group">
                <label>Nueva Contraseña</label>
                <input type="password" name="nueva_contrasena" placeholder="Nueva clave">
            </div>
            <div class="input-group">
                <label>Confirmar Nueva Contraseña</label>
                <input type="password" name="confirmar_contrasena" placeholder="Repite la clave">
                <small style="color: #444; font-size: 10px; display: block; margin-top: 5px;">Dejar ambos campos vacíos para no cambiar.</small>
            </div>
            
            <button type="submit" class="btn-update">Guardar Cambios</button>
        </form>

        <div class="footer-links">
            <a href="index.php">← Volver</a>
            <?php if ($user['es_admin'] == 1): ?>
                <a href="admin_dashboard.php">Panel Admin</a>
            <?php endif; ?>
            <a href="logout.php" style="color: #7C1413;">Salir</a>
        </div>
    </div>

</body>
</html>