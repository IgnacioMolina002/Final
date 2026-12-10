<?php
    session_start();
    require_once '../conexion/conexion.php';

    if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_admin'] != 1) {
        header("Location: login.php");
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['id_cita'], $_POST['estado'])) {
        header("Location: adminCitas.php");
        exit;
    }

    $id_cita = intval($_POST['id_cita']);
    $nuevo_estado = trim($_POST['estado']);
    $estados_validos = ['Pendiente', 'Confirmada', 'Realizada', 'Cancelada'];

    if ($id_cita <= 0 || !in_array($nuevo_estado, $estados_validos)) {
        header("Location: ./adminCitas.php?msg=error");
        exit;
    }

    mysqli_begin_transaction($conexion);

    try {
        $sql_actual = "SELECT estado FROM citas WHERE id_cita = ?";
        $stmt_actual = mysqli_prepare($conexion, $sql_actual);
        mysqli_stmt_bind_param($stmt_actual, "i", $id_cita);
        mysqli_stmt_execute($stmt_actual);
        $res_actual = mysqli_stmt_get_result($stmt_actual);
        $cita_actual = mysqli_fetch_assoc($res_actual);
        mysqli_stmt_close($stmt_actual);

        if (!$cita_actual) {
            throw new Exception("cita_inexistente");
        }

        $estado_anterior = $cita_actual['estado'];

        $sql_upd = "UPDATE citas SET estado = ? WHERE id_cita = ?";
        $stmt_upd = mysqli_prepare($conexion, $sql_upd);
        mysqli_stmt_bind_param($stmt_upd, "si", $nuevo_estado, $id_cita);
        if (!mysqli_stmt_execute($stmt_upd)) {
            mysqli_stmt_close($stmt_upd);
            throw new Exception("error_update");
        }
        mysqli_stmt_close($stmt_upd);

        if ($nuevo_estado == 'Cancelada' && $estado_anterior != 'Cancelada') {
            $sql_detalles = "SELECT id_vehiculo, cantidad FROM detalle_cita WHERE id_cita = ?";
            $stmt_det = mysqli_prepare($conexion, $sql_detalles);
            mysqli_stmt_bind_param($stmt_det, "i", $id_cita);
            mysqli_stmt_execute($stmt_det);
            $res_det = mysqli_stmt_get_result($stmt_det);

            $sql_stock = "UPDATE vehiculos SET stock = stock + ? WHERE id_vehiculo = ?";
            $stmt_stock = mysqli_prepare($conexion, $sql_stock);

            while ($det = mysqli_fetch_assoc($res_det)) {
                mysqli_stmt_bind_param($stmt_stock, "ii", $det['cantidad'], $det['id_vehiculo']);
                if (!mysqli_stmt_execute($stmt_stock)) {
                    throw new Exception("error_stock");
                }
            }

            mysqli_stmt_close($stmt_det);
            mysqli_stmt_close($stmt_stock);
        }

        mysqli_commit($conexion);
        header("Location: ./adminCitas.php?msg=estado_actualizado");
        exit;

    } catch (Exception $e) {
        mysqli_rollback($conexion);
        header("Location: ./adminCitas.php?msg=error");
        exit;
    }
?>