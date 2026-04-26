<main>
	<!-- Portada principal de registro -->
    <section class="section">
        <div class="container">
            
			<!-- Contenedor principal del formulario -->
			<div class="box">
                <h1 class="title is-3">Registro de cuenta</h1>
                <p class="mb-4">
                    Crea una cuenta básica para acceder próximamente a servicios de suscripción del diario El Faro.
                </p>

                <form action="index.php?page=procesar_registro" method="POST">

                    <!-- Campo nombre -->
					<div class="field">
                        <label class="label" for="nombre">Nombre</label>
                        <div class="control">
                            <input class="input" type="text" id="nombre" name="nombre" required>
                        </div>
                    </div>

                    <!-- Campo apellido -->
					<div class="field">
                        <label class="label" for="apellido">Apellido</label>
                        <div class="control">
                            <input class="input" type="text" id="apellido" name="apellido" required>
                        </div>
                    </div>

                    <!-- Campo mail -->
					<div class="field">
                        <label class="label" for="correo">Correo electrónico</label>
                        <div class="control">
                            <input class="input" type="email" id="correo" name="correo" required>
                        </div>
                    </div>

                    <!-- Campo contraseña -->
					<div class="field">
                        <label class="label" for="clave">Contraseña</label>
                        <div class="control">
                            <input class="input" type="password" id="clave" name="clave" required>
                        </div>
                    </div>

                    <!-- Campo tipo de usuario -->
					<div class="field">
                        <label class="label" for="tipo_usuario">Tipo de usuario</label>
                        <div class="control">
                            <div class="select is-fullwidth">
                                <select id="tipo_usuario" name="tipo_usuario">
                                    <option value="editor">Editor</option>
                                    <option value="suscriptor">Suscriptor</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Botón de envío del formulario -->
					<div class="field mt-4">
                        <div class="control">
                            <button class="button is-dark" type="submit">
                                Registrar cuenta
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </section>
</main>