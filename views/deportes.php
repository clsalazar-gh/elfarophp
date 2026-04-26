<main>

        <!-- Sección editorial principal de Deportes en esquema 8/4 -->
        <section id="portada-editorial" class="section pt-2">
            <div class="container">

                <div class="columns is-variable is-5">

                    <!-- BLOQUE IZQUIERDO: contenidos principales -->
                    <div class="column is-8">

                        <!-- Portada principal de Deportes -->
                        <section id="inicio" class="mb-5">
                            <article class="card">
                                <div class="card-content">
                                    <p class="is-size-7 has-text-weight-bold mb-2">DEPORTE</p>
                                    <h2 id="titular-principal" class="title is-2 mb-4">
                                        Principales noticias deportivas de la jornada
                                    </h2>
                                    <p>
                                        Cobertura local, escolar y recreativa, con foco en la actividad deportiva.
                                    </p>
                                </div>
                            </article>
                        </section>

                        <!-- Noticias deportivas principales -->
                        <section id="noticias-generales">
                            <div class="is-flex is-justify-content-space-between is-align-items-center mb-4">
                                <h2 class="title is-3 mb-0">Noticias de deporte</h2>
                                <p class="contador-articulos mb-0">
                                    Artículos principales: <span id="total-articulos">0</span>
                                </p>
                            </div>

                            <div class="columns is-multiline">

                                <!-- Artículo principal 1 -->
                                <div class="column is-6">
                                    <article class="card noticia noticia-principal">
                                        <div class="card-content">
                                            <p class="categoria is-size-7 has-text-weight-bold mb-2">FÚTBOL</p>
                                            <h3 class="title is-4 mb-4">
                                                Equipo local avanza a la final del campeonato comunal tras una ajustada victoria
                                            </h3>
                                            <img src="assets/img/dep1.jpg" alt="Imagen deporte 1" class="imagen-noticia mb-3">
                                            <p class="resumen">
                                                En un partido disputado hasta los últimos minutos, el representativo local consiguió
                                                el paso a la final luego de imponerse por la cuenta mínima, generando gran expectativa
                                                entre los hinchas y vecinos del sector.
                                            </p>
                                        </div>
                                    </article>
                                </div>

                                <!-- Artículo principal 2 -->
                                <div class="column is-6">
                                    <article class="card noticia noticia-principal">
                                        <div class="card-content">
                                            <p class="categoria is-size-7 has-text-weight-bold mb-2">ESCOLAR</p>
                                            <h3 class="title is-4 mb-4">
                                                Estudiantes destacan en torneo interescolar de atletismo realizado durante el fin de semana
                                            </h3>
                                            <img src="assets/img/dep2.jpg" alt="Imagen deporte 2" class="imagen-noticia mb-3">
                                            <p class="resumen">
                                                La competencia reunió a distintos establecimientos de la zona y permitió que varios
                                                alumnos obtuvieran reconocimientos en pruebas de velocidad, salto y resistencia,
                                                fortaleciendo el deporte formativo.
                                            </p>
                                        </div>
                                    </article>
                                </div>

                            </div>
                        </section>
                    </div>

                    <!-- BLOQUE DERECHO: noticias secundarias -->
                    <div class="column is-4">
                        <section id="noticias-secundarias">
                            <h2 class="title is-4 mb-4">Más noticias</h2>

                            <div class="columns is-multiline columnas-secundarias">

                                <div class="column is-12">
                                    <article class="noticia-secundaria">
                                        <p class="categoria is-size-7 has-text-weight-bold mb-1">RECREACIÓN</p>
                                        <h3 class="title is-6 mb-2">
                                            Municipio anuncia nueva agenda de talleres deportivos abiertos...
                                        </h3>
                                        <p class="resumen is-size-7">
                                            La programación contempla actividades para niños y adultos.
                                        </p>
                                    </article>
                                </div>

                                <div class="column is-12">
                                    <article class="noticia-secundaria">
                                        <p class="categoria is-size-7 has-text-weight-bold mb-1">COMUNIDAD</p>
                                        <h3 class="title is-6 mb-2">
                                            Vecinos valoran recuperación de canchas y espacios de encuentro...
                                        </h3>
                                        <p class="resumen is-size-7">
                                            Las mejoras buscan fortalecer la práctica deportiva local.
                                        </p>
                                    </article>
                                </div>

                                <div class="column is-12">
                                    <article class="noticia-secundaria">
                                        <p class="categoria is-size-7 has-text-weight-bold mb-1">ESCOLAR</p>
                                        <h3 class="title is-6 mb-2">
                                            Nuevas actividades físicas refuerzan participación estudiantil...
                                        </h3>
                                        <p class="resumen is-size-7">
                                            Se espera aumentar la actividad formativa en colegios.
                                        </p>
                                    </article>
                                </div>

                                <div class="column is-12">
                                    <article class="noticia-secundaria">
                                        <p class="categoria is-size-7 has-text-weight-bold mb-1">FÚTBOL</p>
                                        <h3 class="title is-6 mb-2">
                                            Clubes amateur coordinan nueva agenda competitiva local...
                                        </h3>
                                        <p class="resumen is-size-7">
                                            La planificación busca mayor continuidad de torneos.
                                        </p>
                                    </article>
                                </div>

                            </div>
                        </section>
                    </div>

                </div>
            </div>
        </section>

        <!-- Formulario para agregar artículos dinámicamente -->

        <section id="formulario-articulos" class="section pt-5">
            <div class="container">
                <div class="box">
                    <h2 class="title is-3 mb-4">Agregar artículo</h2>

                    <form id="form-agregar-articulo">

                        <div class="field">
                            <label class="label" for="tipo-articulo">Tipo de artículo</label>
                            <div class="control">
                                <div class="select is-fullwidth">
                                    <select id="tipo-articulo" name="tipo-articulo">
                                        <option value="principal">Principal</option>
                                        <option value="secundario">Secundario</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="field">
                            <label class="label" for="titulo-articulo">Título del artículo</label>
                            <div class="control">
                                <input class="input" type="text" id="titulo-articulo" name="titulo-articulo">
                            </div>
                        </div>

                        <div class="field">
                            <label class="label" for="descripcion-articulo">Descripción del artículo</label>
                            <div class="control">
                                <textarea class="textarea" id="descripcion-articulo" name="descripcion-articulo" rows="5"></textarea>
                            </div>
                        </div>

                        <div class="field">
                            <label class="label" for="imagen-articulo">Fotografía del artículo</label>
                            <div class="control">
                                <input class="input" type="file" id="imagen-articulo" name="imagen-articulo" accept="image/*">
                            </div>
                        </div>

                        <div class="field">
                            <div class="control">
                                <button class="button is-dark" type="button" id="btn-agregar-articulo">
                                    Agregar artículo
                                </button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </section>

    </main>
