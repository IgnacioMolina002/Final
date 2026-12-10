<?php
    session_start();
    require_once '../conexion/conexion.php';

    if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_admin'] != 1) {
        header("Location: login.php");
        exit;
}

$sql = "SELECT c.id_cita, c.fecha_cita, c.horario, c.observaciones, c.total_estimado, c.estado, c.fecha_creacion,
               u.nombre AS cliente_nombre, u.email AS cliente_email,
               GROUP_CONCAT(CONCAT(v.marca, ' ', v.modelo, ' (', v.anio, ')') SEPARATOR ', ') AS vehiculos
        FROM citas c
        INNER JOIN usuarios u ON c.id_usuario = u.id_usuario
        INNER JOIN detalle_cita dc ON c.id_cita = dc.id_cita
        INNER JOIN vehiculos v ON dc.id_vehiculo = v.id_vehiculo
        GROUP BY c.id_cita
        ORDER BY c.fecha_creacion DESC";

$resultado = mysqli_query($conexion, $sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Citas - tuAuto.com</title>
    <link rel="stylesheet" href="../estilos/general.css">
    <link rel="stylesheet" href="../estilos/usuarios.css">
</head>
<body>
    <header>
        <?php include_once '../componentes/nav.php'; ?>
    </header>

    <main class="cuerpo">
        <div class="contenedor-tabla">
            <h2>Gestión de Citas</h2>

            <?php
            if (isset($_GET['msg'])) {
                if ($_GET['msg'] == 'estado_actualizado') {
                    echo '<div class="alerta alerta-exito">El estado de la cita fue actualizado correctamente.</div>';
                } elseif ($_GET['msg'] == 'error') {
                    echo '<div class="alerta alerta-error">No se pudo actualizar el estado de la cita.</div>';
                }
            }

            if (!$resultado || mysqli_num_rows($resultado) == 0) {
                echo '<p class="sin-datos">Todavía no hay citas registradas.</p>';
            } else {
                echo '<table class="tabla-datos">';
                echo '<thead>';
                echo '<tr>';
                echo '<th>N°</th>';
                echo '<th>Cliente</th>';
                echo '<th>Fecha y Hora</th>';
                echo '<th>Vehículos</th>';
                echo '<th>Total</th>';
                echo '<th>Estado</th>';
                echo '<th>Cambiar Estado</th>';
                echo '</tr>';
                echo '</thead>';
                echo '<tbody>';

                $estados_posibles = ['Pendiente', 'Confirmada', 'Realizada', 'Cancelada'];

                while ($fila = mysqli_fetch_assoc($resultado)) {
                    echo '<tr>';
                    echo '<td>#' . htmlspecialchars($fila['id_cita']) . '</td>';
                    echo '<td>' . htmlspecialchars($fila['cliente_nombre']) . '<br><small>' . htmlspecialchars($fila['cliente_email']) . '</small></td>';
                    echo '<td>' . htmlspecialchars($fila['fecha_cita']) . '<br>' . htmlspecialchars($fila['horario']) . ' hs</td>';
                    echo '<td class="celda-mensaje">' . htmlspecialchars($fila['vehiculos']) . '</td>';
                    echo '<td>$' . number_format($fila['total_estimado'], 2, ',', '.') . '</td>';

                    $clase_estado = 'estado-pendiente';
                    if ($fila['estado'] == 'Confirmada') {
                        $clase_estado = 'estado-confirmada';
                    } elseif ($fila['estado'] == 'Realizada') {
                        $clase_estado = 'estado-realizada';
                    } elseif ($fila['estado'] == 'Cancelada') {
                        $clase_estado = 'estado-cancelada';
                    }

                    echo '<td><span class="etiqueta-estado ' . $clase_estado . '">' . htmlspecialchars($fila['estado']) . '</span></td>';

                    echo '<td>';
                    if ($fila['estado'] == 'Cancelada' || $fila['estado'] == 'Realizada') {
                        echo '<span class="texto-bloqueado">Cita cerrada</span>';
                    } else {
                        echo '<form action="cambiarEstadoCita.php" method="POST" class="form-estado-cita">';
                        echo '<input type="hidden" name="id_cita" value="' . htmlspecialchars($fila['id_cita']) . '">';
                        echo '<select name="estado" class="select-estado">';

                        foreach ($estados_posibles as $est) {
                            $selected = "";
                            if ($est == $fila['estado']) {
                                $selected = "selected";
                            }
                            echo '<option value="' . $est . '" ' . $selected . '>' . $est . '</option>';
                        }

                        echo '</select>';
                        echo '<button type="submit" class="btn-accion btn-hacer-admin">Guardar</button>';
                        echo '</form>';
                    }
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