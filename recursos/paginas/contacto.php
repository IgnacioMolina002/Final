<?php
session_start();
require_once '../conexion/conexion.php';

$error = "";
$exito = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $motivo = trim($_POST['motivo'] ?? '');
    $mensaje = trim($_POST['mensaje'] ?? '');

    if (empty($email) || empty($motivo) || empty($mensaje)) {
        $error = "Todos los campos son obligatorios.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "El formato del correo electrónico no es válido.";
    } else {
        $sql_user = "SELECT id_usuario, nombre FROM usuarios WHERE email = ?";
        $stmt_user = mysqli_prepare($conexion, $sql_user);
        mysqli_stmt_bind_param($stmt_user, "s", $email);
        mysqli_stmt_execute($stmt_user);
        $resultado_user = mysqli_stmt_get_result($stmt_user);
        $usuario = mysqli_fetch_assoc($resultado_user);
        mysqli_stmt_close($stmt_user);

        if (!$usuario) {
            $error = "No encontramos ninguna cuenta registrada con ese correo electrónico.";
        } else {
            $sql_insert = "INSERT INTO consultas (id_usuario, email, motivo, mensaje) VALUES (?, ?, ?, ?)";
            $stmt_insert = mysqli_prepare($conexion, $sql_insert);
            mysqli_stmt_bind_param($stmt_insert, "isss", $usuario['id_usuario'], $email, $motivo, $mensaje);

            if (mysqli_stmt_execute($stmt_insert)) {
                $exito = "Tu consulta fue registrada correctamente.";
            } else {
                $error = "Ocurrió un error al registrar tu consulta. Intenta nuevamente.";
            }
            mysqli_stmt_close($stmt_insert);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto</title>
    <link rel="stylesheet" href="../estilos/general.css">
    <link rel="stylesheet" href="../estilos/contacto.css">
</head>
<body>
    <header>
        <?php
            include_once '../componentes/nav.php';
        ?>
    </header>
   <main class="cuerpo">
        <section class="tarjeta-contacto">
            <h2>Contacto</h2>
            <p class="subtitulo-contacto">¿Tenés algún problema con tu cuenta o con la página? Escribinos y te ayudamos.</p>

            <?php if (!empty($error)): ?>
                <div class="alerta alerta-error">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($exito)): ?>
                <div class="alerta alerta-exito">
                    <?php echo htmlspecialchars($exito); ?>
                </div>
            <?php endif; ?>

            <form action="contacto.php" method="POST" class="form-contacto">
                <div class="grupo-campo">
                    <label for="email">Correo electrónico registrado</label>
                    <input type="email" name="email" id="email" required
                           placeholder="ejemplo@correo.com"
                           value="<?php echo isset($_SESSION['usuario_email']) ? htmlspecialchars($_SESSION['usuario_email']) : ''; ?>">
                </div>

                <div class="grupo-campo">
                    <label for="motivo">Motivo de la consulta</label>
                    <select name="motivo" id="motivo" required>
                        <option value="">-- Seleccioná un motivo --</option>
                        <option value="Reactivacion de cuenta">Reactivación de cuenta</option>
                        <option value="Error en la pagina">Error en la página</option>
                        <option value="Otro">Otro</option>
                    </select>
                </div>

                <div class="grupo-campo">
                    <label for="mensaje">Mensaje</label>
                    <textarea name="mensaje" id="mensaje" rows="5" required placeholder="Contanos brevemente tu consulta..."></textarea>
                </div>

                <button type="submit" class="btn-enviar">Enviar consulta</button>
            </form>
        </section>
    </main>
    <footer>
        <?php
            include_once '../componentes/footer.php';
        ?>
    </footer>
</body>
</html>