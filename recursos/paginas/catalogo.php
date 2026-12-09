<?php
    session_start();
    require_once '../conexion/conexion.php';

    $buscar = "";
    if (isset($_GET['buscar'])) {
        $buscar = trim($_GET['buscar']);
    }

    $id_categoria = 0;
    if (isset($_GET['categoria']) && is_numeric($_GET['categoria'])) {
        $id_categoria = intval($_GET['categoria']);
    }

    $sql_cats = "SELECT id_categoria, nombre FROM categorias ORDER BY nombre ASC";
    $res_cats = mysqli_query($conexion, $sql_cats);

    $sql = "SELECT v.id_vehiculo, v.marca, v.modelo, v.anio, v.precio, v.descripcion, v.stock, v.imagen,
                c.nombre AS categoria
            FROM vehiculos v
            INNER JOIN categorias c ON v.id_categoria = c.id_categoria
            WHERE v.activo = 1";

    $tipos = "";
    $parametros = [];

    if (!empty($buscar)) {
        $sql .= " AND (v.marca LIKE ? OR v.modelo LIKE ?)";
        $termino = "%" . $buscar . "%";
        $tipos .= "ss";
        $parametros[] = $termino;
        $parametros[] = $termino;
    }

    if ($id_categoria > 0) {
        $sql .= " AND v.id_categoria = ?";
        $tipos .= "i";
        $parametros[] = $id_categoria;
    }

    $sql .= " ORDER BY v.id_vehiculo DESC";

    $stmt = mysqli_prepare($conexion, $sql);
    if (!empty($parametros)) {
        mysqli_stmt_bind_param($stmt, $tipos, ...$parametros);
    }
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de Vehículos - tuAuto.com</title>
    <link rel="stylesheet" href="../estilos/general.css">
    <link rel="stylesheet" href="../estilos/catalogo.css">
</head>
<body>
    <header>
        <?php include_once '../componentes/nav.php'; ?>
    </header>

    <main class="cuerpo">
        <div class="contenedor-catalogo">
            <h2>Catálogo de Vehículos</h2>

            <?php
            if (isset($_GET['msg'])) {
                if ($_GET['msg'] == 'agregado') {
                    echo '<div class="alerta alerta-exito">Vehículo agregado a tu lista de cita. <a href="./miCita.php" class="enlace-alerta">Ver mi cita</a></div>';
                } elseif ($_GET['msg'] == 'ya_en_cita') {
                    echo '<div class="alerta alerta-error">Ese vehículo ya está en tu lista de cita.</div>';
                } elseif ($_GET['msg'] == 'sin_stock') {
                    echo '<div class="alerta alerta-error">Este vehículo ya no tiene unidades disponibles.</div>';
                }
            }
            ?>

            <form action="catalogo.php" method="GET" class="barra-filtros">
                <input type="text" name="buscar" placeholder="Buscar por marca o modelo..."
                       value="<?php echo htmlspecialchars($buscar); ?>">

                <select name="categoria">
                    <option value="0">Todas las categorías</option>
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

                <button type="submit" class="btn-filtrar">Buscar</button>
                <a href="catalogo.php" class="btn-limpiar">Limpiar</a>
            </form>

            <?php
            if (!$resultado || mysqli_num_rows($resultado) == 0) {
                echo '<p class="sin-datos">No se encontraron vehículos con los filtros seleccionados.</p>';
            } else {
                echo '<div class="grilla-vehiculos">';

                while ($fila = mysqli_fetch_assoc($resultado)) {
                    echo '<article class="tarjeta-vehiculo">';

                    if (!empty($fila['imagen'])) {
                        echo '<img src="../imagenes/vehiculos/' . htmlspecialchars($fila['imagen']) . '" alt="' . htmlspecialchars($fila['marca'] . ' ' . $fila['modelo']) . '" class="foto-vehiculo">';
                    } else {
                        echo '<div class="sin-foto">Sin imagen disponible</div>';
                    }

                    echo '<div class="info-vehiculo">';
                    echo '<span class="etiqueta-categoria">' . htmlspecialchars($fila['categoria']) . '</span>';
                    echo '<h3>' . htmlspecialchars($fila['marca'] . ' ' . $fila['modelo']) . '</h3>';
                    echo '<p class="anio-vehiculo">Año: ' . htmlspecialchars($fila['anio']) . '</p>';
                    echo '<p class="precio-vehiculo">$' . number_format($fila['precio'], 2, ',', '.') . '</p>';

                    if (!empty($fila['descripcion'])) {
                        echo '<p class="descripcion-vehiculo">' . htmlspecialchars($fila['descripcion']) . '</p>';
                    }

                    if ($fila['stock'] > 0) {
                        echo '<p class="stock-disponible">Disponibles: ' . htmlspecialchars($fila['stock']) . '</p>';
                        echo '<form action="agregarCita.php" method="POST" class="form-agregar">';
                        echo '<input type="hidden" name="id_vehiculo" value="' . htmlspecialchars($fila['id_vehiculo']) . '">';
                        echo '<button type="submit" class="btn-agregar-cita">Agregar a mi cita</button>';
                        echo '</form>';
                    } else {
                        echo '<p class="stock-agotado">Reservado</p>';
                        echo '<button type="button" class="btn-reservado" disabled>No disponible</button>';
                    }

                    echo '</div>';
                    echo '</article>';
                }

                echo '</div>';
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