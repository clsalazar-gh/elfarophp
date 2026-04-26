 <main>

        <!-- Portada principal de Negocios -->
        <section id="portada-editorial" class="section pt-2">
            <div class="container">

                <div class="columns is-variable is-5">

                    <!-- BLOQUE IZQUIERDO -->
                    <div class="column is-8">

                        <!-- Titular principal -->
                        <section id="inicio" class="mb-5">
                            <article class="card">
                                <div class="card-content">
                                    <p class="is-size-7 has-text-weight-bold mb-2">NEGOCIOS</p>
                                    <h2 id="titular-principal" class="title is-2 mb-4">
                                        Economía local y desarrollo comercial
                                    </h2>
                                    <p>
                                        Información sobre comercio, emprendimiento e inversión para la comunidad.
                                    </p>
                                </div>
                            </article>
                        </section>

                        <!-- Noticias principales -->
                        <section id="noticias-generales">
                            <div class="is-flex is-justify-content-space-between is-align-items-center mb-4">
                                <h2 class="title is-3 mb-0">Noticias de negocios</h2>
                                <p class="contador-articulos mb-0">
                                    Artículos principales: <span id="total-articulos">0</span>
                                </p>
                            </div>

                            <div class="columns is-multiline">

                                <!-- Artículo principal 1 -->
                                <div class="column is-6">
                                    <article class="card noticia noticia-principal">
                                        <div class="card-content">
                                            <p class="categoria is-size-7 has-text-weight-bold mb-2">COMERCIO</p>
                                            <h3 class="title is-4 mb-4">
                                                Feria de emprendedores reúne a pequeños negocios con alta convocatoria vecinal
                                            </h3>
                                            <img src="assets/img/neg1.jpg" alt="Imagen negocios 1" class="imagen-noticia mb-3">
                                            <p class="resumen">
                                                La actividad permitió exhibir productos locales y generar nuevas oportunidades
                                                comerciales para decenas de emprendimientos familiares, fortaleciendo la economía
                                                de cercanía y la participación ciudadana.
                                            </p>
                                        </div>
                                    </article>
                                </div>

                                <!-- Artículo principal 2 -->
                                <div class="column is-6">
                                    <article class="card noticia noticia-principal">
                                        <div class="card-content">
                                            <p class="categoria is-size-7 has-text-weight-bold mb-2">INVERSIÓN</p>
                                            <h3 class="title is-4 mb-4">
                                                Nuevos proyectos comerciales proyectan dinamismo económico para el próximo semestre
                                            </h3>
                                            <img src="assets/img/neg2.jpg" alt="Imagen negocios 2" class="imagen-noticia mb-3">
                                            <p class="resumen">
                                                Diversas iniciativas privadas y comunitarias buscan ampliar la oferta de servicios,
                                                generar empleo y mejorar la infraestructura comercial disponible en distintos sectores.
                                            </p>
                                        </div>
                                    </article>
                                </div>

                            </div>
                        </section>
                    </div>

                    <!-- BLOQUE DERECHO -->
                    <div class="column is-4">
                        <section id="noticias-secundarias">
                            <h2 class="title is-4 mb-4">Más noticias</h2>

                            <div class="columns is-multiline columnas-secundarias">

                                <div class="column is-12">
                                    <article class="noticia-secundaria">
                                        <p class="categoria is-size-7 has-text-weight-bold mb-1">PYME</p>
                                        <h3 class="title is-6 mb-2">
                                            Programa municipal entrega apoyo a nuevos emprendedores...
                                        </h3>
                                        <p class="resumen is-size-7">
                                            Se incorporan capacitaciones y asesorías técnicas.
                                        </p>
                                    </article>
                                </div>

                                <div class="column is-12">
                                    <article class="noticia-secundaria">
                                        <p class="categoria is-size-7 has-text-weight-bold mb-1">COMERCIO</p>
                                        <h3 class="title is-6 mb-2">
                                            Aumenta flujo de clientes en zonas comerciales locales...
                                        </h3>
                                        <p class="resumen is-size-7">
                                            Comerciantes reportan mejores cifras trimestrales.
                                        </p>
                                    </article>
                                </div>

                                <div class="column is-12">
                                    <article class="noticia-secundaria">
                                        <p class="categoria is-size-7 has-text-weight-bold mb-1">EMPLEO</p>
                                        <h3 class="title is-6 mb-2">
                                            Nuevos proyectos abren oportunidades laborales en la comuna...
                                        </h3>
                                        <p class="resumen is-size-7">
                                            Se espera mayor contratación durante el semestre.
                                        </p>
                                    </article>
                                </div>

                                <div class="column is-12">
                                    <article class="noticia-secundaria">
                                        <p class="categoria is-size-7 has-text-weight-bold mb-1">SERVICIOS</p>
                                        <h3 class="title is-6 mb-2">
                                            Comercios incorporan nuevas soluciones digitales de pago...
                                        </h3>
                                        <p class="resumen is-size-7">
                                            Mejora la experiencia de clientes y ventas.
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
