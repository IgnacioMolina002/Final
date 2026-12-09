<?php
    session_start();
    require_once '../conexion/conexion.php';

    if (!isset($_SESSION['usuario_id'])) {
        header("Location: login.php");
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['lista_cita'])) {
        header("Location: ./catalogo.php");
        exit;
    }

    $id_usuario = intval($_SESSION['usuario_id']);
    $fecha_cita = trim($_POST['fecha_cita']);
    $horario = trim($_POST['horario']);
    $observaciones = trim($_POST['observaciones']);
    $fecha_hoy = date('Y-m-d');

    if (empty($fecha_cita) || empty($horario) || $fecha_cita < $fecha_hoy) {
        header("Location: ./miCita.php?msg=error_campos");
        exit;
    }

    mysqli_begin_transaction($conexion);

    try {
        $vehiculos_verificados = [];
        $total_estimado = 0;

        $sql_check = "SELECT id_vehiculo, precio, stock FROM vehiculos WHERE id_vehiculo = ? AND activo = 1";
        $stmt_check = mysqli_prepare($conexion, $sql_check);

        foreach ($_SESSION['lista_cita'] as $item) {
            $id_veh = intval($item['id_vehiculo']);
            mysqli_stmt_bind_param($stmt_check, "i", $id_veh);
            mysqli_stmt_execute($stmt_check);
            $res_check = mysqli_stmt_get_result($stmt_check);
            $veh_bd = mysqli_fetch_assoc($res_check);

            if (!$veh_bd || $veh_bd['stock'] <= 0) {
                mysqli_stmt_close($stmt_check);
                throw new Exception("sin_stock");
            }

            $vehiculos_verificados[] = [
                'id_vehiculo' => $veh_bd['id_vehiculo'],
                'precio' => $veh_bd['precio']
            ];
            $total_estimado += $veh_bd['precio'];
        }
        mysqli_stmt_close($stmt_check);

        $sql_cita = "INSERT INTO citas (id_usuario, fecha_cita, horario, observaciones, total_estimado)
                    VALUES (?, ?, ?, ?, ?)";
        $stmt_cita = mysqli_prepare($conexion, $sql_cita);
        mysqli_stmt_bind_param($stmt_cita, "isssd", $id_usuario, $fecha_cita, $horario, $observaciones, $total_estimado);

        if (!mysqli_stmt_execute($stmt_cita)) {
            mysqli_stmt_close($stmt_cita);
            throw new Exception("error_bd");
        }

        $id_cita_nueva = mysqli_insert_id($conexion);
        mysqli_stmt_close($stmt_cita);

        $sql_detalle = "INSERT INTO detalle_cita (id_cita, id_vehiculo, cantidad, precio_unitario)
                        VALUES (?, ?, 1, ?)";
        $stmt_detalle = mysqli_prepare($conexion, $sql_detalle);

        $sql_stock = "UPDATE vehiculos SET stock = stock - 1 WHERE id_vehiculo = ? AND stock > 0";
        $stmt_stock = mysqli_prepare($conexion, $sql_stock);

        foreach ($vehiculos_verificados as $veh) {
            mysqli_stmt_bind_param($stmt_detalle, "iid", $id_cita_nueva, $veh['id_vehiculo'], $veh['precio']);
            if (!mysqli_stmt_execute($stmt_detalle)) {
                throw new Exception("error_bd");
            }

            mysqli_stmt_bind_param($stmt_stock, "i", $veh['id_vehiculo']);
            mysqli_stmt_execute($stmt_stock);

            if (mysqli_stmt_affected_rows($stmt_stock) <= 0) {
                throw new Exception("sin_stock");
            }
        }

        mysqli_stmt_close($stmt_detalle);
        mysqli_stmt_close($stmt_stock);

        mysqli_commit($conexion);

        unset($_SESSION['lista_cita']);

        header("Location: ./misCitas.php?msg=confirmada");
        exit;

    } catch (Exception $e) {
        mysqli_rollback($conexion);

        if ($e->getMessage() == "sin_stock") {
            header("Location: ./miCita.php?msg=sin_stock");
        } else {
            header("Location: ./miCita.php?msg=error_bd");
        }
        exit;
    }
?>