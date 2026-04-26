    <!-- Encabezado del sitio; logo y menú principal -->

    <header class="section pb-2 encabezado-principal">
        <div class="container">
            <div class="columns is-vcentered encabezado-superior">

                <!-- Marca del sitio -->
                <div class="column is-narrow">
                    <div class="marca-sitio">
                        <img src="assets/img/logo_el_faro.png" alt="Logotipo del periódico El Faro" class="logo-faro">
                    </div>
                </div>

                <!-- Menú de navegación principal del sitio -->
                <div class="column">
                    <nav class="navbar menu-superior" role="navigation" aria-label="main navigation">
                        <div class="navbar-menu is-active">
                            <div class="navbar-end">
                                <a class="navbar-item" href="index.php?page=home">Inicio</a>
                                <a class="navbar-item" href="index.php?page=deportes">Deportes</a>
                                <a class="navbar-item" href="index.php?page=negocios">Negocios</a>
				                <a class="navbar-item" href="index.php?page=registro">Registro</a>

                                <span class="navbar-item separador-menu">|</span>
                                <a class="navbar-item acceso-icono" href="https://www.meteored.cl/" target="_blank" aria-label="Clima">☀</a>
                                <a class="navbar-item acceso-icono" href="https://www.bcentral.cl/" target="_blank" aria-label="Indicadores">$</a>
                                <a class="navbar-item acceso-icono" href="https://www.google.com/maps" target="_blank" aria-label="Mapas">📍</a>
                            </div>
                        </div>
                    </nav>
                </div>

            </div>
        </div>
    </header>

    <!-- Barra indicadores y titulares -->

    <section class="py-0 barra-indicadores-externa">
        <div class="container">

            <!-- Línea superior de indicadores -->
            <div class="barra-indicadores">
                <div id="barra-avisos" class="is-size-7">
                    <strong>Dólar: $970</strong> |
                    UF: $36.280,60 |
                    ⛅ Santiago: 20°C |
                    Onomástico: Gonzalo |
                    <span id="fecha-hora"></span>
                </div>
            </div>

            <!-- Línea inferior de titulares -->
            <div class="barra-titulares">
                Banco Central mantiene tasa de interés en 8,25%. Ministro de Salud anuncia plan de invierno para 2026. Inflación mensual se modera a 0,3% en marzo.
            </div>

        </div>
    </section>
