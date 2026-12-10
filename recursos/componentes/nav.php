<nav class="menu-principal">
    <div class="logo">
        <?php 
        if (isset($_SESSION['usuario_id'])) {
            echo '<a href="/Final/recursos/paginas/catalogo.php">tuAuto.com</a>';
        } else {
            echo '<a href="/Final/">tuAuto.com</a>';
        }
        ?>
    </div>
    <div class="enlaces">
        <?php 
        if (isset($_SESSION['usuario_id'])) {
            if (isset($_SESSION['usuario_admin']) && $_SESSION['usuario_admin'] == 1) {
                echo '<a href="/Final/recursos/paginas/adminVehiculos.php">Gestion Vehiculos</a>';
                echo '<a href="/Final/recursos/paginas/contactos.php">Contactos</a>';
                echo '<a href="/Final/recursos/paginas/usuarios.php">Usuarios</a>';
                echo '<a href="/Final/recursos/paginas/adminCitas.php">Gestion Citas</a>';

            }
            echo '<a href="/Final/recursos/paginas/misCitas.php">Mis citas</a>';
            echo '<a href="/Final/recursos/paginas/miCita.php">Cita</a>';
            echo '<a href="/Final/recursos/paginas/catalogo.php">Catálogo</a>';
            echo '<a href="/Final/recursos/paginas/usuario.php">Usuario (' . htmlspecialchars($_SESSION['usuario_nombre']) . ')</a>';
            echo '<a href="/Final/recursos/conexion/logout.php" class="boton-salir">Cerrar Sesión</a>';
        } else {
            echo '<a href="/Final/recursos/paginas/login.php" class="btn-ingresar">Ingresar</a>';
            echo '<a href="/Final/recursos/paginas/registro.php" class="btn-registro">Registrarse</a>';
        }
        ?>
    </div>
    
</nav>