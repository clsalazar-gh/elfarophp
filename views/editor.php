<main>
<section class="section">
<div class="container">

<!-- Área exclusiva de edición -->
<h1 class="title is-3">Panel Editor</h1>
<p class="mb-4">
Gestión interna para publicación de nuevos artículos en El Faro.
</p>   

   <!-- Formulario para agregar artículos dinámicamente -->
 
        <section id="formulario-articulos" class="section pt-5">
            <div class="container">
                <div class="box">

                    <!-- Título de la sección -->
                    <h2 class="title is-3 mb-4">Agregar artículo</h2>

                    <!-- Formulario principal -->
                    <form id="form-agregar-articulo">

                         <!-- Campo sección de destino -->
						  <div class="field">
							    <label class="label" for="seccion-articulo">Sección de destino</label>
								<div class="control">
									<div class="select is-fullwidth">
										<select id="seccion-articulo" name="seccion-articulo">
											<option value="home">Inicio</option>
											<option value="deportes">Deportes</option>
											<option value="negocios">Negocios</option>
										</select>
									</div>
								</div>
							</div>                       

					   <!-- Campo para seleccionar el tipo de artículo -->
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

                        <!-- Campo título -->
                        <div class="field">
                            <label class="label" for="titulo-articulo">Título del artículo</label>
                            <div class="control">
                                <input class="input" type="text" id="titulo-articulo" name="titulo-articulo">
                            </div>
                        </div>

                        <!-- Campo descripción -->
                        <div class="field">
                            <label class="label" for="descripcion-articulo">Descripción del artículo</label>
                            <div class="control">
                                <textarea class="textarea" id="descripcion-articulo" name="descripcion-articulo" rows="5"></textarea>
                            </div>
                        </div>

                        <!-- Campo imagen -->
                        <div class="field">
                            <label class="label" for="imagen-articulo">Fotografía del artículo</label>
                            <div class="control">
                                <input class="input" type="file" id="imagen-articulo" name="imagen-articulo" accept="image/*">
                            </div>
                        </div>

                        <!-- Botón de envío -->
                        <div class="field">
                            <div class="control">
                                <button type="button" class="button is-dark" id="btn-agregar-articulo">
                                Agregar artículo
                                </button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </section>
		</div>
</section>
</main>