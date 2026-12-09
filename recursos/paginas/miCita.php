<?php
    session_start();
    require_once '../conexion/conexion.php';

    if (!isset($_SESSION['usuario_id'])) {
        header("Location: login.php");
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['quitar_id'])) {
        $id_quitar = intval($_POST['quitar_id']);
        if (isset($_SESSION['lista_cita'][$id_quitar])) {
            unset($_SESSION['lista_cita'][$id_quitar]);
        }
        header("Location: miCita.php?msg=quitado");
        exit;
    }

    $lista_cita = [];
    if (isset($_SESSION['lista_cita'])) {
        $lista_cita = $_SESSION['lista_cita'];
    }

    $total_estimado = 0;
    foreach ($lista_cita as $item) {
        $total_estimado += $item['precio'];
    }

    $fecha_minima = date('Y-m-d');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Cita - tuAuto.com</title>
    <link rel="stylesheet" href="../estilos/general.css">
    <link rel="stylesheet" href="../estilos/usuarios.css">
    <link rel="stylesheet" href="../estilos/contacto.css">
</head>
<body>
    <header>
        <?php include_once '../componentes/nav.php'; ?>
    </header>

    <main class="cuerpo">
        <div class="contenedor-tabla">
            <h2>Mi Cita de Vehículos</h2>

            <?php
            if (isset($_GET['msg'])) {
                if ($_GET['msg'] == 'quitado') {
                    echo '<div class="alerta alerta-exito">Vehículo quitado de tu lista.</div>';
                } elseif ($_GET['msg'] == 'error_campos') {
                    echo '<div class="alerta alerta-error">Seleccioná una fecha y un horario válidos para tu cita.</div>';
                } elseif ($_GET['msg'] == 'sin_stock') {
                    echo '<div class="alerta alerta-error">Uno de los vehículos seleccionados ya no tiene stock disponible.</div>';
                } elseif ($_GET['msg'] == 'error_bd') {
                    echo '<div class="alerta alerta-error">No se pudo confirmar la cita. Intentá nuevamente.</div>';
                }
            }

            if (empty($lista_cita)) {
                echo '<p class="sin-datos">Todavía no agregaste ningún vehículo a tu cita.</p>';
                echo '<div class="paginacion"><a href="catalogo.php" class="btn-accion btn-hacer-admin">Ir al Catálogo</a></div>';
            } else {
                echo '<table class="tabla-datos">';
                echo '<thead>';
                echo '<tr>';
                echo '<th>Foto</th>';
                echo '<th>Vehículo</th>';
                echo '<th>Año</th>';
                echo '<th>Precio</th>';
                echo '<th>Acción</th>';
                echo '</tr>';
                echo '</thead>';
                echo '<tbody>';

                foreach ($lista_cita as $item) {
                    echo '<tr>';
                    echo '<td>';
                    if (!empty($item['imagen'])) {
                        echo '<img src="../imagenes/vehiculos/' . htmlspecialchars($item['imagen']) . '" alt="' . htmlspecialchars($item['marca'] . ' ' . $item['modelo']) . '" class="miniatura-vehiculo">';
                    } else {
                        echo '<span>Sin foto</span>';
                    }
                    echo '</td>';
                    echo '<td>' . htmlspecialchars($item['marca'] . ' ' . $item['modelo']) . '</td>';
                    echo '<td>' . htmlspecialchars($item['anio']) . '</td>';
                    echo '<td>$' . number_format($item['precio'], 2, ',', '.') . '</td>';
                    echo '<td>';
                    echo '<form action="miCita.php" method="POST" class="form-accion">';
                    echo '<input type="hidden" name="quitar_id" value="' . htmlspecialchars($item['id_vehiculo']) . '">';
                    echo '<button type="submit" class="btn-accion btn-inactivar">Quitar</button>';
                    echo '</form>';
                    echo '</td>';
                    echo '</tr>';
                }

                echo '</tbody>';
                echo '</table>';

                echo '<h3 class="total-cita">Total estimado: $' . number_format($total_estimado, 2, ',', '.') . '</h3>';

                echo '<form action="confirmarCita.php" method="POST" class="form-contacto">';

                echo '<div class="grupo-campo">';
                echo '<label for="fecha_cita">Fecha de visita</label>';
                echo '<input type="date" name="fecha_cita" id="fecha_cita" min="' . $fecha_minima . '" required>';
                echo '</div>';

                echo '<div class="grupo-campo">';
                echo '<label for="horario">Horario preferido</label>';
                echo '<select name="horario" id="horario" required>';
                echo '<option value="">-- Seleccioná un horario --</option>';
                echo '<option value="10:00">10:00 hs</option>';
                echo '<option value="11:30">11:30 hs</option>';
                echo '<option value="14:00">14:00 hs</option>';
                echo '<option value="15:30">15:30 hs</option>';
                echo '<option value="17:00">17:00 hs</option>';
                echo '</select>';
                echo '</div>';

                echo '<div class="grupo-campo">';
                echo '<label for="observaciones">Observaciones (opcional)</label>';
                echo '<textarea name="observaciones" id="observaciones" rows="3" placeholder="Ej: Quisiera consultar por financiación o permuta..."></textarea>';
                echo '</div>';

                echo '<button type="submit" class="btn-enviar">Confirmar Cita</button>';
                echo '</form>';
            }
            ?>
        </div>
    </main>

    <footer>
        <?php include_once '../componentes/footer.php'; ?>
    </footer>
</body>
</html>