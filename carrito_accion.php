<?php
session_start();
include 'db.php';

// Verificar sesión iniciada
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php?error=Debes iniciar sesión para comprar");
    exit();
}

if (isset($_GET['add_id'])) {
    $id_prod = $_GET['add_id'];
    $id_user = $_SESSION['usuario_id'];

    $sql = "INSERT INTO Carrito (id_usuario, id_producto, cantidad_producto) VALUES (?, ?, 1)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id_user, $id_prod]);

    header("Location: carrito_vista.php");
}
?>