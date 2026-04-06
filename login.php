<?php
session_start();
require_once 'db.php'; 

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo_post = trim($_POST['correo'] ?? '');
    $pass_post = trim($_POST['contrasena'] ?? '');

    // Verifica que no estén vacíos antes de buscar en la base de datos
    if (!empty($correo_post) && !empty($pass_post)) {
        try {
            $stmt = $conn->prepare("SELECT * FROM Usuarios WHERE correo = ?");
            $stmt->execute([$correo_post]);
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

            // Comparación estricta de credenciales
            if ($usuario && $pass_post === $usuario['contrasena']) {
                $_SESSION['usuario_id'] = $usuario['id_usuario'];
                $_SESSION['nombre'] = $usuario['nombre'];
                $_SESSION['es_admin'] = $usuario['es_admin']; 

                if($usuario['es_admin'] == 1) {
                    header("Location: admin_dashboard.php");
                } else {
                    header("Location: index.php");
                }
                exit();
            } else {
                $error = "Acceso Denegado: Credenciales incorrectas.";
            }
        } catch (PDOException $e) {
            $error = "Error de conexión: " . $e->getMessage();
        }
    } else {
        $error = "Por favor, completa todos los campos.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Safe Room Games | Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Oswald&family=Roboto&display=swap" rel="stylesheet">
    <style>
        body { background: #0a0a0a; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; font-family: 'Roboto', sans-serif; }
        .login-container { background: #1a1a1a; padding: 40px; width: 350px; border-top: 5px solid #7C1413; border-radius: 4px; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        h2 { font-family: 'Oswald', sans-serif; color: white; text-align: center; text-transform: uppercase; margin-bottom: 30px; letter-spacing: 1px; }
        .input-group { margin-bottom: 20px; }
        label { display: block; color: #888; margin-bottom: 8px; font-size: 14px; }
        input { width: 100%; padding: 12px; background: #2a2a2a; border: 1px solid #333; color: white; border-radius: 4px; box-sizing: border-box; }
        input:focus { border-color: #7C1413; outline: none; }
        .btn-login { width: 100%; padding: 15px; background: #7C1413; color: white; border: none; font-family: 'Oswald', sans-serif; text-transform: uppercase; cursor: pointer; border-radius: 4px; transition: 0.3s; font-size: 16px; }
        .btn-login:hover { background: #a01a1a; }
        .register-link { display: block; text-align: center; margin-top: 20px; color: #888; text-decoration: none; font-size: 13px; }
        .register-link span { color: #7C1413; font-weight: bold; }
        .error-msg { background: rgba(124, 20, 19, 0.2); color: #ff4d4d; padding: 10px; text-align: center; border-radius: 4px; margin-bottom: 20px; border: 1px solid #7C1413; }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Ingreso de Superviviente</h2>
        
        <?php if (!empty($error)): ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form action="login.php" method="POST">
            <div class="input-group">
                <label>Correo Electrónico</label>
                <input type="email" name="correo" required placeholder="tu@email.com">
            </div>
            <div class="input-group">
                <label>Contraseña</label>
                <input type="password" name="contrasena" required placeholder="••••••••">
            </div>
            <button type="submit" class="btn-login">Entrar al Refugio</button>
        </form>

        <a href="registro.php" class="register-link">¿Eres nuevo? <span>Regístrate aquí</span></a>
    </div>
</body>
</html>