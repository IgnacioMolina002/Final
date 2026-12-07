<?php
session_start();

require_once '../conexion/conexion.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_admin'] != 1) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id']) && isset($_POST['admin'])) {
    
    $id_cambio = intval($_POST['id']);
    $nuevo_rol = intval($_POST['admin']); 

    if ($id_cambio == $_SESSION['usuario_id']) {
        header("Location: ./usuarios.php?msg=error_auto_rol");
        exit;
    }

    $sql = "UPDATE usuarios SET admin = ? WHERE id_usuario = ?";
    $stmt = mysqli_prepare($conexion, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ii", $nuevo_rol, $id_cambio);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        header("Location: ./usuarios.php?msg=rol_actualizado");
        exit;
    }
}

header("Location: ./usuarios.php");
exit;
?>