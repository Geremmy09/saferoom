<?php
session_start();
require_once 'db.php';

// SEGURIDAD: Solo admins
if (!isset($_SESSION['usuario_id']) || $_SESSION['es_admin'] != 1) {
    header("Location: login.php");
    exit();
}

$mensaje = "";
$id_editar = $_GET['id'] ?? null;

if (!$id_editar) {
    header("Location: admin_dashboard.php");
    exit();
}

// 1. CARGAR DATOS ACTUALES
try {
    $stmt = $conn->prepare("SELECT * FROM Usuarios WHERE id_usuario = ?");
    $stmt->execute([$id_editar]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) { die("Usuario no encontrado."); }
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}

// 2. PROCESAR ACTUALIZACIÓN
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre']);
    $apellido = trim($_POST['apellido']);
    $correo = trim($_POST['correo']);
    $es_admin = $_POST['es_admin'];
    $nueva_pass = trim($_POST['nueva_contrasena']);

    try {
        if (!empty($nueva_pass)) {
            // Si el admin escribió una contraseña, la actualizamos (Texto plano según lo acordado)
            $sql = "UPDATE Usuarios SET nombre = ?, apellido = ?, correo = ?, es_admin = ?, contrasena = ? WHERE id_usuario = ?";
            $params = [$nombre, $apellido, $correo, $es_admin, $nueva_pass, $id_editar];
        } else {
            // Si no escribió nada, mantenemos la actual
            $sql = "UPDATE Usuarios SET nombre = ?, apellido = ?, correo = ?, es_admin = ? WHERE id_usuario = ?";
            $params = [$nombre, $apellido, $correo, $es_admin, $id_editar];
        }

        $stmt = $conn->prepare($sql);
        if ($stmt->execute($params)) {
            $mensaje = "<div class='msg-exito'>✅ Perfil de superviviente actualizado. <a href='admin_dashboard.php' style='color:white;'>Volver</a></div>";
            // Actualizar datos locales para el formulario
            $user['nombre'] = $nombre;
            $user['apellido'] = $apellido;
            $user['correo'] = $correo;
            $user['es_admin'] = $es_admin;
        }
    } catch (PDOException $e) {
        $mensaje = "<div class='msg-error'>❌ Error de base de datos: " . $e->getMessage() . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Safe Room | Editar Perfil</title>
    <link href="https://fonts.googleapis.com/css2?family=Oswald&family=Roboto&display=swap" rel="stylesheet">
    <style>
        body { background: #0a0a0a; color: white; font-family: 'Roboto', sans-serif; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .edit-box { background: #1a1a1a; padding: 40px; width: 400px; border-top: 5px solid #7C1413; border-radius: 4px; box-shadow: 0 10px 30px rgba(0,0,0,0.5); margin: 20px; }
        h2 { font-family: 'Oswald'; text-align: center; text-transform: uppercase; color: white; margin-bottom: 25px; }
        .input-group { margin-bottom: 15px; }
        label { display: block; color: #888; font-size: 13px; margin-bottom: 5px; text-transform: uppercase; }
        input, select { width: 100%; padding: 12px; background: #2a2a2a; border: 1px solid #333; color: white; border-radius: 4px; box-sizing: border-box; }
        input:focus { border-color: #7C1413; outline: none; }
        .btn-save { width: 100%; padding: 15px; background: #7C1413; color: white; border: none; font-family: 'Oswald'; text-transform: uppercase; cursor: pointer; border-radius: 4px; margin-top: 15px; font-size: 16px; transition: 0.3s; }
        .btn-save:hover { background: #a01a1a; }
        .msg-exito { background: rgba(39, 174, 96, 0.2); color: #2ecc71; padding: 12px; border-radius: 4px; text-align: center; margin-bottom: 20px; border: 1px solid #27ae60; font-size: 14px; }
        .msg-error { background: rgba(124, 20, 19, 0.2); color: #ff4d4d; padding: 12px; border-radius: 4px; text-align: center; margin-bottom: 20px; border: 1px solid #7C1413; font-size: 14px; }
        .pass-hint { font-size: 11px; color: #555; margin-top: 5px; }
    </style>
</head>
<body>
    <div class="edit-box">
        <h2>Modificar Superviviente</h2>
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
            <div class="input-group">
                <label>Nueva Contraseña</label>
                <input type="text" name="nueva_contrasena" placeholder="Dejar en blanco para no cambiar">
                <p class="pass-hint">Solo escribe aquí si deseas cambiar la clave actual.</p>
            </div>
            <div class="input-group">
                <label>Rango Administrativo</label>
                <select name="es_admin">
                    <option value="0" <?php echo $user['es_admin'] == 0 ? 'selected' : ''; ?>>Superviviente</option>
                    <option value="1" <?php echo $user['es_admin'] == 1 ? 'selected' : ''; ?>>Administrador</option>
                </select>
            </div>
            <button type="submit" class="btn-save">Actualizar Expediente</button>
        </form>
        
        <p style="text-align: center;"><a href="admin_dashboard.php" style="color: #555; text-decoration: none; font-size: 13px;">← Volver al Panel</a></p>
    </div>
</body>
</html>