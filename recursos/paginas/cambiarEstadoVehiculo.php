<?php
    session_start();
    require_once '../conexion/conexion.php';

    if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_admin'] != 1) {
        header("Location: login.php");
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['estado'])) {
        $id_vehiculo = intval($_POST['id']);
        $nuevo_estado = intval($_POST['estado']);

        $sql = "UPDATE vehiculos SET activo = ? WHERE id_vehiculo = ?";
        $stmt = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($stmt, "ii", $nuevo_estado, $id_vehiculo);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        header("Location: ./adminVehiculos.php?msg=estado_actualizado");
        exit;
    }

    header("Location: ./adminVehiculos.php");
    exit;
?>