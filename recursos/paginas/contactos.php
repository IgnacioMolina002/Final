<?php
    session_start();
    require_once '../conexion/conexion.php';

    if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_admin'] != 1) {
        header("Location: login.php");
        exit;
    }

    $sql = "SELECT id_consulta, email, motivo, mensaje, fecha_envio 
            FROM consultas 
            ORDER BY fecha_envio DESC";
    $resultado = mysqli_query($conexion, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contactos de Usuarios</title>
    <link rel="stylesheet" href="../estilos/general.css">
    <link rel="stylesheet" href="../estilos/usuarios.css">
</head>
<body>
    <header>
        <?php include_once '../componentes/nav.php'; ?>
    </header>

    <main class="cuerpo">
        <div class="contenedor-tabla">
            <h2>Contactos Recibidos</h2>

            <?php if (mysqli_num_rows($resultado) == 0): ?>
                <p class="sin-datos">Todavía no hay consultas registradas.</p>
            <?php else: ?>
                <table class="tabla-datos">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Fecha</th>
                            <th>Email</th>
                            <th>Motivo</th>
                            <th>Mensaje</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($fila = mysqli_fetch_assoc($resultado)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($fila['id_consulta']); ?></td>
                                <td><?php echo htmlspecialchars($fila['fecha_envio']); ?></td>
                                <td><?php echo htmlspecialchars($fila['email']); ?></td>
                                <td><?php echo htmlspecialchars($fila['motivo']); ?></td>
                                <td class="celda-mensaje"><?php echo nl2br(htmlspecialchars($fila['mensaje'])); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </main>

    <footer>
        <?php include_once '../componentes/footer.php'; ?>
    </footer>
</body>
</html>