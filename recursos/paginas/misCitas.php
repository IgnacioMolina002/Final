<?php
    session_start();
    require_once '../conexion/conexion.php';

    // 1. Seguridad: solo usuarios logueados
    if (!isset($_SESSION['usuario_id'])) {
        header("Location: login.php");
        exit;
    }

    $id_usuario = intval($_SESSION['usuario_id']);

    // 2. Consultamos las citas del usuario agrupando los vehículos de cada cita
    $sql = "SELECT c.id_cita, c.fecha_cita, c.horario, c.observaciones, c.total_estimado, c.estado, c.fecha_creacion,
                GROUP_CONCAT(CONCAT(v.marca, ' ', v.modelo, ' (', v.anio, ')') SEPARATOR ', ') AS vehiculos
            FROM citas c
            INNER JOIN detalle_cita dc ON c.id_cita = dc.id_cita
            INNER JOIN vehiculos v ON dc.id_vehiculo = v.id_vehiculo
            WHERE c.id_usuario = ?
            GROUP BY c.id_cita
            ORDER BY c.fecha_creacion DESC";

    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id_usuario);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Citas - tuAuto.com</title>
    <link rel="stylesheet" href="../estilos/general.css">
    <link rel="stylesheet" href="../estilos/usuarios.css">
</head>
<body>
    <header>
        <?php include_once '../componentes/nav.php'; ?>
    </header>

    <main class="cuerpo">
        <div class="contenedor-tabla">
            <h2>Mis Citas Agendadas</h2>

            <?php
            if (isset($_GET['msg']) && $_GET['msg'] == 'confirmada') {
                echo '<div class="alerta alerta-exito">¡Tu cita fue confirmada correctamente! Te esperamos en la concesionaria.</div>';
            }

            if (!$resultado || mysqli_num_rows($resultado) == 0) {
                echo '<p class="sin-datos">Todavía no tenés ninguna cita agendada.</p>';
                echo '<div class="paginacion"><a href="catalogo.php" class="btn-accion btn-hacer-admin">Ver Catálogo</a></div>';
            } else {
                echo '<table class="tabla-datos">';
                echo '<thead>';
                echo '<tr>';
                echo '<th>N° Cita</th>';
                echo '<th>Fecha</th>';
                echo '<th>Horario</th>';
                echo '<th>Vehículos</th>';
                echo '<th>Total Estimado</th>';
                echo '<th>Observaciones</th>';
                echo '<th>Estado</th>';
                echo '</tr>';
                echo '</thead>';
                echo '<tbody>';

                while ($fila = mysqli_fetch_assoc($resultado)) {
                    echo '<tr>';
                    echo '<td>#' . htmlspecialchars($fila['id_cita']) . '</td>';
                    echo '<td>' . htmlspecialchars($fila['fecha_cita']) . '</td>';
                    echo '<td>' . htmlspecialchars($fila['horario']) . ' hs</td>';
                    echo '<td class="celda-mensaje">' . htmlspecialchars($fila['vehiculos']) . '</td>';
                    echo '<td>$' . number_format($fila['total_estimado'], 2, ',', '.') . '</td>';

                    // Observaciones
                    echo '<td class="celda-mensaje">';
                    if (!empty($fila['observaciones'])) {
                        echo nl2br(htmlspecialchars($fila['observaciones']));
                    } else {
                        echo '<span>-</span>';
                    }
                    echo '</td>';

                    // Estado con clase según el valor
                    $clase_estado = 'estado-pendiente';
                    if ($fila['estado'] == 'Confirmada') {
                        $clase_estado = 'estado-confirmada';
                    } elseif ($fila['estado'] == 'Realizada') {
                        $clase_estado = 'estado-realizada';
                    } elseif ($fila['estado'] == 'Cancelada') {
                        $clase_estado = 'estado-cancelada';
                    }

                    echo '<td><span class="etiqueta-estado ' . $clase_estado . '">' . htmlspecialchars($fila['estado']) . '</span></td>';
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
<?php
    mysqli_stmt_close($stmt);
?>