<main>
    <!-- Portada principal de contacto -->
    <section class="section">
        <div class="container">

            <!-- Contenedor principal del formulario -->
            <div class="box">
                <h1 class="title is-3">Formulario de contacto</h1>
                <p class="mb-4">
                    Envía tus comentarios, consultas o sugerencias al equipo del diario El Faro.
                    El mensaje será almacenado para revisión interna.
                </p>

                <form id="form-contacto" action="index.php?page=procesar_contacto" method="POST">

                    <!-- Campo nombre -->
                    <div class="field">
                        <label class="label" for="nombre-contacto">Nombre</label>
                        <div class="control">
                            <input class="input" type="text" id="nombre-contacto" name="nombre-contacto" placeholder="Ingrese su nombre" required>
                        </div>
                    </div>

                    <!-- Campo mensaje -->
                    <div class="field">
                        <label class="label" for="mensaje-contacto">Mensaje</label>
                        <div class="control">
                            <textarea class="textarea" id="mensaje-contacto" name="mensaje-contacto" rows="6" placeholder="Escriba su mensaje" required></textarea>
                        </div>
                    </div>

                    <!-- Botón de envío del formulario -->
                    <div class="field mt-4">
                        <div class="control">
                            <button class="button is-dark" type="submit">
                                Enviar mensaje
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </section>
</main>
