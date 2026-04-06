<?php
session_start();
include 'db.php';

// Verificar si es administrador
if (!isset($_SESSION['es_admin']) || $_SESSION['es_admin'] != 1) {
    die("Acceso denegado. Esta zona es solo para administradores.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre_p = $_POST['nombre_producto'];
    $precio_p = $_POST['precio_producto'];

    $sql = "INSERT INTO Productos (nombre_producto, precio_producto) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$nombre_p, $precio_p]);
    
    echo "Producto agregado correctamente al catálogo.";
}
?>