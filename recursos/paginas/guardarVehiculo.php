PHP
<?php
    session_start();
    require_once '../conexion/conexion.php';

    if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_admin'] != 1) {
        header("Location: login.php");
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header("Location: ./adminVehiculos.php");
        exit;
    }

    $id_vehiculo = intval($_POST['id_vehiculo']);
    $id_categoria = intval($_POST['id_categoria']);
    $marca = trim($_POST['marca']);
    $modelo = trim($_POST['modelo']);
    $anio = intval($_POST['anio']);
    $precio = floatval($_POST['precio']);
    $stock = intval($_POST['stock']);
    $descripcion = trim($_POST['descripcion']);
    $imagen = trim($_POST['imagen']);

    if ($id_vehiculo > 0) {
        $url_volver = "./formVehiculo.php?id=" . $id_vehiculo . "&msg=";
    } else {
        $url_volver = "./formVehiculo.php.php?msg=";
    }

    if ($id_categoria <= 0 || empty($marca) || empty($modelo) || $anio < 1950 || $precio < 0 || $stock < 0) {
        header("Location: " . $url_volver . "error_campos");
        exit;
    }

    if ($id_vehiculo == 0) {
        $sql = "INSERT INTO vehiculos (id_categoria, marca, modelo, anio, precio, descripcion, stock, imagen)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($stmt, "issidsis", $id_categoria, $marca, $modelo, $anio, $precio, $descripcion, $stock, $imagen);
    } else {
        $sql = "UPDATE vehiculos
                SET id_categoria = ?, marca = ?, modelo = ?, anio = ?, precio = ?, descripcion = ?, stock = ?, imagen = ?
                WHERE id_vehiculo = ?";
        $stmt = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($stmt, "issidsisi", $id_categoria, $marca, $modelo, $anio, $precio, $descripcion, $stock, $imagen, $id_vehiculo);
    }

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        header("Location: ./adminVehiculos.php?msg=guardado");
        exit;
    } else {
        mysqli_stmt_close($stmt);
        header("Location: " . $url_volver . "error_bd");
        exit;
    }
?>