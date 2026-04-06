<?php
session_start();
require_once 'db.php';

// SEGURIDAD: Solo administradores pueden acceder
if (!isset($_SESSION['usuario_id']) || $_SESSION['es_admin'] != 1) {
    header("Location: login.php");
    exit();
}

$mensaje = "";

// --- 1. LÓGICA DE PRODUCTOS ---
if (isset($_GET['del_prod'])) {
    $id_prod = intval($_GET['del_prod']);
    $conn->prepare("DELETE FROM Productos WHERE id_producto = ?")->execute([$id_prod]);
    $mensaje = "<div class='msg-exito'>Producto eliminado del inventario.</div>";
}

// --- 2. LÓGICA DE USUARIOS ---
if (isset($_GET['del_user'])) {
    $id_del = intval($_GET['del_user']);
    if ($id_del != $_SESSION['usuario_id']) {
        $conn->prepare("DELETE FROM Usuarios WHERE id_usuario = ?")->execute([$id_del]);
        $mensaje = "<div class='msg-exito'>Usuario expulsado del refugio.</div>";
    }
}

if (isset($_GET['toggle_admin'])) {
    $id_target = intval($_GET['toggle_admin']);
    $estado_actual = intval($_GET['estado']);
    $nuevo_estado = ($estado_actual == 1) ? 0 : 1;
    if ($id_target != $_SESSION['usuario_id']) {
        $conn->prepare("UPDATE Usuarios SET es_admin = ? WHERE id_usuario = ?")->execute([$nuevo_estado, $id_target]);
        header("Location: admin_dashboard.php");
        exit();
    }
}

