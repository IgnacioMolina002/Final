<?php
    session_start();
    require_once '../conexion/conexion.php';

    if (!isset($_SESSION['usuario_id'])) {
        header("Location: login.php");
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_vehiculo'])) {
        $id_vehiculo = intval($_POST['id_vehiculo']);

        $sql = "SELECT id_vehiculo, marca, modelo, anio, precio, stock, imagen
                FROM vehiculos
                WHERE id_vehiculo = ? AND activo = 1";
        $stmt = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id_vehiculo);
        mysqli_stmt_execute($stmt);
        $resultado = mysqli_stmt_get_result($stmt);
        $vehiculo = mysqli_fetch_assoc($resultado);
        mysqli_stmt_close($stmt);

        if (!$vehiculo || $vehiculo['stock'] <= 0) {
            header("Location: ./catalogo.php?msg=sin_stock");
            exit;
        }

        if (!isset($_SESSION['lista_cita'])) {
            $_SESSION['lista_cita'] = [];
        }

        if (isset($_SESSION['lista_cita'][$id_vehiculo])) {
            header("Location: ./catalogo.php?msg=ya_en_cita");
            exit;
        }

        $_SESSION['lista_cita'][$id_vehiculo] = [
            'id_vehiculo' => $vehiculo['id_vehiculo'],
            'marca' => $vehiculo['marca'],
            'modelo' => $vehiculo['modelo'],
            'anio' => $vehiculo['anio'],
            'precio' => $vehiculo['precio'],
            'imagen' => $vehiculo['imagen']
        ];

        header("Location: ./catalogo.php?msg=agregado");
        exit;
    }

    header("Location: ./catalogo.php");
    exit;
?>