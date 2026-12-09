<?php
session_start();
require_once '../conexion/conexion.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_admin'] != 1) {
    header("Location: login.php");
    exit;
}

$sql = "SELECT v.id_vehiculo, v.marca, v.modelo, v.anio, v.precio, v.stock, v.imagen, v.activo,
               c.nombre AS categoria
        FROM vehiculos v
        INNER JOIN categorias c ON v.id_categoria = c.id_categoria
        ORDER BY v.id_vehiculo DESC";
$resultado = mysqli_query($conexion, $sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Vehículos - tuAuto.com</title>
    <link rel="stylesheet" href="../estilos/general.css">
    <link rel="stylesheet" href="../estilos/usuarios.css">
</head>
<body>
    <header>
        <?php include_once '../componentes/nav.php'; ?>
    </header>

    <main class="cuerpo">
        <div class="contenedor-tabla">
            <h2>Gestión de Vehículos</h2>

            <?php
                if (isset($_GET['msg'])) {
                    if ($_GET['msg'] == 'cat_creada') {
                        echo '<div class="alerta alerta-exito">Categoría agregada correctamente.</div>';
                    } elseif ($_GET['msg'] == 'cat_error') {
                        echo '<div class="alerta alerta-error">No se pudo agregar la categoría (puede que ya exista).</div>';
                    } elseif ($_GET['msg'] == 'guardado') {
                        echo '<div class="alerta alerta-exito">Vehículo guardado correctamente.</div>';
                    } elseif ($_GET['msg'] == 'estado_actualizado') {
                        echo '<div class="alerta alerta-exito">Estado del vehículo actualizado.</div>';
                    }elseif ($_GET['msg'] == 'cat_vacia') {
                        echo '<div class="alerta alerta-error">El nombre de la categoría no puede estar vacío.</div>';
                    } 
                }
            ?>

            <div class="barra-superior">
                <a href="formVehiculo.php" class="btn-accion btn-hacer-admin">+ Nuevo Vehículo</a>

                <form action="guardarCategoria.php" method="POST" class="form-categoria-rapida">
                    <input type="text" name="nueva_categoria" placeholder="Nueva categoría (ej: SUV)" required>
                    <button type="submit" class="btn-accion btn-hacer-admin">Agregar Categoría</button>
                </form>
            </div>

            <?php
            if (!$resultado || mysqli_num_rows($resultado) == 0) {
                echo '<p class="sin-datos">Todavía no hay vehículos cargados en el catálogo.</p>';
            } else {
                echo '<table class="tabla-datos">';
                echo '<thead>';
                echo '<tr>';
                echo '<th>Foto</th>';
                echo '<th>Vehículo</th>';
                echo '<th>Categoría</th>';
                echo '<th>Año</th>';
                echo '<th>Precio</th>';
                echo '<th>Stock</th>';
                echo '<th>Estado</th>';
                echo '<th>Acciones</th>';
                echo '</tr>';
                echo '</thead>';
                echo '<tbody>';

                while ($fila = mysqli_fetch_assoc($resultado)) {
                    echo '<tr>';

                    echo '<td>';
                    if (!empty($fila['imagen'])) {
                        echo '<img src="../imagenes/vehiculos/' . htmlspecialchars($fila['imagen']) . '" alt="' . htmlspecialchars($fila['marca'] . ' ' . $fila['modelo']) . '" class="miniatura-vehiculo">';
                    } else {
                        echo '<span>Sin foto</span>';
                    }
                    echo '</td>';

                    echo '<td>' . htmlspecialchars($fila['marca'] . ' ' . $fila['modelo']) . '</td>';
                    echo '<td>' . htmlspecialchars($fila['categoria']) . '</td>';
                    echo '<td>' . htmlspecialchars($fila['anio']) . '</td>';
                    echo '<td>$' . number_format($fila['precio'], 2, ',', '.') . '</td>';
                    echo '<td>' . htmlspecialchars($fila['stock']) . '</td>';

                    echo '<td>';
                    if ($fila['activo'] == 1) {
                        echo '<span class="etiqueta-activo">Activo</span>';
                    } else {
                        echo '<span class="etiqueta-inactivo">Inactivo</span>';
                    }
                    echo '</td>';

                    echo '<td>';
                    echo '<div class="acciones-botones">';
                    echo '<a href="./formVehiculo.php?id=' . htmlspecialchars($fila['id_vehiculo']) . '" class="btn-accion btn-hacer-admin">Editar</a>';
                    echo '<form action="cambiarEstadoVehiculo.php" method="POST" class="form-accion">';
                    echo '<input type="hidden" name="id" value="' . htmlspecialchars($fila['id_vehiculo']) . '">';
                    if ($fila['activo'] == 1) {
                        echo '<input type="hidden" name="estado" value="0">';
                        echo '<button type="submit" class="btn-accion btn-inactivar">Inactivar</button>';
                    } else {
                        echo '<input type="hidden" name="estado" value="1">';
                        echo '<button type="submit" class="btn-accion btn-activar">Activar</button>';
                    }
                    echo '</form>';
                    echo '</div>';
                    echo '</td>';

                    echo '</tr>';
                }

                echo '</tbody>';
                echo '</table>';
            }
            ?>
        </div>
    </main>

    <footer>
        <?php include_once '../componentes/footer.php'; ?>
    </footer>
</body>
</html>