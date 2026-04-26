<main>
    <section class="section">
        <div class="container">

            <!-- Caja principal de respuesta -->
            <div class="box">

                <!-- Título -->
                <h1 class="title is-3">Registro completado</h1>

                <!-- Mensaje descriptivo -->
                <p class="mb-4">
                    La cuenta fue creada correctamente.
                </p>

                <!-- Datos del usuario -->
                <p><strong>Nombre:</strong> <?php echo $usuario->getNombreCompleto(); ?></p>
                <p><strong>Correo:</strong> <?php echo $usuario->getCorreo(); ?></p>
                <p><strong>Tipo de usuario:</strong> <?php echo $usuario->getTipoUsuario(); ?></p>

                <!-- Botón volver -->
                <div class="mt-5">
                    <a href="index.php?page=home" class="button is-dark">
                        Volver al inicio
                    </a>
                </div>

            </div>

        </div>
    </section>
</main>