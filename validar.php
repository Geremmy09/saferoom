<?php
session_start();
include 'db.php'; // archivo de conexión PDO

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = $_POST['correo'];
    $contrasena = $_POST['contrasena'];

    // Busca al usuario por su correo
    $sql = "SELECT * FROM Usuarios WHERE correo = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$correo]);
    $usuario = $stmt->fetch();

    // Verifica si el usuario existe y la contraseña es correcta
    if ($usuario && password_verify($contrasena, $usuario['contrasena'])) {
        
        // Creamos las variables de sesión
        $_SESSION['usuario_id'] = $usuario['id_usuario'];
        $_SESSION['nombre'] = $usuario['nombre'];
        $_SESSION['es_admin'] = $usuario['es_admin']; // 0 o 1 

        // Redirección según el nivel de usuario 
        if ($_SESSION['es_admin'] == 1) {
            header("Location: admin_dashboard.php"); // Zona exclusiva de admin
        } else {
            header("Location: index.php"); // Página principal para usuarios
        }
        exit();
        
    } else {
        echo "<script>alert('Acceso Denegado: Credenciales incorrectas.'); window.location='login.php';</script>";
    }
}
?>