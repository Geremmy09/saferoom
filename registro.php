<?php
session_start();
require_once 'db.php'; 

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $pass_input = trim($_POST['contrasena'] ?? '');
    $confirm_input = trim($_POST['confirmar'] ?? '');

    if (empty($nombre) || empty($correo) || empty($pass_input)) {
        $mensaje = "<div class='msg-error'>⚠️ Todos los campos son obligatorios.</div>";
    } elseif ($pass_input !== $confirm_input) {
        $mensaje = "<div class='msg-error'>❌ Las contraseñas no coinciden.</div>";
    } else {
        try {
            $check = $conn->prepare("SELECT id_usuario FROM Usuarios WHERE correo = ?");
            $check->execute([$correo]);
            
            if ($check->fetch()) {
                $mensaje = "<div class='msg-error'>🚫 Este correo ya está registrado.</div>";
            } else {
                $sql = "INSERT INTO Usuarios (nombre, correo, contrasena, es_admin) VALUES (?, ?, ?, 0)";
                $stmt = $conn->prepare($sql);
                
                if ($stmt->execute([$nombre, $correo, $pass_input])) {
                    $mensaje = "<div class='msg-exito'>✅ ¡Registro exitoso! <a href='login.php'>Inicia sesión aquí</a>.</div>";
                }
            }
        } catch (PDOException $e) {
            $mensaje = "<div class='msg-error'>🔥 Error de sistema: " . $e->getMessage() . "</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Safe Room | Nuevo Superviviente</title>
    <link href="https://fonts.googleapis.com/css2?family=Oswald&family=Roboto&display=swap" rel="stylesheet">
    <style>
        /* Estilos alineados con la estética de Login */
        body { 
            background: #0a0a0a; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            margin: 0; 
            font-family: 'Roboto', sans-serif; 
            color: white; 
        }
        .reg-box { 
            background: #1a1a1a; 
            padding: 40px; 
            width: 380px; 
            border-top: 5px solid #7C1413; /* Rojo del Login */
            border-radius: 4px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.5); 
        }
        h2 { 
            font-family: 'Oswald'; 
            text-align: center; 
            text-transform: uppercase; 
            margin-bottom: 25px; 
            color: white; 
            letter-spacing: 1px;
        }
        .input-group { margin-bottom: 15px; }
        label { 
            display: block; 
            color: #888; 
            font-size: 14px; 
            margin-bottom: 8px; 
        }
        input { 
            width: 100%; 
            padding: 12px; 
            background: #2a2a2a; 
            border: 1px solid #333; 
            color: white; 
            border-radius: 4px; 
            box-sizing: border-box; 
        }
        input:focus { 
            border-color: #7C1413; 
            outline: none; 
        }
        .btn-reg { 
            width: 100%; 
            padding: 15px; 
            background: #7C1413; /* Rojo del Login */
            color: white; 
            border: none; 
            font-family: 'Oswald'; 
            text-transform: uppercase; 
            cursor: pointer; 
            border-radius: 4px; 
            font-size: 16px; 
            margin-top: 10px; 
            transition: 0.3s;
        }
        .btn-reg:hover { 
            background: #a01a1a; 
        }
        .msg-error { 
            background: rgba(124, 20, 19, 0.2);
            color: #ff4d4d; 
            padding: 10px;
            text-align: center; 
            border-radius: 4px;
            margin-bottom: 20px; 
            border: 1px solid #7C1413;
            font-size: 14px;
        }
        .msg-exito { 
            background: rgba(39, 174, 96, 0.1);
            color: #2ecc71; 
            padding: 10px;
            text-align: center; 
            border-radius: 4px;
            margin-bottom: 20px; 
            border: 1px solid #27ae60;
            font-size: 14px;
        }
        .msg-exito a { color: white; font-weight: bold; }
        .footer-link { 
            display: block; 
            text-align: center; 
            margin-top: 20px; 
            color: #888; 
            text-decoration: none; 
            font-size: 13px; 
        }
        .footer-link:hover { color: #fff; }
        .footer-link span { color: #7C1413; font-weight: bold; }
    </style>
</head>
<body>
    <div class="reg-box">
        <h2>Unirse al Refugio</h2>
        
        <?php if ($mensaje): echo $mensaje; endif; ?>
        
        <form method="POST">
            <div class="input-group">
                <label>Nombre Completo</label>
                <input type="text" name="nombre" required placeholder="Ej: John Wick">
            </div>
            <div class="input-group">
                <label>Correo Electrónico</label>
                <input type="email" name="correo" required placeholder="tu@email.com">
            </div>
            <div class="input-group">
                <label>Contraseña</label>
                <input type="password" name="contrasena" required placeholder="••••••••">
            </div>
            <div class="input-group">
                <label>Confirmar Contraseña</label>
                <input type="password" name="confirmar" required placeholder="••••••••">
            </div>
            <button type="submit" class="btn-reg">Crear Cuenta</button>
        </form>
        
        <a href="login.php" class="footer-link">¿Ya tienes cuenta? <span>Ingresa aquí</span></a>
    </div>
</body>
</html>