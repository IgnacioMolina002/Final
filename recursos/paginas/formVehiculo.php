<?php
    session_start();
    require_once '../conexion/conexion.php';

    if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_admin'] != 1) {
        header("Location: login.php");
        exit;
    }

    $es_edicion = false;
    $titulo_pagina = "Nuevo Vehículo";
    $id_vehiculo = 0;
    $id_categoria = "";
    $marca = "";
    $modelo = "";
    $anio = "";
    $precio = "";
    $stock = 1;
    $descripcion = "";
    $imagen_actual = "";

    if (isset($_GET['id']) && is_numeric($_GET['id'])) {
        $id_buscado = intval($_GET['id']);
        $sql_veh = "SELECT * FROM vehiculos WHERE id_vehiculo = ?";
        $stmt_veh = mysqli_prepare($conexion, $sql_veh);
        mysqli_stmt_bind_param($stmt_veh, "i", $id_buscado);
        mysqli_stmt_execute($stmt_veh);
        $res_veh = mysqli_stmt_get_result($stmt_veh);
        $vehiculo = mysqli_fetch_assoc($res_veh);
        mysqli_stmt_close($stmt_veh);

        if ($vehiculo) {
            $es_edicion = true;
            $titulo_pagina = "Editar Vehículo";
            $id_vehiculo = $vehiculo['id_vehiculo'];
            $id_categoria = $vehiculo['id_categoria'];
            $marca = $vehiculo['marca'];
            $modelo = $vehiculo['modelo'];
            $anio = $vehiculo['anio'];
            $precio = $vehiculo['precio'];
            $stock = $vehiculo['stock'];
            $descripcion = $vehiculo['descripcion'];
            $imagen_actual = $vehiculo['imagen'];
        }
    }

    $sql_cats = "SELECT id_categoria, nombre FROM categorias ORDER BY nombre ASC";
    $res_cats = mysqli_query($conexion, $sql_cats);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($titulo_pagina); ?> - tuAuto.com</title>
    <link rel="stylesheet" href="../estilos/general.css">
    <link rel="stylesheet" href="../estilos/contacto.css">
</head>
<body>
    <header>
        <?php include_once '../componentes/nav.php'; ?>
    </header>

    <main class="cuerpo">
        <section class="tarjeta-contacto">
            <h2><?php echo htmlspecialchars($titulo_pagina); ?></h2>

            <?php
                if (isset($_GET['msg'])) {
                    if ($_GET['msg'] == 'error_campos') {
                        echo '<div class="alerta alerta-error">Completá todos los campos obligatorios correctamente.</div>';
                    } elseif ($_GET['msg'] == 'error_imagen') {
                        echo '<div class="alerta alerta-error">Formato de imagen no permitido. Usá JPG, PNG o WEBP.</div>';
                    } elseif ($_GET['msg'] == 'error_bd') {
                        echo '<div class="alerta alerta-error">Ocurrió un error al guardar el vehículo.</div>';
                    }
                }
            ?>

           <form action="guardarVehiculo.php" method="POST" class="form-contacto">
                <input type="hidden" name="id_vehiculo" value="<?php echo htmlspecialchars($id_vehiculo); ?>">
               
                <div class="grupo-campo">
                    <label for="id_categoria">Categoría</label>
                    <select name="id_categoria" id="id_categoria" required>
                        <option value="">-- Seleccioná una categoría --</option>
                        <?php
                        while ($cat = mysqli_fetch_assoc($res_cats)) {
                            $selected = "";
                            if ($cat['id_categoria'] == $id_categoria) {
                                $selected = "selected";
                            }
                            echo '<option value="' . htmlspecialchars($cat['id_categoria']) . '" ' . $selected . '>' . htmlspecialchars($cat['nombre']) . '</option>';
                        }
                        ?>
                    </select>
                </div>

                <div class="grupo-campo">
                    <label for="marca">Marca</label>
                    <input type="text" name="marca" id="marca" required placeholder="Ej: Volkswagen"
                           value="<?php echo htmlspecialchars($marca); ?>">
                </div>

                <div class="grupo-campo">
                    <label for="modelo">Modelo</label>
                    <input type="text" name="modelo" id="modelo" required placeholder="Ej: Golf GTI"
                           value="<?php echo htmlspecialchars($modelo); ?>">
                </div>

                <div class="grupo-campo">
                    <label for="anio">Año</label>
                    <input type="number" name="anio" id="anio" required min="1950" max="2030" placeholder="Ej: 2022"
                           value="<?php echo htmlspecialchars($anio); ?>">
                </div>

                <div class="grupo-campo">
                    <label for="precio">Precio ($)</label>
                    <input type="number" name="precio" id="precio" required step="0.01" min="0" placeholder="Ej: 25000.00"
                           value="<?php echo htmlspecialchars($precio); ?>">
                </div>

                <div class="grupo-campo">
                    <label for="stock">Stock disponible</label>
                    <input type="number" name="stock" id="stock" required min="0"
                           value="<?php echo htmlspecialchars($stock); ?>">
                </div>

                <div class="grupo-campo">
                    <label for="descripcion">Descripción</label>
                    <textarea name="descripcion" id="descripcion" rows="4" placeholder="Detalles, kilometraje, equipamiento..."><?php echo htmlspecialchars($descripcion); ?></textarea>
                </div>

                <div class="grupo-campo">
                    <label for="imagen">Nombre de la imagen</label>
                    <input type="text" name="imagen" id="imagen" placeholder="Ej: golf.jpg"
                            value="<?php echo htmlspecialchars($imagen_actual); ?>">
                </div>

                <button type="submit" class="btn-enviar">Guardar Vehículo</button>
                <a href="./adminVehiculos.php" class="enlace-volver">Volver al listado</a>
            </form>
        </section>
    </main>

    <footer>
        <?php include_once '../componentes/footer.php'; ?>
    </footer>
</body>
</html>