// CONSULTAS A LA BASE DE DATOS 
$productos = $conn->query("SELECT id_producto, nombre_producto, precio_producto, stock FROM Productos ORDER BY id_producto DESC")->fetchAll(PDO::FETCH_ASSOC);
$usuarios = $conn->query("SELECT id_usuario, nombre, apellido, correo, es_admin FROM Usuarios ORDER BY es_admin DESC, nombre ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Safe Room | Centro de Control</title>
    <link href="https://fonts.googleapis.com/css2?family=Oswald&family=Roboto&display=swap" rel="stylesheet">
    <style>
        /* Estilos Generales */
        body { background: #0a0a0a; color: white; font-family: 'Roboto', sans-serif; margin: 0; padding: 20px; }
        .admin-container { max-width: 1100px; margin: auto; }
        
        /* Barra de Navegación Superior */
        .nav-top { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            border-bottom: 1px solid #333; 
            padding-bottom: 15px; 
            margin-bottom: 30px; 
        }
        .user-info { font-family: 'Oswald'; font-size: 14px; letter-spacing: 1px; }
        .user-info strong { color: #7C1413; }
        
        .nav-links { display: flex; align-items: center; gap: 20px; }
        .btn-nav { color: #eee; text-decoration: none; font-family: 'Oswald'; text-transform: uppercase; font-size: 14px; transition: 0.3s; padding: 5px 10px; }
        .btn-nav:hover { color: #7C1413; }
        .btn-logout { color: #7C1413; text-decoration: none; font-family: 'Oswald'; text-transform: uppercase; font-size: 14px; font-weight: bold; }
        .btn-logout:hover { color: #ff4d4d; }

        /* Secciones y Tablas */
        h2 { font-family: 'Oswald'; color: #7C1413; text-transform: uppercase; border-bottom: 2px solid #7C1413; padding-bottom: 10px; margin-top: 40px; }
        .card { background: #151515; border-radius: 8px; padding: 20px; border: 1px solid #222; margin-bottom: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.5); }
        
        table { width: 100%; border-collapse: collapse; margin-top: 15px; background: #111; }
        th { background: #7C1413; color: white; font-family: 'Oswald'; padding: 12px; text-align: left; text-transform: uppercase; font-size: 13px; }
        td { padding: 12px; border-bottom: 1px solid #222; font-size: 14px; }
        tr:hover { background: #1a1a1a; }

        /* Botones de Acción */
        .btn { padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 12px; font-weight: bold; display: inline-block; color: white; transition: 0.3s; }
        .btn-edit { background: #2980b9; }
        .btn-del { background: #c0392b; }
        .btn-rank { background: #444; margin: 0 5px; }
        .btn-add { background: #27ae60; float: right; margin-top: -50px; font-family: 'Oswald'; text-transform: uppercase; padding: 8px 15px; }
        .btn:hover { opacity: 0.8; transform: translateY(-1px); }

        /* Mensajes y Etiquetas */
        .badge-admin { background: #7C1413; color: white; padding: 2px 6px; border-radius: 3px; font-size: 10px; margin-left: 10px; }
        .msg-exito { background: rgba(39, 174, 96, 0.2); border: 1px solid #27ae60; color: #2ecc71; padding: 15px; border-radius: 4px; margin-bottom: 20px; text-align: center; font-family: 'Oswald'; }
    </style>
</head>
<body>

<div class="admin-container">
    <div class="nav-top">
        <div class="user-info">
            CONECTADO: <strong><?php echo strtoupper($_SESSION['nombre']); ?></strong>
            <span class="badge-admin">NIVEL: ACCESO TOTAL</span>
        </div>
        <div class="nav-links">
            <a href="index.php" class="btn-nav">🏠 Volver al Inicio</a>
            <span style="color:#333">|</span>
            <a href="logout.php" class="btn-logout">Cerrar Sesión</a>
        </div>
    </div>

    <?php if ($mensaje) echo $mensaje; ?>

    <section>
        <h2>Gestión de Inventario (Arsenal)</h2>
        <a href="admin_agregar_prod.php" class="btn btn-add">+ Nuevo Producto</a>
        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>Nombre del Producto</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($productos as $p): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($p['nombre_producto']); ?></strong></td>
                        <td style="color: #2ecc71;">$<?php echo number_format($p['precio_producto'], 2); ?></td>
                        <td><?php echo $p['stock']; ?> unidades</td>
                        <td>
                            <a href="admin_editar_prod.php?id=<?php echo $p['id_producto']; ?>" class="btn btn-edit">Editar</a>
                            <a href="admin_dashboard.php?del_prod=<?php echo $p['id_producto']; ?>" class="btn btn-del" onclick="return confirm('¿Seguro que deseas eliminar este producto?');">Eliminar</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section>
        <h2>Control de Supervivientes</h2>
        <a href="registro.php" class="btn btn-add">+ Nuevo Usuario</a>
        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>Nombre Completo</th>
                        <th>Correo Electrónico</th>
                        <th>Rango</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($usuarios as $u): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($u['nombre'] . " " . $u['apellido']); ?></td>
                        <td style="color: #888;"><?php echo htmlspecialchars($u['correo']); ?></td>
                        <td><?php echo $u['es_admin'] == 1 ? '<span class="badge-admin">ADMIN</span>' : 'Superviviente'; ?></td>
                        <td>
                            <?php if ($u['id_usuario'] != $_SESSION['usuario_id']): ?>
                                <a href="admin_editar_user.php?id=<?php echo $u['id_usuario']; ?>" class="btn btn-edit">Editar</a>
                                <a href="admin_dashboard.php?toggle_admin=<?php echo $u['id_usuario']; ?>&estado=<?php echo $u['es_admin']; ?>" class="btn btn-rank">
                                    <?php echo $u['es_admin'] == 1 ? 'Degradar' : 'Ascender'; ?>
                                </a>
                                <a href="admin_dashboard.php?del_user=<?php echo $u['id_usuario']; ?>" class="btn btn-del" onclick="return confirm('¿Expulsar a este superviviente?');">Eliminar</a>
                            <?php else: ?>
                                <span style="font-size: 11px; color: #555; font-style: italic;">(Tu sesión actual)</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

</body>
</html>