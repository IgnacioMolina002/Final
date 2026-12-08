<?php
    session_start();
    require_once '../conexion/conexion.php';

    if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_admin'] != 1) {
        header("Location: login.php");
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nueva_categoria'])) {
        $nombre_cat = trim($_POST['nueva_categoria']);

        if (empty($nombre_cat)) {
            header("Location: ./adminVehiculos.php?msg=cat_vacia");
            exit;
        }

        $sql_check = "SELECT id_categoria FROM categorias WHERE nombre = ?";
        $stmt_check = mysqli_prepare($conexion, $sql_check);
        mysqli_stmt_bind_param($stmt_check, "s", $nombre_cat);
        mysqli_stmt_execute($stmt_check);
        mysqli_stmt_store_result($stmt_check);

        if (mysqli_stmt_num_rows($stmt_check) > 0) {
            mysqli_stmt_close($stmt_check);
            header("Location: ./adminVehiculos.php?msg=cat_error");
            exit;
        }
        mysqli_stmt_close($stmt_check);

        $sql_insert = "INSERT INTO categorias (nombre) VALUES (?)";
        $stmt_insert = mysqli_prepare($conexion, $sql_insert);
        mysqli_stmt_bind_param($stmt_insert, "s", $nombre_cat);

        if (mysqli_stmt_execute($stmt_insert)) {
            mysqli_stmt_close($stmt_insert);
            header("Location: ./adminVehiculos.php?msg=cat_creada");
            exit;
        } else {
            mysqli_stmt_close($stmt_insert);
            header("Location: ./adminVehiculos.php?msg=cat_error");
            exit;
        }
    }

    header("Location: ./adminVehiculos.php");
    exit;
?>