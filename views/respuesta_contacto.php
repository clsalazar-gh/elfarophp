<main>
    <section class="section">
        <div class="container">

            <!-- Caja principal de respuesta -->
            <div class="box">

                <!-- Título -->
                <h1 class="title is-3">Mensaje enviado</h1>

                <!-- Mensaje descriptivo -->
                <p class="mb-4">
                    Tu mensaje fue recibido correctamente por el equipo de El Faro.
                </p>

                <!-- Datos del contacto -->
                <p><strong>Nombre:</strong> <?php echo $contacto->getNombre(); ?></p>
                <p><strong>Mensaje:</strong> <?php echo $contacto->getMensaje(); ?></p>

                <!-- Confirmación de almacenamiento -->
                <p class="mt-4">
                    La información fue almacenada en el archivo local de contactos para su revisión posterior.
                </p>

                <!-- Botón volver -->
                <div class="mt-5">
                    <a href="index.php?page=contacto" class="button is-dark">
                        Volver a contacto
                    </a>
                </div>

            </div>

        </div>
    </section>
</main>